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

                        <form id="user-form" action="{{ route('admin.users.store') }}" method="POST" class="p-5 sm:p-6 space-y-7">
                            @csrf
                            <input type="hidden" name="editing_user_id" id="editing-user-id" value="{{ old('editing_user_id') }}">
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
                            {{-- Section 2: Security Credentials --}}
<div class="space-y-4" x-data="{
    password: '',
    confirmPassword: '',
    showPassword: false,
    showConfirm: false,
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
    <div class="flex items-center gap-2">
        <span class="text-[11px] font-black uppercase tracking-[0.15em] text-gray-400">
            2. Security Credentials
        </span>
        <div class="h-px flex-1 bg-gray-100"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
        {{-- Password --}}
        <div class="min-w-0">
            <label id="password-label" for="input-password"
                class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">
                Password <span id="password-required-mark" class="text-red-600">*</span>
            </label>
            <div class="relative">
                <input :type="showPassword ? 'text' : 'password'" name="password" id="input-password"
                    x-model="password" required autocomplete="new-password"
                    placeholder="At least 8 chars, mixed case, number & symbol"
                    class="w-full rounded-xl border-gray-200 pr-10 text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937] transition">
                <button type="button" @click="showPassword = !showPassword" tabindex="-1"
                    class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-gray-600 cursor-pointer"
                    aria-label="Toggle password visibility">
                    <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>

            {{-- Live Strength Bar & Checklist (appears as soon as admin starts typing) --}}
            <div x-show="password.length > 0" x-cloak class="mt-2.5 p-3 rounded-xl bg-gray-50 border border-gray-200/80 space-y-2">
                <div class="flex items-center justify-between text-[11px] font-bold">
                    <span class="text-gray-500 uppercase tracking-wider">Password Strength</span>
                    <span :class="{
                        'text-red-600': score <= 2,
                        'text-amber-600': score > 2 && score <= 4,
                        'text-emerald-600': score === 5
                    }" x-text="strengthLabel"></span>
                </div>

                <div class="w-full h-1.5 bg-gray-200 rounded-full overflow-hidden">
                    <div class="h-full transition-all duration-200 rounded-full"
                        :class="strengthColor"
                        :style="'width: ' + (score * 20) + '%'"></div>
                </div>

                <ul class="grid grid-cols-2 gap-x-2 gap-y-1 text-[11px] font-medium pt-1">
                    <li class="flex items-center gap-1.5" :class="checks.length ? 'text-emerald-700' : 'text-gray-400'">
                        <span x-text="checks.length ? '✓' : '○'"></span> 8+ characters
                    </li>
                    <li class="flex items-center gap-1.5" :class="checks.upper ? 'text-emerald-700' : 'text-gray-400'">
                        <span x-text="checks.upper ? '✓' : '○'"></span> Uppercase (A–Z)
                    </li>
                    <li class="flex items-center gap-1.5" :class="checks.lower ? 'text-emerald-700' : 'text-gray-400'">
                        <span x-text="checks.lower ? '✓' : '○'"></span> Lowercase (a–z)
                    </li>
                    <li class="flex items-center gap-1.5" :class="checks.number ? 'text-emerald-700' : 'text-gray-400'">
                        <span x-text="checks.number ? '✓' : '○'"></span> Number (0–9)
                    </li>
                    <li class="flex items-center gap-1.5 col-span-2" :class="checks.symbol ? 'text-emerald-700' : 'text-gray-400'">
                        <span x-text="checks.symbol ? '✓' : '○'"></span> Special character (!@#$%^&*)
                    </li>
                </ul>
            </div>

            @error('password')
                <p class="text-xs font-bold text-red-700 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div class="min-w-0">
            <label id="password-confirm-label" for="input-password_confirmation"
                class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">
                Confirm Password <span id="password-confirm-required-mark" class="text-red-600">*</span>
            </label>
            <div class="relative">
                <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation"
                    id="input-password_confirmation" x-model="confirmPassword" required
                    autocomplete="new-password" placeholder="Re-enter password"
                    class="w-full rounded-xl border-gray-200 pr-10 text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937] transition">
                <button type="button" @click="showConfirm = !showConfirm" tabindex="-1"
                    class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-gray-600 cursor-pointer"
                    aria-label="Toggle confirm password visibility">
                    <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="showConfirm" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>

            {{-- Live Match Indicator --}}
            <p x-show="confirmPassword.length > 0" x-cloak
                class="text-[11px] font-bold mt-2 flex items-center gap-1"
                :class="passwordsMatch ? 'text-emerald-600' : 'text-red-600'">
                <span x-text="passwordsMatch ? '✓ Passwords match' : '✕ Passwords do not match'"></span>
            </p>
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