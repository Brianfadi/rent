<?php

namespace Database\Seeders;

use App\Models\Lease;
use App\Models\LeaseRenewalRequest;
use Illuminate\Database\Seeder;

class LeaseRenewalSeeder extends Seeder
{
    public function run(): void
    {
        $leases = Lease::where('status', 'active')->get();

        if ($leases->count() < 1) {
            return;
        }

        // Approved renewal
        LeaseRenewalRequest::create([
            'lease_id'               => $leases->first()->id,
            'tenant_id'              => $leases->first()->tenant_id,
            'requested_new_end_date' => now()->addYear()->toDateString(),
            'proposed_rent_amount'   => $leases->first()->rent_amount * 1.05, // 5% increase
            'notes'                  => 'I would like to renew my lease for another year.',
            'status'                 => 'approved',
            'admin_notes'            => 'Renewal approved. New rent adjusted by 5% as per agreement.',
        ]);

        // Pending renewal
        if ($leases->count() >= 2) {
            LeaseRenewalRequest::create([
                'lease_id'               => $leases[1]->id,
                'tenant_id'              => $leases[1]->tenant_id,
                'requested_new_end_date' => now()->addMonths(12)->toDateString(),
                'proposed_rent_amount'   => null,
                'notes'                  => 'Requesting lease renewal. Happy with current rent amount.',
                'status'                 => 'pending',
                'admin_notes'            => null,
            ]);
        }
    }
}
