<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('tenant', 'invoice')->latest()->paginate(10);
        return view('admin.payments.index', compact('payments'));
    }

    public function create()
    {
        $invoices = Invoice::with('tenant')->whereIn('status', ['pending', 'overdue'])->get();
        return view('admin.payments.create', compact('invoices'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,mpesa,credit_card,check,other',
            'transaction_id' => 'nullable|string|max:255|unique:payments,transaction_id',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $invoice = Invoice::findOrFail($data['invoice_id']);
        $data['tenant_id'] = $invoice->tenant_id;
        $data['receipt_number'] = 'RCP-' . strtoupper(uniqid());
        $data['status'] = 'completed';

        $payment = Payment::create($data);

        // Update invoice status if fully paid
        $totalPaid = Payment::where('invoice_id', $invoice->id)->where('status', 'completed')->sum('amount');
        if ($totalPaid >= $invoice->total_amount) {
            $invoice->update(['status' => 'paid']);
        }

        return redirect()->route('admin.payments.index')->with('success', 'Payment recorded successfully. Receipt: ' . $payment->receipt_number);
    }

    public function show(Payment $payment)
    {
        $payment->load('tenant', 'invoice');
        return view('admin.payments.show', compact('payment'));
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('admin.payments.index')->with('success', 'Payment deleted successfully.');
    }
}
