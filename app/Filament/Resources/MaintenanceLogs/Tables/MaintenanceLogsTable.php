<?php

namespace App\Filament\Resources\MaintenanceLogs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MaintenanceLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('log_number')
                    ->label('Log no.')
                    ->weight('semibold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('device.asset_tag')
                    ->label('PC')
                    ->description(fn ($record) => $record->device?->location)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('ticket.tracking_code')
                    ->label('Ticket')
                    ->placeholder('Proactive')
                    ->searchable(),
                TextColumn::make('technician.full_name')
                    ->label('Performed by')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('parts_replaced')
                    ->label('Parts replaced')
                    ->placeholder('None')
                    ->limit(35),
                TextColumn::make('created_at')
                    ->label('Date')
                    ->date('M d, Y')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => ucfirst($state))
                    ->icon(fn (string $state) => match ($state) {
                        'draft'  => 'heroicon-m-pencil-square',
                        'closed' => 'heroicon-m-lock-closed',
                        default  => null,
                    })
                    ->color(fn (string $state) => match ($state) {
                        'draft'  => 'warning',
                        'closed' => 'success',
                        default  => 'gray',
                    })
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
