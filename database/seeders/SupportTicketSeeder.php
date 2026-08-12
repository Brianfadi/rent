<?php

namespace Database\Seeders;

use App\Models\SupportTicket;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class SupportTicketSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = Tenant::all();

        $tickets = [
            [
                'subject'     => 'Cannot access tenant portal',
                'description' => 'I am unable to log into the tenant portal. It keeps saying my password is wrong even after resetting.',
                'priority'    => 'high',
                'status'      => 'open',
                'admin_notes' => null,
            ],
            [
                'subject'     => 'Request for rent payment receipt',
                'description' => 'I paid my rent last month but I have not received a receipt. Please send it to my email.',
                'priority'    => 'medium',
                'status'      => 'in_progress',
                'admin_notes' => 'Receipt has been generated and will be emailed shortly.',
            ],
            [
                'subject'     => 'Noise complaint — neighbour',
                'description' => 'My neighbour in unit B02 plays loud music late at night. Please address this.',
                'priority'    => 'medium',
                'status'      => 'closed',
                'admin_notes' => 'Tenant in B02 has been notified about noise policy.',
            ],
            [
                'subject'     => 'Parking space query',
                'description' => 'I would like to know if an additional parking slot is available for rent.',
                'priority'    => 'low',
                'status'      => 'open',
                'admin_notes' => null,
            ],
        ];

        foreach ($tickets as $index => $ticket) {
            $tenant = $tenants[$index] ?? $tenants->first();
            SupportTicket::create(array_merge($ticket, ['tenant_id' => $tenant->id]));
        }
    }
}
