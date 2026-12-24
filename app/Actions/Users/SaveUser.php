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

            if (! $isNew && $user->isOwner() && $data['is_active'] === false) {
                $otherActiveOwners = User::query()
                    ->where('role', 'Pemilik')
                    ->where('is_active', true)
                    ->whereKeyNot($user->id)
                    ->exists();

                if (! $otherActiveOwners) {
                    throw ValidationException::withMessages([
                        'is_active' => 'Pemilik aktif terakhir tidak dapat dinonaktifkan.',
                    ]);
                }
            }

            if ($data['role'] === 'Pemilik' && ! $actor->isOwner()) {
                throw ValidationException::withMessages([
                    'role' => 'Hanya Pemilik yang dapat menetapkan role Pemilik.',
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
                $data['role'] === 'Pemilik' ? PermissionCatalog::all() : $data['permissions'],
            );

            return $user->refresh();
        });
    }
}
