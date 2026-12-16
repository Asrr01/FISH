<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * FISH Device Model — NFC-Registered Hardware Assets
 *
 * @property string      $id
 * @property string      $nfc_tag_uid
 * @property string      $asset_tag
 * @property string      $device_type   'Desktop' | 'Network Printer' | 'Network Switch' ...
 * @property string      $location
 * @property array       $specifications  Decoded from JSONB (cpu, ram, gpu, os, ports)
 * @property string      $nfc_status    'unwritten' | 'written' | 'locked'
 * @property string      $status        'operational' | 'under_maintenance' | 'decommissioned'
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<Ticket>         $tickets
 * @property-read Ticket|null                                              $activeTicket
 * @property-read \Illuminate\Database\Eloquent\Collection<ChatSession>    $chatSessions
 * @property-read \Illuminate\Database\Eloquent\Collection<ChatMessage>    $chatMessages
 * @property-read \Illuminate\Database\Eloquent\Collection<MaintenanceLog> $maintenanceLogs
 */
class Device extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nfc_tag_uid',
        'asset_tag',
        'device_type',
        'location',
        'specifications',
        'nfc_status',
        'status',
    ];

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

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * The single open / claimed / under-repair ticket (the DB allows at most one).
     */
    public function activeTicket(): HasOne
    {
        return $this->hasOne(Ticket::class)->whereIn('status', ['open', 'claimed', 'under_repair']);
    }

    public function chatSessions(): HasMany
    {
        return $this->hasMany(ChatSession::class);
    }

    public function chatMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    /**
     * Repair history. Not ordered here so aggregates (withMax) stay simple;
     * call ->latest('created_at') where you display it.
     */
    public function maintenanceLogs(): HasMany
    {
        return $this->hasMany(MaintenanceLog::class);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function isOperational(): bool
    {
        return $this->status === 'operational';
    }

    public function isUnderMaintenance(): bool
    {
        return $this->status === 'under_maintenance';
    }

    public function isNfcLocked(): bool
    {
        return $this->nfc_status === 'locked';
    }
}