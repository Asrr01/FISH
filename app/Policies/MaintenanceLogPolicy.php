<?php

namespace App\Policies;

use App\Models\MaintenanceLog;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MaintenanceLogPolicy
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
    public function view(User $user, MaintenanceLog $maintenanceLog): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Closed logs are frozen and only drafts can be updated.
     */
    public function update(User $user, MaintenanceLog $maintenanceLog): bool
    {
        return $maintenanceLog->isDraft();
    }

    /**
     * only draft logs can discarded before closing.
     */
    public function delete(User $user, MaintenanceLog $maintenanceLog): bool
    {
        return $maintenanceLog->isDraft()
            && ($user->isAdmin() || $maintenanceLog->technician_id === $user->getKey());
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, MaintenanceLog $maintenanceLog): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, MaintenanceLog $maintenanceLog): bool
    {
        return false;
    }
}
