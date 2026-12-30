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
                TextEntry::make('log_number')
                    ->label('Log Number')
                    ->weight('bold'),
                TextEntry::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => ucfirst($state))
                    ->color(fn (string $state) => $state === 'closed' ? 'success' : 'warning'),
                TextEntry::make('device.asset_tag')
                    ->label('Workstation'),
                TextEntry::make('technician.full_name')
                    ->label('Technician'),
                TextEntry::make('ticket.tracking_code')
                    ->label('Ticket')
                    ->placeholder('Proactive Maintenance'),
                TextEntry::make('closed_at')
                    ->label('Closed At')
                    ->dateTime()
                    ->placeholder('Still in Draft'),
                TextEntry::make('action_taken')
                    ->placeholder('Not recorded yet')
                    ->columnSpanFull(),
                TextEntry::make('resolution_notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('parts_replaced')
                    ->label('Parts Replaced Snapshot')
                    ->placeholder('None')
                    ->columnSpanFull(),
            ]);
    }
}
