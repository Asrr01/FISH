<?php

namespace App\Filament\Resources\MaintenanceLogs\Pages;

use App\Filament\Resources\MaintenanceLogs\MaintenanceLogResource;
use App\Models\MaintenanceLog;
use App\Models\User;
use DomainException;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditMaintenanceLog extends EditRecord
{
    protected static string $resource = MaintenanceLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('saveAndResolve')
                ->label('Save & Resolve')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Close Maintenance Log & Resolve Ticket?')
                ->modalDescription('This will deduct any selected spare parts from inventory, resolve the linked ticket, and permanently freeze this maintenance log.')
                ->visible(fn () => $this->getRecord() instanceof MaintenanceLog && $this->getRecord()->isDraft())
                ->action(function (): void {
                    // 1. Persist current form edits & spare part repeater rows
                    $this->save(shouldRedirect: false, shouldSendSavedNotification: false);

                    /** @var MaintenanceLog $log */
                    $log = $this->getRecord();

                    // 2. Run atomic stock deduction + log freeze + ticket resolution
                    try {
                        $log->closeAndResolve(auth()->user());

                        Notification::make()
                            ->title('Maintenance log closed & ticket resolved')
                            ->success()
                            ->send();

                        $lowParts = $log->partUsages()
                            ->with('sparePart')
                            ->get()
                            ->pluck('sparePart')
                            ->filter()
                            ->filter(fn ($part) => $part->quantity <= $part->low_stock_threshold);

                        if ($lowParts->isNotEmpty()) {
                            $summary = $lowParts
                                ->map(fn ($part) => "{$part->name} ({$part->quantity} left)")
                                ->implode(', ');

                            Notification::make()
                                ->title('Low Spare Part Stock Alert')
                                ->body("Restock needed: {$summary}")
                                ->warning()
                                ->persistent()
                                ->send()
                                ->sendToDatabase(User::where('role', 'admin')->get());
                        }

                        $this->redirect(MaintenanceLogResource::getUrl('view', ['record' => $log]));
                    } catch (DomainException $e) {
                        Notification::make()
                            ->title('Cannot close log')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
