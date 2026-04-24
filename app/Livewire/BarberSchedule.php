<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appointment;
use App\Services\PaymentService;
use Livewire\Attributes\On;

class BarberSchedule extends Component
{
    public int $barberId;
    public string $searchTerm = '';
    public array $appointments = [];
    public ?string $activeGroupId = null;
    public ?array $qrData = null;

    public string $selectedDate;

    public function mount(int $barberId)
    {
        $this->barberId = $barberId;
        $this->selectedDate = now()->format('Y-m-d');
        $this->loadAppointments();
    }

    public function updatedSelectedDate()
    {
        $this->loadAppointments();
    }

    public function updatedSearchTerm()
    {
        $this->loadAppointments();
    }

    public function loadAppointments()
    {
        $query = Appointment::with('service')
            ->where('barber_id', $this->barberId)
            ->whereDate('start_time', $this->selectedDate)
            ->visible();

        if (!empty($this->searchTerm)) {
            $query->searchCustomer($this->searchTerm);
        }

        $appointments = $query->get()->groupBy('group_id');

        $this->appointments = $appointments->map(function ($group, $groupId) {
            $first = $group->sortBy('start_time')->first();
            $last = $group->sortBy('start_time')->last();
            
            $services = $group->pluck('service.name')->unique()->join(' + ');
            $totalPrice = $group->sum('total_price');

            return [
                'id' => $groupId,
                'title' => $first->customer_name . ' - ' . $services,
                'start' => $first->start_time->format('Y-m-d H:i:s'),
                'end' => $last->end_time->format('Y-m-d H:i:s'),
                'backgroundColor' => match($first->status) {
                    'booked' => '#18181b',
                    'processing' => '#f59e0b',
                    'paid' => '#16a34a',
                    'cancelled' => '#dc2626',
                    default => '#71717a',
                },
                'borderColor' => 'transparent',
                'textColor' => '#ffffff',
                'extendedProps' => [
                    'groupId' => $groupId,
                    'status' => $first->status,
                    'service' => $services,
                    'customer' => $first->customer_name,
                    'phone' => $first->customer_phone,
                    'price' => 'Rp' . number_format($totalPrice, 0, ',', '.'),
                ]
            ];
        })->values()->toArray();
    }

    public function triggerPayment(string $groupId, PaymentService $paymentService)
    {
        try {
            $this->qrData = $paymentService->generateQris($groupId);
            $this->activeGroupId = $groupId;
            $this->dispatch('qrReady');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function regenerateQr(string $groupId, PaymentService $paymentService)
    {
        $this->triggerPayment($groupId, $paymentService);
    }

    public function dismissQr()
    {
        $this->qrData = null;
        $this->activeGroupId = null;
    }

    public function simulatePaymentSuccess(string $groupId, PaymentService $paymentService)
    {
        if (!config('midtrans.dummy_mode')) return;

        $leader = Appointment::where('group_id', $groupId)
            ->where('service_order', 1)
            ->first();

        if ($leader) {
            $paymentService->handleWebhook([
                'order_id' => $leader->order_id,
                'status_code' => '200',
                'gross_amount' => $leader->total_price,
                'transaction_status' => 'settlement',
                'signature_key' => hash('sha512', $leader->order_id . '200' . $leader->total_price . config('midtrans.server_key'))
            ]);
            
            $this->dismissQr();
            $this->loadAppointments();
            session()->flash('message', 'Simulated Payment Successful!');
        }
    }

    public function render()
    {
        return view('livewire.barber-schedule');
    }
}
