<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * FISH Device Model — NFC-Registered Hardware Assets
 *
 * @property string      $id
 * @property string      $nfc_tag_uid
 * @property string      $asset_tag
 * @property string      $device_type
 * @property string      $location
 * @property array       $specifications  Decoded from JSONB
 * @property string      $status          'operational' | 'under_maintenance' | 'decommissioned'
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<Ticket>         $tickets
 * @property-read \Illuminate\Database\Eloquent\Collection<ChatMessage>    $chatMessages
 * @property-read \Illuminate\Database\Eloquent\Collection<MaintenanceLog> $maintenanceLogs
 */
class Device extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    /**
     * UUID primary key — not auto-incrementing.
     */
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * Mass-assignable fields.
     */
    protected $fillable = [
        'nfc_tag_uid',
        'asset_tag',
        'device_type',
        'location',
        'specifications',
        'status',
    ];

    /**
     * Attribute type casting.
     * 'array' automatically decodes JSONB ↔ PHP array on read/write.
     */
    protected function casts(): array
    {
        return [
            'specifications' => 'array',
            'created_at'     => 'datetime',
            'updated_at'     => 'datetime',
            'deleted_at'     => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    /**
     * All fault tickets raised against this device.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * All AI triage chat sessions for this device.
     */
    public function chatMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    /**
     * Full repair history for this device.
     */
    public function maintenanceLogs(): HasMany
    {
        return $this->hasMany(MaintenanceLog::class)
                    ->orderBy('created_at', 'desc');
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * Check if device is currently available for new tickets.
     */
    public function isOperational(): bool
    {
        return $this->status === 'operational';
    }

    /**
     * Check if device is currently being serviced.
     */
    public function isUnderMaintenance(): bool
    {
        return $this->status === 'under_maintenance';
    }
}
