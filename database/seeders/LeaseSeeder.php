<?php

namespace Database\Seeders;

use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class LeaseSeeder extends Seeder
{
    public function run(): void
    {
        // Map occupied units to tenants in order
        $occupiedUnits = Unit::where('status', 'occupied')->get();
        $tenants       = Tenant::all();

        foreach ($occupiedUnits as $index => $unit) {
            $tenant = $tenants[$index] ?? $tenants->last();

            Lease::create([
                'unit_id'        => $unit->id,
                'tenant_id'      => $tenant->id,
                'start_date'     => now()->subMonths(6)->toDateString(),
                'end_date'       => now()->addMonths(6)->toDateString(),
                'rent_amount'    => $unit->rent_amount,
                'deposit_amount' => $unit->deposit_amount,
                'deposit_paid'   => true,
                'status'         => 'active',
                'terms'          => 'Standard tenancy agreement. Rent due on the 1st of every month. One month notice required for termination.',
            ]);
        }

        // One expired lease for history
        $firstUnit   = Unit::where('status', 'occupied')->first();
        $lastTenant  = $tenants->last();

        Lease::create([
            'unit_id'        => $firstUnit->id,
            'tenant_id'      => $lastTenant->id,
            'start_date'     => now()->subMonths(18)->toDateString(),
            'end_date'       => now()->subMonths(6)->toDateString(),
            'rent_amount'    => $firstUnit->rent_amount,
            'deposit_amount' => $firstUnit->deposit_amount,
            'deposit_paid'   => true,
            'status'         => 'expired',
            'terms'          => 'Previous tenancy agreement — expired.',
        ]);
    }
}
