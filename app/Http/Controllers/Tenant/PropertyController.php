<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PropertyController extends Controller
{
    public function show()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $lease = $tenant->activeLease()->with('unit.property')->first();

        if (!$lease) {
            return redirect()->route('tenant.dashboard')->with('error', 'No active lease found.');
        }

        $unit = $lease->unit;
        $property = $unit->property;

        return view('tenant.property.show', compact('tenant', 'lease', 'unit', 'property'));
    }
}
