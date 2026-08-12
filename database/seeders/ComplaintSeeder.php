<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = Tenant::all();

        $complaints = [
            [
                'type'           => 'complaint',
                'subject'        => 'Water shortage for three days',
                'description'    => 'There has been no running water in my unit for the past three days. This is unacceptable.',
                'status'         => 'resolved',
                'admin_response' => 'We apologise for the inconvenience. The water pump was repaired on 5th and supply has been restored.',
            ],
            [
                'type'           => 'complaint',
                'subject'        => 'Security light outside entrance not working',
                'description'    => 'The security light at the main entrance has been off for two weeks. It is unsafe at night.',
                'status'         => 'acknowledged',
                'admin_response' => 'We have noted this and a technician is scheduled to fix it this week.',
            ],
            [
                'type'           => 'suggestion',
                'subject'        => 'Install a notice board in the lobby',
                'description'    => 'It would be helpful to have a notice board in the lobby for announcements and community updates.',
                'status'         => 'pending',
                'admin_response' => null,
            ],
            [
                'type'           => 'complaint',
                'subject'        => 'Garbage not collected on schedule',
                'description'    => 'The garbage collector missed two pickups this month. The bins are overflowing.',
                'status'         => 'resolved',
                'admin_response' => 'We have engaged the garbage collection company and the schedule has been updated.',
            ],
        ];

        foreach ($complaints as $index => $complaint) {
            $tenant = $tenants[$index] ?? $tenants->first();
            Complaint::create(array_merge($complaint, ['tenant_id' => $tenant->id]));
        }
    }
}
