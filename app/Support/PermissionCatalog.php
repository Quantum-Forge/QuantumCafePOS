<?php

namespace App\Support;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionCatalog
{
    public const SUPER_ADMIN = 'Super Admin';

    public const SYSTEM_ROLES = [self::SUPER_ADMIN, 'Kasir', 'Staf'];

    /**
     * @return list<array{key: string, label: string, permissions: list<array{name: string, action: string, label: string}>}>
     */
    public static function modules(): array
    {
        return [
            [
                'key' => 'dashboard',
                'label' => 'Dashboard',
                'permissions' => [
                    ['name' => 'dashboard.access', 'action' => 'access', 'label' => 'Akses'],
                ],
            ],
            [
                'key' => 'pos',
                'label' => 'POS',
                'permissions' => [
                    ['name' => 'pos.access', 'action' => 'access', 'label' => 'Akses'],
                    ['name' => 'pos.create', 'action' => 'create', 'label' => 'Buat'],
                    ['name' => 'pos.read', 'action' => 'read', 'label' => 'Lihat'],
                ],
            ],
            [
                'key' => 'products',
                'label' => 'Produk dan Resep',
                'permissions' => [
                    ['name' => 'products.access', 'action' => 'access', 'label' => 'Akses'],
                    ['name' => 'products.create', 'action' => 'create', 'label' => 'Buat'],
                    ['name' => 'products.read', 'action' => 'read', 'label' => 'Lihat'],
                    ['name' => 'products.edit', 'action' => 'edit', 'label' => 'Ubah'],
                ],
            ],
            [
                'key' => 'inventory',
                'label' => 'Inventaris',
                'permissions' => [
                    ['name' => 'inventory.access', 'action' => 'access', 'label' => 'Akses'],
                    ['name' => 'inventory.read', 'action' => 'read', 'label' => 'Lihat'],
                    ['name' => 'inventory.purchase', 'action' => 'purchase', 'label' => 'Pembelian'],
                    ['name' => 'inventory.adjust', 'action' => 'adjust', 'label' => 'Penyesuaian'],
                    ['name' => 'inventory.opname', 'action' => 'opname', 'label' => 'Opname'],
                    ['name' => 'inventory.waste', 'action' => 'waste', 'label' => 'Waste'],
                ],
            ],
            [
                'key' => 'outlet-management',
                'label' => 'Outlet',
                'permissions' => [
                    ['name' => 'outlet-management.access', 'action' => 'access', 'label' => 'Akses'],
                    ['name' => 'outlet-management.create', 'action' => 'create', 'label' => 'Buat'],
                    ['name' => 'outlet-management.read', 'action' => 'read', 'label' => 'Lihat'],
                    ['name' => 'outlet-management.edit', 'action' => 'edit', 'label' => 'Ubah'],
                    ['name' => 'outlet-management.delete', 'action' => 'delete', 'label' => 'Hapus'],
                ],
            ],
            [
                'key' => 'user-management',
                'label' => 'Pengguna',
                'permissions' => [
                    ['name' => 'user-management.access', 'action' => 'access', 'label' => 'Akses'],
                    ['name' => 'user-management.create', 'action' => 'create', 'label' => 'Buat'],
                    ['name' => 'user-management.read', 'action' => 'read', 'label' => 'Lihat'],
                    ['name' => 'user-management.edit', 'action' => 'edit', 'label' => 'Ubah'],
                ],
            ],
            [
                'key' => 'role-management',
                'label' => 'Role & Permission',
                'permissions' => [
                    ['name' => 'role-management.access', 'action' => 'access', 'label' => 'Akses'],
                    ['name' => 'role-management.create', 'action' => 'create', 'label' => 'Buat'],
                    ['name' => 'role-management.edit', 'action' => 'edit', 'label' => 'Ubah'],
                    ['name' => 'role-management.delete', 'action' => 'delete', 'label' => 'Hapus'],
                ],
            ],
            [
                'key' => 'settings',
                'label' => 'Pengaturan',
                'permissions' => [
                    ['name' => 'settings.access', 'action' => 'access', 'label' => 'Akses'],
                    ['name' => 'settings.edit', 'action' => 'edit', 'label' => 'Ubah'],
                ],
            ],
            [
                'key' => 'audit',
                'label' => 'Audit',
                'permissions' => [
                    ['name' => 'audit.access', 'action' => 'access', 'label' => 'Akses'],
                ],
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public static function all(): array
    {
        $names = [];

        foreach (self::modules() as $module) {
            foreach ($module['permissions'] as $permission) {
                $names[] = $permission['name'];
            }
        }

        return $names;
    }

    /**
     * @return list<string>
     */
    public static function defaultsFor(string $role): array
    {
        return match ($role) {
            self::SUPER_ADMIN => self::all(),
            'Kasir' => [
                'pos.access',
                'pos.create',
                'pos.read',
                'products.access',
                'products.read',
                'inventory.access',
                'inventory.read',
            ],
            'Staf' => [
                'products.access',
                'products.read',
                'inventory.access',
                'inventory.read',
                'inventory.waste',
            ],
            default => [],
        };
    }

    public static function isSystemRole(string $name): bool
    {
        return in_array($name, self::SYSTEM_ROLES, true);
    }

    public static function seed(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (self::all() as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        foreach (self::SYSTEM_ROLES as $roleName) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions(self::defaultsFor($roleName));
        }

        Permission::query()
            ->where('guard_name', 'web')
            ->whereNotIn('name', self::all())
            ->delete();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
