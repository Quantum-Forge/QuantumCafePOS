<?php

use App\Models\Outlet;
use App\Models\User;
use App\Support\PermissionCatalog;

test('cashiers cannot open outlet management', function () {
    $user = User::factory()->kasir()->create();

    $this->actingAs($user)
        ->get(route('outlets.index'))
        ->assertForbidden();
});

test('super admin can create update and delete an unused outlet', function () {
    $admin = User::factory()->superAdmin()->create();
    $admin->syncPermissions(PermissionCatalog::all());

    $this->actingAs($admin)
        ->post(route('outlets.store'), [
            'name' => 'Cabang Selatan',
            'is_active' => true,
        ])
        ->assertRedirect(route('outlets.index'));

    $outlet = Outlet::query()->where('name', 'Cabang Selatan')->first();

    expect($outlet)->not->toBeNull();

    $this->actingAs($admin)
        ->put(route('outlets.update', $outlet), [
            'name' => 'Cabang Selatan Baru',
            'is_active' => true,
        ])
        ->assertRedirect(route('outlets.index'));

    expect($outlet->fresh()->name)->toBe('Cabang Selatan Baru');

    $this->actingAs($admin)
        ->delete(route('outlets.destroy', $outlet))
        ->assertRedirect(route('outlets.index'));

    expect(Outlet::query()->whereKey($outlet->id)->exists())->toBeFalse();
});

test('outlet with users cannot be deleted', function () {
    $admin = User::factory()->superAdmin()->create();
    $admin->syncPermissions(PermissionCatalog::all());

    $this->actingAs($admin)
        ->from(route('outlets.index'))
        ->delete(route('outlets.destroy', $admin->outlet_id))
        ->assertRedirect(route('outlets.index'))
        ->assertSessionHasErrors('outlet');
});
