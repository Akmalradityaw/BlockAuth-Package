<?php

namespace App\Actions\User;

use App\Events\User\RolePermissionsSynced;
use App\Models\Role;
use App\Models\User;

class SyncRolePermissionsAction
{
    /**
     * Sinkronkan matriks permissions untuk daftar peran.
     */
    public function execute(array $matrix, ?User $actor = null): void
    {
        foreach ($matrix as $roleId => $perms) {
            Role::findOrFail($roleId)->syncPermissions($perms);
        }

        event(new RolePermissionsSynced(count($matrix), $actor?->id));
    }
}

