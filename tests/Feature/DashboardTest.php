<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated super admins can visit the dashboard', function () {
    $user = User::factory()->superAdmin()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('cashiers cannot visit the dashboard', function () {
    $user = User::factory()->kasir()->create();
    $this->actingAs($user);

    $this->get(route('dashboard'))->assertForbidden();
});
