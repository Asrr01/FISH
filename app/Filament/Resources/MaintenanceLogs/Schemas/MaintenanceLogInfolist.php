<?php

namespace App\Filament\Resources\MaintenanceLogs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MaintenanceLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')
                    ->label('ID'),
                TextEntry::make('device.id')
                    ->label('Device'),
                TextEntry::make('technician.id')
                    ->label('Technician'),
                TextEntry::make('ticket.id')
                    ->label('Ticket')
                    ->placeholder('-'),
                TextEntry::make('action_taken')
                    ->columnSpanFull(),
                TextEntry::make('parts_replaced')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime(),
            ]);
    }
}
