<?php

namespace App\Filament\Resources\Tickets\Tables;

use App\Models\Ticket;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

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
                        'high'     => 'High',
                        default    => 'Normal',
                    })
                    ->icon(fn (string $state) => match ($state) {
                        'critical' => 'heroicon-m-exclamation-circle',
                        'high'     => 'heroicon-m-exclamation-triangle',
                        default    => 'heroicon-m-information-circle',
                    })
                    ->color(fn (string $state) => match ($state) {
                        'critical' => 'danger',
                        'high'     => 'warning',
                        default    => 'info',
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
                        'claimed'      => 'heroicon-m-identification',
                        'under_repair' => 'heroicon-m-wrench',
                        'resolved'     => 'heroicon-m-check-circle',
                        default        => null,
                    })
                    ->color(fn (string $state) => match ($state) {
                        'open'         => 'gray',
                        'claimed'      => 'info',
                        'under_repair' => 'info',
                        'resolved'     => 'success',
                        'cancelled'    => 'gray',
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
                        'open'         => 'Open',
                        'claimed'      => 'Claimed',
                        'under_repair' => 'Under repair',
                        'resolved'     => 'Resolved',
                        'cancelled'    => 'Cancelled',
                    ]),
                SelectFilter::make('priority')->options([
                    'low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'critical' => 'Critical',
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

                // open -> claimed
                Action::make('claim')
                    ->icon('heroicon-o-hand-raised')
                    ->visible(fn (Ticket $record) => $record->status === 'open')
                    ->requiresConfirmation()
                    ->action(function (Ticket $record) {
                        // Atomic: if two technicians click at the same moment, only one wins
                        $claimed = Ticket::whereKey($record->getKey())
                            ->where('status', 'open')
                            ->update([
                                'status' => 'claimed',
                                'assigned_technician_id' => auth()->id(),
                            ]);

                        $claimed
                            ? Notification::make()->title('Ticket claimed')->success()->send()
                            : Notification::make()->title('Already claimed by another technician')->warning()->send();
                    }),

                // claimed -> under_repair
                Action::make('startRepair')
                    ->label('Start repair')
                    ->icon('heroicon-o-wrench-screwdriver')
                    ->visible(fn (Ticket $record) => $record->status === 'claimed'
                        && $record->assigned_technician_id === auth()->id())
                    ->action(fn (Ticket $record) => $record->update(['status' => 'under_repair'])),

                // claimed / under_repair -> resolved (+ ledger entry + device back to operational)
                Action::make('resolve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Ticket $record) => in_array($record->status, ['claimed', 'under_repair'])
                        && $record->assigned_technician_id === auth()->id())
                    ->schema([
                        Textarea::make('action_taken')->required()->rows(4),
                        TagsInput::make('parts_replaced')->placeholder('e.g. HDMI cable, 8GB RAM'),
                    ])
                    ->action(function (Ticket $record, array $data) {
                        DB::transaction(function () use ($record, $data) {
                            $record->update([
                                'status'           => 'resolved',
                                'resolution_notes' => $data['action_taken'],
                                'resolved_at'      => now(),
                            ]);

                            $record->device->maintenanceLogs()->create([
                                'ticket_id'      => $record->id,
                                'technician_id'  => auth()->id(),
                                'action_taken'   => $data['action_taken'],
                                'parts_replaced' => $data['parts_replaced']
                                    ? implode(', ', $data['parts_replaced'])
                                    : null,
                            ]);

                            $record->device->update(['status' => 'operational']);
                        });

                        Notification::make()->title('Ticket resolved')->success()->send();
                    }),

                EditAction::make(), // admins only, enforced by TicketPolicy
            ]);
    }
}