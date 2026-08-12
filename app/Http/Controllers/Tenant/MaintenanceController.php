<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceController extends Controller
{
    public function create()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        return view('tenant.maintenance.create');
    }

    public function store(Request $request)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $activeLease = $tenant->activeLease()->with('unit')->first();

        if (!$activeLease || !$activeLease->unit) {
            return back()->with('error', 'No active lease or unit found.');
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,emergency',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        ]);

        $imagePaths = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('maintenance-images', 'public');
            }
        }

        MaintenanceRequest::create([
            'unit_id' => $activeLease->unit->id,
            'tenant_id' => $tenant->id,
            'title' => $data['title'],
            'description' => $data['description'],
            'priority' => $data['priority'],
            'status' => 'pending',
            'images' => $imagePaths,
        ]);

        return redirect()->route('tenant.maintenance.index')->with('success', 'Maintenance request submitted successfully.');
    }

    public function index()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $requests = $tenant->maintenanceRequests()
            ->with('unit')
            ->latest()
            ->paginate(15);

        return view('tenant.maintenance.index', compact('requests'));
    }

    public function show(MaintenanceRequest $request)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant || $request->tenant_id !== $tenant->id) {
            abort(403, 'Unauthorized access to this maintenance request.');
        }

        $request->load('unit');

        return view('tenant.maintenance.show', compact('request'));
    }

    public function addComment(Request $httpRequest, MaintenanceRequest $request)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant || $request->tenant_id !== $tenant->id) {
            abort(403, 'Unauthorized access to this maintenance request.');
        }

        $data = $httpRequest->validate([
            'comment' => 'required|string|max:2000',
        ]);

        $existingNotes = $request->notes ? $request->notes . "\n\n" : '';

        $request->update([
            'notes' => $existingNotes . '[' . now()->format('Y-m-d H:i') . '] ' . $data['comment'],
        ]);

        return back()->with('success', 'Comment added successfully.');
    }
}
