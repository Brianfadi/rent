<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Utility;
use App\Models\Unit;
use App\Models\Tenant;
use Illuminate\Http\Request;

class UtilityController extends Controller
{
    public function index()
    {
        $utilities = Utility::with('unit', 'tenant')->latest()->paginate(15);
        return view('admin.utilities.index', compact('utilities'));
    }

    public function create()
    {
        $units = Unit::with('property')->get();
        $tenants = Tenant::where('is_active', true)->get();
        return view('admin.utilities.create', compact('units', 'tenants'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'tenant_id' => 'nullable|exists:tenants,id',
            'type' => 'required|in:water,electricity,gas,internet,other',
            'amount' => 'required|numeric|min:0',
            'bill_period' => 'required|string|max:50',
            'due_date' => 'nullable|date',
            'status' => 'in:pending,paid,overdue',
            'notes' => 'nullable|string',
        ]);

        if (!isset($data['status'])) {
            $data['status'] = 'pending';
        }

        Utility::create($data);

        return redirect()->route('admin.utilities.index')->with('success', 'Utility bill created successfully.');
    }

    public function show(Utility $utility)
    {
        $utility->load('unit.property', 'tenant');
        return view('admin.utilities.show', compact('utility'));
    }

    public function edit(Utility $utility)
    {
        $units = Unit::with('property')->get();
        $tenants = Tenant::where('is_active', true)->get();
        return view('admin.utilities.edit', compact('utility', 'units', 'tenants'));
    }

    public function update(Request $request, Utility $utility)
    {
        $data = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'tenant_id' => 'nullable|exists:tenants,id',
            'type' => 'required|in:water,electricity,gas,internet,other',
            'amount' => 'required|numeric|min:0',
            'bill_period' => 'required|string|max:50',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,paid,overdue',
            'notes' => 'nullable|string',
        ]);

        $utility->update($data);

        return redirect()->route('admin.utilities.index')->with('success', 'Utility bill updated successfully.');
    }

    public function destroy(Utility $utility)
    {
        $utility->delete();
        return redirect()->route('admin.utilities.index')->with('success', 'Utility bill deleted.');
    }
}
