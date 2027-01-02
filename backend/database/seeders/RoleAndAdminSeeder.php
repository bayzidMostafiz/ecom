<?php

namespace Database\Seeders;

use App\Models\CustomerGroup;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RoleAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['super-admin', 'admin', 'staff', 'vendor', 'customer'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        CustomerGroup::firstOrCreate(
            ['slug' => 'regular'],
            [
                'name' => 'Regular',
                'discount_percent' => 0,
                'min_spend' => 0,
                'description' => 'Default group for new shoppers.',
                'is_active' => true,
            ]
        );

        CustomerGroup::firstOrCreate(
            ['slug' => 'vip'],
            [
                'name' => 'VIP',
                'discount_percent' => 10,
                'min_spend' => 1000,
                'description' => 'High-value repeat customers.',
                'is_active' => true,
            ]
        );

        $admin = User::firstOrCreate(
            ['email' => 'admin@ebazaar.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'type' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $admin->syncRoles(['super-admin']);
    }
}
