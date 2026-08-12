<x-admin-layout>
    <x-slot:header>Create Property</x-slot:header>

    {{-- Page Header --}}
    <div class="flex items-center gap-3 mb-8">
        <a href="{{ route('admin.properties.index') }}"
           class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white border border-gray-200 text-gray-500 hover:text-blue-600 hover:border-blue-200 shadow-sm transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Add New Property</h2>
            <p class="text-sm text-gray-500 mt-0.5">Fill in the details below to register a new property.</p>
        </div>
    </div>

    <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data" x-data="propertyForm()">
        @csrf

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            {{-- LEFT: Main form --}}
            <div class="xl:col-span-2 space-y-6">

                {{-- Section: Basic Info --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="p-2 bg-blue-50 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Basic Information</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Property Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                   placeholder="e.g. Sunrise Apartments"
                                   class="w-full rounded-xl border-gray-200 shadow-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition @error('name') border-red-400 @enderror">
                            @error('name') <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="property_code" class="block text-sm font-medium text-gray-700 mb-1.5">Property Code</label>
                            <input type="text" name="property_code" id="property_code" value="{{ old('property_code') }}"
                                   placeholder="Auto-generated if empty"
                                   class="w-full rounded-xl border-gray-200 shadow-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition @error('property_code') border-red-400 @enderror">
                            @error('property_code') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="property_type" class="block text-sm font-medium text-gray-700 mb-1.5">Property Type</label>
                            <select name="property_type" id="property_type"
                                    class="w-full rounded-xl border-gray-200 shadow-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition @error('property_type') border-red-400 @enderror">
                                <option value="">Select Type</option>
                                @foreach(['Apartment','Flat','Commercial Building','Office Space','Hostel','Warehouse','Residential House','Mixed Use Property'] as $type)
                                    <option value="{{ $type }}" {{ old('property_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                                @endforeach
                            </select>
                            @error('property_type') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
                            <textarea name="description" id="description" rows="4"
                                      placeholder="Brief description of the property..."
                                      class="w-full rounded-xl border-gray-200 shadow-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition @error('description') border-red-400 @enderror">{{ old('description') }}</textarea>
                            @error('description') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Section: Location --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="p-2 bg-green-50 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Location</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div class="md:col-span-2">
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-1.5">Street Address <span class="text-red-500">*</span></label>
                            <input type="text" name="address" id="address" value="{{ old('address') }}"
                                   placeholder="123 Main Street"
                                   class="w-full rounded-xl border-gray-200 shadow-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition @error('address') border-red-400 @enderror">
                            @error('address') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700 mb-1.5">City</label>
                            <input type="text" name="city" id="city" value="{{ old('city') }}" placeholder="Nairobi"
                                   class="w-full rounded-xl border-gray-200 shadow-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            @error('city') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="state" class="block text-sm font-medium text-gray-700 mb-1.5">State / County</label>
                            <input type="text" name="state" id="state" value="{{ old('state') }}" placeholder="Nairobi County"
                                   class="w-full rounded-xl border-gray-200 shadow-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            @error('state') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="zip" class="block text-sm font-medium text-gray-700 mb-1.5">ZIP / Postal Code</label>
                            <input type="text" name="zip" id="zip" value="{{ old('zip') }}" placeholder="00100"
                                   class="w-full rounded-xl border-gray-200 shadow-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            @error('zip') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="country" class="block text-sm font-medium text-gray-700 mb-1.5">Country</label>
                            <input type="text" name="country" id="country" value="{{ old('country') }}" placeholder="Kenya"
                                   class="w-full rounded-xl border-gray-200 shadow-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            @error('country') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="google_map_location" class="block text-sm font-medium text-gray-700 mb-1.5">Google Map Embed URL</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                    </svg>
                                </div>
                                <input type="text" name="google_map_location" id="google_map_location" value="{{ old('google_map_location') }}"
                                       placeholder="https://www.google.com/maps/embed?..."
                                       class="w-full pl-10 rounded-xl border-gray-200 shadow-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                            @error('google_map_location') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Section: Amenities --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="p-2 bg-amber-50 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Amenities</h3>
                    </div>

                    {{-- Quick-pick amenity tags --}}
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach(['WiFi','Parking','Gym','Swimming Pool','Security','Generator','Elevator','Water Supply','CCTV','Garden','Laundry','Air Conditioning'] as $amenity)
                            <button type="button" @click="toggleAmenity('{{ $amenity }}')"
                                    :class="amenities.includes('{{ $amenity }}') ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-300'"
                                    class="px-3 py-1.5 rounded-lg border text-xs font-medium transition-colors duration-150 select-none">
                                {{ $amenity }}
                            </button>
                        @endforeach
                    </div>

                    <div>
                        <label for="amenity_input" class="block text-sm font-medium text-gray-700 mb-1.5">Custom Amenity</label>
                        <div class="flex gap-2">
                            <input type="text" id="amenity_input" x-model="customAmenity" @keydown.enter.prevent="addCustomAmenity()"
                                   placeholder="Type and press Enter or click Add"
                                   class="flex-1 rounded-xl border-gray-200 shadow-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            <button type="button" @click="addCustomAmenity()"
                                    class="px-4 py-2 bg-gray-100 hover:bg-blue-50 text-gray-700 hover:text-blue-700 text-sm font-medium rounded-xl border border-gray-200 transition">
                                Add
                            </button>
                        </div>
                    </div>

                    {{-- Selected amenities display --}}
                    <div x-show="amenities.length > 0" class="mt-3 flex flex-wrap gap-2">
                        <template x-for="a in amenities" :key="a">
                            <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-lg">
                                <span x-text="a"></span>
                                <button type="button" @click="removeAmenity(a)" class="hover:text-red-500 transition ml-0.5">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </span>
                        </template>
                    </div>

                    {{-- Hidden inputs for amenities array --}}
                    <template x-for="a in amenities" :key="a">
                        <input type="hidden" name="amenities[]" :value="a">
                    </template>

                    @error('amenities') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

            </div>{{-- end left col --}}

            {{-- RIGHT: Sidebar panels --}}
            <div class="space-y-6">

                {{-- Status & Meta --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="p-2 bg-purple-50 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Settings</h3>
                    </div>
                    <div class="space-y-4">

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1.5">Status <span class="text-red-500">*</span></label>
                            <select name="status" id="status" class="w-full rounded-xl border-gray-200 shadow-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>✅ Active</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>⛔ Inactive</option>
                            </select>
                            @error('status') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-1.5">Category</label>
                            <select name="category" id="category" class="w-full rounded-xl border-gray-200 shadow-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                                <option value="">Select Category</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->slug }}" {{ old('category') === $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="owner_id" class="block text-sm font-medium text-gray-700 mb-1.5">Owner</label>
                            <select name="owner_id" id="owner_id" class="w-full rounded-xl border-gray-200 shadow-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                                <option value="">Select Owner</option>
                                @foreach ($owners as $owner)
                                    <option value="{{ $owner->id }}" {{ old('owner_id') == $owner->id ? 'selected' : '' }}>{{ $owner->name }}</option>
                                @endforeach
                            </select>
                            @error('owner_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                    </div>
                </div>

                {{-- Cover Image --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="p-2 bg-rose-50 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Cover Image</h3>
                    </div>

                    <div x-data="imagePreview()" class="space-y-3">
                        <div class="relative border-2 border-dashed border-gray-200 rounded-xl overflow-hidden transition hover:border-blue-300"
                             :class="preview ? 'border-solid border-blue-200' : ''">
                            <input type="file" name="image" id="image" accept="image/*"
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                   @change="handleImage($event)">
                            <div x-show="!preview" class="flex flex-col items-center justify-center py-8 text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/>
                                </svg>
                                <p class="text-sm text-gray-500">Click or drag to upload</p>
                                <p class="text-xs text-gray-400 mt-1">PNG, JPG, GIF up to 2MB</p>
                            </div>
                            <div x-show="preview" class="relative">
                                <img :src="preview" class="w-full h-40 object-cover rounded-xl">
                                <button type="button" @click.stop="clearImage()"
                                        class="absolute top-2 right-2 w-7 h-7 bg-red-500 text-white rounded-full flex items-center justify-center shadow hover:bg-red-600 z-20 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>
                        @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Gallery Images --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="p-2 bg-teal-50 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Gallery</h3>
                    </div>
                    <label for="images" class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-xl py-6 cursor-pointer hover:border-blue-300 transition text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-sm text-gray-500">Select multiple images</span>
                        <span class="text-xs text-gray-400 mt-1">PNG, JPG up to 2MB each</span>
                    </label>
                    <input type="file" name="images[]" id="images" multiple accept="image/*" class="hidden">
                    @error('images') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    @error('images.*') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

            </div>{{-- end right col --}}
        </div>{{-- end grid --}}

        {{-- Form Actions --}}
        <div class="mt-8 flex items-center justify-between bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-4">
            <a href="{{ route('admin.properties.index') }}"
               class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Cancel
            </a>
            <button type="submit"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-7 py-2.5 rounded-xl text-sm font-semibold shadow transition-colors duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                Create Property
            </button>
        </div>

    </form>

    @push('scripts')
    <script>
        function propertyForm() {
            return {
                amenities: @json(old('amenities', [])),
                customAmenity: '',
                toggleAmenity(name) {
                    const idx = this.amenities.indexOf(name);
                    if (idx > -1) this.amenities.splice(idx, 1);
                    else this.amenities.push(name);
                },
                addCustomAmenity() {
                    const val = this.customAmenity.trim();
                    if (val && !this.amenities.includes(val)) {
                        this.amenities.push(val);
                    }
                    this.customAmenity = '';
                },
                removeAmenity(name) {
                    this.amenities = this.amenities.filter(a => a !== name);
                }
            }
        }

        function imagePreview() {
            return {
                preview: null,
                handleImage(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = (e) => { this.preview = e.target.result; };
                    reader.readAsDataURL(file);
                },
                clearImage() {
                    this.preview = null;
                    document.getElementById('image').value = '';
                }
            }
        }
    </script>
    @endpush

</x-admin-layout>
