<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaseRenewalRequest;
use Illuminate\Http\Request;

class LeaseRenewalController extends Controller
{
    public function index()
    {
        $renewals = LeaseRenewalRequest::with(['tenant', 'lease.unit'])
            ->latest()
            ->paginate(20);

        return view('admin.lease-renewals.index', compact('renewals'));
    }

    public function show(LeaseRenewalRequest $renewal)
    {
        $renewal->load(['tenant', 'lease.unit', 'lease.tenant']);

        return view('admin.lease-renewals.show', compact('renewal'));
    }

    public function approve(LeaseRenewalRequest $renewal)
    {
        $renewal->update(['status' => 'approved']);

        $renewal->lease->update([
            'end_date' => $renewal->requested_new_end_date,
        ]);

        $renewal->lease->unit->update(['status' => 'occupied']);

        return redirect()->back()->with('success', 'Lease renewal approved successfully.');
    }

    public function reject(Request $request, LeaseRenewalRequest $renewal)
    {
        $data = $request->validate([
            'admin_notes' => 'required|string|max:1000',
        ]);

        $renewal->update([
            'status' => 'rejected',
            'admin_notes' => $data['admin_notes'],
        ]);

        return redirect()->back()->with('success', 'Lease renewal rejected.');
    }
}
