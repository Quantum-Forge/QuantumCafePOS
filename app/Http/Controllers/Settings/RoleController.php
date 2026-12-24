<?php

namespace App\Http\Controllers\Settings;

use App\Actions\Roles\SaveRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\StoreRoleRequest;
use App\Http\Requests\Settings\UpdateRoleRequest;
use App\Models\User;
use App\Support\PermissionCatalog;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): Response
    {
        abort_unless(auth()->user()?->can('role-management.access'), 403);

        $roles = Role::query()
            ->orderBy('name')
            ->get()
            ->map(fn (Role $role) => [
                'id' => $role->id,
                'name' => $role->name,
                'is_system' => PermissionCatalog::isSystemRole($role->name),
                'users_count' => User::query()->where('role', $role->name)->count(),
            ]);

        return Inertia::render('settings/roles/Index', [
            'roles' => $roles,
        ]);
    }

    public function create(): Response
    {
        abort_unless(auth()->user()?->can('role-management.create'), 403);

        return Inertia::render('settings/roles/Form', [
            'modules' => PermissionCatalog::modules(),
        ]);
    }

    public function store(StoreRoleRequest $request, SaveRole $saveRole): RedirectResponse
    {
        $saveRole->handle($this->payload($request->validated()));

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Role disimpan.']);

        return to_route('roles.index');
    }

    public function edit(Role $role): Response
    {
        abort_unless(auth()->user()?->can('role-management.edit') || $role->name === PermissionCatalog::SUPER_ADMIN, 403);

        if ($role->name === PermissionCatalog::SUPER_ADMIN) {
            abort_unless(auth()->user()?->can('role-management.access'), 403);
        } else {
            abort_unless(auth()->user()?->can('role-management.edit'), 403);
        }

        return Inertia::render('settings/roles/Form', [
            'modules' => PermissionCatalog::modules(),
            'managedRole' => [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $role->permissions->pluck('name')->values(),
                'is_system' => PermissionCatalog::isSystemRole($role->name),
                'locked' => $role->name === PermissionCatalog::SUPER_ADMIN,
            ],
        ]);
    }

    public function update(UpdateRoleRequest $request, Role $role, SaveRole $saveRole): RedirectResponse
    {
        $saveRole->handle($this->payload($request->validated()), $role);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Role disimpan.']);

        return to_route('roles.index');
    }

    public function destroy(Role $role): RedirectResponse
    {
        abort_unless(auth()->user()?->can('role-management.delete'), 403);

        if (PermissionCatalog::isSystemRole($role->name)) {
            return back()->withErrors(['role' => 'Role sistem tidak dapat dihapus.']);
        }

        $usersCount = User::query()->where('role', $role->name)->count();

        if ($usersCount > 0) {
            return back()->withErrors([
                'role' => "Role masih dipakai {$usersCount} pengguna. Pindahkan pengguna dulu.",
            ]);
        }

        $role->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Role dihapus.']);

        return to_route('roles.index');
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array{name: string, permissions: list<string>}
     */
    private function payload(array $validated): array
    {
        return [
            'name' => (string) $validated['name'],
            'permissions' => array_values(array_map(strval(...), $validated['permissions'] ?? [])),
        ];
    }
}
