<?php

namespace App\Policies;

use App\Models\Device;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DevicePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Device $device): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'technician']);
    }

    public function update(User $user, Device $device): bool
    {
        return in_array($user->role, ['admin', 'technician']);
    }

    /**
     * Soft-delete only (preserves historical tickets & maintenance logs).
     */
    public function delete(User $user, Device $device): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, Device $device): bool
    {
        return $user->isAdmin();
    }

    /**
     * Never hard-delete devices because tickets & logs use ON DELETE RESTRICT.
     */
    public function forceDelete(User $user, Device $device): bool
    {
        return false;
    }
}
