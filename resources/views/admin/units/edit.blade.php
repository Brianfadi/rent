<x-admin-layout>
    <x-slot name="title">Edit Unit {{ $unit->unit_number }}</x-slot>

    {{-- Hero Header --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 via-violet-600 to-purple-700 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-8 -right-8 w-40 h-40 rounded-full bg-white/10"></div>
        <div class="absolute bottom-0 right-1/4 w-20 h-20 rounded-full bg-white/5"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <a href="{{ route('admin.units.index') }}"
                   class="inline-flex items-center gap-1.5 text-white/70 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back to Units
                </a>
                <h1 class="text-2xl font-extrabold text-white">Edit Unit</h1>
                <p class="text-indigo-200 text-sm mt-1">Updating <span class="font-bold text-white">Unit {{ $unit->unit_number }}</span> · {{ $unit->property->name }}</p>
                <div class="flex items-center gap-2 mt-3">
                    @php $sc=['vacant'=>'bg-emerald-400/30 text-white','occupied'=>'bg-blue-400/30 text-white','maintenance'=>'bg-amber-400/30 text-white']; @endphp
                    <span class="text-xs font-bold px-3 py-1.5 rounded-xl {{ $sc[$unit->status] ?? 'bg-white/20 text-white' }}">{{ ucfirst($unit->status) }}</span>
                    <span class="text-xs font-bold px-3 py-1.5 rounded-xl bg-white/20 text-white">{{ ucwords(str_replace('_',' ',$unit->unit_type)) }}</span>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('admin.units.show', $unit) }}"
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

    <form action="{{ route('admin.units.update', $unit) }}" method="POST">
        @csrf @method('PUT')
        <div class="space-y-6">

            {{-- Section 1: Identity --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-indigo-50 to-violet-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </div>
                    <div><p class="text-sm font-bold text-gray-800">Unit Identity</p><p class="text-xs text-gray-400">Property, number, type and status</p></div>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div class="md:col-span-2">
                        <label for="property_id" class="block text-sm font-semibold text-gray-700 mb-2">Property <span class="text-red-500">*</span></label>
                        <select name="property_id" id="property_id"
                                class="w-full px-4 py-3 rounded-xl border-2 @error('property_id') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all bg-white">
                            <option value="">— Select a property —</option>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}" {{ old('property_id', $unit->property_id) == $property->id ? 'selected' : '' }}>{{ $property->name }}</option>
                            @endforeach
                        </select>
                        @error('property_id')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="unit_number" class="block text-sm font-semibold text-gray-700 mb-2">Unit Number <span class="text-red-500">*</span></label>
                        <input type="text" name="unit_number" id="unit_number" value="{{ old('unit_number', $unit->unit_number) }}" placeholder="e.g. A01"
                               class="w-full px-4 py-3 rounded-xl border-2 @error('unit_number') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all">
                        @error('unit_number')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="unit_type" class="block text-sm font-semibold text-gray-700 mb-2">Unit Type <span class="text-red-500">*</span></label>
                        <select name="unit_type" id="unit_type"
                                class="w-full px-4 py-3 rounded-xl border-2 @error('unit_type') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all bg-white">
                            <option value="">— Select type —</option>
                            @foreach(['bedsitter'=>'Bedsitter','studio'=>'Studio','1_bedroom'=>'1 Bedroom','2_bedroom'=>'2 Bedroom','3_bedroom'=>'3 Bedroom','4_bedroom'=>'4 Bedroom','commercial'=>'Commercial','other'=>'Other'] as $val => $lbl)
                                <option value="{{ $val }}" {{ old('unit_type', $unit->unit_type) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        @error('unit_type')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                        <select name="status" id="status"
                                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all bg-white">
                            <option value="vacant"      {{ old('status', $unit->status) === 'vacant'      ? 'selected' : '' }}>🟢 Vacant</option>
                            <option value="occupied"    {{ old('status', $unit->status) === 'occupied'    ? 'selected' : '' }}>🔵 Occupied</option>
                            <option value="maintenance" {{ old('status', $unit->status) === 'maintenance' ? 'selected' : '' }}>🟡 Maintenance</option>
                        </select>
                        @error('status')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="floor" class="block text-sm font-semibold text-gray-700 mb-2">Floor</label>
                        <input type="number" name="floor" id="floor" value="{{ old('floor', $unit->floor) }}" placeholder="0 = Ground"
                               class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all">
                        @error('floor')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Section 2: Pricing --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-emerald-50 to-teal-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-emerald-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div><p class="text-sm font-bold text-gray-800">Pricing & Size</p><p class="text-xs text-gray-400">Rent, deposit and unit dimensions</p></div>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label for="rent_amount" class="block text-sm font-semibold text-gray-700 mb-2">Rent Amount (KES) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-bold">KES</span>
                            <input type="number" name="rent_amount" id="rent_amount" value="{{ old('rent_amount', $unit->rent_amount) }}" step="0.01"
                                   class="w-full pl-10 pr-4 py-3 rounded-xl border-2 @error('rent_amount') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all">
                        </div>
                        @error('rent_amount')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="deposit_amount" class="block text-sm font-semibold text-gray-700 mb-2">Deposit (KES) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-bold">KES</span>
                            <input type="number" name="deposit_amount" id="deposit_amount" value="{{ old('deposit_amount', $unit->deposit_amount) }}" step="0.01"
                                   class="w-full pl-10 pr-4 py-3 rounded-xl border-2 @error('deposit_amount') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all">
                        </div>
                        @error('deposit_amount')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="size_sqm" class="block text-sm font-semibold text-gray-700 mb-2">Size (m²)</label>
                        <div class="relative">
                            <input type="number" name="size_sqm" id="size_sqm" value="{{ old('size_sqm', $unit->size_sqm) }}" step="0.01"
                                   class="w-full px-4 py-3 pr-12 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-bold">m²</span>
                        </div>
                        @error('size_sqm')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Section 3: Features & Notes --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-violet-50 to-purple-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-violet-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    </div>
                    <div><p class="text-sm font-bold text-gray-800">Features, Amenities & Notes</p><p class="text-xs text-gray-400">Comma-separated values</p></div>
                </div>
                <div class="p-6 space-y-5">
                    <div>
                        <label for="features" class="block text-sm font-semibold text-gray-700 mb-2">Features</label>
                        <input type="text" name="features" id="features"
                               value="{{ old('features', is_array($unit->features) ? implode(', ', $unit->features) : $unit->features) }}"
                               placeholder="e.g. WiFi, TV, Balcony, Parking"
                               class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all">
                        @error('features')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="amenities" class="block text-sm font-semibold text-gray-700 mb-2">Amenities</label>
                        <input type="text" name="amenities" id="amenities"
                               value="{{ old('amenities', is_array($unit->amenities) ? implode(', ', $unit->amenities) : $unit->amenities) }}"
                               placeholder="e.g. Gym, Swimming Pool, Elevator"
                               class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all">
                        @error('amenities')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">Notes</label>
                        <textarea name="notes" id="notes" rows="3" placeholder="Any additional notes…"
                                  class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all resize-none">{{ old('notes', $unit->notes) }}</textarea>
                        @error('notes')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

        </div>{{-- end space-y-6 --}}

        {{-- Footer --}}
        <div class="mt-5 flex items-center justify-between bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4">
            <a href="{{ route('admin.units.index') }}"
               class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                Discard
            </a>
            <button type="submit"
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Save Changes
            </button>
        </div>
    </form>

</x-admin-layout>
