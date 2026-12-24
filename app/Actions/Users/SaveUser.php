<?php

namespace App\Actions\Users;

use App\Models\User;
use App\Support\PermissionCatalog;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaveUser
{
    /**
     * @param  array{name: string, email: string, password?: string|null, role: string, is_active: bool, permissions: list<string>}  $data
     */
    public function handle(array $data, User $actor, ?User $user = null): User
    {
        return DB::transaction(function () use ($data, $actor, $user): User {
            $user ??= new User;
            $isNew = ! $user->exists;

            if (! $isNew && $user->is($actor) && $data['is_active'] === false) {
                throw ValidationException::withMessages([
                    'is_active' => 'Anda tidak dapat menonaktifkan akun sendiri.',
                ]);
            }

            if (! $isNew && $user->isSuperAdmin() && $data['is_active'] === false) {
                $otherActiveSuperAdmins = User::query()
                    ->where('role', PermissionCatalog::SUPER_ADMIN)
                    ->where('is_active', true)
                    ->whereKeyNot($user->id)
                    ->exists();

                if (! $otherActiveSuperAdmins) {
                    throw ValidationException::withMessages([
                        'is_active' => 'Super Admin aktif terakhir tidak dapat dinonaktifkan.',
                    ]);
                }
            }

            if ($data['role'] === PermissionCatalog::SUPER_ADMIN && ! $actor->isSuperAdmin()) {
                throw ValidationException::withMessages([
                    'role' => 'Hanya Super Admin yang dapat menetapkan role Super Admin.',
                ]);
            }

            $user->fill([
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role'],
                'is_active' => $data['is_active'],
                'outlet_id' => $user->outlet_id ?? $actor->outlet_id,
            ]);

            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }

            $user->save();

            if ($isNew) {
                $user->markEmailAsVerified();
            }

            $user->syncRoles([]);
            $user->syncPermissions(
                $data['role'] === PermissionCatalog::SUPER_ADMIN ? PermissionCatalog::all() : $data['permissions'],
            );

            return $user->refresh();
        });
    }
}
