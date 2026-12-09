<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Create Account — CTU Smart Violation System</title>

    <!-- Fonts (Consistent with login & layouts/app.blade.php) -->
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
        input::-ms-reveal,
        input::-ms-clear {
            display: none;
        }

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
    style="background-image: url('{{ asset('images/campus.jpg') }}');" x-data="{
        password: '',
        confirmPassword: '',
        showPassword: false,
        showConfirm: false,
        submitting: false,
        get checks() {
            return {
                length: this.password.length >= 8,
                upper: /[A-Z]/.test(this.password),
                lower: /[a-z]/.test(this.password),
                number: /[0-9]/.test(this.password),
                symbol: /[^A-Za-z0-9]/.test(this.password),
            };
        },
        get score() {
            return Object.values(this.checks).filter(Boolean).length;
        },
        get strengthLabel() {
            if (!this.password) return '';
            if (this.score <= 2) return 'Weak';
            if (this.score <= 4) return 'Fair';
            return 'Strong';
        },
        get strengthColor() {
            if (this.score <= 2) return 'bg-red-500';
            if (this.score <= 4) return 'bg-amber-500';
            return 'bg-emerald-500';
        },
        get passwordsMatch() {
            return this.confirmPassword.length > 0 && this.password === this.confirmPassword;
        }
    }">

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
            <!-- Top Logo & Campus Eyebrow -->
            <div class="relative z-10 flex-1 flex flex-col items-center justify-center text-center">
                <div class="p-5 mb-7">
                    <img src="{{ asset('images/CTU-Logo.png') }}" alt="CTU Logo"
                        class="h-16 w-16 sm:h-24 sm:w-24 object-contain">
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">
                    CTU Smart Violation Portal
                </h1>

                <p class="text-red-100/90 text-xs sm:text-sm mt-2.5 leading-relaxed">
                    Verify your student enrollment with your CTU/SAO claim code to activate your account and view campus
                    records.
                </p>
            </div>

            <!-- Bottom Sign-In Prompt (Desktop) -->
            <div class="relative z-10 hidden md:block pt-8 mt-8 border-t border-white/15 space-y-3">
                <p class="text-xs text-red-100/90 font-medium">
                    Already have an activated student account?
                </p>
                <a href="{{ route('login') }}"
                    class="w-full inline-flex items-center justify-center gap-2 py-3 px-5 rounded-xl border-2 border-white/40 hover:border-white bg-white/5 hover:bg-white text-white hover:text-red-800 text-xs font-extrabold uppercase tracking-wider transition-all">
                    <span>Sign In</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>

        <!-- RIGHT REGISTRATION FORM PANEL -->
        <div class="w-full md:w-7/12 p-6 sm:p-10 lg:p-12 bg-grid-pattern flex flex-col justify-center">
            <div class="w-full max-w-md mx-auto">

                <div class="mb-6">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                        Create Account
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">
                        Verify your student ID and enrollment code to register.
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

                <form method="POST" action="{{ route('register') }}" class="space-y-4"
                    @submit="if (submitting) { $event.preventDefault(); } else { submitting = true; }">
                    @csrf

                    <!-- Student ID & Claim Code Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <!-- Student ID -->
                        <div>
                            <label for="register_id_number"
                                class="block text-[11px] font-extrabold uppercase tracking-wider text-gray-500 mb-1.5">
                                Student ID Number
                            </label>
                            <input id="register_id_number" type="text" name="id_number" value="{{ old('id_number') }}"
                                required
                                class="w-full px-3.5 py-3 rounded-xl border-gray-200 bg-white text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-red-700 focus:ring-red-700 transition"
                                placeholder="e.g. 1234567">
                        </div>

                        <!-- Enrollment Verification Code -->
                        <div>
                            <label for="claim_code"
                                class="block text-[11px] font-extrabold uppercase tracking-wider text-gray-500 mb-1.5">
                                Enrollment Code
                            </label>
                            <input id="claim_code" type="text" name="claim_code" value="{{ old('claim_code') }}"
                                required maxlength="10" minlength="10" autocomplete="off"
                                class="w-full px-3.5 py-3 rounded-xl border-gray-200 bg-white font-mono text-base sm:text-sm font-bold tracking-wider uppercase text-gray-800 placeholder:text-gray-400 placeholder:font-sans placeholder:font-normal placeholder:tracking-normal shadow-xs focus:border-red-700 focus:ring-red-700 transition"
                                placeholder="10-char code">
                        </div>
                    </div>

                    <p class="text-[11px] text-gray-500">
                        Enter the one-time 10-character code issued by CTU/SAO, then click verify.
                    </p>

                    <!-- Verify Enrollment Button -->
                    <button type="button" id="verifyEnrollment"
                        class="w-full py-3 px-5 bg-gray-800 hover:bg-gray-900 text-white text-xs font-extrabold uppercase tracking-wider rounded-xl shadow-xs transition-all cursor-pointer">
                        Verify Enrollment
                    </button>

                    <!-- Verification Message -->
                    <div id="verificationMessage"
                        class="hidden text-xs sm:text-sm font-semibold p-3.5 rounded-xl border">
                    </div>

                    <!-- Automatically Retrieved Student Details -->
                    <div id="studentDetails"
                        class="hidden space-y-3 border border-emerald-200 bg-emerald-50/90 rounded-2xl p-4 shadow-2xs">
                        <div class="flex items-center gap-2">
                            <span
                                class="w-5 h-5 rounded-full bg-emerald-600 text-white inline-flex items-center justify-center text-xs font-bold shrink-0">
                                ✓
                            </span>
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-emerald-900">
                                Verified Student Information
                            </h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="sm:col-span-2">
                                <label
                                    class="block text-[10px] font-extrabold uppercase tracking-wider text-emerald-800">
                                    Full Name
                                </label>
                                <input id="student_name" type="text" readonly
                                    class="w-full mt-1 px-3 py-2 rounded-xl border-emerald-200 bg-white/90 text-gray-800 font-semibold text-xs sm:text-sm">
                            </div>

                            <div>
                                <label
                                    class="block text-[10px] font-extrabold uppercase tracking-wider text-emerald-800">
                                    Student ID
                                </label>
                                <input id="verified_student_id" type="text" readonly
                                    class="w-full mt-1 px-3 py-2 rounded-xl border-emerald-200 bg-white/90 text-gray-800 font-mono font-semibold text-xs sm:text-sm">
                            </div>

                            <div>
                                <label
                                    class="block text-[10px] font-extrabold uppercase tracking-wider text-emerald-800">
                                    Year Level
                                </label>
                                <input id="student_year" type="text" readonly
                                    class="w-full mt-1 px-3 py-2 rounded-xl border-emerald-200 bg-white/90 text-gray-800 font-semibold text-xs sm:text-sm">
                            </div>

                            <div>
                                <label
                                    class="block text-[10px] font-extrabold uppercase tracking-wider text-emerald-800">
                                    Department
                                </label>
                                <input id="student_department" type="text" readonly
                                    class="w-full mt-1 px-3 py-2 rounded-xl border-emerald-200 bg-white/90 text-gray-800 font-semibold text-xs sm:text-sm">
                            </div>

                            <div>
                                <label
                                    class="block text-[10px] font-extrabold uppercase tracking-wider text-emerald-800">
                                    Course
                                </label>
                                <input id="student_course" type="text" readonly
                                    class="w-full mt-1 px-3 py-2 rounded-xl border-emerald-200 bg-white/90 text-gray-800 font-semibold text-xs sm:text-sm">
                            </div>
                        </div>
                    </div>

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
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207">
                                    </path>
                                </svg>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autocomplete="username"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border-gray-200 bg-white text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-red-700 focus:ring-red-700 transition"
                                placeholder="you@ctu.edu.ph">
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label for="password"
                            class="block text-[11px] font-extrabold uppercase tracking-wider text-gray-500 mb-1.5">
                            Password
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400 group-focus-within:text-red-700 transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                    </path>
                                </svg>
                            </div>
                            <input id="password" type="password" :type="showPassword ? 'text' : 'password'"
                                name="password" x-model="password" required autocomplete="new-password"
                                class="w-full pl-10 pr-11 py-3 rounded-xl border-gray-200 bg-white text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-red-700 focus:ring-red-700 transition"
                                placeholder="Create a strong password">

                            <button type="button" @click="showPassword = !showPassword" tabindex="-1"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-red-700 transition-colors cursor-pointer"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'">
                                <svg x-show="!showPassword" class="h-5 w-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg>
                                <svg x-show="showPassword" x-cloak class="h-5 w-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.828 M9.88 5.09A10.94 10.94 0 0112 4.875c4.478 0 8.268 2.943 9.542 7 M6.228 6.228A10.97 10.97 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.61 0 3.13-.398 4.464-1.102">
                                    </path>
                                </svg>
                            </button>
                        </div>

                        <!-- Live Password Strength Bar & Checklist -->
                        <div x-show="password.length > 0" x-cloak
                            class="mt-2.5 p-3 rounded-xl bg-white border border-gray-200/90 shadow-2xs space-y-2">
                            <div class="flex items-center justify-between text-[11px] font-bold">
                                <span class="text-gray-500 uppercase tracking-wider">Password Strength</span>
                                <span :class="{
                                    'text-red-600': score <= 2,
                                    'text-amber-600': score > 2 && score <= 4,
                                    'text-emerald-600': score === 5
                                }" x-text="strengthLabel"></span>
                            </div>

                            <div class="w-full h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full transition-all duration-200 rounded-full" :class="strengthColor"
                                    :style="'width: ' + (score * 20) + '%'"></div>
                            </div>

                            <ul class="grid grid-cols-2 gap-x-2 gap-y-1 text-[11px] font-medium pt-1">
                                <li class="flex items-center gap-1.5"
                                    :class="checks.length ? 'text-emerald-700' : 'text-gray-400'">
                                    <span x-text="checks.length ? '✓' : '○'"></span> 8+ characters
                                </li>
                                <li class="flex items-center gap-1.5"
                                    :class="checks.upper ? 'text-emerald-700' : 'text-gray-400'">
                                    <span x-text="checks.upper ? '✓' : '○'"></span> Uppercase (A–Z)
                                </li>
                                <li class="flex items-center gap-1.5"
                                    :class="checks.lower ? 'text-emerald-700' : 'text-gray-400'">
                                    <span x-text="checks.lower ? '✓' : '○'"></span> Lowercase (a–z)
                                </li>
                                <li class="flex items-center gap-1.5"
                                    :class="checks.number ? 'text-emerald-700' : 'text-gray-400'">
                                    <span x-text="checks.number ? '✓' : '○'"></span> Number (0–9)
                                </li>
                                <li class="flex items-center gap-1.5 col-span-2"
                                    :class="checks.symbol ? 'text-emerald-700' : 'text-gray-400'">
                                    <span x-text="checks.symbol ? '✓' : '○'"></span> Special character (!@#$%^&*)
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Confirm Password Input -->
                    <div>
                        <label for="password_confirmation"
                            class="block text-[11px] font-extrabold uppercase tracking-wider text-gray-500 mb-1.5">
                            Confirm Password
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400 group-focus-within:text-red-700 transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                    </path>
                                </svg>
                            </div>
                            <input id="password_confirmation" type="password" :type="showConfirm ? 'text' : 'password'"
                                name="password_confirmation" x-model="confirmPassword" required
                                autocomplete="new-password"
                                class="w-full pl-10 pr-11 py-3 rounded-xl border-gray-200 bg-white text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-red-700 focus:ring-red-700 transition"
                                placeholder="Re-enter your password">

                            <button type="button" @click="showConfirm = !showConfirm" tabindex="-1"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-red-700 transition-colors cursor-pointer"
                                :aria-label="showConfirm ? 'Hide confirmation password' : 'Show confirmation password'">
                                <svg x-show="!showConfirm" class="h-5 w-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg>
                                <svg x-show="showConfirm" x-cloak class="h-5 w-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.828 M9.88 5.09A10.94 10.94 0 0112 4.875c4.478 0 8.268 2.943 9.542 7 M6.228 6.228A10.97 10.97 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.61 0 3.13-.398 4.464-1.102">
                                    </path>
                                </svg>
                            </button>
                        </div>

                        <!-- Live Match Indicator -->
                        <p x-show="confirmPassword.length > 0" x-cloak
                            class="text-[11px] font-bold mt-1.5 flex items-center gap-1"
                            :class="passwordsMatch ? 'text-emerald-600' : 'text-red-600'">
                            <span x-text="passwordsMatch ? '✓ Passwords match' : '✕ Passwords do not match'"></span>
                        </p>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="registerSubmitBtn" :disabled="submitting"
                        class="w-full py-3.5 px-5 bg-red-700 hover:bg-red-800 text-white text-xs font-extrabold uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all active:scale-[0.99] disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                        <span x-show="!submitting">Create Account</span>
                        <span x-show="submitting" x-cloak>Creating Account...</span>
                    </button>
                </form>

                <!-- Mobile Sign In CTA + Back to Home -->
                <div class="mt-6 pt-5 border-t border-gray-200/80 space-y-4 text-center">
                    <p class="md:hidden text-xs text-gray-600">
                        Already have an account?
                        <a href="{{ route('login') }}"
                            class="font-extrabold text-red-700 hover:text-red-800 underline underline-offset-2 ml-1">
                            Sign In
                        </a>
                    </p>

                    <a href="{{ url('/') }}"
                        class="inline-flex items-center justify-center gap-1.5 text-xs font-bold uppercase tracking-wider text-gray-500 hover:text-gray-900 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <span>Back to Home</span>
                    </a>
                </div>

            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const studentId = document.getElementById('register_id_number');
            const claimCode = document.getElementById('claim_code');
            const verifyButton = document.getElementById('verifyEnrollment');
            const details = document.getElementById('studentDetails');
            const message = document.getElementById('verificationMessage');
            const submitButton = document.getElementById('registerSubmitBtn');

            function lockSubmit() {
                submitButton.disabled = true;
                submitButton.classList.add('opacity-50', 'cursor-not-allowed');
            }

            function unlockSubmit() {
                submitButton.disabled = false;
                submitButton.classList.remove('opacity-50', 'cursor-not-allowed');
            }

            // Do not allow registration until enrollment is verified.
            lockSubmit();

            function resetVerification() {
                details.classList.add('hidden');
                message.classList.add('hidden');
                lockSubmit();
            }

            studentId.addEventListener('input', resetVerification);
            claimCode.addEventListener('input', resetVerification);

            verifyButton.addEventListener('click', async function () {
                const id = studentId.value.trim();
                const code = claimCode.value.trim().toUpperCase();
                claimCode.value = code;

                resetVerification();

                if (!id || !code) {
                    message.textContent = 'Please enter your student ID and enrollment code.';
                    message.className = 'text-xs sm:text-sm font-semibold p-3.5 rounded-xl border bg-red-50 border-red-200 text-red-700';
                    return;
                }

                verifyButton.disabled = true;
                verifyButton.textContent = 'Verifying...';

                try {
                    const response = await fetch("{{ route('register.preview') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            id_number: id,
                            claim_code: code
                        })
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'Enrollment verification failed.');
                    }

                    document.getElementById('student_name').value = data.name;
                    document.getElementById('verified_student_id').value = data.id_number;
                    document.getElementById('student_department').value = data.department;
                    document.getElementById('student_course').value = data.course;
                    document.getElementById('student_year').value = data.year_level;

                    details.classList.remove('hidden');

                    message.textContent = 'Enrollment successfully verified!';
                    message.className = 'text-xs sm:text-sm font-semibold p-3.5 rounded-xl border bg-emerald-50 border-emerald-200 text-emerald-700';

                    unlockSubmit();
                } catch (error) {
                    message.textContent = error.message;
                    message.className = 'text-xs sm:text-sm font-semibold p-3.5 rounded-xl border bg-red-50 border-red-200 text-red-700';
                } finally {
                    verifyButton.disabled = false;
                    verifyButton.textContent = 'Verify Enrollment';
                }
            });
        });
    </script>
</body>

</html>