<x-admin-layout>
    <x-slot name="title">Edit Inspection</x-slot>

    @php
        $heroCfg = match($inspection->type) {
            'move_in'   => 'from-emerald-600 to-teal-700',
            'move_out'  => 'from-red-600 to-rose-700',
            'routine'   => 'from-blue-600 to-indigo-700',
            'emergency' => 'from-orange-500 to-red-600',
            default     => 'from-sky-600 to-blue-700',
        };
    @endphp

    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $heroCfg }} px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-8 -right-8 w-40 h-40 rounded-full bg-white/10"></div>
        <div class="absolute bottom-0 right-1/4 w-20 h-20 rounded-full bg-white/5"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <a href="{{ route('admin.inspections.index') }}" class="inline-flex items-center gap-1.5 text-white/70 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back to Inspections
                </a>
                <h1 class="text-2xl font-extrabold text-white">Edit Inspection</h1>
                <p class="text-white/80 text-sm mt-1">
                    {{ $inspection->property->name }}
                    @if($inspection->unit) · Unit {{ $inspection->unit->unit_number }}@endif
                    · {{ ucwords(str_replace('_',' ',$inspection->type)) }}
                </p>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('admin.inspections.show', $inspection) }}"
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

    @php $inp = 'w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 transition-all'; @endphp

    <div class="max-w-2xl">
        <form action="{{ route('admin.inspections.update', $inspection) }}" method="POST">
            @csrf @method('PUT')
            <div class="space-y-5">

                {{-- Location --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-blue-50 to-cyan-50 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-blue-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                        </div>
                        <div><p class="text-sm font-bold text-gray-800">Location</p><p class="text-xs text-gray-400">Property, unit and tenant</p></div>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label for="property_id" class="block text-sm font-semibold text-gray-700 mb-2">Property <span class="text-red-500">*</span></label>
                            <select name="property_id" id="property_id" class="{{ $inp }} bg-white">
                                <option value="">— Select a property —</option>
                                @foreach($properties as $property)
                                    <option value="{{ $property->id }}" {{ old('property_id', $inspection->property_id) == $property->id ? 'selected' : '' }}>{{ $property->name }}</option>
                                @endforeach
                            </select>
                            @error('property_id')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="unit_id" class="block text-sm font-semibold text-gray-700 mb-2">Unit</label>
                                <select name="unit_id" id="unit_id" class="{{ $inp }} bg-white">
                                    <option value="">— No specific unit —</option>
                                    @foreach($units as $unit)
                                        <option value="{{ $unit->id }}" {{ old('unit_id', $inspection->unit_id) == $unit->id ? 'selected' : '' }}>{{ $unit->unit_number }} — {{ $unit->property->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="tenant_id" class="block text-sm font-semibold text-gray-700 mb-2">Tenant</label>
                                <select name="tenant_id" id="tenant_id" class="{{ $inp }} bg-white">
                                    <option value="">— No tenant —</option>
                                    @foreach($tenants as $tenant)
                                        <option value="{{ $tenant->id }}" {{ old('tenant_id', $inspection->tenant_id) == $tenant->id ? 'selected' : '' }}>{{ $tenant->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Details --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-sky-50 to-indigo-50 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-sky-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        </div>
                        <div><p class="text-sm font-bold text-gray-800">Inspection Details</p></div>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label for="inspector_name" class="block text-sm font-semibold text-gray-700 mb-2">Inspector Name <span class="text-red-500">*</span></label>
                            <input type="text" name="inspector_name" id="inspector_name" value="{{ old('inspector_name', $inspection->inspector_name) }}"
                                   class="{{ $inp }} @error('inspector_name') border-red-400 bg-red-50 @endif">
                            @error('inspector_name')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="type" class="block text-sm font-semibold text-gray-700 mb-2">Type <span class="text-red-500">*</span></label>
                            <select name="type" id="type" class="{{ $inp }} bg-white">
                                <option value="move_in"   {{ old('type', $inspection->type) === 'move_in'   ? 'selected' : '' }}>🏠 Move In</option>
                                <option value="move_out"  {{ old('type', $inspection->type) === 'move_out'  ? 'selected' : '' }}>🚪 Move Out</option>
                                <option value="routine"   {{ old('type', $inspection->type) === 'routine'   ? 'selected' : '' }}>🔁 Routine</option>
                                <option value="emergency" {{ old('type', $inspection->type) === 'emergency' ? 'selected' : '' }}>⚡ Emergency</option>
                                <option value="other"     {{ old('type', $inspection->type) === 'other'     ? 'selected' : '' }}>📋 Other</option>
                            </select>
                        </div>
                        <div>
                            <label for="scheduled_date" class="block text-sm font-semibold text-gray-700 mb-2">Scheduled Date <span class="text-red-500">*</span></label>
                            <input type="date" name="scheduled_date" id="scheduled_date"
                                   value="{{ old('scheduled_date', $inspection->scheduled_date->format('Y-m-d')) }}"
                                   class="{{ $inp }}">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">Notes</label>
                            <textarea name="notes" id="notes" rows="4" class="{{ $inp }} resize-none">{{ old('notes', $inspection->notes) }}</textarea>
                        </div>
                    </div>
                </div>

            </div>

            <div class="mt-5 flex items-center justify-between bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4">
                <a href="{{ route('admin.inspections.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>Discard
                </a>
                <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-700 hover:to-indigo-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Save Changes
                </button>
            </div>
        </form>
    </div>

</x-admin-layout>
