<x-admin-layout>
    <x-slot name="title">New Tenant</x-slot>

    {{-- Hero --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-violet-600 via-indigo-600 to-blue-700 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-8 -right-8 w-40 h-40 rounded-full bg-white/10"></div>
        <div class="absolute bottom-0 right-1/4 w-20 h-20 rounded-full bg-white/5"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <a href="{{ route('admin.tenants.index') }}"
                   class="inline-flex items-center gap-1.5 text-white/70 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back to Tenants
                </a>
                <h1 class="text-2xl font-extrabold text-white">Add New Tenant</h1>
                <p class="text-indigo-200 text-sm mt-1">Register a new tenant and create their portal account</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0 border border-white/30">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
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

    @php $inp = 'w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all'; @endphp

    <form action="{{ route('admin.tenants.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="space-y-5">

            {{-- Personal Info --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-violet-50 to-indigo-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-violet-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <div><p class="text-sm font-bold text-gray-800">Personal Information</p><p class="text-xs text-gray-400">Basic details and identification</p></div>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="first_name" class="block text-sm font-semibold text-gray-700 mb-2">First Name <span class="text-red-500">*</span></label>
                        <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" placeholder="Jane" class="{{ $inp }} @error('first_name') border-red-400 bg-red-50 @endif">
                        @error('first_name')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="last_name" class="block text-sm font-semibold text-gray-700 mb-2">Last Name <span class="text-red-500">*</span></label>
                        <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" placeholder="Doe" class="{{ $inp }} @error('last_name') border-red-400 bg-red-50 @endif">
                        @error('last_name')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="jane@example.com" class="{{ $inp }} @error('email') border-red-400 bg-red-50 @endif">
                        @error('email')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Phone <span class="text-red-500">*</span></label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="+254700000000" class="{{ $inp }} @error('phone') border-red-400 bg-red-50 @endif">
                        @error('phone')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="date_of_birth" class="block text-sm font-semibold text-gray-700 mb-2">Date of Birth</label>
                        <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth') }}" class="{{ $inp }}">
                        @error('date_of_birth')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="gender" class="block text-sm font-semibold text-gray-700 mb-2">Gender</label>
                        <select name="gender" id="gender" class="{{ $inp }} bg-white">
                            <option value="">— Select gender —</option>
                            <option value="male"   @selected(old('gender')==='male')>Male</option>
                            <option value="female" @selected(old('gender')==='female')>Female</option>
                            <option value="other"  @selected(old('gender')==='other')>Other</option>
                        </select>
                        @error('gender')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="id_type" class="block text-sm font-semibold text-gray-700 mb-2">ID Type</label>
                        <select name="id_type" id="id_type" class="{{ $inp }} bg-white">
                            <option value="">— Select type —</option>
                            <option value="national_id"      @selected(old('id_type')==='national_id')>National ID</option>
                            <option value="Passport"         @selected(old('id_type')==='Passport')>Passport</option>
                            <option value="Driver's License" @selected(old('id_type')==="Driver's License")>Driver's License</option>
                        </select>
                        @error('id_type')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="id_number" class="block text-sm font-semibold text-gray-700 mb-2">ID Number</label>
                        <input type="text" name="id_number" id="id_number" value="{{ old('id_number') }}" placeholder="e.g. 12345678" class="{{ $inp }} font-mono">
                        @error('id_number')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="occupation" class="block text-sm font-semibold text-gray-700 mb-2">Occupation</label>
                        <input type="text" name="occupation" id="occupation" value="{{ old('occupation') }}" placeholder="e.g. Software Engineer" class="{{ $inp }}">
                        @error('occupation')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    {{-- Photo --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Photo</label>
                        <label for="photo"
                               class="flex flex-col items-center justify-center w-full h-24 border-2 border-dashed border-gray-300 rounded-2xl cursor-pointer bg-gray-50 hover:bg-violet-50 hover:border-violet-400 transition-all group overflow-hidden">
                            <div id="photo-placeholder" class="flex flex-col items-center gap-1 pointer-events-none">
                                <svg class="w-6 h-6 text-gray-400 group-hover:text-violet-500 transition-colors" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                <p class="text-xs text-gray-500 group-hover:text-violet-600 font-medium">Upload photo</p>
                            </div>
                            <img id="photo-preview" src="#" alt="Preview" class="hidden absolute inset-0 w-full h-full object-cover">
                            <input type="file" name="photo" id="photo" accept="image/*" class="hidden">
                        </label>
                        @error('photo')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Employer --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-blue-50 to-cyan-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div><p class="text-sm font-bold text-gray-800">Employer Details</p><p class="text-xs text-gray-400">Optional employment information</p></div>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="employer_name" class="block text-sm font-semibold text-gray-700 mb-2">Employer Name</label>
                        <input type="text" name="employer_name" id="employer_name" value="{{ old('employer_name') }}" placeholder="Company Ltd" class="{{ $inp }}">
                    </div>
                    <div>
                        <label for="employer_phone" class="block text-sm font-semibold text-gray-700 mb-2">Employer Phone</label>
                        <input type="text" name="employer_phone" id="employer_phone" value="{{ old('employer_phone') }}" placeholder="+254200000000" class="{{ $inp }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="employer_address" class="block text-sm font-semibold text-gray-700 mb-2">Employer Address</label>
                        <textarea name="employer_address" id="employer_address" rows="2" placeholder="Street, City" class="{{ $inp }} resize-none">{{ old('employer_address') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Emergency & Notes --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-rose-50 to-pink-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-rose-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div><p class="text-sm font-bold text-gray-800">Emergency Contact & Notes</p><p class="text-xs text-gray-400">In case of emergency</p></div>
                </div>
                <div class="p-6 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="emergency_contact_name" class="block text-sm font-semibold text-gray-700 mb-2">Contact Name</label>
                            <input type="text" name="emergency_contact_name" id="emergency_contact_name" value="{{ old('emergency_contact_name') }}" placeholder="John Doe" class="{{ $inp }}">
                            @error('emergency_contact_name')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="emergency_contact_phone" class="block text-sm font-semibold text-gray-700 mb-2">Contact Phone</label>
                            <input type="text" name="emergency_contact_phone" id="emergency_contact_phone" value="{{ old('emergency_contact_phone') }}" placeholder="+254700000000" class="{{ $inp }}">
                            @error('emergency_contact_phone')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">Notes</label>
                        <textarea name="notes" id="notes" rows="3" placeholder="Any additional notes about this tenant…" class="{{ $inp }} resize-none">{{ old('notes') }}</textarea>
                    </div>
                    {{-- Info notice --}}
                    <div class="flex items-start gap-3 bg-blue-50 border border-blue-200 rounded-xl px-4 py-3">
                        <svg class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-xs text-blue-700 font-medium">A tenant portal account will be created automatically with default password <span class="font-mono font-bold">password</span>. Ask the tenant to change it on first login.</p>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-5 flex items-center justify-between bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4">
            <a href="{{ route('admin.tenants.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>Cancel
            </a>
            <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-700 hover:to-indigo-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Create Tenant
            </button>
        </div>
    </form>

    @push('scripts')
    <script>
        const photoInput = document.getElementById('photo');
        const photoPreview = document.getElementById('photo-preview');
        const photoPlaceholder = document.getElementById('photo-placeholder');
        photoInput.addEventListener('change', () => {
            if (!photoInput.files[0]) return;
            const reader = new FileReader();
            reader.onload = e => {
                photoPreview.src = e.target.result;
                photoPreview.classList.remove('hidden');
                photoPlaceholder.classList.add('hidden');
            };
            reader.readAsDataURL(photoInput.files[0]);
        });
    </script>
    @endpush

</x-admin-layout>
