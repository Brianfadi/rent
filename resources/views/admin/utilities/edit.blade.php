<x-admin-layout>
    <x-slot name="title">Edit Utility Bill</x-slot>

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit Utility Bill</h2>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-3xl">
        <form action="{{ route('admin.utilities.update', $utility) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="unit_id" class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                    <select name="unit_id" id="unit_id" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Unit</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('unit_id', $utility->unit_id) == $unit->id ? 'selected' : '' }}>{{ $unit->unit_number }} - {{ $unit->property->name }}</option>
                        @endforeach
                    </select>
                    @error('unit_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tenant_id" class="block text-sm font-medium text-gray-700 mb-1">Tenant (Optional)</label>
                    <select name="tenant_id" id="tenant_id" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Tenant</option>
                        @foreach ($tenants as $tenant)
                            <option value="{{ $tenant->id }}" {{ old('tenant_id', $utility->tenant_id) == $tenant->id ? 'selected' : '' }}>{{ $tenant->full_name }}</option>
                        @endforeach
                    </select>
                    @error('tenant_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                    <select name="type" id="type" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Type</option>
                        <option value="water" {{ old('type', $utility->type) === 'water' ? 'selected' : '' }}>Water</option>
                        <option value="electricity" {{ old('type', $utility->type) === 'electricity' ? 'selected' : '' }}>Electricity</option>
                        <option value="gas" {{ old('type', $utility->type) === 'gas' ? 'selected' : '' }}>Gas</option>
                        <option value="internet" {{ old('type', $utility->type) === 'internet' ? 'selected' : '' }}>Internet</option>
                        <option value="other" {{ old('type', $utility->type) === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Amount (KES)</label>
                    <input type="number" name="amount" id="amount" value="{{ old('amount', $utility->amount) }}" step="0.01" min="0" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="bill_period" class="block text-sm font-medium text-gray-700 mb-1">Bill Period</label>
                    <input type="text" name="bill_period" id="bill_period" value="{{ old('bill_period', $utility->bill_period) }}" placeholder="e.g. January 2025" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('bill_period') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">Due Date (Optional)</label>
                    <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $utility->due_date?->format('Y-m-d')) }}" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('due_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="status" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="pending" {{ old('status', $utility->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ old('status', $utility->status) === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="overdue" {{ old('status', $utility->status) === 'overdue' ? 'selected' : '' }}>Overdue</option>
                    </select>
                    @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes (Optional)</label>
                    <textarea name="notes" id="notes" rows="3" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $utility->notes) }}</textarea>
                    @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 mt-6 pt-4 border-t">
                <a href="{{ route('admin.utilities.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium">Update Bill</button>
            </div>
        </form>
    </div>
</x-admin-layout>
