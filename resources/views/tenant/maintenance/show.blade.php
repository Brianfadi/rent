<x-tenant-layout>
    <x-slot name="title">{{ $request->title }}</x-slot>

    <div class="max-w-3xl mx-auto space-y-6">
        <a href="{{ route('tenant.maintenance.index') }}"
            class="inline-flex items-center text-sm text-gray-500 hover:text-emerald-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to Maintenance
        </a>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">{{ $request->title }}</h2>
                        <p class="text-sm text-gray-500 mt-1">Unit {{ $request->unit?->unit_number ?? 'N/A' }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs px-3 py-1.5 rounded-full font-medium
                            {{ $request->priority === 'emergency' ? 'bg-red-100 text-red-700' : '' }}
                            {{ $request->priority === 'high' ? 'bg-orange-100 text-orange-700' : '' }}
                            {{ $request->priority === 'medium' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $request->priority === 'low' ? 'bg-blue-100 text-blue-700' : '' }}">
                            {{ ucfirst($request->priority) }}
                        </span>
                        <span class="text-xs px-3 py-1.5 rounded-full font-medium
                            {{ $request->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $request->status === 'in_progress' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $request->status === 'pending' ? 'bg-gray-100 text-gray-700' : '' }}
                            {{ $request->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                            {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="p-6 space-y-4">
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-1">Description</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">{{ $request->description ?? 'No description provided.' }}</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-2">
                    <div>
                        <p class="text-xs text-gray-500">Submitted</p>
                        <p class="text-sm font-medium text-gray-800">{{ $request->created_at->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Assigned Staff</p>
                        <p class="text-sm font-medium text-gray-800">{{ $request->assignedStaff?->name ?? 'Unassigned' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Scheduled Date</p>
                        <p class="text-sm font-medium text-gray-800">{{ $request->scheduled_date?->format('d M Y') ?? 'Not scheduled' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Completed Date</p>
                        <p class="text-sm font-medium text-gray-800">{{ $request->completed_date?->format('d M Y') ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            @if($request->cost_amount)
                <div class="mx-6 mb-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <p class="text-xs text-gray-500">Cost</p>
                    <p class="text-lg font-bold text-gray-800">KES {{ number_format($request->cost_amount, 2) }}</p>
                    @if($request->cost_description)
                        <p class="text-sm text-gray-600 mt-1">{{ $request->cost_description }}</p>
                    @endif
                </div>
            @endif
        </div>

        @if($request->notes && $request->notes->count())
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="p-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">Notes & Comments</h3>
                </div>
                <div class="p-4 space-y-4">
                    @foreach($request->notes as $note)
                        <div class="flex gap-3 {{ $note->is_tenant ? 'flex-row-reverse' : '' }}">
                            <div class="flex-1 {{ $note->is_tenant ? 'text-right' : '' }}">
                                <div class="inline-block text-left max-w-lg p-3 rounded-lg
                                    {{ $note->is_tenant ? 'bg-emerald-50 text-emerald-800' : 'bg-gray-50 text-gray-700' }}">
                                    <p class="text-sm">{{ $note->content }}</p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        {{ $note->user?->name ?? 'System' }} &middot; {{ $note->created_at->format('d M Y H:i') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800">Add a Comment</h3>
            </div>
            <form action="{{ route('tenant.maintenance.comment', $request) }}" method="POST" class="p-4">
                @csrf
                <textarea name="content" rows="3" placeholder="Type your comment..."
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">{{ old('content') }}</textarea>
                @error('content')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <div class="mt-3 flex justify-end">
                    <button type="submit"
                        class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition-colors text-sm font-medium">
                        Post Comment
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-tenant-layout>
