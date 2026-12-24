<?php

namespace App\Http\Controllers\Settings;

use App\Actions\Users\SaveUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\StoreUserRequest;
use App\Http\Requests\Settings\UpdateUserRequest;
use App\Models\User;
use App\Support\PermissionCatalog;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(): Response
    {
        abort_unless(auth()->user()?->can('user-management.read'), 403);

        $users = User::query()
            ->orderBy('name')
            ->orderBy('id')
            ->get(['id', 'name', 'email', 'role', 'is_active']);

        return Inertia::render('settings/users/Index', [
            'users' => $users,
        ]);
    }

    public function create(): Response
    {
        abort_unless(auth()->user()?->can('user-management.create'), 403);

        return Inertia::render('settings/users/Form', $this->formProps());
    }

    public function store(StoreUserRequest $request, SaveUser $saveUser): RedirectResponse
    {
        $saveUser->handle($this->payload($request->validated()), $request->user());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Pengguna disimpan.']);

        return to_route('users.index');
    }

    public function edit(User $user): Response
    {
        abort_unless(auth()->user()?->can('user-management.edit'), 403);

        return Inertia::render('settings/users/Form', [
            ...$this->formProps(),
            'managedUser' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'is_active' => $user->is_active,
                'permissions' => $user->getDirectPermissions()->pluck('name')->values(),
            ],
        ]);
    }

    public function update(UpdateUserRequest $request, User $user, SaveUser $saveUser): RedirectResponse
    {
        $saveUser->handle($this->payload($request->validated()), $request->user(), $user);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Pengguna disimpan.']);

        return to_route('users.index');
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array{name: string, email: string, password?: string|null, role: string, is_active: bool, permissions: list<string>}
     */
    private function payload(array $validated): array
    {
        return [
            'name' => (string) $validated['name'],
            'email' => (string) $validated['email'],
            'password' => isset($validated['password']) ? (string) $validated['password'] : null,
            'role' => (string) $validated['role'],
            'is_active' => (bool) $validated['is_active'],
            'permissions' => array_values(array_map(strval(...), $validated['permissions'] ?? [])),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formProps(): array
    {
        $roles = Role::query()
            ->with('permissions')
            ->orderBy('name')
            ->get()
            ->map(fn (Role $role) => [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $role->permissions->pluck('name')->values(),
                'is_system' => PermissionCatalog::isSystemRole($role->name),
            ]);

        return [
            'roles' => $roles,
            'modules' => PermissionCatalog::modules(),
        ];
    }
}
