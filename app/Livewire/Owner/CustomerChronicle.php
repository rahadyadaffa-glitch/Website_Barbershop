<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use App\Models\User;
use App\Models\Appointment;

class CustomerChronicle extends Component
{
    public User $customer;
    public $filterMonth = '';
    public $filterYear = '';
    public $filterDate = '';

    protected $queryString = ['filterMonth', 'filterYear', 'filterDate'];

    public function mount(User $customer)
    {
        $this->customer = $customer;
        if (!$this->filterMonth) $this->filterMonth = now()->format('m');
        if (!$this->filterYear) $this->filterYear = now()->format('Y');
    }

    public function cancelAppointment($groupId)
    {
        try {
            $service = app(\App\Services\AppointmentService::class);
            $service->cancelGroup($groupId);
            session()->flash('message', 'Appointment sequence cancelled successfully.');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $query = Appointment::with(['barber', 'service'])
            ->where('customer_email', $this->customer->email)
            ->orderBy('start_time', 'desc');

        if ($this->filterDate) {
            $query->whereDate('start_time', $this->filterDate);
        } else {
            if ($this->filterYear) {
                $query->whereYear('start_time', $this->filterYear);
            }
            if ($this->filterMonth) {
                $query->whereMonth('start_time', $this->filterMonth);
            }
        }

        $history = $query->get()->groupBy('group_id');

        return view('livewire.owner.customer-chronicle', [
            'history' => $history,
            'years' => range(now()->year, 2026),
            'months' => [
                '01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April',
                '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August',
                '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December'
            ]
        ]);
    }
}
