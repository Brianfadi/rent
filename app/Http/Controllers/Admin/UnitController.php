<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::with('property')->latest()->paginate(10);
        return view('admin.units.index', compact('units'));
    }

    public function create()
    {
        $properties = Property::where('status', 'active')->get();
        return view('admin.units.create', compact('properties'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'unit_number' => 'required|string|max:255',
            'unit_type' => 'required|in:bedsitter,studio,1_bedroom,2_bedroom,3_bedroom,4_bedroom,commercial,other',
            'rent_amount' => 'required|numeric|min:0',
            'deposit_amount' => 'required|numeric|min:0',
            'status' => 'required|in:vacant,occupied,maintenance',
            'floor' => 'nullable|integer',
            'size_sqm' => 'nullable|numeric|min:0',
            'features' => 'nullable|string',
            'amenities' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $data['features'] = $request->features ? explode(',', $request->features) : null;
        $data['amenities'] = $request->amenities ? explode(',', $request->amenities) : null;

        Unit::create($data);

        return redirect()->route('admin.units.index')->with('success', 'Unit created successfully.');
    }

    public function show(Unit $unit)
    {
        $unit->load('property', 'currentLease.tenant');
        return view('admin.units.show', compact('unit'));
    }

    public function edit(Unit $unit)
    {
        $properties = Property::where('status', 'active')->get();
        return view('admin.units.edit', compact('unit', 'properties'));
    }

    public function update(Request $request, Unit $unit)
    {
        $data = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'unit_number' => 'required|string|max:255',
            'unit_type' => 'required|in:bedsitter,studio,1_bedroom,2_bedroom,3_bedroom,4_bedroom,commercial,other',
            'rent_amount' => 'required|numeric|min:0',
            'deposit_amount' => 'required|numeric|min:0',
            'status' => 'required|in:vacant,occupied,maintenance',
            'floor' => 'nullable|integer',
            'size_sqm' => 'nullable|numeric|min:0',
            'features' => 'nullable|string',
            'amenities' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $data['features'] = $request->features ? explode(',', $request->features) : null;
        $data['amenities'] = $request->amenities ? explode(',', $request->amenities) : null;

        $unit->update($data);

        return redirect()->route('admin.units.index')->with('success', 'Unit updated successfully.');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();
        return redirect()->route('admin.units.index')->with('success', 'Unit deleted successfully.');
    }

    public function vacant()
    {
        $units = Unit::with('property')->where('status', 'vacant')->latest()->paginate(10);
        return view('admin.units.index', compact('units'))->with('filter', 'vacant');
    }

    public function occupied()
    {
        $units = Unit::with('property')->where('status', 'occupied')->latest()->paginate(10);
        return view('admin.units.index', compact('units'))->with('filter', 'occupied');
    }
}
