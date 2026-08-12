<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class UtilityController extends Controller
{
    public function index()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $utilities = $tenant->utilities()->latest()->get();

        return view('tenant.utilities.index', compact('utilities'));
    }
}
