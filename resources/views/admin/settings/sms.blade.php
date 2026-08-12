<x-admin-layout>
    <x-slot name="title">SMS Settings</x-slot>

    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-violet-700 via-purple-700 to-indigo-800 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-8 -right-8 w-40 h-40 rounded-full bg-white/5"></div>
        <div class="absolute bottom-0 right-1/4 w-20 h-20 rounded-full bg-white/5"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center gap-1.5 text-white/50 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back to Settings
                </a>
                <h1 class="text-2xl font-extrabold text-white">SMS Gateway Settings</h1>
                <p class="text-violet-200 text-sm mt-1">Configure SMS provider, API key and sender ID</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3.5 rounded-2xl mb-6 shadow-sm">
            <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    <div class="max-w-2xl">
        <form action="{{ route('admin.settings.update-sms') }}" method="POST">
            @csrf
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-5">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-violet-50 to-purple-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-violet-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    </div>
                    <div><p class="text-sm font-bold text-gray-800">SMS Provider</p><p class="text-xs text-gray-400">API credentials and sender info</p></div>
                </div>
                <div class="p-6 space-y-5">
                    <div>
                        <label for="sms_provider" class="block text-sm font-semibold text-gray-700 mb-2">Provider <span class="text-red-500">*</span></label>
                        <select name="sms_provider" id="sms_provider"
                                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all bg-white">
                            <option value="africastalking" {{ old('sms_provider','africastalking') === 'africastalking' ? 'selected' : '' }}>🌍 Africa's Talking</option>
                            <option value="twilio"         {{ old('sms_provider','africastalking') === 'twilio'         ? 'selected' : '' }}>📱 Twilio</option>
                            <option value="vonage"         {{ old('sms_provider','africastalking') === 'vonage'         ? 'selected' : '' }}>🔊 Vonage</option>
                        </select>
                        @error('sms_provider')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="sms_sender_id" class="block text-sm font-semibold text-gray-700 mb-2">Sender ID <span class="text-red-500">*</span></label>
                        <input type="text" name="sms_sender_id" id="sms_sender_id" value="{{ old('sms_sender_id','RentManager') }}" maxlength="11" placeholder="RentManager"
                               class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all font-mono">
                        <p class="text-xs text-gray-400 mt-1.5">Max 11 characters — shown as sender on SMS</p>
                        @error('sms_sender_id')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="sms_api_key" class="block text-sm font-semibold text-gray-700 mb-2">API Key <span class="text-red-500">*</span></label>
                        <input type="password" name="sms_api_key" id="sms_api_key" value="{{ old('sms_api_key') }}" placeholder="••••••••••••••••••••••••"
                               class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-100 transition-all font-mono">
                        @error('sms_api_key')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4">
                <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>Cancel
                </a>
                <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Save Settings
                </button>
            </div>
        </form>
    </div>

</x-admin-layout>
