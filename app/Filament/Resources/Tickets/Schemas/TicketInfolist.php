<?php

namespace App\Filament\Resources\Tickets\Schemas;

use App\Models\Ticket;
use App\Livewire\Admin\TicketSupportChat;
use Filament\Schemas\Components\Livewire;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TicketInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ticket Overview')
                    ->schema([
                        TextEntry::make('tracking_code')
                            ->label('Tracking Code')
                            ->weight('bold')
                            ->copyable(),

                        TextEntry::make('status')
                            ->badge()
                            ->formatStateUsing(fn (string $state) => str($state)->replace('_', ' ')->title())
                            ->color(fn (string $state) => match ($state) {
                                'resolved'                 => 'success',
                                'claimed', 'under_repair'  => 'info',
                                default                    => 'gray',
                            }),

                        TextEntry::make('priority')
                            ->badge()
                            ->formatStateUsing(fn (string $state) => match ($state) {
                                'critical' => 'Urgent',
                                'high'     => 'High',
                                default    => 'Normal',
                            })
                            ->color(fn (string $state) => match ($state) {
                                'critical' => 'danger',
                                'high'     => 'warning',
                                default    => 'info',
                            }),

                        TextEntry::make('device.asset_tag')
                            ->label('Workstation'),

                        TextEntry::make('device.location')
                            ->label('Location')
                            ->placeholder('-'),

                        TextEntry::make('technician.full_name')
                            ->label('Assigned Technician')
                            ->placeholder('Unclaimed'),

                        TextEntry::make('category')
                            ->placeholder('Hardware Fault'),

                        TextEntry::make('reported_by_name')
                            ->label('Reported By')
                            ->placeholder('Walk-in Customer'),

                        TextEntry::make('reported_by_contact')
                            ->label('Contact / Seat')
                            ->placeholder('-'),

                        TextEntry::make('created_at')
                            ->label('Reported At')
                            ->dateTime(),

                        TextEntry::make('claimed_at')
                            ->label('Claimed At')
                            ->dateTime()
                            ->placeholder('-'),

                        TextEntry::make('resolved_at')
                            ->label('Resolved At')
                            ->dateTime()
                            ->placeholder('-'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Section::make('Issue & AI Triage Summary')
                    ->schema([
                        TextEntry::make('reported_issue')
                            ->label('Customer Reported Issue')
                            ->placeholder('-')
                            ->columnSpanFull(),

                        TextEntry::make('ai_summary')
                            ->label('AI Triage Summary')
                            ->placeholder('No AI summary recorded.')
                            ->columnSpanFull(),

                        TextEntry::make('ai_diagnosis.suspected_cause')
                            ->label('Suspected Cause')
                            ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : $state)
                            ->visible(fn (Ticket $record) => ! empty($record->ai_diagnosis))
                            ->columnSpanFull(),

                        TextEntry::make('ai_diagnosis.symptoms')
                            ->label('Reported Symptoms')
                            ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : $state)
                            ->visible(fn (Ticket $record) => ! empty($record->ai_diagnosis['symptoms']))
                            ->columnSpanFull(),

                        TextEntry::make('ai_diagnosis.fixes_tried')
                            ->label('Steps / Fixes Tried')
                            ->formatStateUsing(fn ($state) => is_array($state) ? collect($state)->map(fn ($s) => '• ' . $s)->implode("\n") : $state)
                            ->visible(fn (Ticket $record) => ! empty($record->ai_diagnosis['fixes_tried']))
                            ->columnSpanFull(),

                        TextEntry::make('chatSession.resolution_summary')
                            ->label('Prior Self-Service Steps That Worked')
                            ->visible(fn (Ticket $record) => filled($record->chatSession?->resolution_summary))
                            ->columnSpanFull(),

                        TextEntry::make('resolution_notes')
                            ->label('Resolution Notes')
                            ->placeholder('Not resolved yet.')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Livewire::make(TicketSupportChat::class)
                    ->columnSpanFull(),
            ]);
    }
}