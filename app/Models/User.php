<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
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
 * @property string      $username
 * @property string      $email
 * @property string      $password
 * @property string      $role          'admin' | 'technician'
 * @property string|null $contact_number
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $last_seen_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $initials          "JD" for "John Doe"
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<Ticket>         $tickets
 * @property-read \Illuminate\Database\Eloquent\Collection<MaintenanceLog> $maintenanceLogs
 */
class User extends Authenticatable implements FilamentUser, HasName
{
    use HasFactory, HasUuids, Notifiable;

    /** A user counts as "online" if seen within this many minutes. */
    public const ONLINE_WINDOW_MINUTES = 5;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'full_name',
        'username',
        'email',
        'password',
        'role',
        'contact_number',
        'last_seen_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password'     => 'hashed',
            'last_seen_at' => 'datetime',
            'created_at'   => 'datetime',
            'updated_at'   => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'assigned_technician_id');
    }

    public function maintenanceLogs(): HasMany
    {
        return $this->hasMany(MaintenanceLog::class, 'technician_id');
    }

    // -------------------------------------------------------------------------
    // Scopes & accessors
    // -------------------------------------------------------------------------

    /**
     * Technicians seen recently. For the "2 tickets" line use:
     * User::online()->withCount(['tickets as active_tickets_count' => fn ($q) => $q->whereIn('status', ['claimed', 'under_repair'])])
     */
    public function scopeOnline(Builder $query): Builder
    {
        return $query->where('last_seen_at', '>=', now()->subMinutes(self::ONLINE_WINDOW_MINUTES));
    }

    public function scopeTechnicians(Builder $query): Builder
    {
        return $query->where('role', 'technician');
    }

    protected function initials(): Attribute
    {
        return Attribute::get(fn () => collect(preg_split('/\s+/', trim($this->full_name)))
            ->filter()
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->take(2)
            ->implode(''));
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTechnician(): bool
    {
        return $this->role === 'technician';
    }

    public function isOnline(): bool
    {
        return $this->last_seen_at !== null
            && $this->last_seen_at->gte(now()->subMinutes(self::ONLINE_WINDOW_MINUTES));
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return in_array($this->role, ['admin', 'technician']);
    }

    public function getFilamentName(): string
    {
        return $this->full_name;
    }
}