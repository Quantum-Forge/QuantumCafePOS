<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified', 'active'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')
        ->middleware('permission:dashboard.access')
        ->name('dashboard');

    Route::inertia('pos', 'pos/Index')
        ->middleware('permission:pos.access')
        ->name('pos.index');

    Route::inertia('products', 'products/Index')
        ->middleware('permission:products.access')
        ->name('products.index');

    Route::inertia('products/create', 'products/Create')
        ->middleware('permission:products.create')
        ->name('products.create');

    Route::inertia('products/edit', 'products/Edit')
        ->middleware('permission:products.edit')
        ->name('products.edit');

    Route::inertia('inventory', 'inventory/Index')
        ->middleware('permission:inventory.access')
        ->name('inventory.index');
});

require __DIR__.'/settings.php';
