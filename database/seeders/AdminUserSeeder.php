<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::create([
            'name'               => 'Admin User',
            'email'              => 'admin@rentmanager.com',
            'password'           => Hash::make('password'),
            'role'               => 'super_admin',
            'phone'              => '+254700000001',
            'is_active'          => true,
            'email_verified_at'  => now(),
        ]);

        // Property Manager
        User::create([
            'name'               => 'Jane Manager',
            'email'              => 'manager@rentmanager.com',
            'password'           => Hash::make('password'),
            'role'               => 'property_manager',
            'phone'              => '+254700000002',
            'is_active'          => true,
            'email_verified_at'  => now(),
        ]);

        // Accountant
        User::create([
            'name'               => 'John Accountant',
            'email'              => 'accountant@rentmanager.com',
            'password'           => Hash::make('password'),
            'role'               => 'accountant',
            'phone'              => '+254700000003',
            'is_active'          => true,
            'email_verified_at'  => now(),
        ]);

        // Maintenance Staff
        User::create([
            'name'               => 'Mike Technician',
            'email'              => 'maintenance@rentmanager.com',
            'password'           => Hash::make('password'),
            'role'               => 'maintenance_staff',
            'phone'              => '+254700000004',
            'is_active'          => true,
            'email_verified_at'  => now(),
        ]);
    }
}
