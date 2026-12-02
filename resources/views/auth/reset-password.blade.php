<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Reset Password — CTU Smart Violation System</title>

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
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        input::-ms-reveal,
        input::-ms-clear {
            display: none;
        }

        .bg-grid-pattern {
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>

<body
    class="font-sans antialiased text-gray-800 bg-gray-900 min-h-screen flex items-center justify-center bg-cover bg-center bg-no-repeat relative px-4 py-8 sm:py-12"
    style="background-image: url('{{ asset('images/campus.jpg') }}');"
    x-data="{ showPassword: false, showConfirmPassword: false, submitting: false }">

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
                    Set New Password
                </h1>

                <p class="text-red-100/90 text-xs sm:text-sm mt-2.5 leading-relaxed">
                    Choose a strong, unique password to keep your student records, clearance status, and portal account
                    secure.
                </p>
            </div>

            <!-- Bottom Sign-In Prompt (Desktop) -->
            <div class="relative z-10 hidden md:block pt-8 mt-8 border-t border-white/15 space-y-3">
                <p class="text-xs text-red-100/90 font-medium">
                    Already updated your credentials?
                </p>
                <a href="{{ route('login') }}"
                    class="w-full inline-flex items-center justify-center gap-2 py-3 px-5 rounded-xl border-2 border-white/40 hover:border-white bg-white/5 hover:bg-white text-white hover:text-red-800 text-xs font-extrabold uppercase tracking-wider transition-all">
                    <span aria-hidden="true">&larr;</span>
                    <span>Back to Sign In</span>
                </a>
            </div>
        </div>

        <!-- RIGHT RESET PASSWORD FORM PANEL -->
        <div class="w-full md:w-7/12 p-6 sm:p-10 lg:p-12 bg-grid-pattern flex flex-col justify-center">
            <div class="w-full max-w-md mx-auto">

                <!-- Shield / Lock Icon Badge -->
                <div
                    class="w-12 h-12 rounded-2xl bg-red-50 border border-red-200/80 text-red-700 flex items-center justify-center mb-5 shadow-xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>

                <div class="mb-6">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                        Reset Password
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-600 mt-1.5 leading-relaxed">
                        Confirm your email address and enter your new password below.
                    </p>
                </div>

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div
                        class="mb-5 bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm p-3.5 rounded-xl space-y-1">
                        @foreach ($errors->all() as $error)
                            <p class="font-medium">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('password.store') }}" class="space-y-4"
                    @submit="if (submitting) { $event.preventDefault(); } else { submitting = true; }">
                    @csrf

                    <!-- Password Reset Token -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <!-- Email Address -->
                    @php
                        $prefilledEmail = old('email', $request->email);
                        $hasPrefilledEmail = filled($prefilledEmail);
                    @endphp

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="email"
                                class="block text-[11px] font-extrabold uppercase tracking-wider text-gray-500">
                                Email Address
                            </label>
                            @if ($hasPrefilledEmail)
                                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400">
                                    Verified from reset link
                                </span>
                            @endif
                        </div>

                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 {{ $hasPrefilledEmail ? 'text-gray-400' : 'text-gray-400 group-focus-within:text-red-700' }} transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>

                            <input id="email" type="email" name="email" value="{{ $prefilledEmail }}" required
                                @readonly($hasPrefilledEmail) @if(!$hasPrefilledEmail) autofocus @endif
                                autocomplete="username" class="w-full pl-10 pr-4 py-3 rounded-xl border-gray-200 text-base sm:text-sm font-medium shadow-xs transition
                {{ $hasPrefilledEmail
    ? 'bg-gray-100 text-gray-500 cursor-not-allowed select-all focus:border-gray-200 focus:ring-0'
    : 'bg-white text-gray-800 placeholder:text-gray-400 focus:border-red-700 focus:ring-red-700' }}"
                                placeholder="you@ctu.edu.ph">
                        </div>
                    </div>

                    <!-- New Password -->
                    <div>
                        <label for="password"
                            class="block text-[11px] font-extrabold uppercase tracking-wider text-gray-500 mb-1.5">
                            New Password
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400 group-focus-within:text-red-700 transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input id="password" type="password" :type="showPassword ? 'text' : 'password'"
                                name="password" required autocomplete="new-password"
                                class="w-full pl-10 pr-11 py-3 rounded-xl border-gray-200 bg-white text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-red-700 focus:ring-red-700 transition"
                                placeholder="Create a new password">

                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-red-700 transition-colors cursor-pointer"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'">
                                <svg x-show="!showPassword" class="h-5 w-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showPassword" x-cloak style="display: none;" class="h-5 w-5" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.828 M9.88 5.09A10.94 10.94 0 0112 4.875c4.478 0 8.268 2.943 9.542 7 M6.228 6.228A10.97 10.97 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.61 0 3.13-.398 4.464-1.102" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation"
                            class="block text-[11px] font-extrabold uppercase tracking-wider text-gray-500 mb-1.5">
                            Confirm New Password
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400 group-focus-within:text-red-700 transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <input id="password_confirmation" type="password"
                                :type="showConfirmPassword ? 'text' : 'password'" name="password_confirmation" required
                                autocomplete="new-password"
                                class="w-full pl-10 pr-11 py-3 rounded-xl border-gray-200 bg-white text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-red-700 focus:ring-red-700 transition"
                                placeholder="Re-enter your new password">

                            <button type="button" @click="showConfirmPassword = !showConfirmPassword"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-red-700 transition-colors cursor-pointer"
                                :aria-label="showConfirmPassword ? 'Hide confirm password' : 'Show confirm password'">
                                <svg x-show="!showConfirmPassword" class="h-5 w-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showConfirmPassword" x-cloak style="display: none;" class="h-5 w-5"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.828 M9.88 5.09A10.94 10.94 0 0112 4.875c4.478 0 8.268 2.943 9.542 7 M6.228 6.228A10.97 10.97 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.61 0 3.13-.398 4.464-1.102" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" :disabled="submitting"
                        class="w-full py-3.5 px-5 mt-1 bg-red-700 hover:bg-red-800 text-white text-xs font-extrabold uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all active:scale-[0.99] disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer">
                        <span x-show="!submitting">Reset Password</span>
                        <span x-show="submitting" x-cloak>Resetting Password...</span>
                    </button>
                </form>

                <!-- Mobile Back to Sign In + Back to Home -->
                <div class="mt-6 pt-5 border-t border-gray-200/80 space-y-4 text-center">
                    <p class="md:hidden text-xs text-gray-600">
                        Already updated your credentials?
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