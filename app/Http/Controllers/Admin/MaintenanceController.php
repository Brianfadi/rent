<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        $requests = MaintenanceRequest::with('unit.property', 'tenant', 'assignedTo')->latest()->paginate(10);
        return view('admin.maintenance.index', compact('requests'));
    }

    public function create()
    {
        $units = Unit::with('property')->get();
        $staff = User::whereIn('role', ['maintenance_staff', 'super_admin', 'property_manager'])->get();
        return view('admin.maintenance.create', compact('units', 'staff'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high,emergency',
            'assigned_to' => 'nullable|exists:users,id',
            'scheduled_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $data['status'] = 'pending';
        MaintenanceRequest::create($data);

        return redirect()->route('admin.maintenance.index')->with('success', 'Maintenance request created successfully.');
    }

    public function show(MaintenanceRequest $maintenance)
    {
        $maintenance->load('unit.property', 'tenant', 'assignedTo');
        return view('admin.maintenance.show', compact('maintenance'));
    }

    public function edit(MaintenanceRequest $maintenance)
    {
        $units = Unit::with('property')->get();
        $staff = User::whereIn('role', ['maintenance_staff', 'super_admin', 'property_manager'])->get();
        return view('admin.maintenance.edit', compact('maintenance', 'units', 'staff'));
    }

    public function update(Request $request, MaintenanceRequest $maintenance)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'priority' => 'required|in:low,medium,high,emergency',
            'assigned_to' => 'nullable|exists:users,id',
            'cost' => 'nullable|numeric|min:0',
            'scheduled_date' => 'nullable|date',
            'completed_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        if ($data['status'] === 'completed' && !$maintenance->completed_date) {
            $data['completed_date'] = now();
        }

        $maintenance->update($data);
        return redirect()->route('admin.maintenance.index')->with('success', 'Maintenance request updated successfully.');
    }

    public function destroy(MaintenanceRequest $maintenance)
    {
        $maintenance->delete();
        return redirect()->route('admin.maintenance.index')->with('success', 'Maintenance request deleted.');
    }

    public function pending()
    {
        $requests = MaintenanceRequest::with('unit.property', 'tenant')->where('status', 'pending')->latest()->paginate(10);
        return view('admin.maintenance.index', compact('requests'))->with('filter', 'pending');
    }

    public function completed()
    {
        $requests = MaintenanceRequest::with('unit.property', 'tenant')->where('status', 'completed')->latest()->paginate(10);
        return view('admin.maintenance.index', compact('requests'))->with('filter', 'completed');
    }
}
