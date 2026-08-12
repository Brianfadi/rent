<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Unit;
use App\Models\Tenant;
use App\Models\Lease;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\MaintenanceRequest;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProperties = Property::count();
        $totalUnits = Unit::count();
        $occupiedUnits = Unit::where('status', 'occupied')->count();
        $vacantUnits = Unit::where('status', 'vacant')->count();
        $totalTenants = Tenant::count();
        $activeLeases = Lease::where('status', 'active')->count();
        $expiredLeases = Lease::where('status', 'expired')->count();

        $monthlyRevenue = Payment::whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->where('status', 'completed')
            ->sum('amount');

        $annualRevenue = Payment::whereYear('payment_date', now()->year)
            ->where('status', 'completed')
            ->sum('amount');

        $outstandingRent = Invoice::whereIn('status', ['pending', 'overdue'])
            ->sum('total_amount');

        $recentPayments = Payment::with('tenant')
            ->where('status', 'completed')
            ->latest()
            ->take(5)
            ->get();

        $recentTenants = Tenant::latest()->take(5)->get();

        $pendingMaintenance = MaintenanceRequest::where('status', 'pending')->count();
        $inProgressMaintenance = MaintenanceRequest::where('status', 'in_progress')->count();

        $expiringLeases = Lease::where('status', 'active')
            ->where('end_date', '<=', now()->addDays(30))
            ->with('tenant', 'unit')
            ->get();

        $overdueInvoices = Invoice::where('status', 'overdue')
            ->with('tenant', 'unit')
            ->latest()
            ->take(5)
            ->get();

        $recentRequests = MaintenanceRequest::with('unit.property', 'tenant')
            ->latest()
            ->take(5)
            ->get();

        // Monthly revenue data for charts (last 6 months)
        $monthlyChartData = [];
        $monthlyChartLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyChartLabels[] = $date->format('M Y');
            $monthlyChartData[] = (float) Payment::whereMonth('payment_date', $date->month)
                ->whereYear('payment_date', $date->year)
                ->where('status', 'completed')
                ->sum('amount');
        }

        $occupancyRate = $totalUnits > 0 ? round(($occupiedUnits / $totalUnits) * 100) : 0;
        $vacancyRate = $totalUnits > 0 ? round(($vacantUnits / $totalUnits) * 100) : 0;

        return view('admin.dashboard', compact(
            'totalProperties', 'totalUnits', 'occupiedUnits', 'vacantUnits',
            'totalTenants', 'activeLeases', 'expiredLeases',
            'monthlyRevenue', 'annualRevenue', 'outstandingRent',
            'recentPayments', 'recentTenants',
            'pendingMaintenance', 'inProgressMaintenance',
            'expiringLeases', 'overdueInvoices', 'recentRequests',
            'monthlyChartLabels', 'monthlyChartData',
            'occupancyRate', 'vacancyRate'
        ));
    }
}
