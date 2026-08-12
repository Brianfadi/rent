<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\MoveOutRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MoveOutController extends Controller
{
    public function create()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        return view('tenant.moveout.create');
    }

    public function store(Request $request)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $lease = $tenant->activeLease()->first();

        if (!$lease) {
            return redirect()->route('tenant.moveout.create')->with('error', 'No active lease found.');
        }

        $data = $request->validate([
            'requested_move_out_date' => 'required|date|after:today',
            'reason' => 'required|string|max:2000',
        ]);

        MoveOutRequest::create([
            'tenant_id' => $tenant->id,
            'lease_id' => $lease->id,
            'requested_move_out_date' => $data['requested_move_out_date'],
            'reason' => $data['reason'],
            'status' => 'pending',
        ]);

        return redirect()->route('tenant.moveout.status')->with('success', 'Move-out request submitted successfully.');
    }

    public function status()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $requests = $tenant->moveOutRequests()->with('lease')->latest()->get();

        return view('tenant.moveout.status', compact('requests'));
    }
}
