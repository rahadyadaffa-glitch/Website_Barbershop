<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Appointment;

class AppointmentPaid implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $groupId;
    public string $status = 'paid';
    public string $color = '#22C55E';

    public function __construct(string $groupId)
    {
        $this->groupId = $groupId;
    }

    public function broadcastOn(): array
    {
        $appointment = Appointment::where('group_id', $this->groupId)->first();
        if ($appointment) {
            return [
                new PrivateChannel('appointments.' . $appointment->barber_id),
            ];
        }
        return [];
    }
    
    public function broadcastWith(): array
    {
        return [
            'groupId' => $this->groupId,
            'status' => $this->status,
            'color' => $this->color,
        ];
    }
}
