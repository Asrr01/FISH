<?php

namespace App\Filament\Resources\ChatSessions;

use App\Filament\Resources\ChatSessions\Pages\ManageChatSessions;
use App\Models\ChatSession;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ChatSessionResource extends Resource
{
    protected static ?string $model = ChatSession::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $navigationLabel = 'AI Chat Logs';

    protected static ?string $modelLabel = 'Chat Session';

    protected static ?int $navigationSort = 5;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('session_number')->label('Session')->weight('bold'),
                TextEntry::make('device.asset_tag')->label('Workstation'),
                TextEntry::make('outcome')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => str($state)->replace('_', ' ')->title()),
                TextEntry::make('ticket.tracking_code')->label('Ticket')->placeholder('No ticket (self-resolved or abandoned)'),
                TextEntry::make('created_at')->label('Started')->dateTime(),
                TextEntry::make('ended_at')->label('Ended')->dateTime()->placeholder('In progress'),

                RepeatableEntry::make('messages')
                    ->label('Transcript')
                    ->schema([
                        TextEntry::make('sender')
                            ->badge()
                            ->formatStateUsing(fn (string $state) => match ($state) {
                                'ai' => 'F.I.S.H. AI',
                                'technician' => 'Technician',
                                default => 'Customer',
                            })
                            ->color(fn (string $state) => match ($state) {
                                'ai' => 'gray',
                                'technician' => 'success',
                                default => 'info',
                            }),
                        TextEntry::make('created_at')->label('Time')->dateTime('M d, g:i A'),
                        TextEntry::make('message')->hiddenLabel()->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ])
            ->columns(3);
    }

    /** Pre-load relations used by table/infolist entries (avoids N+1 queries). */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['device', 'ticket']);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('session_number')
                    ->label('Session')
                    ->weight('semibold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('device.asset_tag')
                    ->label('PC')
                    ->searchable(),
                TextColumn::make('outcome')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => str($state)->replace('_', ' ')->title())
                    ->color(fn (string $state) => match ($state) {
                        'resolved_by_ai' => 'success',
                        'escalated' => 'warning',
                        'abandoned' => 'gray',
                        default => 'info',
                    }),
                TextColumn::make('ticket.tracking_code')
                    ->label('Ticket')
                    ->placeholder('-'),
                TextColumn::make('messages_count')
                    ->label('Messages')
                    ->counts('messages'),
                TextColumn::make('created_at')
                    ->label('Started')
                    ->since()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('outcome')->options([
                    'in_progress' => 'In Progress',
                    'resolved_by_ai' => 'Resolved by AI',
                    'escalated' => 'Escalated',
                    'abandoned' => 'Abandoned',
                ]),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageChatSessions::route('/'),
        ];
    }
}
