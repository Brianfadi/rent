<?php

namespace Database\Seeders;

use App\Models\Inspection;
use App\Models\Lease;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;

class InspectionSeeder extends Seeder
{
    public function run(): void
    {
        $admin      = User::where('role', 'super_admin')->first();
        $properties = Property::with('units')->get();
        $leases     = Lease::where('status', 'active')->get();

        // Move-in inspections for active leases
        foreach ($leases->take(3) as $lease) {
            Inspection::create([
                'property_id'    => $lease->unit->property_id,
                'unit_id'        => $lease->unit_id,
                'tenant_id'      => $lease->tenant_id,
                'inspector_name' => 'Admin User',
                'type'           => 'move_in',
                'scheduled_date' => $lease->start_date->toDateString(),
                'completed_date' => $lease->start_date->toDateString(),
                'status'         => 'completed',
                'notes'          => 'Unit found in good condition. All fixtures and fittings present and functional.',
                'report'         => [
                    'walls'     => 'Good',
                    'floors'    => 'Good',
                    'windows'   => 'Good',
                    'plumbing'  => 'Good',
                    'electrical'=> 'Good',
                ],
                'created_by'     => $admin->id,
            ]);
        }

        // Routine inspection scheduled
        $firstProperty = $properties->first();
        Inspection::create([
            'property_id'    => $firstProperty->id,
            'unit_id'        => null,
            'tenant_id'      => null,
            'inspector_name' => 'Jane Manager',
            'type'           => 'routine',
            'scheduled_date' => now()->addDays(7)->toDateString(),
            'completed_date' => null,
            'status'         => 'scheduled',
            'notes'          => 'Quarterly routine inspection of all units.',
            'created_by'     => $admin->id,
        ]);

        // Emergency inspection (completed)
        if ($leases->count() >= 2) {
            $lease = $leases[1];
            Inspection::create([
                'property_id'    => $lease->unit->property_id,
                'unit_id'        => $lease->unit_id,
                'tenant_id'      => $lease->tenant_id,
                'inspector_name' => 'Mike Technician',
                'type'           => 'emergency',
                'scheduled_date' => now()->subDays(3)->toDateString(),
                'completed_date' => now()->subDays(3)->toDateString(),
                'status'         => 'completed',
                'notes'          => 'Emergency inspection following water leak report. Leak found at pipe joint under kitchen sink. Repaired on same day.',
                'report'         => [
                    'issue'      => 'Water leak under kitchen sink',
                    'action'     => 'Pipe joint replaced',
                    'follow_up'  => 'None required',
                ],
                'created_by'     => $admin->id,
            ]);
        }
    }
}
