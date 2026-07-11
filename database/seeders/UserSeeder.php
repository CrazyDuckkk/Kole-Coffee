<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── Buat roles jika belum ada ─────────────────────────
        $roleSuperAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $roleAdmin      = Role::firstOrCreate(['name' => 'admin',       'guard_name' => 'web']);

        // ── Super Admin ───────────────────────────────────────
        $owner = User::updateOrCreate(
            ['email' => 'owner@kolecoffee.com'],
            [
                'name'      => 'KOLE Owner',
                'password'  => bcrypt('superadmin123'),
                'is_active' => true,
            ]
        );
        $owner->syncRoles($roleSuperAdmin);

        // ── Admin Operasional ─────────────────────────────────
        $admin = User::updateOrCreate(
            ['email' => 'admin@kolecoffee.com'],
            [
                'name'      => 'Admin KOLE',
                'password'  => bcrypt('admin123'),
                'is_active' => true,
            ]
        );
        $admin->syncRoles($roleAdmin);
    }
}