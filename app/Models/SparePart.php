<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * FISH SparePart Model — Inventory
 *
 * @property string $id
 * @property string $name
 * @property string $category            Cables | Memory | Peripherals | Storage ...
 * @property int    $quantity
 * @property int    $low_stock_threshold  quantity <= threshold => low stock
 * @property-read string $stock_status    'in_stock' | 'low_stock' | 'out_of_stock'
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<MaintenanceLogPart> $usages
 */
class SparePart extends Model
{
    use HasFactory, HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'category',
        'quantity',
        'low_stock_threshold',
    ];

    protected function casts(): array
    {
        return [
            'quantity'            => 'integer',
            'low_stock_threshold' => 'integer',
            'created_at'          => 'datetime',
            'updated_at'          => 'datetime',
        ];
    }

    public function usages(): HasMany
    {
        return $this->hasMany(MaintenanceLogPart::class);
    }

    protected function stockStatus(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            $this->quantity <= 0                        => 'out_of_stock',
            $this->quantity <= $this->low_stock_threshold => 'low_stock',
            default                                     => 'in_stock',
        });
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->where('quantity', '>', 0)->whereColumn('quantity', '<=', 'low_stock_threshold');
    }

    public function scopeOutOfStock(Builder $query): Builder
    {
        return $query->where('quantity', '<=', 0);
    }
}