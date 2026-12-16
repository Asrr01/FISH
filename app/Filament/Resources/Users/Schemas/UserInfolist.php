<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
                        ->components([
                TextEntry::make('full_name')
                    ->label('Full Name')
                    ->weight('bold'),
                TextEntry::make('username'),
                TextEntry::make('role')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => ucfirst($state)),
                TextEntry::make('email')
                    ->label('Email Address'),
                TextEntry::make('contact_number')
                    ->placeholder('-'),
                TextEntry::make('last_seen_at')
                    ->label('Last Seen')
                    ->since()
                    ->placeholder('Never'),
            ]);
    }
}
