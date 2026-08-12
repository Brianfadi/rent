<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Support\Facades\DB;

class ExpenseReportController extends Controller
{
    public function index()
    {
        $totalThisMonth = Expense::whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');

        $totalThisYear = Expense::whereYear('expense_date', now()->year)
            ->sum('amount');

        $byCategory = ExpenseCategory::withSum(['expenses as total' => function ($q) {
            $q->whereYear('expense_date', now()->year);
        }], 'amount')->get();

        $byProperty = Expense::select('property_id', DB::raw('SUM(amount) as total'))
            ->whereYear('expense_date', now()->year)
            ->with('property')
            ->groupBy('property_id')
            ->get();

        $monthlyLabels = [];
        $monthlyAmounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyLabels[] = $date->format('M Y');
            $monthlyAmounts[] = (float) Expense::whereMonth('expense_date', $date->month)
                ->whereYear('expense_date', $date->year)
                ->sum('amount');
        }

        return view('admin.reports.expenses', compact(
            'totalThisMonth', 'totalThisYear', 'byCategory', 'byProperty',
            'monthlyLabels', 'monthlyAmounts'
        ));
    }
}
