<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PropertyCategoryController extends Controller
{
    public function index()
    {
        $categories = PropertyCategory::latest()->paginate(15);
        return view('admin.property-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.property-categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'image' => 'nullable|image|max:2048',
        ]);

        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('property-categories', 'public');
        }

        PropertyCategory::create($data);

        return redirect()->route('admin.property-categories.index')->with('success', 'Property category created successfully.');
    }

    public function show(PropertyCategory $propertyCategory)
    {
        $propertyCategory->loadCount('properties');
        return view('admin.property-categories.show', compact('propertyCategory'));
    }

    public function edit(PropertyCategory $propertyCategory)
    {
        return view('admin.property-categories.edit', compact('propertyCategory'));
    }

    public function update(Request $request, PropertyCategory $propertyCategory)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'image' => 'nullable|image|max:2048',
        ]);

        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('property-categories', 'public');
        }

        $propertyCategory->update($data);

        return redirect()->route('admin.property-categories.index')->with('success', 'Property category updated successfully.');
    }

    public function destroy(PropertyCategory $propertyCategory)
    {
        if ($propertyCategory->properties()->exists()) {
            return redirect()->route('admin.property-categories.index')->with('error', 'Cannot delete category with associated properties.');
        }

        $propertyCategory->delete();

        return redirect()->route('admin.property-categories.index')->with('success', 'Property category deleted successfully.');
    }
}
