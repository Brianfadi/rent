<x-admin-layout title="Edit Invoice">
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
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Edit Invoice</h1>
                    <p class="text-sm text-indigo-600 font-semibold mt-0.5">{{ $invoice->invoice_number }}</p>
                </div>
            </div>

            {{-- Current Status Banner --}}
            <div class="mb-6 flex items-center gap-3 p-4 rounded-xl border
                @if ($invoice->status === 'paid') bg-emerald-50 border-emerald-200
                @elseif ($invoice->status === 'overdue') bg-red-50 border-red-200
                @elseif ($invoice->status === 'cancelled') bg-gray-50 border-gray-200
                @else bg-amber-50 border-amber-200 @endif">
                <div class="flex-shrink-0">
                    @if ($invoice->status === 'paid')
                        <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    @elseif ($invoice->status === 'overdue')
                        <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    @else
                        <svg class="w-5 h-5 text-amber-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                    @endif
                </div>
                <div class="text-sm">
                    <span class="font-semibold
                        @if ($invoice->status === 'paid') text-emerald-800
                        @elseif ($invoice->status === 'overdue') text-red-800
                        @elseif ($invoice->status === 'cancelled') text-gray-700
                        @else text-amber-800 @endif">
                        Current Status: {{ ucfirst($invoice->status) }}
                    </span>
                    <span class="ml-2 text-gray-500">— Amount: KSH {{ number_format($invoice->total_amount ?? $invoice->amount, 2) }}</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="h-1.5 bg-gradient-to-r from-amber-400 via-orange-400 to-rose-400"></div>

                <div class="p-6 sm:p-8">
                    <form action="{{ route('admin.invoices.update', $invoice) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Amounts --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="amount" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    Rent Amount (KSH) <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-bold text-gray-500 pointer-events-none">KSH</span>
                                    <input type="number" step="0.01" name="amount" id="amount"
                                           value="{{ old('amount', $invoice->amount) }}"
                                           class="block w-full pl-12 rounded-xl border-gray-200 bg-gray-50 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 focus:bg-white transition-colors @error('amount') border-red-300 bg-red-50 @enderror">
                                </div>
                                @error('amount')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="late_penalty" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    Late Penalty (KSH)
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-bold text-gray-500 pointer-events-none">KSH</span>
                                    <input type="number" step="0.01" name="late_penalty" id="late_penalty"
                                           value="{{ old('late_penalty', $invoice->late_penalty ?? 0) }}"
                                           class="block w-full pl-12 rounded-xl border-gray-200 bg-gray-50 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 focus:bg-white transition-colors @error('late_penalty') border-red-300 bg-red-50 @enderror">
                                </div>
                                @error('late_penalty')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Due Date & Status --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="due_date" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    Due Date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="due_date" id="due_date"
                                       value="{{ old('due_date', $invoice->due_date?->format('Y-m-d')) }}"
                                       class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 focus:bg-white transition-colors @error('due_date') border-red-300 bg-red-50 @enderror">
                                @error('due_date')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    Status <span class="text-red-500">*</span>
                                </label>
                                <select name="status" id="status"
                                        class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 focus:bg-white transition-colors @error('status') border-red-300 bg-red-50 @enderror">
                                    <option value="pending"   @selected(old('status', $invoice->status) === 'pending')>⏳ Pending</option>
                                    <option value="paid"      @selected(old('status', $invoice->status) === 'paid')>✅ Paid</option>
                                    <option value="overdue"   @selected(old('status', $invoice->status) === 'overdue')>🔴 Overdue</option>
                                    <option value="cancelled" @selected(old('status', $invoice->status) === 'cancelled')>❌ Cancelled</option>
                                </select>
                                @error('status')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Notes --}}
                        <div>
                            <label for="notes" class="block text-sm font-semibold text-gray-700 mb-1.5">Notes</label>
                            <textarea name="notes" id="notes" rows="3"
                                      placeholder="Any additional notes..."
                                      class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 focus:bg-white transition-colors resize-none @error('notes') border-red-300 bg-red-50 @enderror">{{ old('notes', $invoice->notes) }}</textarea>
                            @error('notes')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Actions --}}
                        <div class="pt-2 flex items-center justify-between gap-3 border-t border-gray-100">
                            <a href="{{ route('admin.invoices.show', $invoice) }}"
                               class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-indigo-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                View Invoice
                            </a>
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.invoices.index') }}"
                                   class="px-5 py-2.5 text-sm font-semibold text-gray-600 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors">
                                    Cancel
                                </a>
                                <button type="submit"
                                        class="inline-flex items-center gap-2 px-6 py-2.5 bg-amber-500 text-white text-sm font-semibold rounded-xl shadow hover:bg-amber-600 active:scale-95 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Update Invoice
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
