<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $admin        = User::where('role', 'super_admin')->first();
        $tenantUsers  = User::where('role', 'tenant')->get();

        // Admin notifications
        Notification::create([
            'user_id' => $admin->id,
            'type'    => 'system',
            'title'   => 'New maintenance request',
            'message' => 'A new maintenance request has been submitted for unit B01.',
            'is_read' => false,
            'sent_at' => now()->subHours(2),
        ]);

        Notification::create([
            'user_id' => $admin->id,
            'type'    => 'system',
            'title'   => 'Lease expiring soon',
            'message' => '3 leases are due to expire within the next 30 days.',
            'is_read' => true,
            'sent_at' => now()->subDay(),
        ]);

        // Tenant notifications
        foreach ($tenantUsers->take(4) as $user) {
            Notification::create([
                'user_id' => $user->id,
                'type'    => 'system',
                'title'   => 'Invoice generated',
                'message' => 'Your monthly rent invoice has been generated. Please make payment before the due date.',
                'is_read' => false,
                'sent_at' => now()->subHours(1),
            ]);

            Notification::create([
                'user_id' => $user->id,
                'type'    => 'email',
                'title'   => 'Payment received',
                'message' => 'Your rent payment for last month has been received and recorded. Thank you.',
                'is_read' => true,
                'sent_at' => now()->subDays(5),
            ]);
        }
    }
}
