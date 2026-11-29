<x-app-layout>
    <div class="min-h-screen bg-gray-50 flex flex-col md:flex-row">

        @include('layouts.superadmin-nav')

        <div class="flex-1 flex flex-col min-w-0">
            <main class="p-4 sm:p-6 lg:p-10">

                <div class="max-w-7xl mx-auto">

                    {{-- Header --}}
                    <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="min-w-0">
                            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                                User Management
                            </h2>
                            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                                Create, view, and modify system users and role based access.
                            </p>
                        </div>

                        {{-- Mobile Modal Trigger (Visible below md) --}}
                        <button type="button" id="open-mobile-user-modal-btn"
                            class="md:hidden w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#1f2937] hover:bg-gray-800 text-white rounded-xl text-xs font-black uppercase tracking-wider shadow-xs transition shrink-0">
                            <span>+ Register User</span>
                        </button>
                    </div>

                    {{-- Flash Success --}}
                    @if (session('success'))
                        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-3 shadow-xs">
                            <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-700 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="text-xs sm:text-sm font-semibold text-emerald-900 break-words">{{ session('success') }}</p>
                        </div>
                    @endif

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-2xl text-xs sm:text-sm text-red-700 space-y-1">
                            @foreach ($errors->all() as $error)
                                <p class="break-words">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    {{-- Register / Edit User Card (Inline on md+, moved into #user-modal-body on mobile) --}}
                    <div id="user-form-card" class="w-full bg-white rounded-2xl shadow-xs border border-gray-200/80 overflow-hidden mb-6 sm:mb-10">

                        {{-- Card Header --}}
                        <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-100 bg-gray-50/70 flex flex-wrap justify-between items-center gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <h3 id="form-title" class="text-base sm:text-lg font-black text-gray-900 truncate">
                                            Register User
                                        </h3>
                                        <p id="form-subtitle" class="text-xs text-gray-500">
                                            Fill in account credentials and assign institutional role access.
                                        </p>
                                    </div>
                                </div>

                            <div class="flex items-center gap-2">
                                <button type="button" id="cancel-edit-btn"
                                    class="hidden px-3.5 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                                    Cancel Edit
                                </button>
                                <button type="button" id="close-mobile-user-modal-btn"
                                    class="md:hidden w-8 h-8 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center text-xl leading-none transition"
                                    aria-label="Close modal">&times;</button>
                            </div>
                        </div>

                        <form id="user-form" action="{{ route('superadmin.users.store') }}" method="POST" class="p-5 sm:p-6 space-y-7">
                            @csrf
                            <div id="method-container"></div>

                            {{-- Section 1: Account Identity --}}
                            <div class="space-y-4">
                                <div class="flex items-center gap-2">
                                    <span class="text-[11px] font-black uppercase tracking-[0.15em] text-gray-400">
                                        1. Account Identity
                                    </span>
                                    <div class="h-px flex-1 bg-gray-100"></div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                                    {{-- Full Name --}}
                                    <div class="min-w-0">
                                        <label for="input-name" class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">
                                            Full Name <span class="text-red-600">*</span>
                                        </label>
                                        <input type="text" name="name" id="input-name" value="{{ old('name') }}" required
                                            autocomplete="name" placeholder="e.g., Juan Dela Cruz"
                                            class="w-full rounded-xl border-gray-200 text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937] transition">
                                        @error('name')
                                            <p class="text-xs font-bold text-red-700 mt-1.5">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Institutional Email --}}
                                    <div class="min-w-0">
                                        <label for="input-email" class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">
                                            Email Address <span class="text-red-600">*</span>
                                        </label>
                                        <input type="email" name="email" id="input-email" value="{{ old('email') }}" required
                                            autocomplete="email" placeholder="e.g., juan.delacruz@ctu.edu.ph"
                                            class="w-full rounded-xl border-gray-200 text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937] transition">
                                        @error('email')
                                            <p class="text-xs font-bold text-red-700 mt-1.5">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- ID Number --}}
                                    <div class="min-w-0">
                                        <label for="input-id_number" class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">
                                            ID Number <span class="text-red-600">*</span>
                                        </label>
                                        <input type="number" name="id_number" id="input-id_number" value="{{ old('id_number') }}" required
                                            placeholder="e.g., 1234567"
                                            class="w-full rounded-xl border-gray-200 text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937] transition">
                                        @error('id_number')
                                            <p class="text-xs font-bold text-red-700 mt-1.5">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- RFID Number --}}
                                    <div class="min-w-0">
                                        <div class="flex items-center justify-between mb-1.5">
                                            <label for="input-rfid_number" class="block text-xs font-black uppercase tracking-wider text-gray-600">
                                                RFID Number
                                            </label>
                                            <span class="text-[11px] font-medium text-gray-400">Optional</span>
                                        </div>
                                        <input type="number" name="rfid_number" id="input-rfid_number" value="{{ old('rfid_number') }}"
                                            placeholder="Tap or enter RFID serial"
                                            class="w-full rounded-xl border-gray-200 text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937] transition">
                                        @error('rfid_number')
                                            <p class="text-xs font-bold text-red-700 mt-1.5">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Section 2: Security Credentials --}}
                            <div class="space-y-4">
                                <div class="flex items-center gap-2">
                                    <span class="text-[11px] font-black uppercase tracking-[0.15em] text-gray-400">
                                        2. Security Credentials
                                    </span>
                                    <div class="h-px flex-1 bg-gray-100"></div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                                    {{-- Password --}}
                                    <div class="min-w-0" x-data="{ show: false }">
                                        <label id="password-label" for="input-password"
                                            class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">
                                            Password <span id="password-required-mark" class="text-red-600">*</span>
                                        </label>
                                        <div class="relative">
                                            <input :type="show ? 'text' : 'password'" name="password" id="input-password" required
                                                autocomplete="new-password" placeholder="Minimum 8 characters"
                                                class="w-full rounded-xl border-gray-200 pr-10 text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937] transition">
                                            <button type="button" @click="show = !show" tabindex="-1"
                                                class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-gray-600"
                                                aria-label="Toggle password visibility">
                                                <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                                </svg>
                                            </button>
                                        </div>
                                        @error('password')
                                            <p class="text-xs font-bold text-red-700 mt-1.5">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Confirm Password --}}
                                    <div class="min-w-0" x-data="{ show: false }">
                                        <label id="password-confirm-label" for="input-password_confirmation"
                                            class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">
                                            Confirm Password <span id="password-confirm-required-mark" class="text-red-600">*</span>
                                        </label>
                                        <div class="relative">
                                            <input :type="show ? 'text' : 'password'" name="password_confirmation"
                                                id="input-password_confirmation" required autocomplete="new-password"
                                                placeholder="Re-enter password"
                                                class="w-full rounded-xl border-gray-200 pr-10 text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937] transition">
                                            <button type="button" @click="show = !show" tabindex="-1"
                                                class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-gray-600"
                                                aria-label="Toggle confirm password visibility">
                                                <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Section 3: Role & Academic Assignment --}}
                            <div class="space-y-4">
                                <div class="flex items-center gap-2">
                                    <span class="text-[11px] font-black uppercase tracking-[0.15em] text-gray-400">
                                        3. Role & Academic Assignment <span class="text-red-600">*</span>
                                    </span>
                                    <div class="h-px flex-1 bg-gray-100"></div>
                                </div>

                                @php
                                    $roles = [
                                        [
                                            'value' => '1',
                                            'title' => 'Student',
                                            'desc' => 'Views violations & submits appeals',
                                            'titleColor' => 'text-[#1f2937]',
                                            'radioColor' => 'text-[#1f2937] focus:ring-[#1f2937]',
                                            'checkedRing' => 'has-[:checked]:border-[#1f2937] has-[:checked]:bg-gray-50/90 has-[:checked]:ring-1 has-[:checked]:ring-[#1f2937]',
                                        ],
                                        [
                                            'value' => '2',
                                            'title' => 'CSO Officer',
                                            'desc' => 'Logs campus violation reports',
                                            'titleColor' => 'text-orange-700',
                                            'radioColor' => 'text-orange-600 focus:ring-orange-500',
                                            'checkedRing' => 'has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50/40 has-[:checked]:ring-1 has-[:checked]:ring-orange-500',
                                        ],
                                        [
                                            'value' => '6',
                                            'title' => 'Chairman',
                                            'desc' => 'Reviews program-level cases',
                                            'titleColor' => 'text-amber-700',
                                            'radioColor' => 'text-amber-600 focus:ring-amber-500',
                                            'checkedRing' => 'has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50/40 has-[:checked]:ring-1 has-[:checked]:ring-amber-500',
                                        ],
                                        [
                                            'value' => '7',
                                            'title' => 'Dean',
                                            'desc' => 'Reviews college-level cases',
                                            'titleColor' => 'text-amber-700',
                                            'radioColor' => 'text-amber-600 focus:ring-amber-500',
                                            'checkedRing' => 'has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50/40 has-[:checked]:ring-1 has-[:checked]:ring-amber-500',
                                        ],
                                        [
                                            'value' => '5',
                                            'title' => 'Teaching Staff',
                                            'desc' => 'Reports student infractions',
                                            'titleColor' => 'text-amber-700',
                                            'radioColor' => 'text-amber-600 focus:ring-amber-500',
                                            'checkedRing' => 'has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50/40 has-[:checked]:ring-1 has-[:checked]:ring-amber-500',
                                        ],
                                        [
                                            'value' => '3',
                                            'title' => 'SAO Faculty',
                                            'desc' => 'Manages institutional cases',
                                            'titleColor' => 'text-emerald-700',
                                            'radioColor' => 'text-emerald-700 focus:ring-emerald-600',
                                            'checkedRing' => 'has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/40 has-[:checked]:ring-1 has-[:checked]:ring-emerald-600',
                                        ],
                                        [
                                            'value' => '4',
                                            'title' => 'Admin',
                                            'desc' => 'Full system governance',
                                            'titleColor' => 'text-red-700',
                                            'radioColor' => 'text-red-700 focus:ring-red-700',
                                            'checkedRing' => 'has-[:checked]:border-red-600 has-[:checked]:bg-red-50/40 has-[:checked]:ring-1 has-[:checked]:ring-red-600',
                                        ],
                                    ];
                                @endphp

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7 gap-3">
                                    @foreach($roles as $role)
                                        <label
                                            class="relative flex items-start p-3.5 rounded-xl border border-gray-200 hover:bg-gray-50/80 cursor-pointer transition duration-150 min-w-0 {{ $role['checkedRing'] }}">
                                            <div class="flex items-center h-5 shrink-0">
                                                <input type="radio" name="role" value="{{ $role['value'] }}"
                                                    {{ old('role') == $role['value'] ? 'checked' : '' }}
                                                    class="h-4 w-4 border-gray-300 {{ $role['radioColor'] }}">
                                            </div>
                                            <div class="ml-2.5 min-w-0">
                                                <span class="block text-xs font-black uppercase tracking-wider {{ $role['titleColor'] }}">
                                                    {{ $role['title'] }}
                                                </span>
                                                <span class="block text-[11px] font-medium text-gray-500 mt-0.5 leading-snug">
                                                    {{ $role['desc'] }}
                                                </span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                @error('role')
                                    <p class="text-xs font-bold text-red-700 mt-1.5">{{ $message }}</p>
                                @enderror

                                {{-- Conditional Department / Course / Year Level Box --}}
                                <div id="student-fields" class="hidden mt-4 p-4 sm:p-5 rounded-xl bg-gray-50/80 border border-gray-200/80">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
                                        <div id="department-field" class="min-w-0">
                                            <label for="department"
                                                class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">
                                                Department <span class="text-red-600">*</span>
                                            </label>
                                            <select id="department" name="department_id"
                                                class="w-full rounded-xl border-gray-200 bg-white text-base sm:text-sm font-medium text-gray-800 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937]">
                                                <option value="">Select Department</option>
                                                @foreach($departments as $department)
                                                    <option value="{{ $department->id }}"
                                                        {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                                        {{ $department->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('department_id')
                                                <p class="text-xs font-bold text-red-700 mt-1.5">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div id="course-field" class="hidden min-w-0">
                                            <label for="course"
                                                class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">
                                                Course / Program <span class="text-red-600">*</span>
                                            </label>
                                            <select id="course" name="course_id" disabled
                                                class="w-full rounded-xl border-gray-200 bg-white disabled:bg-gray-100 disabled:text-gray-400 text-base sm:text-sm font-medium text-gray-800 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937]">
                                                <option value="">Select Department First</option>
                                            </select>
                                            @error('course_id')
                                                <p class="text-xs font-bold text-red-700 mt-1.5">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div id="year-level-field" class="hidden min-w-0">
                                            <label for="year_level"
                                                class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">
                                                Year Level <span class="text-red-600">*</span>
                                            </label>
                                            <select id="year_level" name="year_level"
                                                class="w-full rounded-xl border-gray-200 bg-white text-base sm:text-sm font-medium text-gray-800 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937]">
                                                <option value="">Select Year</option>
                                                @foreach([1 => '1st Year', 2 => '2nd Year', 3 => '3rd Year', 4 => '4th Year'] as $value => $label)
                                                    <option value="{{ $value }}" {{ old('year_level') == $value ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('year_level')
                                                <p class="text-xs font-bold text-red-700 mt-1.5">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Form Footer --}}
                            <div class="pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                                <p class="text-xs text-gray-400">
                                    Fields marked with <span class="text-red-600 font-bold">*</span> are required.
                                </p>
                                <button type="submit" id="submit-btn"
                                    class="w-full sm:w-auto px-6 py-3 bg-[#1f2937] hover:bg-gray-800 text-white rounded-xl text-xs font-black uppercase tracking-widest transition duration-200 shadow-xs active:scale-[0.99] cursor-pointer">
                                    Register User
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Anchor & Wrapper for Moving Form Card on Mobile --}}
                    <div id="desktop-user-form-slot" class="hidden md:block"></div>

                    {{-- Mobile Dialog Host for #user-form-card --}}
                    <dialog id="user-form-modal"
                        class="backdrop:bg-gray-900/60 rounded-2xl p-0 w-[calc(100%-1.5rem)] max-w-2xl max-h-[90vh] overflow-y-auto shadow-2xl border border-gray-200/80 m-auto bg-transparent">
                        <div id="mobile-user-form-slot"></div>
                    </dialog>

                    {{-- Active Users Table Container --}}
                    <div class="w-full bg-white rounded-2xl shadow-xs border border-gray-200/80 overflow-hidden">
                        <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-100 bg-gray-50/70">
                            <h3 class="text-base sm:text-lg font-black text-gray-900">Active Users</h3>
                        </div>

                        <div class="min-w-0">
                            <livewire:user-table />
                        </div>
                    </div>

                </div>

            </main>
        </div>
    </div>
</x-app-layout>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const roleRadios = document.querySelectorAll('input[name="role"]');
        const studentFields = document.getElementById('student-fields');
        const department = document.getElementById('department');
        const course = document.getElementById('course');
        const yearLevel = document.getElementById('year_level');
        const courseField = document.getElementById('course-field');
        const yearLevelField = document.getElementById('year-level-field');
        const formSubtitle = document.getElementById('form-subtitle');
        const passwordReqMark = document.getElementById('password-required-mark');
        const passwordConfirmReqMark = document.getElementById('password-confirm-required-mark');

        // Form elements for mutating state (Create vs Edit)
        const userForm = document.getElementById('user-form');
        const userFormCard = document.getElementById('user-form-card');
        const desktopSlot = document.getElementById('desktop-user-form-slot');
        const mobileSlot = document.getElementById('mobile-user-form-slot');
        const mobileModal = document.getElementById('user-form-modal');
        const openMobileBtn = document.getElementById('open-mobile-user-modal-btn');
        const closeMobileBtn = document.getElementById('close-mobile-user-modal-btn');
        const formTitle = document.getElementById('form-title');
        const submitBtn = document.getElementById('submit-btn');
        const cancelEditBtn = document.getElementById('cancel-edit-btn');
        const methodContainer = document.getElementById('method-container');

        // Form input references
        const inputName = document.getElementById('input-name');
        const inputIdNumber = document.getElementById('input-id_number');
        const inputRfidNumber = document.getElementById('input-rfid_number');
        const inputEmail = document.getElementById('input-email');
        const inputPassword = document.getElementById('input-password');
        const inputPasswordConfirm = document.getElementById('input-password_confirmation');
        const passwordLabel = document.getElementById('password-label');

        const courses = @json($courses);
        const storeRoute = "{{ route('superadmin.users.store') }}";
        const mdQuery = window.matchMedia('(min-width: 768px)');

        function syncFormPlacement() {
            if (!userFormCard || !desktopSlot || !mobileSlot) return;

            if (mdQuery.matches) {
                if (mobileModal && mobileModal.open) {
                    mobileModal.close();
                }
                userFormCard.classList.remove('mb-0');
                userFormCard.classList.add('mb-10');
                desktopSlot.appendChild(userFormCard);
            } else {
                userFormCard.classList.remove('mb-10');
                userFormCard.classList.add('mb-0');
                mobileSlot.appendChild(userFormCard);
            }
        }

        function openMobileFormModal() {
            syncFormPlacement();
            if (!mdQuery.matches && mobileModal && !mobileModal.open) {
                mobileModal.showModal();
            }
        }

        function closeMobileFormModal() {
            if (mobileModal && mobileModal.open) {
                mobileModal.close();
            }
        }

        syncFormPlacement();
        mdQuery.addEventListener('change', syncFormPlacement);

        if (openMobileBtn) {
            openMobileBtn.addEventListener('click', function () {
                resetFormState();
                openMobileFormModal();
            });
        }

        if (closeMobileBtn) {
            closeMobileBtn.addEventListener('click', closeMobileFormModal);
        }

        if (mobileModal) {
            mobileModal.addEventListener('click', function (event) {
                if (event.target === mobileModal) {
                    closeMobileFormModal();
                }
            });
        }

        function toggleRoleFields(roleValue) {
            const roleStr = String(roleValue);
            const isStudent = roleStr === '1';
            const needsDepartment = ['1', '5', '6', '7'].includes(roleStr);
            const needsCourse = ['1', '6'].includes(roleStr);

            studentFields.classList.toggle('hidden', !needsDepartment);
            courseField.classList.toggle('hidden', !needsCourse);
            yearLevelField.classList.toggle('hidden', !isStudent);

            department.disabled = !needsDepartment;
            if (!needsDepartment) {
                department.value = '';
            }

            yearLevel.disabled = !isStudent;
            if (!isStudent) {
                yearLevel.value = '';
            }

            if (!needsCourse) {
                course.value = '';
                course.disabled = true;
                course.innerHTML = '<option value="">Select Department First</option>';
            } else if (department.value) {
                loadCourses(department.value);
            }
        }

        roleRadios.forEach(radio => {
            radio.addEventListener('change', function () {
                toggleRoleFields(this.value);
            });
        });

        function loadCourses(departmentId, selectedCourseId = null) {
            course.innerHTML = '';

            if (!departmentId) {
                course.disabled = true;
                course.innerHTML = '<option value="">Select Department First</option>';
                return;
            }

            course.disabled = false;
            course.innerHTML = '<option value="">Select Course</option>';

            (courses[departmentId] || []).forEach(function (item) {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = item.name;
                if (selectedCourseId && item.id == selectedCourseId) {
                    option.selected = true;
                }
                course.appendChild(option);
            });
        }

        department.addEventListener('change', function () {
            loadCourses(this.value);
        });

        document.addEventListener('click', function (event) {
            const button = event.target.closest('.edit-user-btn');
            if (!button) return;

            const data = button.dataset;

            formTitle.textContent = "Edit User: " + data.name;
            submitBtn.textContent = "Update User";
            cancelEditBtn.classList.remove('hidden');

            userForm.action = `/superadmin/users/${data.id}`;
            methodContainer.innerHTML = '@method("PUT")';

            inputName.value = data.name;
            inputIdNumber.value = data.id_number;
            inputRfidNumber.value = data.rfid_number;
            inputEmail.value = data.email;

            inputPassword.required = false;
            inputPasswordConfirm.required = false;
            passwordLabel.textContent = "Password (Leave blank to keep current)";

            roleRadios.forEach(radio => {
                if (radio.value == data.role) {
                    radio.checked = true;
                    toggleRoleFields(data.role);
                }
            });

            if (['1', '5', '6', '7'].includes(String(data.role))) {
                department.value = data.department_id;
            }

            if (['1', '6'].includes(String(data.role))) {
                loadCourses(data.department_id, data.course_id);
            }


            if (data.role == '1') {
                loadCourses(data.department_id, data.course_id);
                yearLevel.value = data.year_level;
            }

            if (!mdQuery.matches) {
                openMobileFormModal();
            } else {
                userForm.scrollIntoView({ behavior: 'smooth' });
            }
        });

        document.addEventListener('click', function (event) {
            const button = event.target.closest('.delete-user-btn');
            if (!button) return;

            const userId = button.dataset.id;
            const userName = button.dataset.name;
            const deleteForm = document.getElementById('global-delete-form');

            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to permanently delete ${userName}. This action cannot be undone!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#b91c1c',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, delete them!',
                cancelButtonText: 'Cancel',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider',
                    cancelButton: 'px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider'
                }
            }).then((result) => {
                if (result.isConfirmed && deleteForm) {
                    deleteForm.action = `/superadmin/users/${userId}`;
                    deleteForm.submit();
                }
            });
        });

        cancelEditBtn.addEventListener('click', function () {
            resetFormState();
            closeMobileFormModal();
        });

        function resetFormState() {
            userForm.reset();
            formTitle.textContent = "Register User";
            submitBtn.textContent = "Register User";
            cancelEditBtn.classList.add('hidden');
            userForm.action = storeRoute;
            methodContainer.innerHTML = '';
            studentFields.classList.add('hidden');
            course.disabled = true;
            course.innerHTML = '<option value="">Select Department First</option>';
            inputPassword.required = true;
            inputPasswordConfirm.required = true;
            passwordLabel.textContent = "Password";
        }

        const oldRole = "{{ old('role') }}";
        const oldDepartment = "{{ old('department_id') }}";
        const oldCourse = "{{ old('course_id') }}";
        const hasValidationOrOldInput = {{ ($errors->any() || old('name') || old('email') || old('role')) ? 'true' : 'false' }};

        if (oldRole) {
            toggleRoleFields(oldRole);
        }

        if (['1', '6'].includes(oldRole) && oldDepartment) {
            loadCourses(oldDepartment, oldCourse);
        }

        if (!mdQuery.matches && hasValidationOrOldInput) {
            openMobileFormModal();
        }
    });
</script>