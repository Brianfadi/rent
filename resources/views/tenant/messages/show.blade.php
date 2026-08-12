<x-tenant-layout>
    <x-slot name="title">{{ $message->subject }}</x-slot>

    <div class="mb-6">
        <a href="{{ route('tenant.messages.index') }}" class="text-sm text-emerald-600 hover:underline inline-flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Messages
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-3xl">
        <div class="p-6 border-b bg-gray-50">
            <h3 class="text-lg font-semibold text-gray-800">{{ $message->subject }}</h3>
            <div class="flex flex-wrap gap-4 mt-3 text-sm text-gray-600">
                <div>
                    <span class="text-gray-400">From:</span>
                    <span class="font-medium">{{ $message->sender->name }}</span>
                </div>
                <div>
                    <span class="text-gray-400">To:</span>
                    <span class="font-medium">{{ $message->receiver->name }}</span>
                </div>
                <div>
                    <span class="text-gray-400">Date:</span>
                    <span>{{ $message->created_at->format('d M Y, h:i A') }}</span>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="prose prose-sm max-w-none text-gray-700 whitespace-pre-wrap">
                {{ $message->message }}
            </div>
        </div>

        @if($message->attachments && $message->attachments->count())
            <div class="p-6 border-t bg-gray-50">
                <h4 class="text-sm font-medium text-gray-700 mb-2">Attachments</h4>
                <div class="space-y-2">
                    @foreach($message->attachments as $attachment)
                        <a href="{{ route('tenant.messages.download', [$message, $attachment]) }}" class="flex items-center gap-2 text-sm text-emerald-600 hover:text-emerald-800">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            {{ $attachment->original_name ?? $attachment->filename }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="p-6 border-t flex items-center justify-end gap-4">
            <a href="{{ route('tenant.messages.create', ['subject' => 'Re: ' . $message->subject]) }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium">
                Reply
            </a>
        </div>
    </div>
</x-tenant-layout>
