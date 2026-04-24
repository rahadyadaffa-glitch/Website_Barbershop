<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appointment;
use Illuminate\Support\Carbon;

class BarberDashboard extends Component
{
    public $selectedDate;
    
    public function mount()
    {
        $this->selectedDate = now()->format('Y-m-d');
    }

    public function render()
    {
        $date = Carbon::parse($this->selectedDate);
        
        $appointments = Appointment::where('barber_id', auth()->id())
            ->whereDate('start_time', $date)
            ->get();

        $stats = [
            'total' => $appointments->count(),
            'done' => $appointments->where('status', 'paid')->count(),
            'pending' => $appointments->whereIn('status', ['booked', 'processing'])->count(),
        ];

        return view('livewire.barber-dashboard', [
            'stats' => $stats
        ]);
    }
}
