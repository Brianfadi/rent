<x-admin-layout>
    <x-slot name="title">Create Property Category</x-slot>

    {{-- Hero Header --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-600 p-7 mb-8 shadow-lg">
        <div class="absolute -top-6 -right-6 w-36 h-36 rounded-full bg-white/10"></div>
        <div class="absolute bottom-0 left-1/2 w-24 h-24 rounded-full bg-white/5"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <a href="{{ route('admin.property-categories.index') }}"
                   class="inline-flex items-center gap-1.5 text-blue-200 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back to Categories
                </a>
                <h1 class="text-2xl font-extrabold text-white">New Property Category</h1>
                <p class="text-blue-200 text-sm mt-1">Add a new classification for your properties</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0 border border-white/30">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="flex gap-3 bg-red-50 border border-red-200 px-5 py-4 rounded-2xl mb-6 shadow-sm">
            <div class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-red-700 mb-1">Please fix the following errors:</p>
                <ul class="space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li class="text-xs text-red-600">• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="max-w-xl">
        <form action="{{ route('admin.property-categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                {{-- Section header --}}
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800">Category Details</p>
                        <p class="text-xs text-gray-400">Name, description and cover image</p>
                    </div>
                </div>

                <div class="p-6 space-y-6">

                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Category Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name') }}"
                               placeholder="e.g. Residential, Commercial, Industrial…"
                               class="w-full px-4 py-3 rounded-xl border-2 @error('name') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all">
                        @error('name')
                            <p class="flex items-center gap-1 text-red-500 text-xs mt-2">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="text-xs text-gray-400 mt-2 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            A URL-friendly slug will be auto-generated from this name.
                        </p>
                    </div>

                    {{-- Description --}}
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                        <textarea name="description" id="description" rows="4"
                                  placeholder="Briefly describe what types of properties belong in this category…"
                                  class="w-full px-4 py-3 rounded-xl border-2 @error('description') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all resize-none">{{ old('description') }}</textarea>
                        @error('description')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
                    </div>

                    {{-- Image upload --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Cover Image <span class="text-gray-400 font-normal">(optional)</span></label>

                        <label for="image" id="drop-zone"
                               class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-2xl cursor-pointer bg-gray-50 hover:bg-indigo-50 hover:border-indigo-400 transition-all group overflow-hidden">
                            <div id="upload-placeholder" class="flex flex-col items-center gap-2 text-center pointer-events-none">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-100 group-hover:bg-indigo-200 flex items-center justify-center transition-colors">
                                    <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-600 group-hover:text-indigo-700 transition-colors">Click to upload or drag &amp; drop</p>
                                    <p class="text-xs text-gray-400 mt-0.5">PNG, JPG, WEBP — max 2 MB</p>
                                </div>
                            </div>
                            <img id="img-preview" src="#" alt="Preview"
                                 class="hidden absolute inset-0 w-full h-full object-cover">
                            <input type="file" name="image" id="image" accept="image/*" class="hidden">
                        </label>
                        @error('image')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="mt-4 flex items-center justify-between bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4">
                <a href="{{ route('admin.property-categories.index') }}"
                   class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    Cancel
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Create Category
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        const imgInput   = document.getElementById('image');
        const imgPreview = document.getElementById('img-preview');
        const placeholder = document.getElementById('upload-placeholder');
        imgInput.addEventListener('change', () => {
            if (!imgInput.files[0]) return;
            const reader = new FileReader();
            reader.onload = e => {
                imgPreview.src = e.target.result;
                imgPreview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(imgInput.files[0]);
        });
    </script>
    @endpush

</x-admin-layout>
