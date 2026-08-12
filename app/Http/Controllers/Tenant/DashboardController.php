<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        if (!$tenant) {
            return view('tenant.no-profile');
        }

        $activeLease = $tenant->activeLease()->with('unit.property')->first();

        $invoices = $tenant->invoices()
            ->with('unit')
            ->latest()
            ->take(5)
            ->get();

        $totalDue = $tenant->invoices()
            ->whereIn('status', ['pending', 'overdue'])
            ->sum('total_amount');

        $payments = $tenant->payments()
            ->latest()
            ->take(5)
            ->get();

        $maintenanceRequests = $tenant->maintenanceRequests()
            ->with('unit')
            ->latest()
            ->take(5)
            ->get();

        return view('tenant.dashboard', compact(
            'tenant', 'activeLease', 'invoices', 'totalDue', 'payments', 'maintenanceRequests'
        ));
    }
}
