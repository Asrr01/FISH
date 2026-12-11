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
                TextEntry::make('id')
                    ->label('ID'),
                TextEntry::make('nfc_tag_uid'),
                TextEntry::make('asset_tag'),
                TextEntry::make('device_type'),
                TextEntry::make('location'),
                TextEntry::make('status'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Device $record): bool => $record->trashed()),
            ]);
    }
}
