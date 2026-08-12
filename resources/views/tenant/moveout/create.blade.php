<x-tenant-layout>
    <x-slot name="title">Move-Out Request</x-slot>

    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            <div>
                <p class="text-sm font-medium text-red-800">Important Notice</p>
                <p class="text-xs text-red-700 mt-1">By submitting a move-out request, you acknowledge the terms of your lease agreement. Early termination may result in penalties as outlined in your lease contract. You are required to provide at least 30 days' notice. The property will be inspected upon vacating, and any damages may be deducted from your security deposit.</p>
            </div>
        </div>
    </div>

    @if(isset($activeLease) && $activeLease)
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
            <p class="text-sm font-medium text-blue-800">Current Lease</p>
            <p class="text-xs text-blue-700 mt-1">
                Lease #{{ $activeLease->lease_number ?? $activeLease->id }} —
                {{ $activeLease->start_date->format('d M Y') }} to {{ $activeLease->end_date->format('d M Y') }}
                ({{ $activeLease->unit->unit_number ?? 'N/A' }})
            </p>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 max-w-3xl">
        <form action="{{ route('tenant.moveout.store') }}" method="POST">
            @csrf

            <div class="space-y-6">
                <div>
                    <label for="requested_move_out_date" class="block text-sm font-medium text-gray-700 mb-1">Requested Move-Out Date</label>
                    <input type="date" name="requested_move_out_date" id="requested_move_out_date" value="{{ old('requested_move_out_date') }}" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                    @error('requested_move_out_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">Reason for Moving Out</label>
                    <textarea name="reason" id="reason" rows="5" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-emerald-500 focus:border-emerald-500" placeholder="Please provide your reason for moving out...">{{ old('reason') }}</textarea>
                    @error('reason') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 mt-6 pt-4 border-t">
                <a href="{{ route('tenant.dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium">Submit Move-Out Request</button>
            </div>
        </form>
    </div>
</x-tenant-layout>
