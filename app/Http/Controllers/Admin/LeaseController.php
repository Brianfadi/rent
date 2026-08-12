<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lease;
use App\Models\Tenant;
use App\Models\Unit;
use Illuminate\Http\Request;

class LeaseController extends Controller
{
    public function index()
    {
        $leases = Lease::with('tenant', 'unit.property')->latest()->paginate(10);
        return view('admin.leases.index', compact('leases'));
    }

    public function create()
    {
        $tenants = Tenant::where('is_active', true)->get();
        $units = Unit::where('status', 'vacant')->with('property')->get();
        return view('admin.leases.create', compact('tenants', 'units'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'unit_id' => 'required|exists:units,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'rent_amount' => 'required|numeric|min:0',
            'deposit_amount' => 'required|numeric|min:0',
            'deposit_paid' => 'boolean',
            'terms' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $data['deposit_paid'] = $request->boolean('deposit_paid');
        $data['status'] = 'active';

        Lease::create($data);

        // Mark unit as occupied
        Unit::where('id', $data['unit_id'])->update(['status' => 'occupied']);

        return redirect()->route('admin.leases.index')->with('success', 'Lease created successfully.');
    }

    public function show(Lease $lease)
    {
        $lease->load('tenant', 'unit.property', 'invoices.payments');
        return view('admin.leases.show', compact('lease'));
    }

    public function edit(Lease $lease)
    {
        $tenants = Tenant::where('is_active', true)->get();
        $units = Unit::with('property')->get();
        return view('admin.leases.edit', compact('lease', 'tenants', 'units'));
    }

    public function update(Request $request, Lease $lease)
    {
        $data = $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'unit_id' => 'required|exists:units,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'rent_amount' => 'required|numeric|min:0',
            'deposit_amount' => 'required|numeric|min:0',
            'deposit_paid' => 'boolean',
            'status' => 'required|in:active,expired,terminated',
            'terms' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $data['deposit_paid'] = $request->boolean('deposit_paid');
        $lease->update($data);

        // Update unit status based on lease status
        if (in_array($data['status'], ['expired', 'terminated'])) {
            Unit::where('id', $lease->unit_id)->update(['status' => 'vacant']);
        } elseif ($data['status'] === 'active') {
            Unit::where('id', $lease->unit_id)->update(['status' => 'occupied']);
        }

        return redirect()->route('admin.leases.index')->with('success', 'Lease updated successfully.');
    }

    public function destroy(Lease $lease)
    {
        Unit::where('id', $lease->unit_id)->update(['status' => 'vacant']);
        $lease->delete();
        return redirect()->route('admin.leases.index')->with('success', 'Lease deleted successfully.');
    }

    public function active()
    {
        $leases = Lease::with('tenant', 'unit.property')->where('status', 'active')->latest()->paginate(10);
        return view('admin.leases.index', compact('leases'))->with('filter', 'active');
    }

    public function expired()
    {
        $leases = Lease::with('tenant', 'unit.property')->where('status', 'expired')->latest()->paginate(10);
        return view('admin.leases.index', compact('leases'))->with('filter', 'expired');
    }
}
