<x-admin-layout>
    <x-slot name="title">Record Payment</x-slot>

    {{-- ── Hero ────────────────────────────────────────────────────── --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-600 via-teal-600 to-cyan-700 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-8 -right-8 w-40 h-40 rounded-full bg-white/10"></div>
        <div class="absolute bottom-0 right-1/4 w-20 h-20 rounded-full bg-white/5"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <a href="{{ route('admin.payments.index') }}"
                   class="inline-flex items-center gap-1.5 text-white/70 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back to Payments
                </a>
                <h1 class="text-2xl font-extrabold text-white">Record Payment</h1>
                <p class="text-emerald-100 text-sm mt-1">Log a new rent payment against an invoice</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0 border border-white/30">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="flex gap-3 bg-red-50 border border-red-200 px-5 py-4 rounded-2xl mb-6">
            <div class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <ul class="space-y-0.5">@foreach($errors->all() as $e)<li class="text-xs text-red-600">• {{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="max-w-2xl">
        <form action="{{ route('admin.payments.store') }}" method="POST">
            @csrf
            <div class="space-y-5">

                {{-- Invoice & Tenant --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-indigo-50 to-blue-50 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        </div>
                        <div><p class="text-sm font-bold text-gray-800">Invoice</p><p class="text-xs text-gray-400">Select the invoice this payment covers</p></div>
                    </div>
                    <div class="p-6">
                        <label for="invoice_id" class="block text-sm font-semibold text-gray-700 mb-2">Invoice <span class="text-red-500">*</span></label>
                        <select name="invoice_id" id="invoice_id"
                                class="w-full px-4 py-3 rounded-xl border-2 @error('invoice_id') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all bg-white">
                            <option value="">— Select an invoice —</option>
                            @foreach($invoices as $invoice)
                                <option value="{{ $invoice->id }}" @selected(old('invoice_id') == $invoice->id)>
                                    {{ $invoice->invoice_number }} · {{ $invoice->tenant?->full_name ?? 'N/A' }} · KSH {{ number_format($invoice->total_amount ?? $invoice->amount ?? 0) }}
                                </option>
                            @endforeach
                        </select>
                        @error('invoice_id')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Payment details --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-emerald-50 to-teal-50 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-emerald-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div><p class="text-sm font-bold text-gray-800">Payment Details</p><p class="text-xs text-gray-400">Amount, date and method</p></div>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div>
                            <label for="amount" class="block text-sm font-semibold text-gray-700 mb-2">Amount (KSH) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-bold">KSH</span>
                                <input type="number" step="0.01" name="amount" id="amount" value="{{ old('amount') }}" placeholder="0.00"
                                       class="w-full pl-12 pr-4 py-3 rounded-xl border-2 @error('amount') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all">
                            </div>
                            @error('amount')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="payment_date" class="block text-sm font-semibold text-gray-700 mb-2">Payment Date <span class="text-red-500">*</span></label>
                            <input type="date" name="payment_date" id="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}"
                                   class="w-full px-4 py-3 rounded-xl border-2 @error('payment_date') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all">
                            @error('payment_date')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="payment_method" class="block text-sm font-semibold text-gray-700 mb-2">Payment Method <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-3 gap-2" id="method-grid">
                                @foreach(['cash'=>['💵','Cash'],'mpesa'=>['📱','M-Pesa'],'bank_transfer'=>['🏦','Bank Transfer'],'credit_card'=>['💳','Credit Card'],'check'=>['📄','Cheque'],'other'=>['💰','Other']] as $val => [$icon, $label])
                                    <label class="method-tile cursor-pointer">
                                        <input type="radio" name="payment_method" value="{{ $val }}" class="sr-only peer"
                                               {{ old('payment_method', 'mpesa') === $val ? 'checked' : '' }}>
                                        <div class="flex flex-col items-center gap-1.5 px-3 py-3 rounded-xl border-2 border-gray-200 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 hover:border-gray-300 transition-all text-center">
                                            <span class="text-xl">{{ $icon }}</span>
                                            <span class="text-xs font-bold text-gray-700 peer-checked:text-emerald-700">{{ $label }}</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            @error('payment_method')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- Reference details --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-violet-50 to-purple-50 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-violet-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                        </div>
                        <div><p class="text-sm font-bold text-gray-800">Reference Numbers</p><p class="text-xs text-gray-400">Transaction ID, reference and notes</p></div>
                    </div>
                    <div class="p-6 space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="transaction_id" class="block text-sm font-semibold text-gray-700 mb-2">Transaction ID</label>
                                <input type="text" name="transaction_id" id="transaction_id" value="{{ old('transaction_id') }}" placeholder="e.g. QHD89XK2"
                                       class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all font-mono">
                                @error('transaction_id')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="reference_number" class="block text-sm font-semibold text-gray-700 mb-2">Reference Number</label>
                                <input type="text" name="reference_number" id="reference_number" value="{{ old('reference_number') }}" placeholder="e.g. REF-20240801"
                                       class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all font-mono">
                                @error('reference_number')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div>
                            <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">Notes</label>
                            <textarea name="notes" id="notes" rows="3" placeholder="Any additional notes about this payment…"
                                      class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all resize-none">{{ old('notes') }}</textarea>
                            @error('notes')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

            </div>{{-- end space-y-5 --}}

            {{-- Footer --}}
            <div class="mt-5 flex items-center justify-between bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4">
                <a href="{{ route('admin.payments.index') }}"
                   class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    Cancel
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Record Payment
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        // Make the whole payment-method tile card clickable, not just the radio
        document.querySelectorAll('.method-tile').forEach(tile => {
            tile.addEventListener('click', () => {
                tile.querySelector('input[type=radio]').checked = true;
                // Reset all tiles then highlight selected
                document.querySelectorAll('.method-tile > div').forEach(d => {
                    d.classList.remove('border-emerald-500','bg-emerald-50');
                    d.classList.add('border-gray-200');
                });
                tile.querySelector('div').classList.add('border-emerald-500','bg-emerald-50');
                tile.querySelector('div').classList.remove('border-gray-200');
            });
        });
    </script>
    @endpush

</x-admin-layout>
