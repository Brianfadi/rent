<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Property;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        // Create expense categories
        $categories = [
            ['name' => 'Repairs & Maintenance', 'description' => 'General repair and maintenance costs'],
            ['name' => 'Utilities',              'description' => 'Water, electricity and other utilities'],
            ['name' => 'Security',               'description' => 'Security personnel and equipment'],
            ['name' => 'Cleaning',               'description' => 'Cleaning and sanitation services'],
            ['name' => 'Insurance',              'description' => 'Property insurance premiums'],
            ['name' => 'Administrative',         'description' => 'Office and administrative expenses'],
        ];

        foreach ($categories as $cat) {
            ExpenseCategory::create($cat);
        }

        $properties     = Property::all();
        $repairCat      = ExpenseCategory::where('name', 'Repairs & Maintenance')->first();
        $utilityCat     = ExpenseCategory::where('name', 'Utilities')->first();
        $securityCat    = ExpenseCategory::where('name', 'Security')->first();
        $cleaningCat    = ExpenseCategory::where('name', 'Cleaning')->first();

        foreach ($properties as $property) {
            $expenses = [
                [
                    'expense_category_id' => $repairCat->id,
                    'amount'              => 15000,
                    'description'         => 'Plumbing repairs — blocked drainage',
                    'expense_date'        => now()->subMonths(2)->toDateString(),
                    'vendor'              => 'Nairobi Plumbers Ltd',
                    'payment_method'      => 'mpesa',
                ],
                [
                    'expense_category_id' => $utilityCat->id,
                    'amount'              => 8500,
                    'description'         => 'Common area electricity bill',
                    'expense_date'        => now()->subMonths(1)->toDateString(),
                    'vendor'              => 'Kenya Power',
                    'payment_method'      => 'bank_transfer',
                ],
                [
                    'expense_category_id' => $securityCat->id,
                    'amount'              => 20000,
                    'description'         => 'Monthly security guard service',
                    'expense_date'        => now()->subMonths(1)->toDateString(),
                    'vendor'              => 'SecureGuard Kenya',
                    'payment_method'      => 'bank_transfer',
                ],
                [
                    'expense_category_id' => $cleaningCat->id,
                    'amount'              => 5000,
                    'description'         => 'Monthly cleaning service — common areas',
                    'expense_date'        => now()->subMonths(1)->toDateString(),
                    'vendor'              => 'Clean Masters',
                    'payment_method'      => 'cash',
                ],
            ];

            foreach ($expenses as $expense) {
                Expense::create(array_merge($expense, ['property_id' => $property->id]));
            }
        }
    }
}
