<x-admin-layout>
    <x-slot name="title">Edit Document</x-slot>

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit Document</h2>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-3xl">
        <form action="{{ route('admin.documents.update', $document) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4 p-3 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-600">Current file: <a href="{{ route('admin.documents.download', $document) }}" class="text-blue-600 hover:text-blue-900">{{ $document->name }}</a></p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Document Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $document->name) }}" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="file" class="block text-sm font-medium text-gray-700 mb-1">Replace File (Max 10MB)</label>
                    <input type="file" name="file" id="file" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="category" id="category" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Category</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category', $document->category) === $cat ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $cat)) }}</option>
                        @endforeach
                    </select>
                    @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="property_id" class="block text-sm font-medium text-gray-700 mb-1">Property (Optional)</label>
                    <select name="property_id" id="property_id" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Property</option>
                        @foreach ($properties as $property)
                            <option value="{{ $property->id }}" {{ old('property_id', $document->property_id) == $property->id ? 'selected' : '' }}>{{ $property->name }}</option>
                        @endforeach
                    </select>
                    @error('property_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tenant_id" class="block text-sm font-medium text-gray-700 mb-1">Tenant (Optional)</label>
                    <select name="tenant_id" id="tenant_id" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Tenant</option>
                        @foreach ($tenants as $tenant)
                            <option value="{{ $tenant->id }}" {{ old('tenant_id', $document->tenant_id) == $tenant->id ? 'selected' : '' }}>{{ $tenant->full_name }}</option>
                        @endforeach
                    </select>
                    @error('tenant_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="lease_id" class="block text-sm font-medium text-gray-700 mb-1">Lease (Optional)</label>
                    <select name="lease_id" id="lease_id" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Lease</option>
                        @foreach ($leases as $lease)
                            <option value="{{ $lease->id }}" {{ old('lease_id', $document->lease_id) == $lease->id ? 'selected' : '' }}>Lease #{{ $lease->id }} - {{ $lease->tenant?->full_name ?? 'N/A' }}</option>
                        @endforeach
                    </select>
                    @error('lease_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes (Optional)</label>
                    <textarea name="notes" id="notes" rows="3" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $document->notes) }}</textarea>
                    @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 mt-6 pt-4 border-t">
                <a href="{{ route('admin.documents.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium">Update Document</button>
            </div>
        </form>
    </div>
</x-admin-layout>
