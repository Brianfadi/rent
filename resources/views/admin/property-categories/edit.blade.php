<x-admin-layout>
    <x-slot name="title">Edit Category</x-slot>

    {{-- Hero Header --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-violet-600 via-purple-600 to-indigo-600 p-7 mb-8 shadow-lg">
        <div class="absolute -top-6 -right-6 w-36 h-36 rounded-full bg-white/10"></div>
        <div class="absolute bottom-0 left-1/3 w-20 h-20 rounded-full bg-white/5"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <a href="{{ route('admin.property-categories.index') }}"
                   class="inline-flex items-center gap-1.5 text-violet-200 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back to Categories
                </a>
                <h1 class="text-2xl font-extrabold text-white">Edit Category</h1>
                <p class="text-violet-200 text-sm mt-1">Updating <span class="font-bold text-white">{{ $propertyCategory->name }}</span></p>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('admin.property-categories.show', $propertyCategory) }}"
                   class="inline-flex items-center gap-1.5 bg-white/15 hover:bg-white/25 border border-white/30 text-white text-xs font-semibold px-3 py-2 rounded-xl transition-all backdrop-blur-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    View
                </a>
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center border border-white/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="flex gap-3 bg-red-50 border border-red-200 px-5 py-4 rounded-2xl mb-6 shadow-sm">
            <div class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <ul class="space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li class="text-xs text-red-600">• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="max-w-xl">
        <form action="{{ route('admin.property-categories.update', $propertyCategory) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-violet-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800">Update Details</p>
                        <p class="text-xs text-gray-400">Current slug: <span class="font-mono bg-gray-100 px-1.5 py-0.5 rounded text-gray-600">{{ $propertyCategory->slug }}</span></p>
                    </div>
                </div>

                <div class="p-6 space-y-6">

                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Category Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name', $propertyCategory->name) }}"
                               placeholder="e.g. Residential"
                               class="w-full px-4 py-3 rounded-xl border-2 @error('name') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all">
                        @error('name')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
                        <p class="text-xs text-gray-400 mt-2">Saving will regenerate the slug from this name.</p>
                    </div>

                    {{-- Description --}}
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                        <textarea name="description" id="description" rows="4"
                                  placeholder="Briefly describe what types of properties belong in this category…"
                                  class="w-full px-4 py-3 rounded-xl border-2 @error('description') border-red-400 bg-red-50 @else border-gray-200 hover:border-gray-300 @enderror text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all resize-none">{{ old('description', $propertyCategory->description) }}</textarea>
                        @error('description')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
                    </div>

                    {{-- Image --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Cover Image</label>

                        @if ($propertyCategory->image)
                            <div class="flex items-center gap-4 p-3 bg-violet-50 border border-violet-100 rounded-2xl mb-3">
                                <img src="{{ asset('storage/' . $propertyCategory->image) }}"
                                     alt="{{ $propertyCategory->name }}"
                                     class="w-16 h-16 object-cover rounded-xl border border-violet-200 flex-shrink-0 shadow-sm">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-gray-700">Current image</p>
                                    <p class="text-xs text-gray-400 truncate">{{ basename($propertyCategory->image) }}</p>
                                    <p class="text-xs text-amber-600 mt-1">Upload below to replace it.</p>
                                </div>
                            </div>
                        @endif

                        <label for="image"
                               class="relative flex flex-col items-center justify-center w-full h-36 border-2 border-dashed border-gray-300 rounded-2xl cursor-pointer bg-gray-50 hover:bg-violet-50 hover:border-violet-400 transition-all group overflow-hidden">
                            <div id="upload-placeholder" class="flex flex-col items-center gap-2 text-center pointer-events-none">
                                <div class="w-12 h-12 rounded-2xl bg-violet-100 group-hover:bg-violet-200 flex items-center justify-center transition-colors">
                                    <svg class="w-6 h-6 text-violet-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-semibold text-gray-600 group-hover:text-violet-700 transition-colors">Click to upload a new image</p>
                                <p class="text-xs text-gray-400">PNG, JPG, WEBP — max 2 MB</p>
                            </div>
                            <img id="img-preview" src="#" alt="Preview" class="hidden absolute inset-0 w-full h-full object-cover">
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
                    Discard
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-700 hover:to-indigo-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Save Changes
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        const imgInput    = document.getElementById('image');
        const imgPreview  = document.getElementById('img-preview');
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
