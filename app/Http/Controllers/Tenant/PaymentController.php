<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function makePayment()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $invoices = $tenant->invoices()
            ->whereIn('status', ['pending', 'overdue'])
            ->with('unit')
            ->latest()
            ->get();

        return view('tenant.payments.make', compact('invoices'));
    }

    public function processPayment(Request $request)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $data = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank_transfer,mpesa,credit_card,check,other',
            'transaction_id' => 'nullable|string|max:255',
        ]);

        $invoice = $tenant->invoices()->findOrFail($data['invoice_id']);

        Payment::create([
            'invoice_id' => $invoice->id,
            'tenant_id' => $tenant->id,
            'amount' => $data['amount'],
            'payment_method' => $data['payment_method'],
            'transaction_id' => $data['transaction_id'] ?? null,
            'receipt_number' => 'RCP-' . uniqid(),
            'payment_date' => now(),
            'status' => 'pending',
        ]);

        return redirect()->route('tenant.payments.history')->with('success', 'Payment submitted successfully. Awaiting confirmation.');
    }

    public function history()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $payments = $tenant->payments()
            ->with('invoice.unit')
            ->latest()
            ->paginate(15);

        return view('tenant.payments.history', compact('payments'));
    }

    public function showReceipt(Payment $payment)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant || $payment->tenant_id !== $tenant->id) {
            abort(403, 'Unauthorized access to this receipt.');
        }

        $payment->load('invoice.unit.property');

        return view('tenant.payments.receipt', compact('payment'));
    }

    public function outstanding()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('tenant.dashboard')->with('error', 'Tenant profile not found.');
        }

        $invoices = $tenant->invoices()
            ->whereIn('status', ['pending', 'overdue'])
            ->with('unit')
            ->latest()
            ->get();

        return view('tenant.payments.outstanding', compact('invoices'));
    }
}
