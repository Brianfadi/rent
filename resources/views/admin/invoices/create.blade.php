<x-admin-layout title="Generate Invoice">
    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex items-center gap-3 mb-8">
                <a href="{{ route('admin.invoices.index') }}"
                   class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-indigo-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back
                </a>
                <span class="text-gray-300">/</span>
                <h1 class="text-2xl font-bold text-gray-900">Generate Invoice</h1>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                {{-- Accent bar --}}
                <div class="h-1.5 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>

                <div class="p-6 sm:p-8">
                    <form action="{{ route('admin.invoices.store') }}" method="POST" class="space-y-6">
                        @csrf

                        {{-- Lease Selection --}}
                        <div>
                            <label for="lease_id" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Lease <span class="text-red-500">*</span>
                            </label>
                            <select name="lease_id" id="lease_id"
                                    class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 focus:bg-white transition-colors @error('lease_id') border-red-300 bg-red-50 @enderror">
                                <option value="">— Select active lease —</option>
                                @foreach ($leases as $lease)
                                    <option value="{{ $lease->id }}" @selected(old('lease_id') == $lease->id)>
                                        {{ $lease->tenant?->full_name ?? $lease->tenant?->name }} — Unit {{ $lease->unit?->unit_number ?? 'N/A' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('lease_id')
                                <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Amounts Row --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="amount" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    Rent Amount (KSH) <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-bold text-gray-500 pointer-events-none">KSH</span>
                                    <input type="number" step="0.01" name="amount" id="amount"
                                           value="{{ old('amount') }}"
                                           placeholder="0.00"
                                           class="block w-full pl-12 rounded-xl border-gray-200 bg-gray-50 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 focus:bg-white transition-colors @error('amount') border-red-300 bg-red-50 @enderror"
                                           oninput="updateTotal()">
                                </div>
                                @error('amount')
                                    <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="late_penalty" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    Late Penalty (KSH)
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-bold text-gray-500 pointer-events-none">KSH</span>
                                    <input type="number" step="0.01" name="late_penalty" id="late_penalty"
                                           value="{{ old('late_penalty', 0) }}"
                                           placeholder="0.00"
                                           class="block w-full pl-12 rounded-xl border-gray-200 bg-gray-50 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 focus:bg-white transition-colors @error('late_penalty') border-red-300 bg-red-50 @enderror"
                                           oninput="updateTotal()">
                                </div>
                                @error('late_penalty')
                                    <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        {{-- Total Preview --}}
                        <div class="rounded-xl bg-indigo-50 border border-indigo-100 px-5 py-4 flex items-center justify-between" id="total-display">
                            <div class="flex items-center gap-2 text-indigo-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-sm font-semibold">Total Amount</span>
                                <span class="text-xs text-indigo-500">(rent + penalty)</span>
                            </div>
                            <span class="text-lg font-extrabold text-indigo-700">KSH <span id="total-amount">0.00</span></span>
                        </div>

                        {{-- Dates --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            <div>
                                <label for="due_date" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    Due Date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="due_date" id="due_date"
                                       value="{{ old('due_date') }}"
                                       class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 focus:bg-white transition-colors @error('due_date') border-red-300 bg-red-50 @enderror">
                                @error('due_date')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="period_start" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    Period Start <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="period_start" id="period_start"
                                       value="{{ old('period_start') }}"
                                       class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 focus:bg-white transition-colors @error('period_start') border-red-300 bg-red-50 @enderror">
                                @error('period_start')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="period_end" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    Period End <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="period_end" id="period_end"
                                       value="{{ old('period_end') }}"
                                       class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 focus:bg-white transition-colors @error('period_end') border-red-300 bg-red-50 @enderror">
                                @error('period_end')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Notes --}}
                        <div>
                            <label for="notes" class="block text-sm font-semibold text-gray-700 mb-1.5">Notes</label>
                            <textarea name="notes" id="notes" rows="3"
                                      placeholder="Any additional notes for this invoice..."
                                      class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 focus:bg-white transition-colors resize-none @error('notes') border-red-300 bg-red-50 @enderror">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Actions --}}
                        <div class="pt-2 flex items-center justify-end gap-3 border-t border-gray-100">
                            <a href="{{ route('admin.invoices.index') }}"
                               class="px-5 py-2.5 text-sm font-semibold text-gray-600 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors">
                                Cancel
                            </a>
                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl shadow hover:bg-indigo-700 active:scale-95 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Generate Invoice
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateTotal() {
            const amount  = parseFloat(document.getElementById('amount').value) || 0;
            const penalty = parseFloat(document.getElementById('late_penalty').value) || 0;
            document.getElementById('total-amount').textContent = (amount + penalty).toFixed(2);
        }
    </script>
</x-admin-layout>
