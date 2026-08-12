<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::withCount('units')->latest()->paginate(10);
        return view('admin.properties.index', compact('properties'));
    }

    public function create()
    {
        $categories = PropertyCategory::all();
        $owners = User::whereIn('role', ['super_admin', 'property_owner'])->get();
        return view('admin.properties.create', compact('categories', 'owners'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'property_code' => 'nullable|string|max:50|unique:properties,property_code',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'property_type' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|max:2048',
            'images' => 'nullable|array',
            'images.*' => 'image|max:2048',
            'amenities' => 'nullable|array',
            'google_map_location' => 'nullable|string|max:500',
            'owner_id' => 'nullable|exists:users,id',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('properties', 'public');
        }

        if ($request->hasFile('images')) {
            $paths = [];
            foreach ($request->file('images') as $img) {
                $paths[] = $img->store('properties', 'public');
            }
            $data['images'] = $paths;
        }

        if (empty($data['property_code'])) {
            $data['property_code'] = 'PRP-' . strtoupper(Str::random(6));
        }

        $data['created_by'] = auth()->id();
        Property::create($data);

        return redirect()->route('admin.properties.index')->with('success', 'Property created successfully.');
    }

    public function show(Property $property)
    {
        $property->load('units', 'creator', 'owner', 'inspections');
        return view('admin.properties.show', compact('property'));
    }

    public function edit(Property $property)
    {
        $categories = PropertyCategory::all();
        $owners = User::whereIn('role', ['super_admin', 'property_owner'])->get();
        return view('admin.properties.edit', compact('property', 'categories', 'owners'));
    }

    public function update(Request $request, Property $property)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'property_code' => 'nullable|string|max:50|unique:properties,property_code,' . $property->id,
            'description' => 'nullable|string',
            'address' => 'required|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'property_type' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|max:2048',
            'images' => 'nullable|array',
            'images.*' => 'image|max:2048',
            'amenities' => 'nullable|array',
            'google_map_location' => 'nullable|string|max:500',
            'owner_id' => 'nullable|exists:users,id',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('properties', 'public');
        }

        if ($request->hasFile('images')) {
            $paths = $property->images ?? [];
            foreach ($request->file('images') as $img) {
                $paths[] = $img->store('properties', 'public');
            }
            $data['images'] = $paths;
        }

        $property->update($data);

        return redirect()->route('admin.properties.index')->with('success', 'Property updated successfully.');
    }

    public function destroy(Property $property)
    {
        $property->delete();
        return redirect()->route('admin.properties.index')->with('success', 'Property deleted successfully.');
    }
}
