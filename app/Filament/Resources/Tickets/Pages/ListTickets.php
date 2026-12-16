<?php

namespace App\Filament\Resources\Tickets\Pages;

use App\Filament\Resources\Tickets\TicketResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Livewire\Attributes\On;

class ListTickets extends ListRecords
{
    protected static string $resource = TicketResource::class;

    #[On('ticket-escalated')]
    public function refreshOnEscalation(): void
    {
        // Triggers Livewire table refresh when a new ticket arrives
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}