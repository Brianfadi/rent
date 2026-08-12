<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function index()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $complaints = $tenant->complaints()->latest()->get();

        return view('tenant.complaints.index', compact('complaints'));
    }

    public function create()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        return view('tenant.complaints.create');
    }

    public function store(Request $request)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $data = $request->validate([
            'type' => 'required|in:complaint,suggestion',
            'subject' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
        ]);

        Complaint::create([
            'tenant_id' => $tenant->id,
            'type' => $data['type'],
            'subject' => $data['subject'],
            'description' => $data['description'],
        ]);

        return redirect()->route('tenant.complaints.index')->with('success', 'Complaint submitted successfully.');
    }
}
