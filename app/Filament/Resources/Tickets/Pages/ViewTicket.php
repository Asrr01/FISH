<?php

namespace App\Filament\Resources\Tickets\Pages;

use App\Filament\Resources\MaintenanceLogs\MaintenanceLogResource;
use App\Filament\Resources\Tickets\TicketResource;
use App\Models\Ticket;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewTicket extends ViewRecord
{
    protected static string $resource = TicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('claim')
                ->label('Claim Ticket')
                ->icon('heroicon-o-hand-raised')
                ->color('info')
                ->requiresConfirmation()
                ->visible(fn () => $this->getRecord() instanceof Ticket && $this->getRecord()->isOpen())
                ->action(function (): void {
                    /** @var Ticket $ticket */
                    $ticket = $this->getRecord();

                    if ($ticket->claimFor(auth()->user())) {
                        Notification::make()->title('Ticket claimed')->success()->send();
                        $this->refreshFormData(['status', 'assigned_technician_id', 'claimed_at']);
                    } else {
                        Notification::make()->title('Already claimed by another technician')->warning()->send();
                    }
                }),

            Action::make('openRepairLog')
                ->label('Repair & Resolve')
                ->icon('heroicon-o-wrench-screwdriver')
                ->color('success')
                ->visible(fn () => $this->getRecord() instanceof Ticket
                    && $this->getRecord()->isActive()
                    && ($this->getRecord()->assigned_technician_id === auth()->id() || auth()->user()?->isAdmin()))
                ->action(function () {
                    /** @var Ticket $ticket */
                    $ticket = $this->getRecord();
                    $log = $ticket->openDraftLog(auth()->user());

                    return redirect(MaintenanceLogResource::getUrl('edit', ['record' => $log]));
                }),

            Action::make('release')
                ->label('Release')
                ->icon('heroicon-o-arrow-uturn-left')
                ->color('warning')
                ->requiresConfirmation()
                ->visible(fn () => $this->getRecord() instanceof Ticket
                    && $this->getRecord()->isActive()
                    && ($this->getRecord()->assigned_technician_id === auth()->id() || auth()->user()?->isAdmin()))
                ->action(function (): void {
                    /** @var Ticket $ticket */
                    $ticket = $this->getRecord();

                    if ($ticket->release(auth()->user())) {
                        Notification::make()->title('Ticket released back to queue')->info()->send();
                        $this->refreshFormData(['status', 'assigned_technician_id', 'claimed_at']);
                    }
                }),

            EditAction::make(),
        ];
    }
}
