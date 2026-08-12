<x-admin-layout>
    <x-slot name="title">Document Details</x-slot>

    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">{{ $document->name }}</h2>
        <div class="space-x-2">
            <a href="{{ route('admin.documents.download', $document) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Download</a>
            <a href="{{ route('admin.documents.edit', $document) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Edit</a>
            <a href="{{ route('admin.documents.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Back</a>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Document Information</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $document->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Category</dt>
                        <dd class="mt-1">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                @if ($document->category === 'lease_agreement') bg-green-100 text-green-800
                                @elseif ($document->category === 'tenant_doc') bg-blue-100 text-blue-800
                                @elseif ($document->category === 'property_doc') bg-purple-100 text-purple-800
                                @elseif ($document->category === 'inspection_report') bg-orange-100 text-orange-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ $document->category ? ucfirst(str_replace('_', ' ', $document->category)) : 'Uncategorized' }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">File Type</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $document->file_type ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">File Size</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            @if ($document->file_size >= 1048576)
                                {{ round($document->file_size / 1048576, 2) }} MB
                            @elseif ($document->file_size >= 1024)
                                {{ round($document->file_size / 1024, 2) }} KB
                            @elseif ($document->file_size)
                                {{ $document->file_size }} B
                            @else
                                N/A
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Uploaded By</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $document->uploader->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Uploaded At</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $document->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Last Updated</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $document->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-xs font-medium text-gray-500 uppercase">Notes</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $document->notes ?? 'N/A' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="space-y-6">
            @if ($document->property)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Property</h3>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $document->property->name }}</dd>
                    </div>
                </dl>
            </div>
            @endif

            @if ($document->tenant)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Tenant</h3>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $document->tenant->full_name ?? $document->tenant->name }}</dd>
                    </div>
                </dl>
            </div>
            @endif

            @if ($document->lease)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Lease</h3>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Lease ID</dt>
                        <dd class="mt-1 text-sm text-gray-900">#{{ $document->lease->id }}</dd>
                    </div>
                </dl>
            </div>
            @endif

            <form action="{{ route('admin.documents.destroy', $document) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this document?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Delete Document</button>
            </form>
        </div>
    </div>
</x-admin-layout>
