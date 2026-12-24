<?php

namespace App\Support;

use App\Models\User;

class HomePath
{
    public static function for(?User $user): string
    {
        if ($user === null) {
            return '/login';
        }

        if ($user->role === 'Pemilik' || $user->can('dashboard.access')) {
            return '/dashboard';
        }

        if ($user->can('pos.access')) {
            return '/pos';
        }

        if ($user->can('inventory.access')) {
            return '/inventory';
        }

        return '/settings/profile';
    }
}
