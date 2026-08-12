<x-admin-layout>
    <x-slot name="title">Email Settings</x-slot>

    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-700 via-indigo-700 to-violet-800 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-8 -right-8 w-40 h-40 rounded-full bg-white/5"></div>
        <div class="absolute bottom-0 right-1/4 w-20 h-20 rounded-full bg-white/5"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center gap-1.5 text-white/50 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back to Settings
                </a>
                <h1 class="text-2xl font-extrabold text-white">Email (SMTP) Settings</h1>
                <p class="text-blue-200 text-sm mt-1">Configure outgoing mail server and sender details</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3.5 rounded-2xl mb-6 shadow-sm">
            <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    @php $inp = 'w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all'; @endphp

    <div class="max-w-2xl">
        <form action="{{ route('admin.settings.update-email') }}" method="POST">
            @csrf
            <div class="space-y-5">

                {{-- Server --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-blue-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2"/></svg>
                        </div>
                        <div><p class="text-sm font-bold text-gray-800">Server Configuration</p><p class="text-xs text-gray-400">Driver, host, port and encryption</p></div>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="mail_driver" class="block text-sm font-semibold text-gray-700 mb-2">Mail Driver</label>
                            <select name="mail_driver" id="mail_driver" class="{{ $inp }} bg-white">
                                <option value="smtp"    {{ old('mail_driver','smtp') === 'smtp'    ? 'selected' : '' }}>SMTP</option>
                                <option value="mailgun" {{ old('mail_driver','smtp') === 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                                <option value="sendmail"{{ old('mail_driver','smtp') === 'sendmail'? 'selected' : '' }}>Sendmail</option>
                                <option value="log"     {{ old('mail_driver','smtp') === 'log'     ? 'selected' : '' }}>Log (debug)</option>
                            </select>
                            @error('mail_driver')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="mail_encryption" class="block text-sm font-semibold text-gray-700 mb-2">Encryption</label>
                            <select name="mail_encryption" id="mail_encryption" class="{{ $inp }} bg-white">
                                <option value="tls" {{ old('mail_encryption','tls') === 'tls' ? 'selected' : '' }}>TLS (recommended)</option>
                                <option value="ssl" {{ old('mail_encryption','tls') === 'ssl' ? 'selected' : '' }}>SSL</option>
                                <option value=""    {{ old('mail_encryption','tls') === ''    ? 'selected' : '' }}>None</option>
                            </select>
                            @error('mail_encryption')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="mail_host" class="block text-sm font-semibold text-gray-700 mb-2">SMTP Host <span class="text-red-500">*</span></label>
                            <input type="text" name="mail_host" id="mail_host" value="{{ old('mail_host', config('mail.mailers.smtp.host')) }}" placeholder="smtp.mailgun.org" class="{{ $inp }} font-mono">
                            @error('mail_host')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="mail_port" class="block text-sm font-semibold text-gray-700 mb-2">SMTP Port <span class="text-red-500">*</span></label>
                            <input type="number" name="mail_port" id="mail_port" value="{{ old('mail_port', config('mail.mailers.smtp.port', 587)) }}" placeholder="587" class="{{ $inp }} font-mono">
                            @error('mail_port')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="mail_username" class="block text-sm font-semibold text-gray-700 mb-2">SMTP Username</label>
                            <input type="text" name="mail_username" id="mail_username" value="{{ old('mail_username', config('mail.mailers.smtp.username')) }}" placeholder="postmaster@yourdomain.com" class="{{ $inp }} font-mono">
                            @error('mail_username')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="mail_password" class="block text-sm font-semibold text-gray-700 mb-2">SMTP Password</label>
                            <input type="password" name="mail_password" id="mail_password" placeholder="••••••••••••••••" class="{{ $inp }} font-mono">
                            @error('mail_password')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- Sender --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-violet-50 to-purple-50 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-violet-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div><p class="text-sm font-bold text-gray-800">Sender Details</p><p class="text-xs text-gray-400">From address and display name</p></div>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="mail_from_address" class="block text-sm font-semibold text-gray-700 mb-2">From Address <span class="text-red-500">*</span></label>
                            <input type="email" name="mail_from_address" id="mail_from_address" value="{{ old('mail_from_address', config('mail.from.address')) }}" placeholder="noreply@rentmanager.co.ke" class="{{ $inp }}">
                            @error('mail_from_address')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="mail_from_name" class="block text-sm font-semibold text-gray-700 mb-2">From Name <span class="text-red-500">*</span></label>
                            <input type="text" name="mail_from_name" id="mail_from_name" value="{{ old('mail_from_name', config('mail.from.name')) }}" placeholder="RentManager" class="{{ $inp }}">
                            @error('mail_from_name')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

            </div>

            <div class="mt-5 flex items-center justify-between bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4">
                <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>Cancel
                </a>
                <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Save Settings
                </button>
            </div>
        </form>
    </div>

</x-admin-layout>
