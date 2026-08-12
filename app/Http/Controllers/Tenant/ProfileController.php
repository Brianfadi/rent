<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        $tenant = Auth::user()->tenant;
        if (!$tenant) return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        return view('tenant.profile.show', compact('tenant'));
    }

    public function edit()
    {
        $tenant = Auth::user()->tenant;
        if (!$tenant) return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        return view('tenant.profile.edit', compact('tenant'));
    }

    public function update(Request $request)
    {
        $tenant = Auth::user()->tenant;
        if (!$tenant) return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');

        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
        ]);

        $tenant->update($data);

        if ($tenant->user) {
            $tenant->user->update([
                'name' => $data['first_name'] . ' ' . $data['last_name'],
                'phone' => $data['phone'],
            ]);
        }

        return redirect()->route('tenant.profile.show')->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        Auth::user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully.');
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate(['photo' => 'required|image|max:2048']);

        $path = $request->file('photo')->store('tenant-photos', 'public');
        Auth::user()->update(['avatar' => $path]);

        return back()->with('success', 'Profile photo updated.');
    }
}
