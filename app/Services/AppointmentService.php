<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use App\Exceptions\InvalidBookingWindowException;
use App\Exceptions\SlotUnavailableException;
use App\Exceptions\GroupNotFoundException;
use App\Exceptions\CannotCancelPaidAppointmentException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Events\AppointmentCancelled;

class AppointmentService
{
    /**
     * @param int $barberId
     * @param array $serviceIds
     * @param Carbon $date
     * @return array<Carbon>
     * @throws InvalidBookingWindowException
     */
    public function getAvailableSlots(int $barberId, array $serviceIds, Carbon $date): array
    {
        $today = now()->startOfDay();
        $maxDate = now()->addDays(6)->startOfDay();

        if ($date->copy()->startOfDay()->lt($today) || $date->copy()->startOfDay()->gt($maxDate)) {
            throw new InvalidBookingWindowException();
        }

        $totalSlots = count($serviceIds);
        $candidateTimes = [];

        $startHour = 8;
        $endHour = 20 - $totalSlots;

        for ($hour = $startHour; $hour <= $endHour; $hour++) {
            $candidateTimes[] = $date->copy()->setTime($hour, 0);
        }

        $takenSlotsQuery = Appointment::where('barber_id', $barberId)
            ->whereDate('start_time', $date)
            ->whereNotIn('status', ['cancelled'])
            ->pluck('start_time')
            ->map(fn($t) => $t->format('H:i'))
            ->toArray();

        $availableSlots = [];

        foreach ($candidateTimes as $candidate) {
            $isAvailable = true;

            for ($i = 0; $i < $totalSlots; $i++) {
                $checkTime = $candidate->copy()->addHours($i)->format('H:i');
                if (in_array($checkTime, $takenSlotsQuery)) {
                    $isAvailable = false;
                    break;
                }
            }

            if ($isAvailable) {
                if ($candidate->isFuture() || $candidate->isToday() === false) {
                    $availableSlots[] = $candidate;
                }
            }
        }

        return $availableSlots;
    }

    /**
     * @param array $validated
     * @return string
     * @throws SlotUnavailableException
     */
    public function createAppointment(array $validated): string
    {
        $groupId = Str::uuid()->toString();
        $orderId = 'CLIP-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(6));

        $barberId = $validated['barber_id'];
        $serviceIds = $validated['service_ids'];
        $startTime = Carbon::parse($validated['booking_date'] . ' ' . $validated['start_time']);

        $totalSlots = count($serviceIds);
        $requiredSlotTimes = [];

        for ($i = 0; $i < $totalSlots; $i++) {
            $requiredSlotTimes[] = $startTime->copy()->addHours($i);
        }

        return DB::transaction(function () use ($barberId, $serviceIds, $requiredSlotTimes, $validated, $groupId, $orderId) {
            $conflicts = Appointment::where('barber_id', $barberId)
                ->whereIn('start_time', $requiredSlotTimes)
                ->whereNotIn('status', ['cancelled'])
                ->lockForUpdate()
                ->count();

            if ($conflicts > 0) {
                throw new SlotUnavailableException();
            }

            $services = Service::whereIn('id', $serviceIds)->get()->keyBy('id');
            $barber = User::find($barberId);
            $totalPrice = 0;
            foreach ($serviceIds as $id) {
                $price = $services[$id]->price;
                
                // Override price if it's a Haircut (ID 1) and barber has a base_price
                if ($id == 1 && $barber && $barber->base_price > 0) {
                    $price = $barber->base_price;
                }
                
                $totalPrice += $price;
            }

            $order = 1;
            foreach ($serviceIds as $index => $serviceId) {
                $slotStartTime = $requiredSlotTimes[$index];
                
                Appointment::create([
                    'id' => Str::uuid()->toString(),
                    'group_id' => $groupId,
                    'service_order' => $order,
                    'customer_name' => $validated['customer_name'],
                    'customer_email' => $validated['customer_email'],
                    'customer_phone' => $validated['customer_phone'],
                    'barber_id' => $barberId,
                    'service_id' => $serviceId,
                    'start_time' => $slotStartTime,
                    'end_time' => $slotStartTime->copy()->addHour(),
                    'total_price' => $order === 1 ? $totalPrice : 0,
                    'status' => 'booked',
                    'order_id' => $order === 1 ? $orderId : null,
                ]);

                $order++;
            }

            return $groupId;
        });
    }

    /**
     * @param string $groupId
     * @return void
     * @throws GroupNotFoundException
     * @throws CannotCancelPaidAppointmentException
     */
    public function cancelGroup(string $groupId): void
    {
        $appointments = Appointment::where('group_id', $groupId)->get();

        if ($appointments->isEmpty()) {
            throw new GroupNotFoundException();
        }

        if ($appointments->contains('status', 'paid')) {
            throw new CannotCancelPaidAppointmentException();
        }

        DB::transaction(function () use ($groupId) {
            Appointment::where('group_id', $groupId)->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
            ]);

            event(new AppointmentCancelled($groupId));
        });
    }
}
