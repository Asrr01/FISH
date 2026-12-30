<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')
                    ->label('Name')
                    ->weight('semibold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('username')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('role')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => ucfirst($state))
                    ->color(fn (string $state) => $state === 'admin' ? 'danger' : 'info')
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                TextColumn::make('contact_number')
                    ->label('Contact')
                    ->placeholder('-'),

                TextColumn::make('last_seen_at')
                    ->label('Activity')
                    ->formatStateUsing(fn ($state, User $record) => $record->isOnline() ? 'Online now' : ($record->last_seen_at?->diffForHumans() ?? 'Never'))
                    ->badge()
                    ->color(fn ($state, User $record) => $record->isOnline() ? 'success' : 'gray')
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}
