<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * FISH User Model — Technicians & Admins
 *
 * @property string      $id
 * @property string      $full_name
 * @property string      $email
 * @property string      $password
 * @property string      $role          'admin' | 'technician'
 * @property string|null $contact_number
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<Ticket>         $tickets
 * @property-read \Illuminate\Database\Eloquent\Collection<MaintenanceLog> $maintenanceLogs
 */
class User extends Authenticatable
{
    use HasFactory, HasUuids, Notifiable;

    /**
     * UUID primary key — not auto-incrementing.
     */
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * Mass-assignable fields.
     */
    protected $fillable = [
        'full_name',
        'email',
        'password',
        'role',
        'contact_number',
    ];

    /**
     * Hidden from JSON serialization (API responses).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute type casting.
     */
    protected function casts(): array
    {
        return [
            'password'   => 'hashed',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    /**
     * Tickets assigned to this technician.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'assigned_technician_id');
    }

    /**
     * Maintenance logs signed off by this technician.
     */
    public function maintenanceLogs(): HasMany
    {
        return $this->hasMany(MaintenanceLog::class, 'technician_id');
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * Check if this user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if this user is a technician.
     */
    public function isTechnician(): bool
    {
        return $this->role === 'technician';
    }
}
