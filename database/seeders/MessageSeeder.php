<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        $admin   = User::where('role', 'super_admin')->first();
        $tenants = User::where('role', 'tenant')->get();

        foreach ($tenants->take(3) as $tenant) {
            // Admin → Tenant
            Message::create([
                'sender_id'   => $admin->id,
                'receiver_id' => $tenant->id,
                'subject'     => 'Welcome to ' . config('app.name'),
                'message'     => 'Dear ' . $tenant->name . ', welcome to our rental management platform. You can use this portal to pay rent, raise maintenance requests, and communicate with management. Feel free to reach out if you need any assistance.',
                'is_read'     => true,
            ]);

            // Tenant → Admin
            Message::create([
                'sender_id'   => $tenant->id,
                'receiver_id' => $admin->id,
                'subject'     => 'Thank you',
                'message'     => 'Thank you for the warm welcome. The portal looks great. I will make use of it.',
                'is_read'     => false,
            ]);
        }

        // Broadcast / general notice
        Message::create([
            'sender_id'   => $admin->id,
            'receiver_id' => null,
            'subject'     => 'Scheduled water interruption',
            'message'     => 'Please be informed that there will be a scheduled water supply interruption on ' . now()->addDays(3)->format('D, d M Y') . ' from 8AM to 2PM for routine maintenance of the main supply line. Kindly store adequate water. We apologise for the inconvenience.',
            'is_read'     => false,
        ]);
    }
}
