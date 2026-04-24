<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookHistory extends Component
{
    public $selectedDate = null;
    public $filterMonth;
    public $filterYear;

    public function mount()
    {
        $this->filterMonth = now()->format('m');
        $this->filterYear = now()->format('Y');
    }

    public function subMonth()
    {
        $current = Carbon::createFromDate($this->filterYear, $this->filterMonth, 1)->subMonth();
        $this->filterMonth = $current->format('m');
        $this->filterYear = $current->format('Y');
    }

    public function addMonth()
    {
        $current = Carbon::createFromDate($this->filterYear, $this->filterMonth, 1)->addMonth();
        $this->filterMonth = $current->format('m');
        $this->filterYear = $current->format('Y');
    }

    public function subDay()
    {
        $current = $this->selectedDate ? \Carbon\Carbon::parse($this->selectedDate) : now();
        $this->selectedDate = $current->subDay()->format('Y-m-d');
    }

    public function addDay()
    {
        $current = $this->selectedDate ? \Carbon\Carbon::parse($this->selectedDate) : now();
        $this->selectedDate = $current->addDay()->format('Y-m-d');
    }

    public function cancelBooking($groupId)
    {
        try {
            $service = app(\App\Services\AppointmentService::class);
            $service->cancelGroup($groupId);
            session()->flash('message', 'Booking successfully cancelled.');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function simulatePaymentSuccess(string $groupId, \App\Services\PaymentService $paymentService)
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
            
            session()->flash('message', 'Simulated Payment Successful!');
        }
    }

    public function render()
    {
        $query = Appointment::with(['barber', 'service'])
            ->where('customer_email', Auth::user()->email)
            ->where('status', '!=', 'cancelled');

        if ($this->selectedDate) {
            $query->whereDate('start_time', $this->selectedDate);
        } else {
            $query->whereMonth('start_time', $this->filterMonth)
                  ->whereYear('start_time', $this->filterYear);
        }

        $appointments = $query->orderBy('start_time', 'desc')
            ->get()
            ->groupBy('group_id');

        return view('livewire.book-history', [
            'appointmentGroups' => $appointments
        ]);
    }
}
