<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Lease;
use App\Models\LeaseRenewalRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaseController extends Controller
{
    public function index()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $leases = $tenant->leases()->with('unit.property')->latest()->get();

        return view('tenant.leases.index', compact('leases'));
    }

    public function show(Lease $lease)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        if ($lease->tenant_id !== $tenant->id) {
            return redirect()->route('tenant.leases.index')->with('error', 'Lease not found.');
        }

        $lease->load('unit.property', 'invoices');

        return view('tenant.leases.show', compact('lease'));
    }

    public function renew()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $lease = $tenant->activeLease()->with('unit.property')->first();

        if (!$lease) {
            return redirect()->route('tenant.leases.index')->with('error', 'No active lease to renew.');
        }

        return view('tenant.leases.renew', compact('lease'));
    }

    public function submitRenewal(Request $request)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $lease = $tenant->activeLease()->first();

        if (!$lease) {
            return redirect()->route('tenant.leases.index')->with('error', 'No active lease to renew.');
        }

        $data = $request->validate([
            'proposed_rent_amount' => 'required|numeric|min:0',
            'requested_new_end_date' => 'required|date|after:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        LeaseRenewalRequest::create([
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'proposed_rent_amount' => $data['proposed_rent_amount'],
            'requested_new_end_date' => $data['requested_new_end_date'],
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('tenant.leases.index')->with('success', 'Renewal request submitted successfully.');
    }
}
