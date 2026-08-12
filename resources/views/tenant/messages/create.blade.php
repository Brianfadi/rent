<x-tenant-layout>
    <x-slot name="title">Compose Message</x-slot>

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Compose Message</h2>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 max-w-3xl">
        <form action="{{ route('tenant.messages.store') }}" method="POST">
            @csrf

            <div class="space-y-6">
                <div>
                    <label for="receiver_id" class="block text-sm font-medium text-gray-700 mb-1">Recipient</label>
                    <select name="receiver_id" id="receiver_id" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">Select recipient</option>
                        @foreach($adminUsers ?? [] as $admin)
                            <option value="{{ $admin->id }}" {{ old('receiver_id') == $admin->id ? 'selected' : '' }}>{{ $admin->name }}</option>
                        @endforeach
                    </select>
                    @error('receiver_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                    <input type="text" name="subject" id="subject" value="{{ old('subject', request('subject')) }}" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-emerald-500 focus:border-emerald-500" placeholder="Enter subject">
                    @error('subject') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                    <textarea name="message" id="message" rows="6" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-emerald-500 focus:border-emerald-500" placeholder="Type your message here...">{{ old('message') }}</textarea>
                    @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 mt-6 pt-4 border-t">
                <a href="{{ route('tenant.messages.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium">Send Message</button>
            </div>
        </form>
    </div>
</x-tenant-layout>
