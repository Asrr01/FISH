<?php

namespace App\Events;

use App\Models\Ticket;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TicketEscalated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Ticket $ticket)
    {
        //
    }

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('tickets'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        $this->ticket->loadMissing('device');

        return [
            'id'             => $this->ticket->id,
            'tracking_code'  => $this->ticket->tracking_code,
            'asset_tag'      => $this->ticket->device?->asset_tag ?? 'Unknown PC',
            'location'       => $this->ticket->device?->location ?? '',
            'priority'       => $this->ticket->priority,
            'reported_issue' => $this->ticket->reported_issue ?? 'New support request escalated.',
        ];
    }
}