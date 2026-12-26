<?php

namespace App\Http\Middleware;

use App\Models\Outlet;
use App\Support\HomePath;
use App\Support\PermissionCatalog;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $user?->loadMissing(['outlet' => fn ($query) => $query->select(['id', 'name'])]);

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $user,
                'role' => $user?->role,
                'permissions' => $user === null
                    ? []
                    : ($user->isSuperAdmin() ? PermissionCatalog::all() : $user->permission_list),
                'home' => HomePath::for($user),
                'outlet' => $user?->outlet,
                // ponytail: all active outlets for header select. Scope by assignment when multi-cabang ships.
                'outlets' => $user === null
                    ? []
                    : Outlet::query()
                        ->where('is_active', true)
                        ->orderBy('name')
                        ->get(['id', 'name']),
            ],
        ];
    }
}
