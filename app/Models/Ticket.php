<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * FISH Ticket Model — Fault Reports & Service Lifecycle
 *
 * @property string      $id
 * @property string      $tracking_code
 * @property string      $device_id
 * @property string|null $assigned_technician_id
 * @property string|null $reported_by_name
 * @property string|null $reported_by_contact
 * @property string      $status    'open' | 'claimed' | 'under_repair' | 'resolved' | 'cancelled'
 * @property string      $priority  'low' | 'medium' | 'high' | 'critical'
 * @property string|null $ai_summary
 * @property string|null $resolution_notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $resolved_at
 *
 * @property-read Device                                                        $device
 * @property-read User|null                                                     $technician
 * @property-read \Illuminate\Database\Eloquent\Collection<ChatMessage>         $chatMessages
 * @property-read \Illuminate\Database\Eloquent\Collection<MaintenanceLog>      $maintenanceLogs
 */
class Ticket extends Model
{
    use HasFactory, HasUuids;

    /**
     * UUID primary key — not auto-incrementing.
     */
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * Mass-assignable fields.
     */
    protected $fillable = [
        'tracking_code',
        'device_id',
        'assigned_technician_id',
        'reported_by_name',
        'reported_by_contact',
        'status',
        'priority',
        'ai_summary',
        'resolution_notes',
        'resolved_at',
    ];

    /**
     * Attribute type casting.
     */
    protected function casts(): array
    {
        return [
            'created_at'  => 'datetime',
            'updated_at'  => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    /**
     * The device this ticket was raised against.
     */
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class)->withTrashed();
    }

    /**
     * The technician assigned to this ticket (nullable).
     */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_technician_id');
    }

    /**
     * AI triage chat messages linked to this ticket.
     */
    public function chatMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    /**
     * Maintenance log entry created when this ticket was resolved.
     */
    public function maintenanceLogs(): HasMany
    {
        return $this->hasMany(MaintenanceLog::class);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * Check if this ticket is still open / awaiting a technician.
     */
    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    /**
     * Check if this ticket has been fully resolved.
     */
    public function isResolved(): bool
    {
        return $this->status === 'resolved';
    }

    /**
     * Check if this ticket is currently being worked on.
     */
    public function isActive(): bool
    {
        return in_array($this->status, ['claimed', 'under_repair']);
    }

    /**
     * Check if a technician has been assigned.
     */
    public function isAssigned(): bool
    {
        return ! is_null($this->assigned_technician_id);
    }
}
