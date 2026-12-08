<?php

namespace App\Filament\Resources\MaintenanceLogs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MaintenanceLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('device_id')
                    ->relationship('device', 'id')
                    ->required(),
                Select::make('technician_id')
                    ->relationship('technician', 'id')
                    ->required(),
                Select::make('ticket_id')
                    ->relationship('ticket', 'id'),
                Textarea::make('action_taken')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('parts_replaced')
                    ->columnSpanFull(),
            ]);
    }
}
