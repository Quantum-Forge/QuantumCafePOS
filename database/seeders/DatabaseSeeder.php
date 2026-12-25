<?php

namespace Database\Seeders;

use App\Models\Outlet;
use App\Models\User;
use App\Support\PermissionCatalog;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        $outlet = Outlet::query()->firstOrCreate(
            ['name' => 'GAICHA'],
            ['timezone' => 'Asia/Jakarta', 'is_active' => true],
        );

        $password = config('app.seed_user_password');

        if (! is_string($password) || $password === '') {
            $this->command?->warn('SEED_USER_PASSWORD kosong. User awal tidak dibuat.');

            return;
        }

        $accounts = [
            ['name' => 'Super Admin GAICHA', 'email' => 'briancavarelthomas@gmail.com', 'role' => PermissionCatalog::SUPER_ADMIN],
            ['name' => 'Kasir GAICHA', 'email' => 'kasir@gaicha.test', 'role' => 'Kasir'],
            ['name' => 'Staf GAICHA', 'email' => 'staf@gaicha.test', 'role' => 'Staf'],
        ];

        foreach ($accounts as $account) {
            $user = User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'outlet_id' => $outlet->id,
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'is_active' => true,
                    'email_verified_at' => now(),
                    'password' => $password,
                ],
            );

            $user->syncRoles([]);
            $user->syncPermissions(PermissionCatalog::defaultsFor($account['role']));
        }
    }
}
