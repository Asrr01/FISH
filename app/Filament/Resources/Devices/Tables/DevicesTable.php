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
use App\Models\Device;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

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
                TextColumn::make('nfc_url')
                    ->label('NFC Payload URL')
                    ->state(fn (Device $record) => route('mobile.scan', $record->nfc_tag_uid))
                    ->copyable()
                    ->copyMessage('NFC URL copied - paste it into NFC Tools')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),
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
                Action::make('markWritten')
                    ->label('Mark Tag Written')
                    ->icon('heroicon-o-signal')
                    ->color('info')
                    ->visible(fn (Device $record) => $record->nfc_status === 'unwritten')
                    ->requiresConfirmation()
                    ->modalDescription(fn (Device $record) => 'Confirm the sticker now contains: ' . route('mobile.scan', $record->nfc_tag_uid))
                    ->action(function (Device $record) {
                        $record->update(['nfc_status' => 'written']);
                        Notification::make()->title("{$record->asset_tag} NFC tag marked as written")->success()->send();
             }),
             Action::make('qrCode')
                 ->label('QR Label')
                 ->icon('heroicon-o-qr-code')
                 ->color('gray')
                 ->modalHeading(fn (Device $record) => "QR Fallback — {$record->asset_tag}")
                 ->modalSubmitAction(false)
                 ->modalCancelActionLabel('Close')
                 ->modalContent(fn (Device $record) => view('filament.device-qr', ['record' => $record])),
         ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}