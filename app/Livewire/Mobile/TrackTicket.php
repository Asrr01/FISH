<?php

namespace App\Livewire\Mobile;

use App\Models\Ticket;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.mobile')]
class TrackTicket extends Component
{
    public Ticket $ticket;

    public function mount(string $tracking_code): void
    {
        $this->ticket = Ticket::with(['device', 'technician'])
            ->where('tracking_code', strtoupper($tracking_code))
            ->firstOrFail();
    }

    public function render()
    {
        $this->ticket->refresh();

        $steps = ['open' => 'Reported', 'claimed' => 'Technician Assigned', 'under_repair' => 'Under Repair', 'resolved' => 'Resolved'];
        $currentIndex = array_search($this->ticket->status, array_keys($steps), true);

        return view('livewire.mobile.track-ticket', [
            'steps'        => $steps,
            'currentIndex' => $currentIndex === false ? -1 : $currentIndex,
        ])->title("F.I.S.H. - Track {$this->ticket->tracking_code}");
    }
}