<?php

namespace App\Filament\Resources\SpareParts;

use App\Filament\Resources\SpareParts\Pages\ManageSpareParts;
use App\Models\SparePart;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SparePartResource extends Resource
{
    protected static ?string $model = SparePart::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCpuChip;

    protected static ?string $navigationLabel = 'Spare Parts';

    protected static ?int $navigationSort = 4;

    public static function getNavigationBadge(): ?string
    {
        $lowCount = SparePart::whereColumn('quantity', '<=', 'low_stock_threshold')->count();

        return $lowCount > 0 ? (string) $lowCount : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        $hasOut = SparePart::outOfStock()->exists();

        return $hasOut ? 'danger' : 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Part Name')
                    ->placeholder('e.g. RAM, SSD, Power Supply')
                    ->required()
                    ->maxLength(100)
                    ->unique(ignoreRecord: true),

                Select::make('category')
                    ->options([
                        'Cables' => 'Cables',
                        'Peripherals' => 'Peripherals',
                        'Memory' => 'Memory(RAM)',
                        'Storage' => 'Storage(SSD/HDD)',
                        'Display' => 'Display/Monitor',
                        'Network' => 'Network',
                        'Other' => 'Other',
                    ])
                    ->required(),

                TextInput::make('quantity')
                    ->label('Quantity in Stock')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->required(),

                TextInput::make('low_stock_threshold')
                    ->label('Low Stock Alert Threshold')
                    ->numeric()
                    ->minValue(0)
                    ->default(3)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Spare Part')
                    ->weight('semibold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('category')
                    ->badge()
                    ->sortable(),

                TextColumn::make('quantity')
                    ->label('In Stock')
                    ->sortable(),

                TextColumn::make('stock_status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'out_of_stock' => 'Out of Stock',
                        'low_stock' => 'Low Stock',
                        default => 'In Stock',
                    })
                    ->color(fn (string $state) => match ($state) {
                        'out_of_stock' => 'danger',
                        'low_stock' => 'warning',
                        default => 'success',
                    }),

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
        // ->toolbarActions([
        // BulkActionGroup::make([
        //    DeleteBulkAction::make(),
        //  ]),
        // ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSpareParts::route('/'),
        ];
    }
}
