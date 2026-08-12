<x-admin-layout>
    <x-slot name="title">Edit Lease</x-slot>

    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 via-violet-600 to-purple-700 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-8 -right-8 w-40 h-40 rounded-full bg-white/10"></div>
        <div class="absolute bottom-0 right-1/4 w-20 h-20 rounded-full bg-white/5"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <a href="{{ route('admin.leases.index') }}" class="inline-flex items-center gap-1.5 text-white/70 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back to Leases
                </a>
                <h1 class="text-2xl font-extrabold text-white">Edit Lease</h1>
                <p class="text-indigo-200 text-sm mt-1">
                    Updating lease for <span class="font-bold text-white">{{ $lease->tenant->full_name ?? '—' }}</span>
                    · Unit <span class="font-bold text-white">{{ $lease->unit->unit_number ?? '—' }}</span>
                </p>
                <div class="flex items-center gap-2 mt-3">
                    @php $sc = match($lease->status) { 'active'=>'bg-emerald-400/30','expired'=>'bg-gray-400/30','terminated'=>'bg-red-400/30',default=>'bg-white/20' }; @endphp
                    <span class="text-xs font-bold {{ $sc }} text-white px-3 py-1.5 rounded-xl">{{ ucfirst($lease->status) }}</span>
                    <span class="text-xs font-bold bg-white/20 text-white px-3 py-1.5 rounded-xl">{{ $lease->start_date->format('M Y') }} – {{ $lease->end_date->format('M Y') }}</span>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.leases.show', $lease) }}"
                   class="inline-flex items-center gap-1.5 bg-white/15 hover:bg-white/25 border border-white/30 text-white text-xs font-semibold px-3 py-2 rounded-xl transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    View
                </a>
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center border border-white/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </div>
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

    <form action="{{ route('admin.leases.update', $lease) }}" method="POST">
        @csrf @method('PUT')
        <div class="space-y-5">

            {{-- Parties --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-violet-50 to-indigo-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-violet-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div><p class="text-sm font-bold text-gray-800">Parties</p><p class="text-xs text-gray-400">Tenant and unit assignment</p></div>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="tenant_id" class="block text-sm font-semibold text-gray-700 mb-2">Tenant <span class="text-red-500">*</span></label>
                        <select name="tenant_id" id="tenant_id" class="w-full px-4 py-3 rounded-xl border-2 @error('tenant_id') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all bg-white">
                            @foreach($tenants as $tenant)
                                <option value="{{ $tenant->id }}" {{ old('tenant_id', $lease->tenant_id) == $tenant->id ? 'selected' : '' }}>{{ $tenant->full_name }}</option>
                            @endforeach
                        </select>
                        @error('tenant_id')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="unit_id" class="block text-sm font-semibold text-gray-700 mb-2">Unit <span class="text-red-500">*</span></label>
                        <select name="unit_id" id="unit_id" class="w-full px-4 py-3 rounded-xl border-2 @error('unit_id') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all bg-white">
                            @foreach($units as $unit)
                                <option value="{{ $unit->id }}" {{ old('unit_id', $lease->unit_id) == $unit->id ? 'selected' : '' }}>
                                    {{ $unit->unit_number }} — {{ $unit->property->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('unit_id')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Dates, Financials & Status --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-teal-50 to-cyan-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-teal-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div><p class="text-sm font-bold text-gray-800">Dates, Financials & Status</p><p class="text-xs text-gray-400">Period, KSH amounts and lease status</p></div>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="start_date" class="block text-sm font-semibold text-gray-700 mb-2">Start Date <span class="text-red-500">*</span></label>
                        <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $lease->start_date->format('Y-m-d')) }}"
                               class="w-full px-4 py-3 rounded-xl border-2 @error('start_date') border-red-400 bg-red-50 @else border-gray-200 @enderror text-sm focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-100 transition-all">
                        @error('start_date')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-semibold text-gray-700 mb-2">End Date <span class="text-red-500">*</span></label>
                        <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $lease->end_date->format('Y-m-d')) }}"
                               class="w-full px-4 py-3 rounded-xl border-2 @error('end_date') border-red-400 bg-red-50 @else border-gray-200 @enderror text-sm focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-100 transition-all">
                        @error('end_date')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="rent_amount" class="block text-sm font-semibold text-gray-700 mb-2">Rent Amount (KSH) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-bold">KSH</span>
                            <input type="number" step="0.01" name="rent_amount" id="rent_amount" value="{{ old('rent_amount', $lease->rent_amount) }}"
                                   class="w-full pl-12 pr-4 py-3 rounded-xl border-2 @error('rent_amount') border-red-400 bg-red-50 @else border-gray-200 @enderror text-sm focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-100 transition-all">
                        </div>
                        @error('rent_amount')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="deposit_amount" class="block text-sm font-semibold text-gray-700 mb-2">Deposit Amount (KSH) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-bold">KSH</span>
                            <input type="number" step="0.01" name="deposit_amount" id="deposit_amount" value="{{ old('deposit_amount', $lease->deposit_amount) }}"
                                   class="w-full pl-12 pr-4 py-3 rounded-xl border-2 @error('deposit_amount') border-red-400 bg-red-50 @else border-gray-200 @enderror text-sm focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-100 transition-all">
                        </div>
                        @error('deposit_amount')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                        <select name="status" id="status" class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-100 transition-all bg-white">
                            <option value="active"     {{ old('status', $lease->status) === 'active'     ? 'selected' : '' }}>🟢 Active</option>
                            <option value="expired"    {{ old('status', $lease->status) === 'expired'    ? 'selected' : '' }}>⚫ Expired</option>
                            <option value="terminated" {{ old('status', $lease->status) === 'terminated' ? 'selected' : '' }}>🔴 Terminated</option>
                        </select>
                        @error('status')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex items-center">
                        <label class="inline-flex items-center gap-3 cursor-pointer">
                            <div class="relative">
                                <input type="checkbox" name="deposit_paid" id="deposit_paid" value="1" {{ old('deposit_paid', $lease->deposit_paid) ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-checked:bg-teal-500 rounded-full transition-colors"></div>
                                <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow peer-checked:translate-x-5 transition-transform"></div>
                            </div>
                            <span class="text-sm font-semibold text-gray-700">Deposit has been paid</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Terms & Notes --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-amber-50 to-orange-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-amber-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h7"/></svg>
                    </div>
                    <div><p class="text-sm font-bold text-gray-800">Terms & Notes</p></div>
                </div>
                <div class="p-6 space-y-5">
                    <div>
                        <label for="terms" class="block text-sm font-semibold text-gray-700 mb-2">Terms & Conditions</label>
                        <textarea name="terms" id="terms" rows="5" placeholder="Lease terms and conditions…"
                                  class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all resize-none">{{ old('terms', $lease->terms) }}</textarea>
                        @error('terms')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">Notes</label>
                        <textarea name="notes" id="notes" rows="3" placeholder="Additional notes…"
                                  class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all resize-none">{{ old('notes', $lease->notes) }}</textarea>
                        @error('notes')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-5 flex items-center justify-between bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4">
            <a href="{{ route('admin.leases.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                Discard
            </a>
            <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Save Changes
            </button>
        </div>
    </form>

</x-admin-layout>
