<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Service;
use App\Models\User;
use App\Services\AppointmentService;
use Illuminate\Support\Carbon;

class BookingForm extends Component
{
    public $services = [];
    public $barbers = [];
    public $availableDates = [];
    
    public $selectedBarberId = null;
    public $selectedServices = [];
    public $selectedDate = null;
    public $selectedTime = null;
    
    public $availableSlots = [];
    
    public $customerName = '';
    public $customerEmail = '';
    public $customerPhone = '';
    
    public $step = 1;
    public $successGroupId = null;

    public function mount()
    {
        $this->services = Service::all();
        $this->barbers = User::bookableBarbers()->get();
        
        for ($i = 0; $i <= 6; $i++) {
            $this->availableDates[] = now()->addDays($i)->format('Y-m-d');
        }

        if (auth()->check()) {
            $this->customerName = auth()->user()->name;
            $this->customerEmail = auth()->user()->email;
        }

        $this->step = 1; // Back to Artisan Selection
    }

    public function selectBarber($id)
    {
        $this->selectedBarberId = $id;
        $this->step = 2; // Service Selection
    }

    public function selectDate($date)
    {
        $this->selectedDate = $date;
        $this->selectedTime = null;
        $this->calculateSlots();
    }

    public function toggleService($id)
    {
        if (in_array($id, $this->selectedServices)) {
            $this->selectedServices = array_diff($this->selectedServices, [$id]);
        } else {
            if (count($this->selectedServices) < 3) {
                $this->selectedServices[] = $id;
            }
        }
        $this->selectedTime = null;
    }

    public function goToStep3()
    {
        $this->validate(['selectedServices' => 'required|array|min:1|max:3']);
        if ($this->selectedDate) {
            $this->calculateSlots();
        }
        $this->step = 3;
    }

    public function goToStep4()
    {
        $this->validate([
            'selectedDate' => 'required|date',
            'selectedTime' => 'required|string',
        ]);
        $this->step = 4;
    }

    public function previousStep()
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public function calculateSlots()
    {
        if (empty($this->selectedServices) || !$this->selectedBarberId || !$this->selectedDate) {
            $this->availableSlots = [];
            return;
        }

        $service = app(AppointmentService::class);
        try {
            $slots = $service->getAvailableSlots(
                (int) $this->selectedBarberId, 
                $this->selectedServices, 
                Carbon::parse($this->selectedDate)
            );
            $this->availableSlots = array_map(fn($carbon) => $carbon->format('H:00'), $slots);
        } catch (\Exception $e) {
            $this->availableSlots = [];
        }
    }

    public $qrString = null;
    public $qrExpireTime = null;
    public $isDummyPayment = false;

    public function submitBooking(AppointmentService $service, \App\Services\PaymentService $paymentService)
    {
        $this->validate([
            'customerName' => 'required|string|max:100',
            'customerEmail' => 'required|email|max:255',
            'customerPhone' => ['required', 'regex:/^08[0-9]{8,13}$/'],
        ]);

        try {
            $groupId = $service->createAppointment([
                'barber_id' => $this->selectedBarberId,
                'service_ids' => $this->selectedServices,
                'booking_date' => $this->selectedDate,
                'start_time' => $this->selectedTime,
                'customer_name' => $this->customerName,
                'customer_email' => $this->customerEmail,
                'customer_phone' => $this->customerPhone,
            ]);

            $this->successGroupId = $groupId;
            
            // Generate Payment
            $payment = $paymentService->generateQris($groupId);
            $this->qrString = $payment['qr_string'];
            $this->qrExpireTime = $payment['expire_time'];
            $this->isDummyPayment = $payment['is_dummy'] ?? false;

            $this->step = 5; // Success / Payment step
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function simulatePaymentSuccess(\App\Services\PaymentService $paymentService)
    {
        if (!$this->isDummyPayment) return;

        $leader = \App\Models\Appointment::where('group_id', $this->successGroupId)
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
            
            session()->flash('payment_success', 'Simulated Payment Successful!');
        }
    }

    public function getBarberMeta($id)
    {
        $barber = User::withTrashed()->find($id);
        
        if (!$barber) {
            return [
                'title' => 'Standard',
                'specialization' => 'Classic Silhouettes & Grooming'
            ];
        }
        
        $metas = [
            'specializations' => [
                'Specialist in Scissor Fades & Textures',
                'Precision Shaves & Beard Sculpting',
                'Classic Silhouettes & Grooming'
            ]
        ];
        
        $index = $id % 3;
        return [
            'title' => $barber->barber_title ?: 'Standard',
            'specialization' => $metas['specializations'][$index]
        ];
    }

    public function render()
    {
        return view('livewire.booking-form');
    }
}
