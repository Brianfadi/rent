<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\Visitor;
use Illuminate\Database\Seeder;

class VisitorSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = Tenant::all();

        $visitors = [
            [
                'visitor_name' => 'Samuel Kariuki',
                'phone'        => '+254733001001',
                'id_number'    => 'VID-001',
                'visit_date'   => now()->subDays(5)->toDateString(),
                'visit_time'   => '10:00:00',
                'purpose'      => 'Family visit',
                'status'       => 'checked_out',
            ],
            [
                'visitor_name' => 'Lilian Odhiambo',
                'phone'        => '+254733001002',
                'id_number'    => 'VID-002',
                'visit_date'   => now()->subDays(2)->toDateString(),
                'visit_time'   => '14:30:00',
                'purpose'      => 'Delivery of goods',
                'status'       => 'checked_out',
            ],
            [
                'visitor_name' => 'Patrick Mwangi',
                'phone'        => '+254733001003',
                'id_number'    => 'VID-003',
                'visit_date'   => now()->toDateString(),
                'visit_time'   => '09:00:00',
                'purpose'      => 'Business meeting',
                'status'       => 'checked_in',
            ],
            [
                'visitor_name' => 'Diana Chebet',
                'phone'        => '+254733001004',
                'id_number'    => 'VID-004',
                'visit_date'   => now()->addDays(1)->toDateString(),
                'visit_time'   => '11:00:00',
                'purpose'      => 'Friend visit',
                'status'       => 'approved',
            ],
        ];

        foreach ($visitors as $index => $visitor) {
            $tenant = $tenants[$index] ?? $tenants->first();
            Visitor::create(array_merge($visitor, [
                'tenant_id' => $tenant->id,
                'pass_code' => strtoupper(substr(md5(uniqid()), 0, 6)),
            ]));
        }
    }
}
