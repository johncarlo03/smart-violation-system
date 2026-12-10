<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Verify Email — CTU Smart Violation System</title>

    <!-- Fonts (Consistent with layouts/app.blade.php & login.blade.php) -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Figtree', 'ui-sans-serif', 'system-ui', 'sans-serif', '"Apple Color Emoji"', '"Segoe UI Emoji"', '"Segoe UI Symbol"', '"Noto Color Emoji"'],
                        },
                    },
                },
            };
        </script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @endif

    <style>
        [x-cloak] {
            display: none !important;
        }

        .bg-grid-pattern {
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>

<body
    class="font-sans antialiased text-gray-800 bg-gray-900 min-h-screen flex items-center justify-center bg-cover bg-center bg-no-repeat relative px-4 py-8 sm:py-12"
    style="background-image: url('{{ asset('images/campus.jpg') }}');">

    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-gray-900/85"></div>

    <!-- Main Auth Container -->
    <div
        class="relative z-10 w-full max-w-4xl bg-white rounded-3xl border border-gray-200/20 shadow-2xl overflow-hidden flex flex-col md:flex-row">

        <!-- LEFT / TOP BRAND PANEL -->
        <div
            class="w-full md:w-5/12 bg-gradient-to-br from-red-700 via-red-800 to-red-950 text-white p-7 sm:p-10 flex flex-col justify-between relative overflow-hidden shrink-0">

            <!-- Subtle Decorative Accents -->
            <div class="absolute -top-20 -left-20 w-56 h-56 bg-white/10 rounded-full pointer-events-none"></div>
            <div class="absolute -bottom-16 -right-16 w-48 h-48 bg-amber-400/15 rounded-full pointer-events-none"></div>

            <!-- Top Logo & Campus Eyebrow -->
            <div class="relative z-10 flex flex-col items-center md:items-center text-center md:text-left">
                <div class="p-5 mb-7">
                    <img src="{{ asset('images/CTU-Logo.png') }}" alt="CTU Logo"
                        class="h-16 w-16 sm:h-24 sm:w-24 object-contain">
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">
                    Account Verification
                </h1>

                <p class="text-red-100/90 text-xs sm:text-sm mt-2.5 leading-relaxed">
                    Confirming your student email protects your violation records, clearance status, and appeal
                    notifications.
                </p>
            </div>

            <!-- Bottom Help Note (Desktop) -->
            <div class="relative z-10 hidden md:block pt-8 mt-8 border-t border-white/15">
                <p class="text-xs text-red-100/85 leading-relaxed">
                    Didn't see the message? Check your <strong class="text-white">Spam</strong> or <strong
                        class="text-white">Junk</strong> folder, or request a new link.
                </p>
            </div>
        </div>

        <!-- RIGHT VERIFICATION PANEL -->
        <div class="w-full md:w-7/12 p-6 sm:p-10 lg:p-12 bg-grid-pattern flex flex-col justify-center">
            <div class="w-full max-w-md mx-auto">

                <!-- Envelope Icon Badge -->
                <div
                    class="w-12 h-12 rounded-2xl bg-red-50 border border-red-200/80 text-red-700 flex items-center justify-center mb-5 shadow-xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>

                <div class="mb-5">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                        Verify Your Email
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-600 mt-2 leading-relaxed">
                        Thanks for signing up! Before getting started, please verify your email address by clicking the
                        link we just sent to
                        @auth
                            <span class="font-bold text-gray-900 break-all">{{ auth()->user()->email }}</span>.
                        @else
                            your registered email address.
                        @endauth
                    </p>
                </div>

                <!-- Verification Link Sent Status -->
                @if (session('status') == 'verification-link-sent')
                    <div
                        class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs sm:text-sm font-semibold text-emerald-800 flex items-start gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 mt-1.5 shrink-0"></span>
                        <span>
                            A new verification link has been sent to the email address you provided during registration.
                        </span>
                    </div>
                @endif

                <!-- Actions -->
                <div class="space-y-3 pt-1">
                    @php
                        $availableAt = (int) session('verification_resend_available_at', 0);
                        $remainingSeconds = max(0, $availableAt - now()->timestamp);
                    @endphp

                    <form method="POST" action="{{ route('verification.send') }}" id="resend-verification-form">
                        @csrf

                        <button type="submit" id="resend-verification-btn" @disabled($remainingSeconds > 0)
                            class="w-full py-3 px-5 rounded-xl bg-[#1f2937] hover:bg-gray-800 text-white text-xs font-bold uppercase tracking-wider shadow-xs transition inline-flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span id="resend-btn-text">
                                @if($remainingSeconds > 0)
                                    Resend Available in {{ $remainingSeconds }}s
                                @else
                                    Resend Verification Email
                                @endif
                            </span>
                        </button>
                    </form>

                    @error('resend')
                        <p class="text-xs font-semibold text-red-600 text-center">{{ $message }}</p>
                    @enderror

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full py-3 px-5 rounded-xl border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                            Log Out
                        </button>
                    </form>
                </div>

                <!-- Footer Back Link -->
                <div class="mt-6 pt-5 border-t border-gray-200/80 text-center">
                    <p class="md:hidden text-xs text-gray-500 mb-3">
                        Didn't see the email? Check your <strong class="text-gray-700">Spam</strong> or <strong
                            class="text-gray-700">Junk</strong> folder.
                    </p>
                    <a href="{{ url('/') }}"
                        class="inline-flex items-center justify-center gap-1.5 text-xs font-bold uppercase tracking-wider text-gray-500 hover:text-gray-900 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Back to Home</span>
                    </a>
                </div>

            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const statusUrl = @json(route('verification.status'));
            const dashboardUrl = @json(route('dashboard'));

            const poller = setInterval(async () => {
                if (document.hidden) return;

                try {
                    const response = await fetch(statusUrl, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        credentials: 'same-origin',
                    });

                    if (!response.ok) return;

                    const data = await response.json();
                    if (data.verified === true) {
                        clearInterval(poller);
                        window.location.href = dashboardUrl;
                    }
                } catch (error) {
                    // Ignore transient network errors and retry on next tick
                }
            }, 3000);

            let seconds = {{ $remainingSeconds }};
            const form = document.getElementById('resend-verification-form');
            const btn = document.getElementById('resend-verification-btn');
            const btnText = document.getElementById('resend-btn-text');

            if (form && btn && btnText) {
                form.addEventListener('submit', function () {
                    btn.disabled = true;
                    btnText.textContent = 'Sending...';
                });
            }

            if (btn && btnText && seconds > 0) {
                const timer = setInterval(() => {
                    seconds--;

                    if (seconds <= 0) {
                        clearInterval(timer);
                        btn.disabled = false;
                        btnText.textContent = 'Resend Verification Email';
                        return;
                    }

                    btnText.textContent = `Resend Available in ${seconds}s`;
                }, 1000);
            }
        });
    </script>
</body>

</html>