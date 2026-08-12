<x-admin-layout>
    <x-slot name="title">Payment Settings</x-slot>

    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-700 via-teal-700 to-cyan-800 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-8 -right-8 w-40 h-40 rounded-full bg-white/5"></div>
        <div class="absolute bottom-0 right-1/4 w-20 h-20 rounded-full bg-white/5"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center gap-1.5 text-white/50 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back to Settings
                </a>
                <h1 class="text-2xl font-extrabold text-white">Payment Gateway Settings</h1>
                <p class="text-emerald-200 text-sm mt-1">M-Pesa, Stripe, PayPal and bank transfer details</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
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
        <form action="{{ route('admin.settings.update-payment') }}" method="POST">
            @csrf
            <div class="space-y-5">

                @php
                    $sectionInput = 'w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all font-mono';
                @endphp

                {{-- M-Pesa --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-green-50 to-emerald-50 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-green-600 flex items-center justify-center">
                            <span class="text-white font-black text-xs">M</span>
                        </div>
                        <div><p class="text-sm font-bold text-gray-800">M-Pesa (Safaricom)</p><p class="text-xs text-gray-400">Daraja API credentials</p></div>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Consumer Key</label>
                            <input type="text" name="mpesa_consumer_key" value="{{ old('mpesa_consumer_key') }}" placeholder="xxxxxxxxxxxxxxxx" class="{{ $sectionInput }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Consumer Secret</label>
                            <input type="password" name="mpesa_consumer_secret" value="{{ old('mpesa_consumer_secret') }}" placeholder="••••••••••••••••" class="{{ $sectionInput }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Passkey</label>
                            <input type="password" name="mpesa_passkey" value="{{ old('mpesa_passkey') }}" placeholder="••••••••••••••••" class="{{ $sectionInput }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Shortcode / Paybill</label>
                            <input type="text" name="mpesa_shortcode" value="{{ old('mpesa_shortcode') }}" placeholder="174379" class="{{ $sectionInput }}">
                        </div>
                    </div>
                </div>

                {{-- Stripe --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-indigo-50 to-blue-50 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center">
                            <span class="text-white font-black text-xs">S</span>
                        </div>
                        <div><p class="text-sm font-bold text-gray-800">Stripe</p><p class="text-xs text-gray-400">Card payments</p></div>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Publishable Key</label>
                            <input type="text" name="stripe_key" value="{{ old('stripe_key') }}" placeholder="pk_live_..." class="{{ $sectionInput }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Secret Key</label>
                            <input type="password" name="stripe_secret" value="{{ old('stripe_secret') }}" placeholder="sk_live_..." class="{{ $sectionInput }}">
                        </div>
                    </div>
                </div>

                {{-- PayPal --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-blue-50 to-sky-50 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-blue-700 flex items-center justify-center">
                            <span class="text-white font-black text-xs">P</span>
                        </div>
                        <div><p class="text-sm font-bold text-gray-800">PayPal</p><p class="text-xs text-gray-400">REST API credentials</p></div>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Client ID</label>
                            <input type="text" name="paypal_client_id" value="{{ old('paypal_client_id') }}" placeholder="AxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxRJ" class="{{ $sectionInput }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Secret</label>
                            <input type="password" name="paypal_secret" value="{{ old('paypal_secret') }}" placeholder="••••••••••••••••" class="{{ $sectionInput }}">
                        </div>
                    </div>
                </div>

                {{-- Bank Transfer --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-amber-50 to-orange-50 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-amber-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                        </div>
                        <div><p class="text-sm font-bold text-gray-800">Bank Transfer</p><p class="text-xs text-gray-400">Direct bank account details</p></div>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Bank Name</label>
                            <input type="text" name="bank_name" value="{{ old('bank_name') }}" placeholder="e.g. Equity Bank" class="{{ $sectionInput }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Account Name</label>
                            <input type="text" name="bank_account_name" value="{{ old('bank_account_name') }}" placeholder="e.g. RentManager Ltd" class="{{ $sectionInput }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Account Number</label>
                            <input type="text" name="bank_account_number" value="{{ old('bank_account_number') }}" placeholder="0123456789" class="{{ $sectionInput }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Branch</label>
                            <input type="text" name="bank_branch" value="{{ old('bank_branch') }}" placeholder="e.g. Nairobi CBD" class="{{ $sectionInput }}">
                        </div>
                    </div>
                </div>

            </div>

            <div class="mt-5 flex items-center justify-between bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4">
                <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>Cancel
                </a>
                <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Save Settings
                </button>
            </div>
        </form>
    </div>

</x-admin-layout>
