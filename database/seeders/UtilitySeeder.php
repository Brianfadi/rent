<?php

namespace Database\Seeders;

use App\Models\Lease;
use App\Models\Utility;
use Illuminate\Database\Seeder;

class UtilitySeeder extends Seeder
{
    public function run(): void
    {
        $activeLeases = Lease::where('status', 'active')->get();

        foreach ($activeLeases as $lease) {
            $bills = [
                [
                    'type'        => 'water',
                    'amount'      => 800,
                    'bill_period' => now()->subMonth()->format('F Y'),
                    'due_date'    => now()->subMonth()->endOfMonth()->toDateString(),
                    'status'      => 'paid',
                ],
                [
                    'type'        => 'electricity',
                    'amount'      => 1500,
                    'bill_period' => now()->subMonth()->format('F Y'),
                    'due_date'    => now()->subMonth()->endOfMonth()->toDateString(),
                    'status'      => 'paid',
                ],
                [
                    'type'        => 'water',
                    'amount'      => 850,
                    'bill_period' => now()->format('F Y'),
                    'due_date'    => now()->endOfMonth()->toDateString(),
                    'status'      => 'pending',
                ],
                [
                    'type'        => 'garbage',
                    'amount'      => 300,
                    'bill_period' => now()->format('F Y'),
                    'due_date'    => now()->endOfMonth()->toDateString(),
                    'status'      => 'pending',
                ],
            ];

            foreach ($bills as $bill) {
                Utility::create(array_merge($bill, [
                    'unit_id'   => $lease->unit_id,
                    'tenant_id' => $lease->tenant_id,
                ]));
            }
        }
    }
}
