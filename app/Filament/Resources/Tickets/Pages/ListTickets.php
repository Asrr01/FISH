<?php

namespace App\Filament\Resources\Tickets\Pages;

use App\Filament\Resources\Tickets\TicketResource;
use App\Models\Ticket;
use Filament\Actions\Action;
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
            Action::make('exportCsv')
                ->label('Export CSV')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->action(function () {
                    $tickets = Ticket::with(['device', 'technician'])
                        ->latest('created_at')
                        ->get();

                    return response()->streamDownload(function () use ($tickets): void {
                        $out = fopen('php://output', 'w');
                        if ($out === false) {
                            return;
                        }
                        fwrite($out, "\xEF\xBB\xBF");
                        fputcsv($out, [
                            'Tracking Code', 'Workstation', 'Location', 'Category',
                            'Priority', 'Status', 'Reported By', 'Technician',
                            'Created At', 'Resolved At',
                        ]);

                        foreach ($tickets as $ticket) {
                            fputcsv($out, [
                                $ticket->tracking_code,
                                $ticket->device?->asset_tag ?? '',
                                $ticket->device?->location ?? '',
                                $ticket->category ?? '',
                                $ticket->priority,
                                $ticket->status,
                                $ticket->reported_by_name ?? '',
                                $ticket->technician?->full_name ?? 'Unassigned',
                                $ticket->created_at?->toDateTimeString() ?? '',
                                $ticket->resolved_at?->toDateTimeString() ?? '',
                            ]);
                        }

                        fclose($out);
                    }, 'fish-tickets-'.now()->format('Y-m-d').'.csv', [
                        'Content-Type' => 'text/csv',
                    ]);
                }),
            CreateAction::make(),
        ];
    }
}
