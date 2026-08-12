<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inspection;
use App\Models\Property;
use App\Models\Unit;
use App\Models\Tenant;
use Illuminate\Http\Request;

class InspectionController extends Controller
{
    public function index()
    {
        $inspections = Inspection::with(['property', 'unit', 'tenant'])->latest()->paginate(15);
        return view('admin.inspections.index', compact('inspections'));
    }

    public function create()
    {
        $properties = Property::all();
        $units = Unit::with('property')->get();
        $tenants = Tenant::all();
        return view('admin.inspections.create', compact('properties', 'units', 'tenants'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'unit_id' => 'nullable|exists:units,id',
            'tenant_id' => 'nullable|exists:tenants,id',
            'inspector_name' => 'required|max:255',
            'type' => 'required|in:move_in,move_out,routine,emergency,other',
            'scheduled_date' => 'required|date',
            'notes' => 'nullable',
            'images' => 'nullable|array',
        ]);

        $data['created_by'] = auth()->id();
        Inspection::create($data);

        return redirect()->route('admin.inspections.index')->with('success', 'Inspection created successfully.');
    }

    public function show(Inspection $inspection)
    {
        $inspection->load(['property', 'unit', 'tenant', 'creator']);
        return view('admin.inspections.show', compact('inspection'));
    }

    public function edit(Inspection $inspection)
    {
        $properties = Property::all();
        $units = Unit::with('property')->get();
        $tenants = Tenant::all();
        return view('admin.inspections.edit', compact('inspection', 'properties', 'units', 'tenants'));
    }

    public function update(Request $request, Inspection $inspection)
    {
        $data = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'unit_id' => 'nullable|exists:units,id',
            'tenant_id' => 'nullable|exists:tenants,id',
            'inspector_name' => 'required|max:255',
            'type' => 'required|in:move_in,move_out,routine,emergency,other',
            'scheduled_date' => 'required|date',
            'notes' => 'nullable',
            'images' => 'nullable|array',
        ]);

        $inspection->update($data);

        return redirect()->route('admin.inspections.index')->with('success', 'Inspection updated successfully.');
    }

    public function destroy(Inspection $inspection)
    {
        $inspection->delete();
        return redirect()->back()->with('success', 'Inspection deleted.');
    }
}
