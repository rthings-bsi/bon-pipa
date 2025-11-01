<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ValidasiWh;
use Illuminate\Auth\Access\HandlesAuthorization;

class ValidasiWhPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_validasi::wh');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ValidasiWh $validasiWh): bool
    {
        return $user->can('view_validasi::wh');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_validasi::wh');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ValidasiWh $validasiWh): bool
    {
        return $user->can('update_validasi::wh');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ValidasiWh $validasiWh): bool
    {
        return $user->can('delete_validasi::wh');
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_validasi::wh');
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, ValidasiWh $validasiWh): bool
    {
        return $user->can('force_delete_validasi::wh');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_validasi::wh');
    }

    /**
     * Determine whether the user can restore.
     */
    public function restore(User $user, ValidasiWh $validasiWh): bool
    {
        return $user->can('restore_validasi::wh');
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_validasi::wh');
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, ValidasiWh $validasiWh): bool
    {
        return $user->can('replicate_validasi::wh');
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return $user->can('reorder_validasi::wh');
    }
}
