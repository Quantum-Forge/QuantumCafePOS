<?php

namespace App\Actions\Roles;

use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class SaveRole
{
    /**
     * @param  array{name: string, permissions: list<string>}  $data
     */
    public function handle(array $data, ?Role $role = null): Role
    {
        if ($role !== null && $role->name === 'Pemilik') {
            throw ValidationException::withMessages([
                'name' => 'Role Pemilik tidak dapat diubah.',
            ]);
        }

        if ($role !== null && in_array($role->name, ['Kasir', 'Staf'], true) && $data['name'] !== $role->name) {
            throw ValidationException::withMessages([
                'name' => 'Nama role sistem tidak dapat diubah.',
            ]);
        }

        $role ??= new Role;
        $role->name = $data['name'];
        $role->guard_name = 'web';
        $role->save();
        $role->syncPermissions($data['permissions']);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return $role->refresh();
    }
}
