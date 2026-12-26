<?php

use App\Http\Controllers\Settings\OutletController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\RoleController;
use App\Http\Controllers\Settings\SecurityController;
use App\Http\Controllers\Settings\UserController;
use Illuminate\Auth\Middleware\RequirePassword;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'active'])->group(function () {
    Route::redirect('settings', '/settings/profile');

    Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'verified', 'active'])->group(function () {
    Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('settings/security', [SecurityController::class, 'edit'])
        ->middleware(RequirePassword::class)
        ->name('security.edit');

    Route::put('settings/password', [SecurityController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('user-password.update');

    Route::middleware('permission:outlet-management.access')->group(function () {
        Route::get('settings/outlets', [OutletController::class, 'index'])->name('outlets.index');
        Route::get('settings/outlets/create', [OutletController::class, 'create'])
            ->middleware('permission:outlet-management.create')
            ->name('outlets.create');
        Route::post('settings/outlets', [OutletController::class, 'store'])
            ->middleware('permission:outlet-management.create')
            ->name('outlets.store');
        Route::get('settings/outlets/{outlet}/edit', [OutletController::class, 'edit'])
            ->middleware('permission:outlet-management.edit')
            ->name('outlets.edit');
        Route::put('settings/outlets/{outlet}', [OutletController::class, 'update'])
            ->middleware('permission:outlet-management.edit')
            ->name('outlets.update');
        Route::delete('settings/outlets/{outlet}', [OutletController::class, 'destroy'])
            ->middleware('permission:outlet-management.delete')
            ->name('outlets.destroy');
    });

    Route::middleware('permission:user-management.access')->group(function () {
        Route::get('settings/users', [UserController::class, 'index'])->name('users.index');
        Route::get('settings/users/create', [UserController::class, 'create'])
            ->middleware('permission:user-management.create')
            ->name('users.create');
        Route::post('settings/users', [UserController::class, 'store'])
            ->middleware('permission:user-management.create')
            ->name('users.store');
        Route::get('settings/users/{user}/edit', [UserController::class, 'edit'])
            ->middleware('permission:user-management.edit')
            ->name('users.edit');
        Route::put('settings/users/{user}', [UserController::class, 'update'])
            ->middleware('permission:user-management.edit')
            ->name('users.update');
    });

    Route::middleware('permission:role-management.access')->group(function () {
        Route::get('settings/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('settings/roles/create', [RoleController::class, 'create'])
            ->middleware('permission:role-management.create')
            ->name('roles.create');
        Route::post('settings/roles', [RoleController::class, 'store'])
            ->middleware('permission:role-management.create')
            ->name('roles.store');
        Route::get('settings/roles/{role}/edit', [RoleController::class, 'edit'])
            ->name('roles.edit');
        Route::put('settings/roles/{role}', [RoleController::class, 'update'])
            ->middleware('permission:role-management.edit')
            ->name('roles.update');
        Route::delete('settings/roles/{role}', [RoleController::class, 'destroy'])
            ->middleware('permission:role-management.delete')
            ->name('roles.destroy');
    });
});

Route::get('.well-known/passkey-endpoints', function () {
    return response()->json([
        'enroll' => route('security.edit'),
        'manage' => route('security.edit'),
    ]);
})->name('well-known.passkeys');
