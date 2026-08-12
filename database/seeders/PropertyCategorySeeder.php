<?php

namespace Database\Seeders;

use App\Models\PropertyCategory;
use Illuminate\Database\Seeder;

class PropertyCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Residential',  'slug' => 'residential',  'description' => 'Houses, apartments and other residential properties'],
            ['name' => 'Commercial',   'slug' => 'commercial',   'description' => 'Office spaces, shops and commercial buildings'],
            ['name' => 'Industrial',   'slug' => 'industrial',   'description' => 'Warehouses, factories and industrial units'],
            ['name' => 'Mixed Use',    'slug' => 'mixed-use',    'description' => 'Properties combining residential and commercial use'],
            ['name' => 'Student',      'slug' => 'student',      'description' => 'Student accommodation and hostels'],
        ];

        foreach ($categories as $category) {
            PropertyCategory::create($category);
        }
    }
}
