<x-tenant-layout>
    <x-slot name="title">Maintenance Requests</x-slot>

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800">My Maintenance Requests</h2>
        <a href="{{ route('tenant.maintenance.create') }}"
            class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition-colors text-sm font-medium">
            + New Request
        </a>
    </div>

    @if($requests->count())
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($requests as $req)
                <a href="{{ route('tenant.maintenance.show', $req) }}"
                    class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md hover:border-emerald-200 transition-all">
                    <div class="flex items-start justify-between mb-3">
                        <h3 class="font-semibold text-gray-800 truncate">{{ $req->title }}</h3>
                        <span class="text-xs px-2 py-1 rounded-full shrink-0 ml-2
                            {{ $req->priority === 'emergency' ? 'bg-red-100 text-red-700' : '' }}
                            {{ $req->priority === 'high' ? 'bg-orange-100 text-orange-700' : '' }}
                            {{ $req->priority === 'medium' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $req->priority === 'low' ? 'bg-blue-100 text-blue-700' : '' }}">
                            {{ ucfirst($req->priority) }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <div class="flex items-center gap-3">
                            <span class="text-gray-500">{{ $req->unit?->unit_number ?? 'N/A' }}</span>
                            <span class="text-gray-400">|</span>
                            <span class="text-gray-500">{{ $req->created_at->format('d M Y') }}</span>
                        </div>
                        <span class="text-xs px-2 py-1 rounded-full
                            {{ $req->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $req->status === 'in_progress' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $req->status === 'pending' ? 'bg-gray-100 text-gray-700' : '' }}
                            {{ $req->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                            {{ ucfirst(str_replace('_', ' ', $req->status)) }}
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-700 mb-1">No Maintenance Requests</h3>
            <p class="text-gray-500 text-sm mb-4">You haven't submitted any maintenance requests yet.</p>
            <a href="{{ route('tenant.maintenance.create') }}"
                class="inline-block bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition-colors text-sm font-medium">
                Submit Your First Request
            </a>
        </div>
    @endif
</x-tenant-layout>
