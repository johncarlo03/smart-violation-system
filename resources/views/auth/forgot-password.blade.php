<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Forgot Password — CTU Smart Violation System</title>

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
    style="background-image: url('{{ asset('images/campus.jpg') }}');" x-data="{ submitting: false }">

    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-gray-900/85 backdrop-blur-[2px]"></div>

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
                    Account Recovery
                </h1>

                <p class="text-red-100/90 text-xs sm:text-sm mt-2.5 leading-relaxed">
                    Reset your password securely to regain access to your violation records, clearance status, and
                    campus portal.
                </p>
            </div>

            <!-- Bottom Sign-In Prompt (Desktop) -->
            <div class="relative z-10 hidden md:block pt-8 mt-8 border-t border-white/15 space-y-3">
                <p class="text-xs text-red-100/90 font-medium">
                    Remembered your password?
                </p>
                <a href="{{ route('login') }}"
                    class="w-full inline-flex items-center justify-center gap-2 py-3 px-5 rounded-xl border-2 border-white/40 hover:border-white bg-white/5 hover:bg-white text-white hover:text-red-800 text-xs font-extrabold uppercase tracking-wider transition-all">
                    <span aria-hidden="true">&larr;</span>
                    <span>Back to Sign In</span>
                </a>
            </div>
        </div>

        <!-- RIGHT RESET FORM PANEL -->
        <div class="w-full md:w-7/12 p-6 sm:p-10 lg:p-12 bg-grid-pattern flex flex-col justify-center">
            <div class="w-full max-w-md mx-auto">

                <!-- Key / Lock Icon Badge -->
                <div
                    class="w-12 h-12 rounded-2xl bg-red-50 border border-red-200/80 text-red-700 flex items-center justify-center mb-5 shadow-xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                </div>

                <div class="mb-6">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                        Forgot Password?
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-600 mt-2 leading-relaxed">
                        No problem. Enter your registered email address below and we will send you a password reset link
                        so you can choose a new one.
                    </p>
                </div>

                <!-- Session Status (Reset Link Sent Confirmation) -->
                @if (session('status'))
                    <div
                        class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs sm:text-sm font-semibold text-emerald-800 flex items-start gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 mt-1.5 shrink-0"></span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div
                        class="mb-5 bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm p-3.5 rounded-xl space-y-1">
                        @foreach ($errors->all() as $error)
                            <p class="font-medium">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-4"
                    @submit="if (submitting) { $event.preventDefault(); } else { submitting = true; }">
                    @csrf

                    <!-- Email Input -->
                    <div>
                        <label for="email"
                            class="block text-[11px] font-extrabold uppercase tracking-wider text-gray-500 mb-1.5">
                            Email Address
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400 group-focus-within:text-red-700 transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                                autocomplete="username"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border-gray-200 bg-white text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-red-700 focus:ring-red-700 transition"
                                placeholder="you@ctu.edu.ph">
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" :disabled="submitting"
                        class="w-full py-3.5 px-5 bg-red-700 hover:bg-red-800 text-white text-xs font-extrabold uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all active:scale-[0.99] disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer">
                        <span x-show="!submitting">Email Password Reset Link</span>
                        <span x-show="submitting" x-cloak>Sending Reset Link...</span>
                    </button>
                </form>

                <!-- Mobile Back to Sign In + Back to Home -->
                <div class="mt-6 pt-5 border-t border-gray-200/80 space-y-4 text-center">
                    <p class="md:hidden text-xs text-gray-600">
                        Remembered your password?
                        <a href="{{ route('login') }}"
                            class="font-extrabold text-red-700 hover:text-red-800 underline underline-offset-2 ml-1">
                            Back to Sign In
                        </a>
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
</body>

</html>