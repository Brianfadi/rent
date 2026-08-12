<x-admin-layout>
    <x-slot name="title">Edit Tenant</x-slot>

    {{-- Hero --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 via-violet-600 to-purple-700 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-8 -right-8 w-40 h-40 rounded-full bg-white/10"></div>
        <div class="absolute bottom-0 right-1/4 w-20 h-20 rounded-full bg-white/5"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <a href="{{ route('admin.tenants.index') }}"
                   class="inline-flex items-center gap-1.5 text-white/70 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back to Tenants
                </a>
                <h1 class="text-2xl font-extrabold text-white">Edit Tenant</h1>
                <p class="text-indigo-200 text-sm mt-1">Updating <span class="font-bold text-white">{{ $tenant->full_name }}</span></p>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('admin.tenants.show', $tenant) }}"
                   class="inline-flex items-center gap-1.5 bg-white/15 hover:bg-white/25 border border-white/30 text-white text-xs font-semibold px-3 py-2 rounded-xl transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    View
                </a>
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center border border-white/30">
                    @if($tenant->photo)
                        <img src="{{ asset('storage/'.$tenant->photo) }}" alt="{{ $tenant->full_name }}"
                             class="w-full h-full object-cover rounded-2xl">
                    @else
                        <span class="text-white font-black text-xl">{{ strtoupper(substr($tenant->first_name,0,1)) }}</span>
                    @endif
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

    @php $inp = 'w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all'; @endphp

    <form action="{{ route('admin.tenants.update', $tenant) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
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
                        <input type="text" name="first_name" id="first_name" value="{{ old('first_name', $tenant->first_name) }}" class="{{ $inp }} @error('first_name') border-red-400 bg-red-50 @endif">
                        @error('first_name')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="last_name" class="block text-sm font-semibold text-gray-700 mb-2">Last Name <span class="text-red-500">*</span></label>
                        <input type="text" name="last_name" id="last_name" value="{{ old('last_name', $tenant->last_name) }}" class="{{ $inp }} @error('last_name') border-red-400 bg-red-50 @endif">
                        @error('last_name')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email', $tenant->email) }}" class="{{ $inp }} @error('email') border-red-400 bg-red-50 @endif">
                        @error('email')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Phone <span class="text-red-500">*</span></label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $tenant->phone) }}" class="{{ $inp }} @error('phone') border-red-400 bg-red-50 @endif">
                        @error('phone')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="date_of_birth" class="block text-sm font-semibold text-gray-700 mb-2">Date of Birth</label>
                        <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth', $tenant->date_of_birth?->format('Y-m-d')) }}" class="{{ $inp }}">
                    </div>
                    <div>
                        <label for="gender" class="block text-sm font-semibold text-gray-700 mb-2">Gender</label>
                        <select name="gender" id="gender" class="{{ $inp }} bg-white">
                            <option value="">— Select gender —</option>
                            <option value="male"   @selected(old('gender',$tenant->gender)==='male')>Male</option>
                            <option value="female" @selected(old('gender',$tenant->gender)==='female')>Female</option>
                            <option value="other"  @selected(old('gender',$tenant->gender)==='other')>Other</option>
                        </select>
                    </div>
                    <div>
                        <label for="id_type" class="block text-sm font-semibold text-gray-700 mb-2">ID Type</label>
                        <select name="id_type" id="id_type" class="{{ $inp }} bg-white">
                            <option value="">— Select type —</option>
                            <option value="national_id"      @selected(old('id_type',$tenant->id_type)==='national_id')>National ID</option>
                            <option value="Passport"         @selected(old('id_type',$tenant->id_type)==='Passport')>Passport</option>
                            <option value="Driver's License" @selected(old('id_type',$tenant->id_type)==="Driver's License")>Driver's License</option>
                        </select>
                    </div>
                    <div>
                        <label for="id_number" class="block text-sm font-semibold text-gray-700 mb-2">ID Number</label>
                        <input type="text" name="id_number" id="id_number" value="{{ old('id_number', $tenant->id_number) }}" class="{{ $inp }} font-mono">
                    </div>
                    <div>
                        <label for="occupation" class="block text-sm font-semibold text-gray-700 mb-2">Occupation</label>
                        <input type="text" name="occupation" id="occupation" value="{{ old('occupation', $tenant->occupation) }}" class="{{ $inp }}">
                    </div>
                    {{-- Photo --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Photo</label>
                        @if($tenant->photo)
                            <div class="flex items-center gap-3 mb-3 p-3 bg-violet-50 border border-violet-100 rounded-xl">
                                <img src="{{ asset('storage/'.$tenant->photo) }}" alt="{{ $tenant->full_name }}"
                                     class="w-12 h-12 rounded-xl object-cover border border-violet-200 flex-shrink-0">
                                <div>
                                    <p class="text-xs font-semibold text-gray-700">Current photo</p>
                                    <p class="text-xs text-amber-600 mt-0.5">Upload below to replace it.</p>
                                </div>
                            </div>
                        @endif
                        <label for="photo"
                               class="flex flex-col items-center justify-center w-full h-20 border-2 border-dashed border-gray-300 rounded-2xl cursor-pointer bg-gray-50 hover:bg-violet-50 hover:border-violet-400 transition-all group overflow-hidden">
                            <div id="photo-placeholder" class="flex items-center gap-2 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-violet-500 transition-colors" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                <p class="text-xs text-gray-500 group-hover:text-violet-600 font-medium">Upload new photo</p>
                            </div>
                            <img id="photo-preview" src="#" alt="Preview" class="hidden absolute inset-0 w-full h-full object-cover">
                            <input type="file" name="photo" id="photo" accept="image/*" class="hidden">
                        </label>
                    </div>
                </div>
            </div>

            {{-- Employer --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-blue-50 to-cyan-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div><p class="text-sm font-bold text-gray-800">Employer Details</p></div>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="employer_name" class="block text-sm font-semibold text-gray-700 mb-2">Employer Name</label>
                        <input type="text" name="employer_name" id="employer_name" value="{{ old('employer_name', $tenant->employer_name) }}" class="{{ $inp }}">
                    </div>
                    <div>
                        <label for="employer_phone" class="block text-sm font-semibold text-gray-700 mb-2">Employer Phone</label>
                        <input type="text" name="employer_phone" id="employer_phone" value="{{ old('employer_phone', $tenant->employer_phone) }}" class="{{ $inp }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="employer_address" class="block text-sm font-semibold text-gray-700 mb-2">Employer Address</label>
                        <textarea name="employer_address" id="employer_address" rows="2" class="{{ $inp }} resize-none">{{ old('employer_address', $tenant->employer_address) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Emergency & Notes --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-rose-50 to-pink-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-rose-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div><p class="text-sm font-bold text-gray-800">Emergency Contact & Notes</p></div>
                </div>
                <div class="p-6 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="emergency_contact_name" class="block text-sm font-semibold text-gray-700 mb-2">Contact Name</label>
                            <input type="text" name="emergency_contact_name" id="emergency_contact_name" value="{{ old('emergency_contact_name', $tenant->emergency_contact_name) }}" class="{{ $inp }}">
                        </div>
                        <div>
                            <label for="emergency_contact_phone" class="block text-sm font-semibold text-gray-700 mb-2">Contact Phone</label>
                            <input type="text" name="emergency_contact_phone" id="emergency_contact_phone" value="{{ old('emergency_contact_phone', $tenant->emergency_contact_phone) }}" class="{{ $inp }}">
                        </div>
                    </div>
                    <div>
                        <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">Notes</label>
                        <textarea name="notes" id="notes" rows="3" class="{{ $inp }} resize-none">{{ old('notes', $tenant->notes) }}</textarea>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-5 flex items-center justify-between bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4">
            <a href="{{ route('admin.tenants.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>Discard
            </a>
            <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Save Changes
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
