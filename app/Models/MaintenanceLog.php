<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * FISH MaintenanceLog Model — Permanent Repair Audit Trail
 *
 * Created when a technician marks a ticket as resolved. Provides
 * an immutable historical record of every repair action performed
 * on each device — feeds into the AI's future diagnostic context.
 *
 * @property string      $id
 * @property string      $device_id
 * @property string      $technician_id
 * @property string|null $ticket_id
 * @property string      $action_taken
 * @property string|null $parts_replaced
 * @property \Illuminate\Support\Carbon $created_at
 *
 * @property-read Device      $device
 * @property-read User        $technician
 * @property-read Ticket|null $ticket
 */
class MaintenanceLog extends Model
{
    use HasFactory, HasUuids;

    /**
     * UUID primary key — not auto-incrementing.
     */
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * This table only has created_at — audit logs are immutable.
     */
    public $timestamps = false;

    /**
     * Mass-assignable fields.
     */
    protected $fillable = [
        'device_id',
        'technician_id',
        'ticket_id',
        'action_taken',
        'parts_replaced',
        'created_at',
    ];

    /**
     * Attribute type casting.
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    /**
     * The device that was serviced.
     */
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    /**
     * The technician who performed the repair.
     */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    /**
     * The ticket that triggered this maintenance (nullable for proactive work).
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * Check if any parts were replaced during this repair.
     */
    public function hadPartsReplaced(): bool
    {
        return ! is_null($this->parts_replaced) && $this->parts_replaced !== '';
    }

    /**
     * Check if this log was triggered by a ticket or was proactive maintenance.
     */
    public function isTicketDriven(): bool
    {
        return ! is_null($this->ticket_id);
    }
}
