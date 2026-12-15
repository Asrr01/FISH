<?php

namespace App\Filament\Resources\Devices\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class DevicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('asset_tag')
                    ->label('Asset tag')
                    ->weight('semibold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('device_type')
                    ->label('Type')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('location')
                    ->label('Location')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nfc_tag_uid')
                    ->label('NFC tag')
                    ->fontFamily('mono')
                    ->copyable()
                    ->searchable(),
                TextColumn::make('nfc_status')
                    ->label('NFC State')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'locked'  => 'Locked',
                        'written' => 'Written',
                        default   => 'Unwritten',
                    })
                    ->color(fn (string $state) => match ($state) {
                        'locked'  => 'success',
                        'written' => 'info',
                        default   => 'gray',
                    }),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'operational'       => 'Operational',
                        'under_maintenance' => 'Under Repair',
                        'decommissioned'    => 'Decommissioned',
                        default             => ucfirst($state),
                    })
                    ->icon(fn (string $state) => match ($state) {
                        'operational'       => 'heroicon-m-check-circle',
                        'under_maintenance' => 'heroicon-m-wrench',
                        'decommissioned'    => 'heroicon-m-exclamation-circle',
                        default             => null,
                    })
                    ->color(fn (string $state) => match ($state) {
                        'operational'       => 'success',
                        'under_maintenance' => 'warning',
                        'decommissioned'    => 'danger',
                        default             => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Last updated')
                    ->since()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}