<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VisitorController extends Controller
{
    public function index()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $visitors = $tenant->visitors()->latest()->get();

        return view('tenant.visitors.index', compact('visitors'));
    }

    public function create()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        return view('tenant.visitors.create');
    }

    public function store(Request $request)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $data = $request->validate([
            'visitor_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'id_number' => 'required|string|max:50',
            'visit_date' => 'required|date',
            'visit_time' => 'required',
            'purpose' => 'required|string|max:1000',
        ]);

        $passCode = strtoupper(uniqid('V'));

        Visitor::create([
            'tenant_id' => $tenant->id,
            'visitor_name' => $data['visitor_name'],
            'phone' => $data['phone'],
            'id_number' => $data['id_number'],
            'visit_date' => $data['visit_date'],
            'visit_time' => $data['visit_time'],
            'purpose' => $data['purpose'],
            'status' => 'pending',
            'pass_code' => $passCode,
        ]);

        return redirect()->route('tenant.visitors.index')
            ->with('success', "Visitor pass created successfully. Pass Code: {$passCode}");
    }
}
