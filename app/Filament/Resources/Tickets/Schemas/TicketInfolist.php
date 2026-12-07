<?php

namespace App\Filament\Resources\Tickets\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TicketInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')
                    ->label('ID'),
                TextEntry::make('tracking_code'),
                TextEntry::make('device.id')
                    ->label('Device'),
                TextEntry::make('assigned_technician_id')
                    ->placeholder('-'),
                TextEntry::make('reported_by_name')
                    ->placeholder('-'),
                TextEntry::make('reported_by_contact')
                    ->placeholder('-'),
                TextEntry::make('status'),
                TextEntry::make('priority'),
                TextEntry::make('ai_summary')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('resolution_notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('resolved_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
