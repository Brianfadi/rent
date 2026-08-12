<x-admin-layout>
    <x-slot:header>Edit Property</x-slot:header>

    {{-- Page Header --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('admin.properties.index') }}"
               class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to Properties
            </a>
            <h2 class="mt-1 text-2xl font-bold text-gray-800">Edit Property</h2>
            <p class="text-sm text-gray-500 mt-0.5">Update the details for <span class="font-medium text-blue-600">{{ $property->name }}</span></p>
        </div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold
            {{ $property->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
            <span class="w-1.5 h-1.5 rounded-full
                {{ $property->status === 'active' ? 'bg-green-500' : 'bg-red-400' }}"></span>
            {{ ucfirst($property->status) }}
        </span>
    </div>

    {{-- Validation Errors Banner --}}
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4 flex gap-3">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
            <div>
                <p class="text-sm font-semibold text-red-700">Please fix the following errors:</p>
                <ul class="mt-1 list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li class="text-sm text-red-600">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.properties.update', $property) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="space-y-6">

            {{-- ── Section 1: Basic Info ─────────────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-800">Basic Information</h3>
                        <p class="text-xs text-gray-500">Name, code, type and status</p>
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Name --}}
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Property Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name', $property->name) }}"
                               placeholder="e.g. Sunset Apartments"
                               class="w-full px-4 py-2.5 rounded-xl border @error('name') border-red-400 bg-red-50 @else border-gray-200 @enderror shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        @error('name') <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p> @enderror
                    </div>

                    {{-- Property Code --}}
                    <div>
                        <label for="property_code" class="block text-sm font-medium text-gray-700 mb-1.5">Property Code</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                            </span>
                            <input type="text" name="property_code" id="property_code"
                                   value="{{ old('property_code', $property->property_code) }}"
                                   placeholder="Auto-generated if empty"
                                   class="w-full pl-9 pr-4 py-2.5 rounded-xl border @error('property_code') border-red-400 bg-red-50 @else border-gray-200 @enderror shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        </div>
                        @error('property_code') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- Property Type --}}
                    <div>
                        <label for="property_type" class="block text-sm font-medium text-gray-700 mb-1.5">Property Type</label>
                        <select name="property_type" id="property_type"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                            <option value="">Select Type</option>
                            @foreach (['Apartment','Flat','Commercial Building','Office Space','Hostel','Warehouse','Residential House','Mixed Use Property'] as $type)
                                <option value="{{ $type }}" {{ old('property_type', $property->property_type) === $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                        @error('property_type') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- Category --}}
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-1.5">Category</label>
                        <select name="category" id="category"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                            <option value="">Select Category</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ old('category', $property->category) === $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1.5">Status <span class="text-red-500">*</span></label>
                        <select name="status" id="status"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                            <option value="active" {{ old('status', $property->status) === 'active' ? 'selected' : '' }}>✅ Active</option>
                            <option value="inactive" {{ old('status', $property->status) === 'inactive' ? 'selected' : '' }}>⛔ Inactive</option>
                        </select>
                        @error('status') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- Owner --}}
                    <div>
                        <label for="owner_id" class="block text-sm font-medium text-gray-700 mb-1.5">Owner</label>
                        <select name="owner_id" id="owner_id"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                            <option value="">— No Owner —</option>
                            @foreach ($owners as $owner)
                                <option value="{{ $owner->id }}" {{ old('owner_id', $property->owner_id) == $owner->id ? 'selected' : '' }}>{{ $owner->name }}</option>
                            @endforeach
                        </select>
                        @error('owner_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- Description --}}
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
                        <textarea name="description" id="description" rows="4"
                                  placeholder="Brief description of the property..."
                                  class="w-full px-4 py-2.5 rounded-xl border @error('description') border-red-400 bg-red-50 @else border-gray-200 @enderror shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-none">{{ old('description', $property->description) }}</textarea>
                        @error('description') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                </div>
            </div>

            {{-- ── Section 2: Location ───────────────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-emerald-50 to-teal-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-800">Location Details</h3>
                        <p class="text-xs text-gray-500">Address, city, state, ZIP and map link</p>
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Address --}}
                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1.5">Street Address <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            </span>
                            <input type="text" name="address" id="address"
                                   value="{{ old('address', $property->address) }}"
                                   placeholder="123 Main Street"
                                   class="w-full pl-9 pr-4 py-2.5 rounded-xl border @error('address') border-red-400 bg-red-50 @else border-gray-200 @enderror shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
                        </div>
                        @error('address') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- City --}}
                    <div>
                        <label for="city" class="block text-sm font-medium text-gray-700 mb-1.5">City</label>
                        <input type="text" name="city" id="city"
                               value="{{ old('city', $property->city) }}" placeholder="Nairobi"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
                        @error('city') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- State --}}
                    <div>
                        <label for="state" class="block text-sm font-medium text-gray-700 mb-1.5">State / Province</label>
                        <input type="text" name="state" id="state"
                               value="{{ old('state', $property->state) }}" placeholder="Nairobi County"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
                        @error('state') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- ZIP --}}
                    <div>
                        <label for="zip" class="block text-sm font-medium text-gray-700 mb-1.5">ZIP / Postal Code</label>
                        <input type="text" name="zip" id="zip"
                               value="{{ old('zip', $property->zip) }}" placeholder="00100"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
                        @error('zip') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- Country --}}
                    <div>
                        <label for="country" class="block text-sm font-medium text-gray-700 mb-1.5">Country</label>
                        <input type="text" name="country" id="country"
                               value="{{ old('country', $property->country) }}" placeholder="Kenya"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
                        @error('country') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- Google Map --}}
                    <div class="md:col-span-2">
                        <label for="google_map_location" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Google Maps Embed URL
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101"/><path stroke-linecap="round" stroke-linejoin="round" d="M10.172 13.828a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                            </span>
                            <input type="text" name="google_map_location" id="google_map_location"
                                   value="{{ old('google_map_location', $property->google_map_location) }}"
                                   placeholder="https://maps.google.com/maps?q=..."
                                   class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
                        </div>
                        @error('google_map_location') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                </div>
            </div>

            {{-- ── Section 3: Amenities ──────────────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-violet-50 to-purple-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-lg bg-violet-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-800">Amenities</h3>
                        <p class="text-xs text-gray-500">Click tags to toggle or type custom ones</p>
                    </div>
                </div>

                <div class="p-6">
                    {{-- Quick-pick amenity chips --}}
                    <div class="flex flex-wrap gap-2 mb-4" id="amenity-chips">
                        @foreach (['WiFi','Parking','Gym','Swimming Pool','Security','CCTV','Backup Generator','Elevator','Garden','Laundry','Water Storage','Borehole','Air Conditioning','Balcony','Rooftop'] as $amenity)
                            <button type="button" data-amenity="{{ $amenity }}"
                                    class="amenity-chip px-3 py-1.5 rounded-full text-xs font-medium border transition-all cursor-pointer
                                           border-gray-200 bg-gray-50 text-gray-600 hover:border-violet-400 hover:bg-violet-50 hover:text-violet-700">
                                {{ $amenity }}
                            </button>
                        @endforeach
                    </div>
                    <label for="amenities" class="block text-sm font-medium text-gray-700 mb-1.5">Or type custom amenities (comma-separated)</label>
                    <textarea name="amenities" id="amenities" rows="2"
                              placeholder="e.g. Rooftop Garden, EV Charging, Co-working Space"
                              class="w-full px-4 py-2.5 rounded-xl border border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition resize-none">{{ old('amenities', implode(', ', $property->amenities ?? [])) }}</textarea>
                    @error('amenities') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- ── Section 4: Images ─────────────────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-amber-50 to-orange-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-lg bg-amber-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-800">Property Images</h3>
                        <p class="text-xs text-gray-500">Current gallery &amp; upload new photos</p>
                    </div>
                </div>

                <div class="p-6">
                    @if ($property->images && count($property->images) > 0)
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Current Gallery ({{ count($property->images) }} photos)</p>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 mb-6">
                            @foreach ($property->images as $img)
                                <div class="relative group rounded-xl overflow-hidden border border-gray-200 shadow-sm aspect-video bg-gray-100">
                                    <img src="{{ asset('storage/' . $img) }}" alt="Property image"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors"></div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Drop zone --}}
                    <label for="images"
                           class="flex flex-col items-center justify-center w-full h-36 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-amber-50 hover:border-amber-400 transition-colors group">
                        <div class="flex flex-col items-center justify-center gap-2 text-center">
                            <svg class="w-8 h-8 text-gray-400 group-hover:text-amber-500 transition-colors" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                            </svg>
                            <p class="text-sm text-gray-500 group-hover:text-amber-600"><span class="font-semibold">Click to upload</span> or drag &amp; drop</p>
                            <p class="text-xs text-gray-400">PNG, JPG, WEBP up to 2 MB each</p>
                        </div>
                        <input type="file" name="images[]" id="images" multiple accept="image/*" class="hidden">
                    </label>

                    {{-- Preview of newly selected files --}}
                    <div id="image-preview" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 mt-4 hidden"></div>

                    @error('images') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
                    @error('images.*') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
                </div>
            </div>

        </div>{{-- end space-y-6 --}}

        {{-- ── Footer Actions ───────────────────────────────────────────── --}}
        <div class="mt-6 flex items-center justify-between bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4">
            <a href="{{ route('admin.properties.index') }}"
               class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Discard Changes
            </a>

            <button type="submit"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-sm hover:shadow-md transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                Save Changes
            </button>
        </div>

    </form>

    @push('scripts')
    <script>
        // ── Amenity chip toggle ─────────────────────────────────────────
        const amenityInput = document.getElementById('amenities');
        document.querySelectorAll('.amenity-chip').forEach(chip => {
            const name = chip.dataset.amenity;
            // pre-highlight chips already in the value
            if (amenityInput.value.split(',').map(s => s.trim()).includes(name)) {
                setActive(chip, true);
            }
            chip.addEventListener('click', () => {
                const current = amenityInput.value.split(',').map(s => s.trim()).filter(Boolean);
                const idx = current.indexOf(name);
                if (idx === -1) {
                    current.push(name);
                    setActive(chip, true);
                } else {
                    current.splice(idx, 1);
                    setActive(chip, false);
                }
                amenityInput.value = current.join(', ');
            });
        });
        function setActive(chip, active) {
            chip.classList.toggle('border-violet-500', active);
            chip.classList.toggle('bg-violet-100', active);
            chip.classList.toggle('text-violet-700', active);
            chip.classList.toggle('border-gray-200', !active);
            chip.classList.toggle('bg-gray-50', !active);
            chip.classList.toggle('text-gray-600', !active);
        }

        // ── Image upload preview ───────────────────────────────────────
        const imageInput = document.getElementById('images');
        const preview    = document.getElementById('image-preview');
        imageInput.addEventListener('change', () => {
            preview.innerHTML = '';
            if (!imageInput.files.length) { preview.classList.add('hidden'); return; }
            preview.classList.remove('hidden');
            Array.from(imageInput.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = e => {
                    const div = document.createElement('div');
                    div.className = 'relative rounded-xl overflow-hidden border border-amber-200 shadow-sm aspect-video bg-gray-100';
                    div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">
                        <span class="absolute bottom-1 right-1 bg-black/50 text-white text-[10px] px-1.5 py-0.5 rounded">New</span>`;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        });
    </script>
    @endpush

</x-admin-layout>
