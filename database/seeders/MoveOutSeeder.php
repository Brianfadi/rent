<?php

namespace Database\Seeders;

use App\Models\Lease;
use App\Models\MoveOutRequest;
use Illuminate\Database\Seeder;

class MoveOutSeeder extends Seeder
{
    public function run(): void
    {
        $leases = Lease::where('status', 'active')->get();

        if ($leases->count() < 3) {
            return;
        }

        // One approved move-out
        MoveOutRequest::create([
            'tenant_id'               => $leases[2]->tenant_id,
            'lease_id'                => $leases[2]->id,
            'requested_move_out_date' => now()->addDays(30)->toDateString(),
            'reason'                  => 'Relocating to another city for work.',
            'status'                  => 'approved',
            'admin_notes'             => 'Move-out approved. Please ensure unit is returned in good condition.',
            'inspection_completed'    => false,
            'deposit_refund_amount'   => $leases[2]->deposit_amount,
            'deposit_refunded'        => false,
        ]);

        // One pending move-out
        if ($leases->count() >= 4) {
            MoveOutRequest::create([
                'tenant_id'               => $leases[3]->tenant_id,
                'lease_id'                => $leases[3]->id,
                'requested_move_out_date' => now()->addDays(45)->toDateString(),
                'reason'                  => 'Purchasing own home.',
                'status'                  => 'pending',
                'admin_notes'             => null,
                'inspection_completed'    => false,
                'deposit_refund_amount'   => null,
                'deposit_refunded'        => false,
            ]);
        }
    }
}
