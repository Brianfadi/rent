<x-admin-layout>
    <x-slot name="title">Occupancy Report</x-slot>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm font-medium text-gray-500">Total Units</p>
            <p class="text-3xl font-bold text-gray-900">{{ $totalUnits }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm font-medium text-gray-500">Occupied</p>
            <p class="text-3xl font-bold text-green-600">{{ $occupiedUnits }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm font-medium text-gray-500">Vacant</p>
            <p class="text-3xl font-bold text-yellow-600">{{ $vacantUnits }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm font-medium text-gray-500">Occupancy Rate</p>
            <p class="text-3xl font-bold text-blue-600">{{ number_format($occupancyRate, 1) }}%</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="p-4 border-b">
            <h3 class="text-lg font-semibold">Per-Property Breakdown</h3>
        </div>
        <div class="p-4">
            @if($properties->count())
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500">
                            <th class="pb-2">Property Name</th>
                            <th class="pb-2">Total Units</th>
                            <th class="pb-2">Occupied</th>
                            <th class="pb-2">Vacant</th>
                            <th class="pb-2">Occupancy Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($properties as $property)
                        <tr class="border-t">
                            <td class="py-2 font-medium text-gray-900">{{ $property->name }}</td>
                            <td class="py-2">{{ $property->total_units }}</td>
                            <td class="py-2 text-green-600">{{ $property->occupied_units }}</td>
                            <td class="py-2 text-yellow-600">{{ $property->vacant_units }}</td>
                            <td class="py-2">
                                @php $rate = $property->total_units > 0 ? ($property->occupied_units / $property->total_units) * 100 : 0; @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $rate >= 75 ? 'bg-green-100 text-green-800' : ($rate >= 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ number_format($rate, 1) }}%
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-500">No properties found</p>
            @endif
        </div>
    </div>
</x-admin-layout>
