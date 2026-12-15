<?php

namespace App\Filament\Resources\Devices\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DeviceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Workstation & NFC Identity')
                    ->schema([
                        TextInput::make('asset_tag')
                            ->label('Asset Tag')
                            ->placeholder('e.g. PC-14')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true),

                        TextInput::make('nfc_tag_uid')
                            ->label('NFC Tag UID')
                            ->placeholder('e.g. 56C58E4F6A6A91')
                            ->required()
                            ->maxLength(100)
                            ->unique(ignoreRecord: true),

                        Select::make('device_type')
                            ->label('Device Type')
                            ->options([
                                'Desktop'         => 'Desktop PC',
                                'Network Printer' => 'Network Printer',
                                'Network Switch'  => 'Network Switch',
                                'Server'          => 'Server',
                            ])
                            ->default('Desktop')
                            ->required(),

                        TextInput::make('location')
                            ->placeholder('e.g. Row A · Station 1')
                            ->required()
                            ->maxLength(100),

                        Select::make('status')
                            ->options([
                                'operational'       => 'Operational',
                                'under_maintenance' => 'Under Maintenance',
                                'decommissioned'    => 'Decommissioned',
                            ])
                            ->default('operational')
                            ->required(),

                        Select::make('nfc_status')
                            ->label('NFC Sticker Status')
                            ->options([
                                'unwritten' => 'Not Written',
                                'written'   => 'Written',
                                'locked'    => 'Locked (Read-Only)',
                            ])
                            ->default('unwritten')
                            ->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Hardware Specifications (JSONB)')
                    ->schema([
                        TextInput::make('specifications.cpu')
                            ->label('CPU')
                            ->placeholder('e.g. Intel Core i5-12400F')
                            ->required(),

                        TextInput::make('specifications.ram')
                            ->label('RAM')
                            ->placeholder('e.g. 16GB DDR4 3200MHz')
                            ->required(),

                        TextInput::make('specifications.gpu')
                            ->label('GPU')
                            ->placeholder('e.g. NVIDIA RTX 3060 12GB'),

                        TextInput::make('specifications.os')
                            ->label('Operating System')
                            ->placeholder('e.g. Windows 11 Pro'),

                        TextInput::make('specifications.ports')
                            ->label('Ports / Connectivity')
                            ->placeholder('e.g. HDMI, DisplayPort, USB 3.0')
                            ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : $state)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}