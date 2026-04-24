<?php

namespace App\Services;

use App\Models\Appointment;
use App\Exceptions\InvalidSignatureException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Events\AppointmentPaid;
use App\Events\AppointmentCancelled;

class PaymentService
{
    /**
     * @param string $groupId
     * @return array
     * @throws \Exception
     */
    public function generateQris(string $groupId): array
    {
        $leader = Appointment::where('group_id', $groupId)
            ->where('service_order', 1)
            ->firstOrFail();

        if (!in_array($leader->status, ['booked', 'processing'])) {
            throw new \Exception('Invalid status for QRIS generation');
        }

        // Dummy Payment Mode
        if (config('midtrans.dummy_mode', false)) {
            Appointment::where('group_id', $groupId)->update(['status' => 'processing']);
            
            return [
                'qr_string' => 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=DUMMY_PAYMENT_' . $leader->order_id,
                'expire_time' => now()->addHours(1)->toDateTimeString(),
                'is_dummy' => true
            ];
        }

        $serverKey = config('midtrans.server_key');

        if (!$serverKey) {
            throw new \Exception('Midtrans Server Key is not configured in .env file. Enable DUMMY_PAYMENT=true for testing.');
        }
        
        $response = Http::withBasicAuth($serverKey, '')
            ->post('https://api.midtrans.com/v2/charge', [
                'payment_type' => 'qris',
                'transaction_details' => [
                    'order_id' => $leader->order_id,
                    'gross_amount' => $leader->total_price,
                ],
                'item_details' => Appointment::with('service')->where('group_id', $groupId)->get()->map(fn($a) => [
                    'id' => $a->service_id,
                    'price' => $a->service->price,
                    'quantity' => 1,
                    'name' => $a->service->name,
                ])->toArray(),
            ]);

        if (!$response->successful()) {
            throw new \Exception('Midtrans API Error: ' . $response->body());
        }

        $data = $response->object();

        Appointment::where('group_id', $groupId)->update(['status' => 'processing']);

        return [
            'qr_string' => $data->actions[0]->url ?? $data->qr_string ?? '',
            'expire_time' => $data->expiry_time ?? $data->expire_time ?? '',
        ];
    }

    /**
     * @param array $payload
     * @return void
     * @throws InvalidSignatureException
     */
    public function handleWebhook(array $payload): void
    {
        $expected = hash('sha512',
            $payload['order_id'] .
            $payload['status_code'] .
            $payload['gross_amount'] .
            config('midtrans.server_key')
        );

        if (!hash_equals($expected, $payload['signature_key'])) {
            Log::warning('Midtrans webhook signature mismatch', ['order_id' => $payload['order_id']]);
            throw new InvalidSignatureException();
        }

        $leader = Appointment::where('order_id', $payload['order_id'])->firstOrFail();

        $transactionStatus = $payload['transaction_status'];
        $fraudStatus = $payload['fraud_status'] ?? null;

        if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
            DB::transaction(function () use ($leader) {
                Appointment::where('group_id', $leader->group_id ?? $leader->id)->update(['status' => 'paid']);
                event(new AppointmentPaid($leader->group_id ?? $leader->id));
            });
        } elseif (in_array($transactionStatus, ['cancel', 'expire', 'deny'])) {
            DB::transaction(function () use ($leader) {
                Appointment::where('group_id', $leader->group_id ?? $leader->id)->update([
                    'status' => 'cancelled',
                    'cancelled_at' => now(),
                ]);
                event(new AppointmentCancelled($leader->group_id ?? $leader->id));
            });
        }
    }
}
