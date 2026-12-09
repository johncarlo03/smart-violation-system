<x-guest-layout>
    <div class="w-full max-w-md mx-auto bg-white rounded-2xl shadow-xs border border-gray-200/80 overflow-hidden">
        <div class="p-6 sm:p-8">
            {{-- Header --}}
            <div class="text-center mb-6">
                <div class="mx-auto w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 border border-indigo-200/80 flex items-center justify-center mb-4 shadow-2xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                    </svg>
                </div>

                <h2 class="text-xl sm:text-2xl font-black text-gray-900 tracking-tight">
                    Set Up Google Authenticator
                </h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1.5">
                    Scan this QR code with your Google Authenticator app to link your Superadmin account.
                </p>
            </div>

            {{-- QR Code Container --}}
            <div class="flex flex-col items-center justify-center p-4 mb-5 bg-indigo-50/40 border border-indigo-100 rounded-2xl">
                <div class="p-2.5 bg-white rounded-xl border border-indigo-100/80 shadow-2xs">
                    {!! $qrCode !!}
                </div>

                @if(!empty(auth()->user()->google2fa_secret))
                    <p class="text-[11px] text-gray-500 mt-3 text-center">
                        Can't scan? Enter key manually:
                        <code class="block mt-1 px-2.5 py-1 bg-white border border-indigo-200/80 rounded-lg font-mono font-bold text-indigo-700 tracking-wider select-all">
                            {{ auth()->user()->google2fa_secret }}
                        </code>
                    </p>
                @endif
            </div>

            <p class="text-xs text-gray-500 text-center mb-5">
                After scanning, enter the 6-digit verification code displayed in your authenticator app.
            </p>

            {{-- Verification Form --}}
            <form method="POST" action="{{ route('admin.2fa.enable') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="code" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                        Verification Code
                    </label>

                    <input
                        id="code"
                        type="text"
                        name="code"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        maxlength="6"
                        required
                        autofocus
                        autocomplete="one-time-code"
                        placeholder="000000"
                        class="w-full px-4 py-3 text-center font-mono text-2xl font-black tracking-[0.4em] text-gray-900 bg-gray-50/70 border border-gray-300 rounded-xl focus:bg-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-500/20 transition"
                    >

                    @error('code')
                        <p class="text-red-600 text-xs font-bold mt-2 flex items-center gap-1.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition shadow-xs cursor-pointer">
                    <svg class="w-4 h-4 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Enable Two-Factor Authentication</span>
                </button>
            </form>

            {{-- Divider & Logout --}}
            <div class="mt-6 pt-5 border-t border-gray-100 text-center">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-1.5 text-xs font-bold text-gray-500 hover:text-indigo-600 transition cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Cancel and Log Out</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>