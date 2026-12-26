<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\StoreOutletRequest;
use App\Http\Requests\Settings\UpdateOutletRequest;
use App\Models\Outlet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class OutletController extends Controller
{
    public function index(): Response
    {
        abort_unless(auth()->user()?->can('outlet-management.read'), 403);

        $outlets = Outlet::query()
            ->withCount('users')
            ->orderBy('name')
            ->orderBy('id')
            ->get(['id', 'name', 'is_active']);

        return Inertia::render('settings/outlets/Index', [
            'outlets' => $outlets,
        ]);
    }

    public function create(): Response
    {
        abort_unless(auth()->user()?->can('outlet-management.create'), 403);

        return Inertia::render('settings/outlets/Form');
    }

    public function store(StoreOutletRequest $request): RedirectResponse
    {
        Outlet::query()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Outlet disimpan.']);

        return to_route('outlets.index');
    }

    public function edit(Outlet $outlet): Response
    {
        abort_unless(auth()->user()?->can('outlet-management.edit'), 403);

        return Inertia::render('settings/outlets/Form', [
            'managedOutlet' => [
                'id' => $outlet->id,
                'name' => $outlet->name,
                'is_active' => $outlet->is_active,
            ],
        ]);
    }

    public function update(UpdateOutletRequest $request, Outlet $outlet): RedirectResponse
    {
        $data = $request->validated();

        if ($outlet->is_active && $data['is_active'] === false) {
            $otherActive = Outlet::query()
                ->where('is_active', true)
                ->whereKeyNot($outlet->id)
                ->exists();

            if (! $otherActive) {
                throw ValidationException::withMessages([
                    'is_active' => 'Outlet aktif terakhir tidak dapat dinonaktifkan.',
                ]);
            }
        }

        $outlet->update($data);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Outlet disimpan.']);

        return to_route('outlets.index');
    }

    public function destroy(Outlet $outlet): RedirectResponse
    {
        abort_unless(auth()->user()?->can('outlet-management.delete'), 403);

        if (Outlet::query()->count() <= 1) {
            return back()->withErrors(['outlet' => 'Outlet terakhir tidak dapat dihapus.']);
        }

        $usersCount = $outlet->users()->count();

        if ($usersCount > 0) {
            return back()->withErrors([
                'outlet' => "Outlet masih dipakai {$usersCount} pengguna. Pindahkan pengguna dulu.",
            ]);
        }

        $outlet->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Outlet dihapus.']);

        return to_route('outlets.index');
    }
}
