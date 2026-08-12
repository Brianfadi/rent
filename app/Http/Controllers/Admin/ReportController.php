<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function financial(Request $request)
    {
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);

        $totalRevenue = Payment::whereYear('payment_date', $year)
            ->whereMonth('payment_date', $month)
            ->where('status', 'completed')
            ->sum('amount');

        $totalOutstanding = Invoice::whereIn('status', ['pending', 'overdue'])->sum('total_amount');

        $totalPaid = Invoice::where('status', 'paid')->whereYear('updated_at', $year)->whereMonth('updated_at', $month)->sum('total_amount');

        $paymentsByMethod = Payment::whereYear('payment_date', $year)
            ->whereMonth('payment_date', $month)
            ->where('status', 'completed')
            ->select('payment_method', DB::raw('sum(amount) as total'), DB::raw('count(*) as count'))
            ->groupBy('payment_method')
            ->get();

        $monthlyRevenue = Payment::where('status', 'completed')
            ->whereYear('payment_date', $year)
            ->select(DB::raw('month(payment_date) as m'), DB::raw('sum(amount) as total'))
            ->groupBy('m')
            ->orderBy('m')
            ->get()
            ->pluck('total', 'm');

        return view('admin.reports.financial', compact(
            'totalRevenue', 'totalOutstanding', 'totalPaid', 'paymentsByMethod', 'monthlyRevenue', 'year', 'month'
        ));
    }

    public function occupancy()
    {
        $properties = Property::withCount(['units', 'units as occupied_count' => function ($q) {
            $q->where('status', 'occupied');
        }, 'units as vacant_count' => function ($q) {
            $q->where('status', 'vacant');
        }])->get();

        $totalUnits = Unit::count();
        $occupiedUnits = Unit::where('status', 'occupied')->count();
        $vacantUnits = Unit::where('status', 'vacant')->count();
        $occupancyRate = $totalUnits > 0 ? round(($occupiedUnits / $totalUnits) * 100, 2) : 0;

        return view('admin.reports.occupancy', compact('properties', 'totalUnits', 'occupiedUnits', 'vacantUnits', 'occupancyRate'));
    }

    public function tenants()
    {
        $tenants = Tenant::withCount('leases', 'payments', 'invoices')->latest()->get();

        $totalTenants = Tenant::count();
        $activeLeases = \App\Models\Lease::where('status', 'active')->count();
        $totalRentCollected = Payment::where('status', 'completed')->sum('amount');

        return view('admin.reports.tenants', compact('tenants', 'totalTenants', 'activeLeases', 'totalRentCollected'));
    }

    public function payments(Request $request)
    {
        $year = $request->get('year', now()->year);

        $payments = Payment::with('tenant', 'invoice')
            ->whereYear('payment_date', $year)
            ->latest()
            ->paginate(20);

        $totalCollected = Payment::whereYear('payment_date', $year)->where('status', 'completed')->sum('amount');

        $methodBreakdown = Payment::whereYear('payment_date', $year)
            ->where('status', 'completed')
            ->select('payment_method', DB::raw('sum(amount) as total'))
            ->groupBy('payment_method')
            ->get();

        return view('admin.reports.payments', compact('payments', 'totalCollected', 'methodBreakdown', 'year'));
    }
}
