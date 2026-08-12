<x-tenant-layout>
    <x-slot name="title">Make Payment</x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-800">Make a Payment</h2>
                <p class="text-sm text-gray-500 mt-1">Select an invoice and complete the payment form below.</p>
            </div>

            <form action="{{ route('tenant.payments.process') }}" method="POST" class="p-6 space-y-6">
                @csrf

                <div>
                    <label for="invoice_id" class="block text-sm font-medium text-gray-700 mb-1">Invoice</label>
                    <select name="invoice_id" id="invoice_id" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">Select an invoice</option>
                        @foreach($invoices as $invoice)
                            <option value="{{ $invoice->id }}" data-amount="{{ $invoice->total_amount }}">
                                {{ $invoice->invoice_number }} - KES {{ number_format($invoice->total_amount) }}
                            </option>
                        @endforeach
                    </select>
                    @error('invoice_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Amount (KES)</label>
                    <input type="number" name="amount" id="amount" step="0.01" min="0"
                        value="{{ old('amount') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                        required>
                    @error('amount')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                    <select name="payment_method" id="payment_method" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">Select payment method</option>
                        <option value="cash" @selected(old('payment_method') === 'cash')>Cash</option>
                        <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Bank Transfer</option>
                        <option value="mpesa" @selected(old('payment_method') === 'mpesa')>M-Pesa</option>
                        <option value="credit_card" @selected(old('payment_method') === 'credit_card')>Credit Card</option>
                        <option value="check" @selected(old('payment_method') === 'check')>Check</option>
                        <option value="other" @selected(old('payment_method') === 'other')>Other</option>
                    </select>
                    @error('payment_method')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="transaction_id" class="block text-sm font-medium text-gray-700 mb-1">Transaction ID <span class="text-gray-400">(optional)</span></label>
                    <input type="text" name="transaction_id" id="transaction_id"
                        value="{{ old('transaction_id') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                        placeholder="e.g. M-Pesa confirmation code, bank reference">
                    @error('transaction_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded">
                    <div class="flex">
                        <svg class="w-5 h-5 text-blue-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="text-sm text-blue-700">
                            <p class="font-medium">M-Pesa Payments</p>
                            <p class="mt-1">After sending via M-Pesa, enter the M-Pesa confirmation code as the Transaction ID. Payments via bank transfer should include the bank reference number for reconciliation.</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-4 pt-2">
                    <button type="submit"
                        class="px-6 py-2.5 bg-emerald-600 text-white font-medium rounded-lg hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition-colors">
                        Process Payment
                    </button>
                    <a href="{{ route('tenant.payments.outstanding') }}"
                        class="px-6 py-2.5 text-gray-700 font-medium rounded-lg border border-gray-300 hover:bg-gray-50 transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('invoice_id').addEventListener('change', function() {
            var selected = this.options[this.selectedIndex];
            var amount = selected.getAttribute('data-amount');
            if (amount) {
                document.getElementById('amount').value = amount;
            }
        });
    </script>
    @endpush
</x-tenant-layout>
