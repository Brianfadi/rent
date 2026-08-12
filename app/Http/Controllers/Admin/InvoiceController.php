<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Lease;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('tenant', 'unit')->latest()->paginate(10);
        return view('admin.invoices.index', compact('invoices'));
    }

    public function create()
    {
        $leases = Lease::with('tenant', 'unit.property')->where('status', 'active')->get();
        return view('admin.invoices.create', compact('leases'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lease_id' => 'required|exists:leases,id',
            'amount' => 'required|numeric|min:0',
            'late_penalty' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'notes' => 'nullable|string',
        ]);

        $lease = Lease::findOrFail($data['lease_id']);
        $data['tenant_id'] = $lease->tenant_id;
        $data['unit_id'] = $lease->unit_id;
        $data['total_amount'] = $data['amount'] + $data['late_penalty'];
        $data['invoice_number'] = 'INV-' . strtoupper(uniqid());
        $data['status'] = 'pending';

        Invoice::create($data);

        return redirect()->route('admin.invoices.index')->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('tenant', 'unit.property', 'lease', 'payments');
        return view('admin.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $leases = Lease::with('tenant', 'unit.property')->where('status', 'active')->get();
        return view('admin.invoices.edit', compact('invoice', 'leases'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0',
            'late_penalty' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'status' => 'required|in:pending,paid,overdue,cancelled',
            'notes' => 'nullable|string',
        ]);

        $data['total_amount'] = $data['amount'] + $data['late_penalty'];
        $invoice->update($data);

        return redirect()->route('admin.invoices.index')->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('admin.invoices.index')->with('success', 'Invoice deleted successfully.');
    }
}
