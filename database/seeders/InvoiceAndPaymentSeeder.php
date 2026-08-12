<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Lease;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class InvoiceAndPaymentSeeder extends Seeder
{
    public function run(): void
    {
        $invoiceNumber = 1000;
        $receiptNumber = 5000;

        $activeLeases = Lease::where('status', 'active')->get();

        foreach ($activeLeases as $lease) {
            // Generate 3 months of invoices per active lease
            for ($i = 3; $i >= 1; $i--) {
                $periodStart = now()->subMonths($i)->startOfMonth()->toDateString();
                $periodEnd   = now()->subMonths($i)->endOfMonth()->toDateString();
                $dueDate     = now()->subMonths($i)->startOfMonth()->addDays(4)->toDateString();
                $isPaid      = $i > 1; // last month may still be pending

                $invoice = Invoice::create([
                    'invoice_number' => 'INV-' . ++$invoiceNumber,
                    'lease_id'       => $lease->id,
                    'tenant_id'      => $lease->tenant_id,
                    'unit_id'        => $lease->unit_id,
                    'amount'         => $lease->rent_amount,
                    'late_penalty'   => 0,
                    'total_amount'   => $lease->rent_amount,
                    'due_date'       => $dueDate,
                    'status'         => $isPaid ? 'paid' : 'pending',
                    'period_start'   => $periodStart,
                    'period_end'     => $periodEnd,
                    'notes'          => 'Monthly rent invoice',
                ]);

                if ($isPaid) {
                    Payment::create([
                        'invoice_id'       => $invoice->id,
                        'tenant_id'        => $lease->tenant_id,
                        'amount'           => $invoice->total_amount,
                        'payment_date'     => $dueDate,
                        'payment_method'   => collect(['mpesa', 'bank_transfer', 'cash'])->random(),
                        'transaction_id'   => 'TXN-' . strtoupper(substr(md5(uniqid()), 0, 10)),
                        'receipt_number'   => 'RCP-' . ++$receiptNumber,
                        'status'           => 'completed',
                        'notes'            => 'Rent payment received',
                    ]);
                }
            }
        }
    }
}
