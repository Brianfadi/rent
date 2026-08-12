<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $sunrise  = Property::where('property_code', 'PROP-001')->first();
        $westlands = Property::where('property_code', 'PROP-002')->first();
        $greenValley = Property::where('property_code', 'PROP-003')->first();

        // Sunrise Apartments — mix of unit types
        $sunriseUnits = [
            ['unit_number' => 'A01', 'unit_type' => 'bedsitter',  'rent_amount' => 8000,  'deposit_amount' => 16000, 'floor' => 0, 'size_sqm' => 20, 'status' => 'occupied'],
            ['unit_number' => 'A02', 'unit_type' => 'studio',     'rent_amount' => 12000, 'deposit_amount' => 24000, 'floor' => 0, 'size_sqm' => 30, 'status' => 'occupied'],
            ['unit_number' => 'A03', 'unit_type' => '1_bedroom',  'rent_amount' => 18000, 'deposit_amount' => 36000, 'floor' => 0, 'size_sqm' => 45, 'status' => 'occupied'],
            ['unit_number' => 'B01', 'unit_type' => '1_bedroom',  'rent_amount' => 18000, 'deposit_amount' => 36000, 'floor' => 1, 'size_sqm' => 45, 'status' => 'occupied'],
            ['unit_number' => 'B02', 'unit_type' => '2_bedroom',  'rent_amount' => 28000, 'deposit_amount' => 56000, 'floor' => 1, 'size_sqm' => 65, 'status' => 'occupied'],
            ['unit_number' => 'B03', 'unit_type' => '2_bedroom',  'rent_amount' => 28000, 'deposit_amount' => 56000, 'floor' => 1, 'size_sqm' => 65, 'status' => 'vacant'],
            ['unit_number' => 'C01', 'unit_type' => '3_bedroom',  'rent_amount' => 40000, 'deposit_amount' => 80000, 'floor' => 2, 'size_sqm' => 90, 'status' => 'vacant'],
            ['unit_number' => 'C02', 'unit_type' => 'bedsitter',  'rent_amount' => 8000,  'deposit_amount' => 16000, 'floor' => 2, 'size_sqm' => 20, 'status' => 'maintenance'],
        ];

        foreach ($sunriseUnits as $unit) {
            $sunrise->units()->create(array_merge($unit, [
                'amenities' => ['wifi', 'water'],
                'features'  => ['tiled_floor', 'fitted_kitchen'],
            ]));
        }

        // Westlands Business Park — commercial units
        $westlandsUnits = [
            ['unit_number' => 'GF-01', 'unit_type' => 'commercial', 'rent_amount' => 60000,  'deposit_amount' => 120000, 'floor' => 0, 'size_sqm' => 80,  'status' => 'occupied'],
            ['unit_number' => 'GF-02', 'unit_type' => 'commercial', 'rent_amount' => 60000,  'deposit_amount' => 120000, 'floor' => 0, 'size_sqm' => 80,  'status' => 'vacant'],
            ['unit_number' => '1F-01', 'unit_type' => 'commercial', 'rent_amount' => 75000,  'deposit_amount' => 150000, 'floor' => 1, 'size_sqm' => 100, 'status' => 'occupied'],
        ];

        foreach ($westlandsUnits as $unit) {
            $westlands->units()->create(array_merge($unit, [
                'amenities' => ['fibre_internet', 'backup_power'],
                'features'  => ['open_plan', 'boardroom'],
            ]));
        }

        // Green Valley Estate — townhouses
        $greenValleyUnits = [
            ['unit_number' => 'T1', 'unit_type' => '3_bedroom', 'rent_amount' => 55000, 'deposit_amount' => 110000, 'floor' => 0, 'size_sqm' => 140, 'status' => 'occupied'],
            ['unit_number' => 'T2', 'unit_type' => '3_bedroom', 'rent_amount' => 55000, 'deposit_amount' => 110000, 'floor' => 0, 'size_sqm' => 140, 'status' => 'vacant'],
            ['unit_number' => 'T3', 'unit_type' => '4_bedroom', 'rent_amount' => 75000, 'deposit_amount' => 150000, 'floor' => 0, 'size_sqm' => 180, 'status' => 'occupied'],
        ];

        foreach ($greenValleyUnits as $unit) {
            $greenValley->units()->create(array_merge($unit, [
                'amenities' => ['garden', 'parking', 'water'],
                'features'  => ['ensuite', 'dsq'],
            ]));
        }
    }
}
