<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('roles')
            ->where('name', 'Pemilik')
            ->where('guard_name', 'web')
            ->update(['name' => 'Super Admin']);

        DB::table('users')
            ->where('role', 'Pemilik')
            ->update(['role' => 'Super Admin']);

        DB::table('users')
            ->where('email', 'briancavarelthomas@gmail.com')
            ->update(['name' => 'Super Admin GAICHA']);
    }

    public function down(): void
    {
        DB::table('roles')
            ->where('name', 'Super Admin')
            ->where('guard_name', 'web')
            ->update(['name' => 'Pemilik']);

        DB::table('users')
            ->where('role', 'Super Admin')
            ->update(['role' => 'Pemilik']);

        DB::table('users')
            ->where('email', 'briancavarelthomas@gmail.com')
            ->update(['name' => 'Pemilik GAICHA']);
    }
};
