<?php

namespace App\Filament\Resources\Devices\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DeviceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nfc_tag_uid')
                    ->required(),
                TextInput::make('asset_tag')
                    ->required(),
                TextInput::make('device_type')
                    ->required()
                    ->default('Desktop'),
                TextInput::make('location')
                    ->required(),
                TextInput::make('specifications')
                    ->required(),
                TextInput::make('status')
                    ->required()
                    ->default('operational'),
            ]);
    }
}
