<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth overflow-x-hidden">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CTU Smart Violation') }}</title>

    <!-- Fonts (Exact match with layouts/app.blade.php) -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }

        .bg-gold-gradient {
            background: linear-gradient(135deg, #e2b458 0%, #b8860b 100%);
        }

        @keyframes drawerItemSlide {
            0% {
                opacity: 0;
                transform: translateY(-10px) scale(0.98);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .animate-drawer-item {
            animation: drawerItemSlide 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 bg-white min-h-screen relative overflow-x-hidden flex flex-col" x-data="{ mobileMenuOpen: false }">

    <!-- TOP-LEFT GOLDEN BRAND SHAPE WITH LOGO -->
    <div class="absolute top-0 left-0 z-30 pointer-events-none">
        <div class="relative w-36 h-36 sm:w-52 sm:h-52 lg:w-56 lg:h-56 bg-gold-gradient rounded-br-[100%] shadow-lg flex items-start justify-start p-4 sm:p-6">
            <a href="{{ url('/') }}" class="pointer-events-auto focus:outline-none group" aria-label="CTU Smart Violation Home">
                <img src="{{ asset('images/CTU-Logo.png') }}"
                     alt="CTU Logo"
                     class="h-14 w-14 sm:h-20 sm:w-20 object-contain drop-shadow-md transition-transform duration-300 group-hover:scale-105">
            </a>
        </div>
    </div>

    <!-- TOP-LEVEL WRAPPER -->
    <div class="relative w-full flex-1 flex flex-col overflow-x-hidden">

        <!-- HEADER / NAVIGATION BAR -->
        <header class="relative z-30 w-full max-w-7xl mx-auto px-4 sm:px-10 lg:px-12 py-5 sm:py-6 flex items-center justify-between">
            <!-- Spacer for top-left gold arc -->
            <div class="w-28 sm:w-44 lg:w-48 shrink-0"></div>

            <!-- Desktop Navigation Links -->
            <nav class="hidden md:flex items-center space-x-8 lg:space-x-10">
                <a href="{{ url('/') }}" class="text-sm font-bold text-gray-900 hover:text-red-700 transition">Home</a>
                <a href="#about" class="text-sm font-semibold text-gray-600 hover:text-red-700 transition">About</a>
                <a href="#features" class="text-sm font-semibold text-gray-600 hover:text-red-700 transition">Features</a>
                <a href="#roles" class="text-sm font-semibold text-gray-600 hover:text-red-700 transition">Who It's For</a>
                <a href="#contact" class="text-sm font-semibold text-gray-600 hover:text-red-700 transition">Contact</a>
            </nav>

            <!-- Desktop Auth Action -->
            <div class="hidden md:flex items-center shrink-0">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-red-700 hover:bg-red-800 text-white text-xs font-extrabold uppercase tracking-wider shadow-sm transition">
                            <span>Dashboard</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gray-900 hover:bg-red-700 text-white text-xs font-extrabold uppercase tracking-wider shadow-sm transition">
                            <span>Sign In</span>
                        </a>
                    @endauth
                @endif
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="md:hidden flex items-center z-40">
                <button type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        :aria-expanded="mobileMenuOpen.toString()"
                        aria-label="Toggle Navigation Menu"
                        class="p-2.5 text-gray-700 hover:text-red-700 focus:outline-none bg-white/95 hover:bg-gray-100 rounded-xl border border-gray-200/80 shadow-sm transition-all duration-200 active:scale-95">
                    <svg class="w-6 h-6 transition-transform duration-300" :class="{ 'rotate-90': mobileMenuOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </header>

        <!-- MOBILE NAVIGATION DRAWER -->
        <div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 z-50 md:hidden flex flex-col">
            <div @click="mobileMenuOpen = false"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="absolute inset-0 bg-gray-900/60 backdrop-blur-xs"></div>

            <div x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="-translate-y-full opacity-0"
                 x-transition:enter-end="translate-y-0 opacity-100"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="translate-y-0 opacity-100"
                 x-transition:leave-end="-translate-y-full opacity-0"
                 class="relative w-full bg-white rounded-b-3xl shadow-2xl border-b border-gray-100 p-6 space-y-5 z-10">

                <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('images/CTU-Logo.png') }}" alt="CTU Logo" class="h-10 w-10 object-contain">
                        <div>
                            <span class="block font-extrabold text-gray-900 text-sm tracking-tight">CTU Smart Violation</span>
                            <span class="block text-[11px] text-gray-500 font-medium">Danao Campus</span>
                        </div>
                    </div>
                    <button type="button" @click="mobileMenuOpen = false" aria-label="Close Menu"
                            class="p-2 text-gray-400 hover:text-gray-700 rounded-xl hover:bg-gray-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <nav class="space-y-1.5">
                    <a href="{{ url('/') }}" @click="mobileMenuOpen = false"
                       :class="{ 'animate-drawer-item': mobileMenuOpen }" style="animation-delay: 60ms;"
                       class="flex items-center px-4 py-3 rounded-xl text-sm font-bold text-gray-900 bg-gray-50 hover:bg-red-50 hover:text-red-700 transition">
                        Home
                    </a>
                    <a href="#about" @click="mobileMenuOpen = false"
                       :class="{ 'animate-drawer-item': mobileMenuOpen }" style="animation-delay: 100ms;"
                       class="flex items-center px-4 py-3 rounded-xl text-sm font-semibold text-gray-600 hover:bg-red-50 hover:text-red-700 transition">
                        About
                    </a>
                    <a href="#features" @click="mobileMenuOpen = false"
                       :class="{ 'animate-drawer-item': mobileMenuOpen }" style="animation-delay: 140ms;"
                       class="flex items-center px-4 py-3 rounded-xl text-sm font-semibold text-gray-600 hover:bg-red-50 hover:text-red-700 transition">
                        Features
                    </a>
                    <a href="#roles" @click="mobileMenuOpen = false"
                       :class="{ 'animate-drawer-item': mobileMenuOpen }" style="animation-delay: 180ms;"
                       class="flex items-center px-4 py-3 rounded-xl text-sm font-semibold text-gray-600 hover:bg-red-50 hover:text-red-700 transition">
                        Who It's For
                    </a>
                    <a href="#contact" @click="mobileMenuOpen = false"
                       :class="{ 'animate-drawer-item': mobileMenuOpen }" style="animation-delay: 220ms;"
                       class="flex items-center px-4 py-3 rounded-xl text-sm font-semibold text-gray-600 hover:bg-red-50 hover:text-red-700 transition">
                        Contact
                    </a>
                </nav>

                <div class="pt-3 border-t border-gray-100" :class="{ 'animate-drawer-item': mobileMenuOpen }" style="animation-delay: 260ms;">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="block w-full text-center py-3.5 rounded-xl bg-red-700 hover:bg-red-800 text-white text-xs font-extrabold uppercase tracking-wider shadow-md transition">
                                Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="block w-full text-center py-3.5 rounded-xl bg-red-700 hover:bg-red-800 text-white text-xs font-extrabold uppercase tracking-wider shadow-md transition">
                                Get Started
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>

        <!-- HERO SECTION -->
        <main class="relative z-10 w-full max-w-7xl mx-auto px-6 sm:px-10 lg:px-12 min-h-[calc(100vh-96px)] grid grid-cols-1 lg:grid-cols-12 items-center py-10 lg:py-6 gap-10 lg:gap-8">

            <!-- LEFT TEXT CONTENT -->
            <div class="w-full lg:col-span-6 space-y-6 text-left pt-14 sm:pt-20 lg:pt-0 z-20">

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 tracking-tight leading-[1.12]">
                    Manage Campus <br />
                    <span class="text-red-700">Violations</span> Smarter
                </h1>

                <p class="text-gray-600 text-sm sm:text-base max-w-lg leading-relaxed">
                    A centralized digital platform helping CTU-Danao record, verify, and resolve student violations with automated offense tracking and transparent student appeals.
                </p>

                <div class="pt-1 flex flex-wrap items-center gap-3.5">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}"
                               class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-red-700 hover:bg-red-800 text-white font-bold text-sm shadow-md hover:shadow-lg transition-all active:scale-95">
                                <span>Go to Dashboard</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-red-700 hover:bg-red-800 text-white font-bold text-sm shadow-md hover:shadow-lg transition-all active:scale-95">
                                <span>Get Started</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endauth
                    @endif

                    <a href="#features"
                       class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 font-bold text-sm transition">
                        Explore Features
                    </a>
                </div>

                <!-- Key Highlights Strip -->
                <div class="pt-4 grid grid-cols-3 gap-4 max-w-lg border-t border-gray-100">
                    <div>
                        <p class="text-xs sm:text-sm font-extrabold text-gray-900">Real-Time</p>
                        <p class="text-[11px] sm:text-xs text-gray-500 mt-0.5">Instant incident logging</p>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-extrabold text-gray-900">Automated</p>
                        <p class="text-[11px] sm:text-xs text-gray-500 mt-0.5">Offense level &amp; penalties</p>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-extrabold text-gray-900">Transparent</p>
                        <p class="text-[11px] sm:text-xs text-gray-500 mt-0.5">Digital appeals &amp; clearance</p>
                    </div>
                </div>
            </div>

            <!-- RIGHT GRAPHIC -->
            <div class="w-full lg:col-span-6 relative min-h-[300px] sm:min-h-[420px] lg:min-h-[560px] flex items-center justify-end">
                <!-- Mobile/Tablet Rounded Card Image -->
                <div class="lg:hidden w-full rounded-3xl overflow-hidden shadow-xl border border-gray-200/80 relative">
                    <img src="{{ asset('images/campus.jpg') }}"
                         alt="CTU Danao Campus"
                         class="w-full h-72 sm:h-96 object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/40 via-transparent to-transparent"></div>
                </div>

                <!-- Desktop Clipped Diagonal Visual -->
                <div class="hidden lg:block absolute inset-y-0 right-0 w-full bg-gray-900 rounded-3xl shadow-2xl overflow-hidden pointer-events-none"
                     style="clip-path: polygon(22% 0%, 100% 0%, 100% 100%, 0% 100%);">
                    <img src="{{ asset('images/campus.jpg') }}"
                         alt="CTU Danao Campus"
                         class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-tr from-gray-900/30 via-transparent to-amber-500/10"></div>
                </div>
            </div>
        </main>

        <!-- ABOUT SECTION -->
        <section id="about" class="w-full bg-gray-50/70 border-y border-gray-100 py-20 sm:py-24 px-6 sm:px-12">
            <div class="max-w-3xl mx-auto text-center space-y-4">
                <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-red-700">
                    About the Platform
                </span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                    Promoting Campus Discipline Through Organized Records
                </h2>
                <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                    The Smart Violation Management System is a web-based platform built for Cebu Technological University &ndash; Danao Campus to record, monitor, and resolve student violations in one unified workspace&mdash;connecting Campus Safety Officers, Department Chairmen, Deans, and the Student Affairs Office.
                </p>
            </div>
        </section>

        <!-- THE PROBLEM SECTION -->
        <section class="w-full bg-white py-16 sm:py-24 overflow-hidden">
            <div class="max-w-7xl mx-auto px-6 sm:px-10 lg:px-12 grid grid-cols-1 lg:grid-cols-12 items-center gap-10 lg:gap-12">

                <!-- Left Text -->
                <div class="lg:col-span-5 space-y-4 text-left z-10">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-amber-700">
                        Why We Built This
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                        The Problem with Manual Tracking
                    </h2>
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                        Paper logbooks and disconnected spreadsheets make it difficult to verify repeat offenses, track case handoffs between academic departments and SAO, or give students clear visibility into their clearance status.
                    </p>
                    <ul class="space-y-2.5 pt-2 text-xs sm:text-sm text-gray-700 font-medium">
                        <li class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-red-50 text-red-700 flex items-center justify-center font-bold text-xs shrink-0">&times;</span>
                            <span>Scattered paper reports prone to delays and misplacement</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-red-50 text-red-700 flex items-center justify-center font-bold text-xs shrink-0">&times;</span>
                            <span>Time-consuming manual lookup of 1st, 2nd, and 3rd offenses</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-red-50 text-red-700 flex items-center justify-center font-bold text-xs shrink-0">&times;</span>
                            <span>Lack of a structured channel for student appeals and evidence</span>
                        </li>
                    </ul>
                </div>

                <!-- Right Side Gold Backdrop -->
                <div class="lg:col-span-7 relative flex items-center justify-end">
                    <div class="w-full lg:w-[115%] lg:-mr-[15%] rounded-3xl lg:rounded-r-none lg:rounded-l-[40px] pt-14 pb-8 sm:py-20 lg:py-24 px-5 sm:pl-10 sm:pr-24 shadow-inner flex items-end justify-start"
                         style="background: linear-gradient(180deg, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.35) 12%, #e2b65e 35%, #d8a33f 100%);">
                        <div class="rounded-2xl overflow-hidden border-2 border-[#f5db96] shadow-2xl bg-white w-full max-w-lg mr-auto ml-0">
                            <img src="{{ asset('images/About.png') }}"
                                 alt="Manual Violation Challenges"
                                 loading="lazy"
                                 class="w-full h-auto object-cover block">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- THE SOLUTION / FEATURES SECTION -->
        <section id="features" class="w-full bg-gray-50/70 border-t border-gray-100 py-16 sm:py-24 px-6 sm:px-10 lg:px-12">
            <div class="max-w-7xl mx-auto space-y-16">
                <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-10 lg:gap-12">

                    <!-- Dashboard Image -->
                    <div class="w-full lg:col-span-7 order-2 lg:order-1">
                        <div class="rounded-2xl overflow-hidden shadow-xl bg-white border border-gray-200/80 p-2 sm:p-3">
                            <img src="{{ asset('images/features.png') }}"
                                 alt="CTU Smart Violation Dashboard"
                                 loading="lazy"
                                 class="w-full h-auto object-contain rounded-xl">
                        </div>
                    </div>

                    <!-- Text Content -->
                    <div class="w-full lg:col-span-5 space-y-4 text-left order-1 lg:order-2">
                        <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-red-700">
                            The Solution
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                            End-to-End Digital Case Management
                        </h2>
                        <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                            The system replaces manual paperwork with an organized digital workflow&mdash;from on-campus incident reporting with photo evidence to automated penalty calculation and instant student clearance updates.
                        </p>
                        <ul class="space-y-2.5 pt-2 text-xs sm:text-sm text-gray-700 font-medium">
                            <li class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs shrink-0">&#10003;</span>
                                <span>Barcode &amp; student ID lookup for fast reporting</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs shrink-0">&#10003;</span>
                                <span>Tiered review routing across Chairman, Dean, and SAO</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs shrink-0">&#10003;</span>
                                <span>Built-in SAO policy assistant &amp; online student appeals</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- 3-Step Workflow Strip -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-2xl p-6 border border-gray-200/80 shadow-xs">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-red-50 text-red-700 font-extrabold text-xs mb-3">01</span>
                        <h3 class="text-base font-extrabold text-gray-900">Record Incident</h3>
                        <p class="text-xs sm:text-sm text-gray-600 mt-1.5 leading-relaxed">
                            Officers and faculty log violations with offense category, description, and supporting photo evidence.
                        </p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-200/80 shadow-xs">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-amber-50 text-amber-800 font-extrabold text-xs mb-3">02</span>
                        <h3 class="text-base font-extrabold text-gray-900">Review &amp; Appeal</h3>
                        <p class="text-xs sm:text-sm text-gray-600 mt-1.5 leading-relaxed">
                            Students receive notifications and can submit formal appeals while cases route through authorized reviewers.
                        </p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-200/80 shadow-xs">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 font-extrabold text-xs mb-3">03</span>
                        <h3 class="text-base font-extrabold text-gray-900">Resolve &amp; Update Clearance</h3>
                        <p class="text-xs sm:text-sm text-gray-600 mt-1.5 leading-relaxed">
                            Recommended penalties are applied automatically based on offense history, updating SAO clearance status in real time.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- WHO IS IT FOR? SECTION -->
        <section id="roles" class="w-full pt-16 sm:pt-20" x-data="{ activeRole: 'students' }">
            <div class="max-w-7xl mx-auto px-6 sm:px-12 text-center mb-10 space-y-2">
                <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-red-700">
                    Role-Based Access
                </span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                    Who is it for?
                </h2>
                <p class="text-xs sm:text-sm text-gray-500 max-w-xl mx-auto">
                    Tailored portals and permissions for every stakeholder at CTU-Danao.
                </p>
            </div>

            <div class="w-full bg-red-700 py-14 sm:py-20 px-6 sm:px-10 lg:px-12">
                <div class="max-w-6xl mx-auto">

                    <!-- MOBILE TAB SELECTOR -->
                    <div class="flex md:hidden bg-red-900/60 p-1.5 rounded-2xl mb-6 border border-red-600/50">
                        <button type="button" @click="activeRole = 'students'"
                                :class="activeRole === 'students' ? 'bg-white text-gray-900 shadow-md font-bold' : 'text-white/90 hover:text-white font-semibold'"
                                class="flex-1 py-2.5 px-3 rounded-xl text-xs transition-all duration-200">
                            Students
                        </button>
                        <button type="button" @click="activeRole = 'officers'"
                                :class="activeRole === 'officers' ? 'bg-white text-gray-900 shadow-md font-bold' : 'text-white/90 hover:text-white font-semibold'"
                                class="flex-1 py-2.5 px-3 rounded-xl text-xs transition-all duration-200">
                            Officers
                        </button>
                        <button type="button" @click="activeRole = 'admins'"
                                :class="activeRole === 'admins' ? 'bg-white text-gray-900 shadow-md font-bold' : 'text-white/90 hover:text-white font-semibold'"
                                class="flex-1 py-2.5 px-3 rounded-xl text-xs transition-all duration-200">
                            Admins
                        </button>
                    </div>

                    <!-- CARDS CONTAINER -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">

                        <!-- Students -->
                        <div :class="activeRole === 'students' ? 'block' : 'hidden md:flex'"
                             class="bg-white rounded-2xl p-6 sm:p-8 shadow-xl hover:-translate-y-1 transition-all duration-300 flex-col justify-between">
                            <div>
                                <div class="w-12 h-12 mb-5 text-red-700 bg-red-50 border border-red-100 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z"/>
                                    </svg>
                                </div>
                                <h3 class="text-lg sm:text-xl font-extrabold text-gray-900 mb-2">Students</h3>
                                <p class="text-gray-600 text-xs sm:text-sm leading-relaxed">
                                    Check your SAO clearance standing, view detailed violation records and expected penalties, submit appeals with evidence, and ask policy questions via the SAO Assistant.
                                </p>
                            </div>
                        </div>

                        <!-- Discipline Officers & Faculty -->
                        <div :class="activeRole === 'officers' ? 'block' : 'hidden md:flex'"
                             class="bg-white rounded-2xl p-6 sm:p-8 shadow-xl hover:-translate-y-1 transition-all duration-300 flex-col justify-between">
                            <div>
                                <div class="w-12 h-12 mb-5 text-amber-700 bg-amber-50 border border-amber-100 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 4c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                                    </svg>
                                </div>
                                <h3 class="text-lg sm:text-xl font-extrabold text-gray-900 mb-2">Officers &amp; Faculty</h3>
                                <p class="text-gray-600 text-xs sm:text-sm leading-relaxed">
                                    Log campus incidents quickly with student ID lookup, attach photo evidence, and monitor the review status of every violation you have reported.
                                </p>
                            </div>
                        </div>

                        <!-- Administrators -->
                        <div :class="activeRole === 'admins' ? 'block' : 'hidden md:flex'"
                             class="bg-white rounded-2xl p-6 sm:p-8 shadow-xl hover:-translate-y-1 transition-all duration-300 flex-col justify-between">
                            <div>
                                <div class="w-12 h-12 mb-5 text-gray-900 bg-gray-100 border border-gray-200 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58a.49.49 0 00.12-.61l-1.92-3.32a.488.488 0 00-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54a.484.484 0 00-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58a.49.49 0 00-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/>
                                    </svg>
                                </div>
                                <h3 class="text-lg sm:text-xl font-extrabold text-gray-900 mb-2">Administrators</h3>
                                <p class="text-gray-600 text-xs sm:text-sm leading-relaxed">
                                    Chairmen, Deans, and SAO staff review cases, evaluate student appeals, apply progressive penalties, audit activity logs, and generate institutional reports.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- CONTACT / FOOTER SECTION -->
        <footer id="contact" class="relative z-10 w-full py-12 px-6 sm:px-10 lg:px-12 bg-gray-900 text-gray-300 border-t border-gray-800">
            <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 items-center mb-8">

                <!-- Brand / Info -->
                <div class="flex items-center justify-center md:justify-start gap-3 text-left">
                    <img src="{{ asset('images/CTU-Logo.png') }}" alt="CTU Logo" class="h-10 w-10 object-contain shrink-0">
                    <div>
                        <h3 class="text-white font-extrabold text-base tracking-tight">CTU-Danao Campus</h3>
                        <p class="text-xs text-gray-400">Smart Violation Management System</p>
                    </div>
                </div>

                <!-- Contact Details -->
                <div class="flex flex-col sm:flex-row justify-center items-center gap-4 sm:gap-6 text-xs">
                    <a href="mailto:info@ctu.edu.ph" class="flex items-center space-x-2 hover:text-white transition duration-200">
                        <span class="p-2 bg-gray-800 rounded-full text-red-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <span>info@ctu.edu.ph</span>
                    </a>

                    <a href="tel:+63321234567" class="flex items-center space-x-2 hover:text-white transition duration-200">
                        <span class="p-2 bg-gray-800 rounded-full text-red-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </span>
                        <span>(032) 123-4567</span>
                    </a>
                </div>

                <!-- Location -->
                <div class="flex justify-center md:justify-end items-center space-x-2 text-xs text-gray-400">
                    <span class="p-2 bg-gray-800 rounded-full text-red-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </span>
                    <span>Sabang, Danao City, Cebu, Philippines</span>
                </div>

            </div>

            <!-- Copyright Line -->
            <div class="border-t border-gray-800 pt-6 text-center text-xs text-gray-500">
                <p>&copy; {{ date('Y') }} CTU-Danao Campus Smart Violation System. All rights reserved.</p>
            </div>
        </footer>

    </div>
</body>
</html>