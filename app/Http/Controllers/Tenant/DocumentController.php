<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Lease;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $tenant->load(['leases' => function ($query) {
            $query->latest();
        }, 'payments' => function ($query) {
            $query->latest();
        }, 'invoices' => function ($query) {
            $query->latest();
        }]);

        return view('tenant.documents.index', compact('tenant'));
    }

    public function downloadLease(Lease $lease)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant || $lease->tenant_id !== $tenant->id) {
            abort(403, 'Unauthorized access to this lease document.');
        }

        if (!$lease->contract_file) {
            abort(404, 'Lease contract file not found.');
        }

        if (!Storage::disk('public')->exists($lease->contract_file)) {
            abort(404, 'Lease contract file not found on storage.');
        }

        return Storage::disk('public')->download($lease->contract_file);
    }
}
