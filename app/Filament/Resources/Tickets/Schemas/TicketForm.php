<?php

namespace App\Filament\Resources\Tickets\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('tracking_code')
                    ->required(),
                Select::make('device_id')
                    ->relationship('device', 'id')
                    ->required(),
                TextInput::make('assigned_technician_id'),
                TextInput::make('reported_by_name'),
                TextInput::make('reported_by_contact'),
                TextInput::make('status')
                    ->required()
                    ->default('open'),
                TextInput::make('priority')
                    ->required()
                    ->default('medium'),
                Textarea::make('ai_summary')
                    ->columnSpanFull(),
                Textarea::make('resolution_notes')
                    ->columnSpanFull(),
                DateTimePicker::make('resolved_at'),
            ]);
    }
}
