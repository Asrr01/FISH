<?php

namespace App\Filament\Resources\MaintenanceLogs\Schemas;

use App\Models\SparePart;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MaintenanceLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('device_id')
                    ->label('Workstation')
                    ->relationship('device', 'asset_tag')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('technician_id')
                    ->label('Technician')
                    ->relationship('technician', 'full_name')
                    ->default(fn () => auth()->id())
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('ticket_id')
                    ->label('Linked Ticket (Optional)')
                    ->relationship('ticket', 'tracking_code')
                    ->searchable()
                    ->preload(),

                Textarea::make('action_taken')
                    ->label('Action Taken')
                    ->placeholder('Describe what was inspected, repaired, or replaced...')
                    ->rows(3)
                    ->columnSpanFull(),

                Textarea::make('resolution_notes')
                    ->label('Resolution Notes (Visible on Ticket)')
                    ->rows(2)
                    ->columnSpanFull(),

                Repeater::make('partUsages')
                    ->label('Spare Parts Used')
                    ->relationship()
                    ->schema([
                        Select::make('spare_part_id')
                            ->label('Spare Part')
                            ->options(fn () => SparePart::orderBy('name')
                                ->get()
                                ->mapWithKeys(fn (SparePart $part) => [
                                    $part->id => "{$part->name} ({$part->quantity} in stock)",
                                ]))
                            ->searchable()
                            ->distinct()
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                            ->required(),

                        TextInput::make('quantity')
                            ->label('Quantity Used')
                            ->numeric()
                            ->minValue(1)
                            ->default(1)
                            ->required(),
                    ])
                    ->columns(2)
                    ->defaultItems(0)
                    ->addActionLabel('Add Spare Part')
                    ->columnSpanFull(),
            ]);
    }
}
