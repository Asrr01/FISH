<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * FISH MaintenanceLogPart — one row of a log's "Parts replaced" table (part + quantity).
 * Rows of a closed log are frozen by a PostgreSQL trigger.
 *
 * @property string $id
 * @property string $maintenance_log_id
 * @property string $spare_part_id
 * @property int $quantity
 * @property Carbon $created_at
 * @property-read MaintenanceLog $maintenanceLog
 * @property-read SparePart      $sparePart
 */
class MaintenanceLogPart extends Model
{
    use HasUuids;

    protected $table = 'maintenance_log_parts';

    public $incrementing = false;

    protected $keyType = 'string';

    /** created_at is filled by the database default. */
    public $timestamps = false;

    protected $fillable = [
        'maintenance_log_id',
        'spare_part_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function maintenanceLog(): BelongsTo
    {
        return $this->belongsTo(MaintenanceLog::class);
    }

    public function sparePart(): BelongsTo
    {
        return $this->belongsTo(SparePart::class);
    }
}
