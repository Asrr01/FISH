<?php

namespace App\Filament\Resources\Devices\Schemas;

use App\Models\Device;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class DeviceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
                        ->components([
                TextEntry::make('asset_tag')
                    ->label('Asset Tag')
                    ->weight('bold'),
                TextEntry::make('device_type')
                    ->label('Device Type'),
                TextEntry::make('location'),
                TextEntry::make('nfc_tag_uid')
                    ->label('NFC Tag UID')
                    ->fontFamily('mono')
                    ->copyable(),
                TextEntry::make('nfc_status')
                    ->label('NFC Tag State')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => ucfirst($state)),
                TextEntry::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => str($state)->replace('_', ' ')->title()),
                TextEntry::make('specifications.cpu')
                    ->label('CPU')
                    ->placeholder('-'),
                TextEntry::make('specifications.ram')
                    ->label('RAM')
                    ->placeholder('-'),
                TextEntry::make('specifications.gpu')
                    ->label('GPU')
                    ->placeholder('-'),
                TextEntry::make('specifications.os')
                    ->label('OS')
                    ->placeholder('-'),
                TextEntry::make('specifications.ports')
                    ->label('Ports')
                    ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : $state)
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Device $record): bool => $record->trashed()),
            ]);
    }
}
