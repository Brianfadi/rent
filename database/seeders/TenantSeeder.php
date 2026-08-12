<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = [
            [
                'first_name'             => 'Alice',
                'last_name'              => 'Wanjiku',
                'email'                  => 'alice.wanjiku@example.com',
                'phone'                  => '+254711000001',
                'id_number'              => 'ID-10000001',
                'id_type'                => 'national_id',
                'gender'                 => 'female',
                'date_of_birth'          => '1992-03-15',
                'occupation'             => 'Software Engineer',
                'employer_name'          => 'TechCorp Kenya',
                'employer_phone'         => '+254720000010',
                'emergency_contact_name' => 'Peter Wanjiku',
                'emergency_contact_phone'=> '+254722000001',
            ],
            [
                'first_name'             => 'Brian',
                'last_name'              => 'Otieno',
                'email'                  => 'brian.otieno@example.com',
                'phone'                  => '+254711000002',
                'id_number'              => 'ID-10000002',
                'id_type'                => 'national_id',
                'gender'                 => 'male',
                'date_of_birth'          => '1988-07-22',
                'occupation'             => 'Accountant',
                'employer_name'          => 'Nairobi Finance Ltd',
                'employer_phone'         => '+254720000011',
                'emergency_contact_name' => 'Grace Otieno',
                'emergency_contact_phone'=> '+254722000002',
            ],
            [
                'first_name'             => 'Carol',
                'last_name'              => 'Muthoni',
                'email'                  => 'carol.muthoni@example.com',
                'phone'                  => '+254711000003',
                'id_number'              => 'ID-10000003',
                'id_type'                => 'national_id',
                'gender'                 => 'female',
                'date_of_birth'          => '1995-11-05',
                'occupation'             => 'Teacher',
                'employer_name'          => 'Nairobi Primary School',
                'employer_phone'         => '+254720000012',
                'emergency_contact_name' => 'James Muthoni',
                'emergency_contact_phone'=> '+254722000003',
            ],
            [
                'first_name'             => 'David',
                'last_name'              => 'Kamau',
                'email'                  => 'david.kamau@example.com',
                'phone'                  => '+254711000004',
                'id_number'              => 'ID-10000004',
                'id_type'                => 'national_id',
                'gender'                 => 'male',
                'date_of_birth'          => '1990-01-30',
                'occupation'             => 'Business Owner',
                'employer_name'          => 'Kamau Enterprises',
                'employer_phone'         => '+254720000013',
                'emergency_contact_name' => 'Mary Kamau',
                'emergency_contact_phone'=> '+254722000004',
            ],
            [
                'first_name'             => 'Evelyn',
                'last_name'              => 'Achieng',
                'email'                  => 'evelyn.achieng@example.com',
                'phone'                  => '+254711000005',
                'id_number'              => 'ID-10000005',
                'id_type'                => 'national_id',
                'gender'                 => 'female',
                'date_of_birth'          => '1993-06-18',
                'occupation'             => 'Nurse',
                'employer_name'          => 'Nairobi Hospital',
                'employer_phone'         => '+254720000014',
                'emergency_contact_name' => 'Tom Achieng',
                'emergency_contact_phone'=> '+254722000005',
            ],
            [
                'first_name'             => 'Frank',
                'last_name'              => 'Njoroge',
                'email'                  => 'frank.njoroge@example.com',
                'phone'                  => '+254711000006',
                'id_number'              => 'ID-10000006',
                'id_type'                => 'national_id',
                'gender'                 => 'male',
                'date_of_birth'          => '1985-09-12',
                'occupation'             => 'Lawyer',
                'employer_name'          => 'Njoroge & Associates',
                'employer_phone'         => '+254720000015',
                'emergency_contact_name' => 'Ruth Njoroge',
                'emergency_contact_phone'=> '+254722000006',
            ],
        ];

        foreach ($tenants as $tenantData) {
            // Create a user account for each tenant
            $user = User::create([
                'name'              => $tenantData['first_name'] . ' ' . $tenantData['last_name'],
                'email'             => $tenantData['email'],
                'password'          => Hash::make('password'),
                'role'              => 'tenant',
                'phone'             => $tenantData['phone'],
                'is_active'         => true,
                'email_verified_at' => now(),
            ]);

            Tenant::create(array_merge($tenantData, [
                'user_id'   => $user->id,
                'is_active' => true,
            ]));
        }
    }
}
