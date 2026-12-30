<?php

namespace App\Filament\Resources\Tickets\Tables;

use App\Filament\Resources\MaintenanceLogs\MaintenanceLogResource;
use App\Models\Ticket;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('priority')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'critical' => 'Urgent',
                        'high' => 'High',
                        default => 'Normal',
                    })
                    ->icon(fn (string $state) => match ($state) {
                        'critical' => 'heroicon-m-exclamation-circle',
                        'high' => 'heroicon-m-exclamation-triangle',
                        default => 'heroicon-m-information-circle',
                    })
                    ->color(fn (string $state) => match ($state) {
                        'critical' => 'danger',
                        'high' => 'warning',
                        default => 'info',
                    })
                    ->sortable(),
                TextColumn::make('tracking_code')
                    ->label('Ticket')
                    ->weight('semibold')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                TextColumn::make('device.asset_tag')
                    ->label('PC & Location')
                    ->description(fn (Ticket $record) => $record->device?->location)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category')
                    ->label('Category')
                    ->placeholder('Hardware Fault')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => str($state)->replace('_', ' ')->title())
                    ->icon(fn (string $state) => match ($state) {
                        'claimed' => 'heroicon-m-identification',
                        'under_repair' => 'heroicon-m-wrench',
                        'resolved' => 'heroicon-m-check-circle',
                        default => null,
                    })
                    ->color(fn (string $state) => match ($state) {
                        'open' => 'gray',
                        'claimed' => 'info',
                        'under_repair' => 'info',
                        'resolved' => 'success',
                        'cancelled' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('technician.full_name')
                    ->label('Technician')
                    ->placeholder('Unclaimed')
                    ->toggleable(),
                TextColumn::make('ai_summary')
                    ->label('AI Summary')
                    ->limit(50)
                    ->tooltip(fn (Ticket $record) => $record->ai_summary)
                    ->toggleable(),
                TextColumn::make('reported_by_name')
                    ->label('Reported by')
                    ->searchable()
                    ->placeholder('Anonymous')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('reported_by_contact')
                    ->label('Contact')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Reported')
                    ->since()
                    ->sortable(),
                TextColumn::make('resolved_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordClasses(fn (Ticket $record) => in_array($record->priority, ['high', 'critical'])
                && ! in_array($record->status, ['resolved', 'cancelled'])
                    ? 'bg-red-50 dark:bg-red-500/10'
                    : null)
            ->filters([
                SelectFilter::make('status')
                    ->multiple()
                    ->options([
                        'open' => 'Open',
                        'claimed' => 'Claimed',
                        'under_repair' => 'Under repair',
                        'resolved' => 'Resolved',
                        'cancelled' => 'Cancelled',
                    ]),
                SelectFilter::make('priority')
                    ->multiple()
                    ->options([
                        'low' => 'Low',
                        'medium' => 'Medium',
                        'high' => 'High',
                        'critical' => 'Critical',
                    ]),
                TernaryFilter::make('unclaimed')
                    ->label('Unclaimed only')
                    ->queries(
                        true: fn (Builder $q) => $q->whereNull('assigned_technician_id'),
                        false: fn (Builder $q) => $q->whereNotNull('assigned_technician_id'),
                        blank: fn (Builder $q) => $q,
                    ),
                TernaryFilter::make('mine')
                    ->label('My tickets')
                    ->queries(
                        true: fn (Builder $q) => $q->where('assigned_technician_id', auth()->id()),
                        false: fn (Builder $q) => $q,
                        blank: fn (Builder $q) => $q,
                    ),
            ])
            ->recordActions([
                ViewAction::make(),

                // open -> claimed (atomic via Ticket::claimFor)
                Action::make('claim')
                    ->label('Claim')
                    ->icon('heroicon-o-hand-raised')
                    ->color('info')
                    ->visible(fn (Ticket $record) => $record->isOpen())
                    ->requiresConfirmation()
                    ->action(function (Ticket $record) {
                        $claimed = $record->claimFor(auth()->user());

                        $claimed
                            ? Notification::make()->title('Ticket claimed')->success()->send()
                            : Notification::make()->title('Already claimed by another technician')->warning()->send();
                    }),

                // claimed / under_repair -> open Draft Maintenance Log & redirect to it
                Action::make('openRepairLog')
                    ->label('Repair & Resolve')
                    ->icon('heroicon-o-wrench-screwdriver')
                    ->color('success')
                    ->visible(fn (Ticket $record) => $record->isActive()
                        && ($record->assigned_technician_id === auth()->id() || auth()->user()?->isAdmin()))
                    ->action(function (Ticket $record) {
                        $log = $record->openDraftLog(auth()->user());

                        return redirect(MaintenanceLogResource::getUrl('edit', ['record' => $log]));
                    }),

                // claimed / under_repair -> release back to open
                Action::make('release')
                    ->label('Release')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->visible(fn (Ticket $record) => $record->isActive()
                        && ($record->assigned_technician_id === auth()->id() || auth()->user()?->isAdmin()))
                    ->action(function (Ticket $record) {
                        $record->release(auth()->user())
                            ? Notification::make()->title('Ticket released back to queue')->info()->send()
                            : Notification::make()->title('Unable to release ticket')->warning()->send();
                    }),

                // Quick device status change without leaving /admin/tickets
                Action::make('changeDeviceStatus')
                    ->label('PC Status')
                    ->icon('heroicon-o-computer-desktop')
                    ->color('gray')
                    ->visible(fn (Ticket $record) => $record->device !== null)
                    ->fillForm(fn (Ticket $record): array => [
                        'status' => $record->device?->status ?? 'operational',
                    ])
                    ->form([
                        Select::make('status')
                            ->label('Workstation Status')
                            ->options([
                                'operational' => 'Operational',
                                'under_maintenance' => 'Under Maintenance',
                                'decommissioned' => 'Decommissioned',
                            ])
                            ->required(),
                    ])
                    ->action(function (Ticket $record, array $data): void {
                        $record->device?->update(['status' => $data['status']]);

                        Notification::make()
                            ->title("{$record->device?->asset_tag} marked as ".str_replace('_', ' ', $data['status']))
                            ->success()
                            ->send();
                    }),

                EditAction::make(),
            ]);
    }
}
