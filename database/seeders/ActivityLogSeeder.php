<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class ActivityLogSeeder extends Seeder
{
    public function run(): void
    {
        $admin   = User::where('role', 'super_admin')->first();
        $manager = User::where('role', 'property_manager')->first();

        $logs = [
            ['user' => $admin,   'action' => 'login',           'description' => 'Admin logged into the system'],
            ['user' => $admin,   'action' => 'create_property',  'description' => 'Created property: Sunrise Apartments'],
            ['user' => $admin,   'action' => 'create_property',  'description' => 'Created property: Westlands Business Park'],
            ['user' => $admin,   'action' => 'create_tenant',    'description' => 'Created tenant: Alice Wanjiku'],
            ['user' => $admin,   'action' => 'create_lease',     'description' => 'Created lease for unit A01 — Alice Wanjiku'],
            ['user' => $admin,   'action' => 'generate_invoice', 'description' => 'Generated monthly invoices for all active leases'],
            ['user' => $manager, 'action' => 'login',            'description' => 'Property manager logged into the system'],
            ['user' => $manager, 'action' => 'update_unit',      'description' => 'Updated unit B03 status to vacant'],
            ['user' => $manager, 'action' => 'inspection',       'description' => 'Scheduled routine inspection for Sunrise Apartments'],
        ];

        foreach ($logs as $log) {
            ActivityLog::create([
                'user_id'     => $log['user']->id,
                'action'      => $log['action'],
                'description' => $log['description'],
                'ip_address'  => '127.0.0.1',
                'user_agent'  => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                'created_at'  => now()->subMinutes(rand(1, 2000)),
            ]);
        }
    }
}
