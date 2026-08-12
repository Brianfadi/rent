<x-admin-layout>
    <x-slot name="title">Create Unit</x-slot>

    {{-- Hero Header --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-600 via-cyan-600 to-teal-600 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-8 -right-8 w-40 h-40 rounded-full bg-white/10"></div>
        <div class="absolute bottom-0 right-1/4 w-20 h-20 rounded-full bg-white/5"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <a href="{{ route('admin.units.index') }}"
                   class="inline-flex items-center gap-1.5 text-white/70 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back to Units
                </a>
                <h1 class="text-2xl font-extrabold text-white">Add New Unit</h1>
                <p class="text-blue-100 text-sm mt-1">Create a new rental unit and assign it to a property</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0 border border-white/30">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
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

    <form action="{{ route('admin.units.store') }}" method="POST">
        @csrf
        <div class="space-y-6">

            {{-- Section 1: Identity --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-blue-50 to-cyan-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </div>
                    <div><p class="text-sm font-bold text-gray-800">Unit Identity</p><p class="text-xs text-gray-400">Property, number and type</p></div>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div class="md:col-span-2">
                        <label for="property_id" class="block text-sm font-semibold text-gray-700 mb-2">Property <span class="text-red-500">*</span></label>
                        <select name="property_id" id="property_id"
                                class="w-full px-4 py-3 rounded-xl border-2 @error('property_id') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-white">
                            <option value="">— Select a property —</option>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}" {{ old('property_id') == $property->id ? 'selected' : '' }}>{{ $property->name }}</option>
                            @endforeach
                        </select>
                        @error('property_id')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="unit_number" class="block text-sm font-semibold text-gray-700 mb-2">Unit Number <span class="text-red-500">*</span></label>
                        <input type="text" name="unit_number" id="unit_number" value="{{ old('unit_number') }}" placeholder="e.g. A01, B202"
                               class="w-full px-4 py-3 rounded-xl border-2 @error('unit_number') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all">
                        @error('unit_number')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="unit_type" class="block text-sm font-semibold text-gray-700 mb-2">Unit Type <span class="text-red-500">*</span></label>
                        <select name="unit_type" id="unit_type"
                                class="w-full px-4 py-3 rounded-xl border-2 @error('unit_type') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-white">
                            <option value="">— Select type —</option>
                            @foreach(['bedsitter'=>'Bedsitter','studio'=>'Studio','1_bedroom'=>'1 Bedroom','2_bedroom'=>'2 Bedroom','3_bedroom'=>'3 Bedroom','4_bedroom'=>'4 Bedroom','commercial'=>'Commercial','other'=>'Other'] as $val => $label)
                                <option value="{{ $val }}" {{ old('unit_type') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('unit_type')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                        <select name="status" id="status"
                                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-white">
                            <option value="vacant"      {{ old('status','vacant') === 'vacant'      ? 'selected' : '' }}>🟢 Vacant</option>
                            <option value="occupied"    {{ old('status') === 'occupied'    ? 'selected' : '' }}>🔵 Occupied</option>
                            <option value="maintenance" {{ old('status') === 'maintenance' ? 'selected' : '' }}>🟡 Maintenance</option>
                        </select>
                        @error('status')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="floor" class="block text-sm font-semibold text-gray-700 mb-2">Floor</label>
                        <input type="number" name="floor" id="floor" value="{{ old('floor') }}" placeholder="0 = Ground, 1 = First…"
                               class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all">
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
                            <input type="number" name="rent_amount" id="rent_amount" value="{{ old('rent_amount') }}" step="0.01" placeholder="0.00"
                                   class="w-full pl-10 pr-4 py-3 rounded-xl border-2 @error('rent_amount') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all">
                        </div>
                        @error('rent_amount')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="deposit_amount" class="block text-sm font-semibold text-gray-700 mb-2">Deposit (KES) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-bold">KES</span>
                            <input type="number" name="deposit_amount" id="deposit_amount" value="{{ old('deposit_amount') }}" step="0.01" placeholder="0.00"
                                   class="w-full pl-10 pr-4 py-3 rounded-xl border-2 @error('deposit_amount') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all">
                        </div>
                        @error('deposit_amount')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="size_sqm" class="block text-sm font-semibold text-gray-700 mb-2">Size (m²)</label>
                        <div class="relative">
                            <input type="number" name="size_sqm" id="size_sqm" value="{{ old('size_sqm') }}" step="0.01" placeholder="e.g. 45.5"
                                   class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all pr-12">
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
                        <input type="text" name="features" id="features" value="{{ old('features') }}" placeholder="e.g. WiFi, TV, Balcony, Parking"
                               class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all">
                        @error('features')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="amenities" class="block text-sm font-semibold text-gray-700 mb-2">Amenities</label>
                        <input type="text" name="amenities" id="amenities" value="{{ old('amenities') }}" placeholder="e.g. Gym, Swimming Pool, Elevator"
                               class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all">
                        @error('amenities')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">Notes</label>
                        <textarea name="notes" id="notes" rows="3" placeholder="Any additional notes about this unit…"
                                  class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all resize-none">{{ old('notes') }}</textarea>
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
                Cancel
            </a>
            <button type="submit"
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Create Unit
            </button>
        </div>
    </form>

</x-admin-layout>
