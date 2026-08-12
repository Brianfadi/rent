<?php

namespace Database\Seeders;

use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class MaintenanceSeeder extends Seeder
{
    public function run(): void
    {
        $maintenanceStaff = User::where('role', 'maintenance_staff')->first();
        $activeLeases     = Lease::where('status', 'active')->with('unit', 'tenant')->get();

        $requests = [
            [
                'title'          => 'Leaking kitchen tap',
                'issue_category' => 'plumbing',
                'description'    => 'The kitchen tap has been dripping continuously for three days.',
                'priority'       => 'medium',
                'status'         => 'completed',
                'cost'           => 1500,
                'scheduled_date' => now()->subDays(10)->toDateString(),
                'completed_date' => now()->subDays(8)->toDateString(),
            ],
            [
                'title'          => 'Broken window latch',
                'issue_category' => 'carpentry',
                'description'    => 'Window latch in bedroom is broken and cannot lock.',
                'priority'       => 'high',
                'status'         => 'in_progress',
                'cost'           => null,
                'scheduled_date' => now()->addDays(2)->toDateString(),
                'completed_date' => null,
            ],
            [
                'title'          => 'Power socket not working',
                'issue_category' => 'electrical',
                'description'    => 'One of the bedroom power sockets stopped working.',
                'priority'       => 'medium',
                'status'         => 'pending',
                'cost'           => null,
                'scheduled_date' => null,
                'completed_date' => null,
            ],
            [
                'title'          => 'Blocked bathroom drain',
                'issue_category' => 'plumbing',
                'description'    => 'Bathroom drain is completely blocked, water not draining.',
                'priority'       => 'high',
                'status'         => 'completed',
                'cost'           => 2000,
                'scheduled_date' => now()->subDays(5)->toDateString(),
                'completed_date' => now()->subDays(4)->toDateString(),
            ],
        ];

        foreach ($activeLeases->take(4) as $index => $lease) {
            $req = $requests[$index];
            MaintenanceRequest::create([
                'unit_id'        => $lease->unit_id,
                'tenant_id'      => $lease->tenant_id,
                'assigned_to'    => $maintenanceStaff->id,
                'title'          => $req['title'],
                'issue_category' => $req['issue_category'],
                'description'    => $req['description'],
                'priority'       => $req['priority'],
                'status'         => $req['status'],
                'cost'           => $req['cost'],
                'scheduled_date' => $req['scheduled_date'],
                'completed_date' => $req['completed_date'],
            ]);
        }
    }
}
