<?php

use App\Models\User;
use App\Support\PermissionCatalog;

test('cashiers cannot open product management', function () {
    $user = User::factory()->kasir()->create();

    $this->actingAs($user)
        ->get(route('products.create'))
        ->assertForbidden();
});

test('staff cannot open pos', function () {
    $user = User::factory()->staf()->create();

    $this->actingAs($user)
        ->get(route('pos.index'))
        ->assertForbidden();
});

test('super admins can open every phase 1 screen', function (string $route) {
    $user = User::factory()->superAdmin()->create();

    $this->actingAs($user)
        ->get(route($route))
        ->assertOk();
})->with([
    'dashboard',
    'pos.index',
    'products.index',
    'products.create',
    'products.edit',
    'inventory.index',
    'users.index',
    'roles.index',
    'outlets.index',
]);

test('cashier granted products.edit can open product edit', function () {
    $user = User::factory()->kasir()->create();
    $user->givePermissionTo('products.edit');

    $this->actingAs($user)
        ->get(route('products.edit'))
        ->assertOk();
});

test('request without permission is forbidden', function () {
    $user = User::factory()->kasir()->create();

    $this->actingAs($user)
        ->get(route('users.index'))
        ->assertForbidden();
});

test('login redirects cashier to pos', function () {
    $user = User::factory()->kasir()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect('/pos');
});

test('login redirects staff to inventory', function () {
    $user = User::factory()->staf()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect('/inventory');
});

test('inactive users cannot login', function () {
    $user = User::factory()->kasir()->inactive()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertGuest();
});

test('super admin can create a cashier with template permissions', function () {
    $superAdmin = User::factory()->superAdmin()->create();

    $this->actingAs($superAdmin)
        ->post(route('users.store'), [
            'name' => 'Kasir Baru',
            'email' => 'kasir.baru@gaicha.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'Kasir',
            'is_active' => true,
            'permissions' => PermissionCatalog::defaultsFor('Kasir'),
        ])
        ->assertRedirect(route('users.index'));

    $created = User::query()->where('email', 'kasir.baru@gaicha.test')->first();

    expect($created)->not->toBeNull()
        ->and($created->role)->toBe('Kasir')
        ->and($created->hasDirectPermission('pos.access'))->toBeTrue()
        ->and($created->hasDirectPermission('products.edit'))->toBeFalse();
});
