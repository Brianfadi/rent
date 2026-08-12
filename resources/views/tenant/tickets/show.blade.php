<x-tenant-layout>
    <x-slot name="title">{{ $ticket->subject }}</x-slot>

    <div class="mb-6">
        <a href="{{ route('tenant.tickets.index') }}" class="text-sm text-emerald-600 hover:underline inline-flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Tickets
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-3xl">
        <div class="p-6 border-b bg-gray-50">
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">{{ $ticket->subject }}</h3>
                    <p class="text-sm text-gray-500 mt-1">Created {{ $ticket->created_at->format('d M Y, h:i A') }}</p>
                </div>
                <div class="flex gap-2">
                    <span class="px-2 py-1 text-xs rounded-full font-medium
                        @if($ticket->priority === 'high') bg-red-100 text-red-700
                        @elseif($ticket->priority === 'medium') bg-yellow-100 text-yellow-700
                        @else bg-blue-100 text-blue-700 @endif">
                        {{ ucfirst($ticket->priority) }}
                    </span>
                    <span class="px-2 py-1 text-xs rounded-full font-medium
                        @if($ticket->status === 'open') bg-green-100 text-green-700
                        @elseif($ticket->status === 'in_progress') bg-blue-100 text-blue-700
                        @elseif($ticket->status === 'resolved') bg-gray-100 text-gray-700
                        @elseif($ticket->status === 'closed') bg-gray-100 text-gray-500
                        @else bg-yellow-100 text-yellow-700 @endif">
                        {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="p-6">
            <h4 class="text-sm font-medium text-gray-700 mb-2">Description</h4>
            <div class="prose prose-sm max-w-none text-gray-700 whitespace-pre-wrap">
                {{ $ticket->description }}
            </div>
        </div>

        @if($ticket->admin_notes)
            <div class="p-6 border-t bg-blue-50">
                <h4 class="text-sm font-medium text-blue-800 mb-2">Admin Notes</h4>
                <div class="prose prose-sm max-w-none text-blue-700 whitespace-pre-wrap">
                    {{ $ticket->admin_notes }}
                </div>
            </div>
        @endif
    </div>
</x-tenant-layout>
