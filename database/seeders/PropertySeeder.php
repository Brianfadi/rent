<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'super_admin')->first();

        $properties = [
            [
                'name'          => 'Sunrise Apartments',
                'property_code' => 'PROP-001',
                'description'   => 'A modern residential complex with 20 units in the heart of Nairobi.',
                'address'       => '14 Ngong Road',
                'city'          => 'Nairobi',
                'state'         => 'Nairobi County',
                'zip'           => '00100',
                'country'       => 'Kenya',
                'category'      => 'residential',
                'property_type' => 'apartment',
                'status'        => 'active',
                'amenities'     => ['parking', 'security', 'water', 'backup_generator'],
                'created_by'    => $admin->id,
                'owner_id'      => $admin->id,
            ],
            [
                'name'          => 'Westlands Business Park',
                'property_code' => 'PROP-002',
                'description'   => 'Prime commercial office space in Westlands.',
                'address'       => '7 Waiyaki Way',
                'city'          => 'Nairobi',
                'state'         => 'Nairobi County',
                'zip'           => '00800',
                'country'       => 'Kenya',
                'category'      => 'commercial',
                'property_type' => 'office',
                'status'        => 'active',
                'amenities'     => ['parking', 'lift', 'security', 'fibre_internet'],
                'created_by'    => $admin->id,
                'owner_id'      => $admin->id,
            ],
            [
                'name'          => 'Green Valley Estate',
                'property_code' => 'PROP-003',
                'description'   => 'A quiet residential estate with garden units in Karen.',
                'address'       => '22 Karen Road',
                'city'          => 'Nairobi',
                'state'         => 'Nairobi County',
                'zip'           => '00502',
                'country'       => 'Kenya',
                'category'      => 'residential',
                'property_type' => 'townhouse',
                'status'        => 'active',
                'amenities'     => ['parking', 'garden', 'security', 'water', 'borehole'],
                'created_by'    => $admin->id,
                'owner_id'      => $admin->id,
            ],
        ];

        foreach ($properties as $property) {
            Property::create($property);
        }
    }
}
