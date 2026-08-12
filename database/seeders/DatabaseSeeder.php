<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Core users
            AdminUserSeeder::class,

            // Property structure
            PropertyCategorySeeder::class,
            PropertySeeder::class,
            UnitSeeder::class,

            // Tenants (also creates user accounts)
            TenantSeeder::class,

            // Leases (depends on units + tenants)
            LeaseSeeder::class,

            // Financials (depend on leases)
            InvoiceAndPaymentSeeder::class,
            ExpenseSeeder::class,
            UtilitySeeder::class,

            // Operations
            MaintenanceSeeder::class,
            InspectionSeeder::class,
            LeaseRenewalSeeder::class,
            MoveOutSeeder::class,

            // Communication
            SupportTicketSeeder::class,
            ComplaintSeeder::class,
            MessageSeeder::class,
            VisitorSeeder::class,

            // System
            NotificationSeeder::class,
            ActivityLogSeeder::class,
        ]);
    }
}
