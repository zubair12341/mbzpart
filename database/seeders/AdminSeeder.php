<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'first_name' => 'Super',
                'last_name'  => 'Admin',
                'email'      => 'superadmin@mbparts.com',
                'password'   => Hash::make('Admin@123456'),
                'role'       => 'superadmin',
                'is_active'  => true,
            ],
            [
                'first_name' => 'Store',
                'last_name'  => 'Manager',
                'email'      => 'manager@mbparts.com',
                'password'   => Hash::make('Manager@123456'),
                'role'       => 'admin',
                'is_active'  => true,
            ],
            [
                'first_name' => 'Support',
                'last_name'  => 'Staff',
                'email'      => 'support@mbparts.com',
                'password'   => Hash::make('Staff@123456'),
                'role'       => 'staff',
                'is_active'  => true,
            ],
        ];

        foreach ($admins as $admin) {
            Admin::updateOrCreate(['email' => $admin['email']], $admin);
        }

        $this->command->info('✓ Admin accounts seeded.');
        $this->command->line('  superadmin@mbparts.com  /  Admin@123456');
        $this->command->line('  manager@mbparts.com     /  Manager@123456');
    }
}
