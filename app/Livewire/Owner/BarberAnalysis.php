<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use App\Models\User;
use App\Models\Appointment;
use Illuminate\Support\Facades\Response;

class BarberAnalysis extends Component
{
    public User $barber;
    public $filterMonth = '';
    public $filterYear = '';

    protected $queryString = ['filterMonth', 'filterYear'];

    public function mount(User $barber)
    {
        $this->barber = $barber;
        if (!$this->filterMonth) $this->filterMonth = now()->format('m');
        if (!$this->filterYear) $this->filterYear = now()->format('Y');
    }

    public function exportCsv()
    {
        $query = Appointment::with(['service'])
            ->where('barber_id', $this->barber->id)
            ->where('status', 'paid');

        if ($this->filterYear) {
            $query->whereYear('start_time', $this->filterYear);
        }
        if ($this->filterMonth) {
            $query->whereMonth('start_time', $this->filterMonth);
        }

        $appointments = $query->get();

        $filename = "barber_analysis_" . $this->barber->name . "_" . now()->format('Y-m-d') . ".csv";
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use ($appointments) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Date', 'Customer Name', 'Service', 'Price', 'Status', 'Group ID']);

            foreach ($appointments as $app) {
                fputcsv($file, [
                    $app->id,
                    $app->start_time->format('Y-m-d H:i'),
                    $app->customer_name,
                    $app->service->name,
                    $app->total_price,
                    $app->status,
                    $app->group_id
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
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
        $query = Appointment::with(['service'])
            ->where('barber_id', $this->barber->id)
            ->where('status', 'paid');

        if ($this->filterYear) {
            $query->whereYear('start_time', $this->filterYear);
        }
        if ($this->filterMonth) {
            $query->whereMonth('start_time', $this->filterMonth);
        }

        $appointments = $query->orderBy('start_time', 'desc')->get();

        $stats = [
            'total_customers' => $appointments->count(),
            'total_revenue' => $appointments->sum('total_price'),
            'average_ticket' => $appointments->count() > 0 ? $appointments->sum('total_price') / $appointments->count() : 0,
        ];

        return view('livewire.owner.barber-analysis', [
            'stats' => $stats,
            'appointments' => $appointments,
            'years' => range(now()->year, 2026),
            'months' => [
                '01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April',
                '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August',
                '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December'
            ]
        ]);
    }
}
