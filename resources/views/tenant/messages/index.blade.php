<x-tenant-layout>
    <x-slot name="title">Messages</x-slot>

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Messages</h2>
        <a href="{{ route('tenant.messages.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Compose
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @forelse($messages as $message)
            <a href="{{ route('tenant.messages.show', $message) }}" class="block border-b border-gray-100 last:border-0 hover:bg-gray-50 transition-colors">
                <div class="p-4">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start gap-3 flex-1 min-w-0">
                            <div class="flex-shrink-0 mt-1">
                                @if(!$message->is_read && $message->receiver_id === auth()->id())
                                    <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full inline-block"></span>
                                @else
                                    <span class="w-2.5 h-2.5 bg-gray-300 rounded-full inline-block"></span>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium {{ !$message->is_read && $message->receiver_id === auth()->id() ? 'text-gray-900' : 'text-gray-700' }}">
                                    {{ $message->subject }}
                                </p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    @if($message->sender_id === auth()->id())
                                        To: {{ $message->receiver->name }}
                                    @else
                                        From: {{ $message->sender->name }}
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="flex-shrink-0 ml-4 text-right">
                            <p class="text-xs text-gray-400">{{ $message->created_at->format('d M Y') }}</p>
                            <p class="text-xs text-gray-400">{{ $message->created_at->format('h:i A') }}</p>
                        </div>
                    </div>
                </div>
            </a>
        @empty
            <div class="p-12 text-center">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                <p class="text-gray-500 text-sm">No messages yet.</p>
                <a href="{{ route('tenant.messages.create') }}" class="text-emerald-600 hover:underline text-sm mt-2 inline-block">Send your first message</a>
            </div>
        @endforelse
    </div>
</x-tenant-layout>
