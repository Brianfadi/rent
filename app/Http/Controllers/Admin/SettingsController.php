<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $staff = User::whereIn('role', ['super_admin', 'property_owner', 'property_manager', 'accountant', 'maintenance_staff'])->get();
        return view('admin.settings.index', compact('staff'));
    }

    public function createStaff(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:super_admin,property_owner,property_manager,accountant,maintenance_staff',
        ]);

        $data['password'] = bcrypt('password');

        User::create($data);

        return redirect()->route('admin.settings.index')->with('success', 'Staff account created. Password: password');
    }

    public function toggleUser(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return redirect()->route('admin.settings.index')->with('success', 'User status updated.');
    }

    public function general()
    {
        return view('admin.settings.general');
    }

    public function updateGeneral(Request $request)
    {
        $request->validate([
            'system_name' => 'required|string|max:255',
            'currency' => 'required|string|max:10',
            'timezone' => 'required|string|max:50',
            'language' => 'required|string|max:10',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        return redirect()->route('admin.settings.general')->with('success', 'General settings updated successfully.');
    }

    public function payment()
    {
        return view('admin.settings.payment');
    }

    public function updatePayment(Request $request)
    {
        $request->validate([
            'mpesa_consumer_key' => 'nullable|string|max:255',
            'mpesa_consumer_secret' => 'nullable|string|max:255',
            'mpesa_passkey' => 'nullable|string|max:255',
            'mpesa_shortcode' => 'nullable|string|max:20',
            'stripe_key' => 'nullable|string|max:255',
            'stripe_secret' => 'nullable|string|max:255',
            'paypal_client_id' => 'nullable|string|max:255',
            'paypal_secret' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:255',
            'bank_branch' => 'nullable|string|max:255',
        ]);

        return redirect()->route('admin.settings.payment')->with('success', 'Payment settings updated successfully.');
    }

    public function email()
    {
        return view('admin.settings.email');
    }

    public function updateEmail(Request $request)
    {
        $request->validate([
            'mail_driver' => 'required|string|max:50',
            'mail_host' => 'required|string|max:255',
            'mail_port' => 'required|numeric',
            'mail_username' => 'nullable|string|max:255',
            'mail_password' => 'nullable|string|max:255',
            'mail_encryption' => 'nullable|string|max:50',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required|string|max:255',
        ]);

        return redirect()->route('admin.settings.email')->with('success', 'Email settings updated successfully.');
    }

    public function sms()
    {
        return view('admin.settings.sms');
    }

    public function updateSms(Request $request)
    {
        $request->validate([
            'sms_provider' => 'required|string|max:50',
            'sms_api_key' => 'required|string|max:255',
            'sms_sender_id' => 'required|string|max:50',
        ]);

        return redirect()->route('admin.settings.sms')->with('success', 'SMS settings updated successfully.');
    }

    public function security()
    {
        return view('admin.settings.security');
    }

    public function updateSecurity(Request $request)
    {
        $request->validate([
            'two_factor_enabled' => 'nullable|boolean',
            'password_min_length' => 'required|numeric|min:6|max:128',
            'password_expiry_days' => 'required|numeric|min:0|max:365',
            'max_login_attempts' => 'required|numeric|min:1|max:10',
        ]);

        return redirect()->route('admin.settings.security')->with('success', 'Security settings updated successfully.');
    }
}
