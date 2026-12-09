<section>
    <header>
        <h2 class="text-lg font-bold text-gray-900 tracking-tight">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-xs sm:text-sm text-gray-500">
            {{ __('Ensure your account is using a long, random password with mixed case, numbers, and symbols.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5"
        x-data="{
            password: '',
            confirmPassword: '',
            showCurrent: false,
            showNew: false,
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
        @csrf
        @method('put')

        {{-- Current Password --}}
        <div>
            <x-input-label for="update_password_current_password"
                :value="__('Current Password')"
                class="text-xs sm:text-sm font-semibold text-gray-700" />

            <div class="relative mt-1.5">
                <x-text-input
                    id="update_password_current_password"
                    name="current_password"
                    x-bind:type="showCurrent ? 'text' : 'password'"
                    class="block w-full rounded-xl border-gray-300 pr-12 text-xs sm:text-sm focus:border-[#1f2937] focus:ring-[#1f2937] transition shadow-sm"
                    autocomplete="current-password" />

                <button type="button"
                    @click="showCurrent = !showCurrent"
                    tabindex="-1"
                    :aria-label="showCurrent ? 'Hide current password' : 'Show current password'"
                    class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 hover:text-gray-800 transition cursor-pointer">

                    {{-- Eye icon --}}
                    <svg x-show="!showCurrent" xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>

                    {{-- Eye slash icon --}}
                    <svg x-show="showCurrent" x-cloak xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.828M9.88 5.09A10.94 10.94 0 0112 4.875c4.478 0 8.268 2.943 9.542 7M6.228 6.228A10.97 10.97 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.61 0 3.13-.398 4.464-1.102" />
                    </svg>
                </button>
            </div>

            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-red-700" />
        </div>

        {{-- New Password --}}
        <div>
            <x-input-label for="update_password_password"
                :value="__('New Password')"
                class="text-xs sm:text-sm font-semibold text-gray-700" />

            <div class="relative mt-1.5">
                <x-text-input
                    id="update_password_password"
                    name="password"
                    x-model="password"
                    x-bind:type="showNew ? 'text' : 'password'"
                    placeholder="At least 8 chars, mixed case, number & symbol"
                    class="block w-full rounded-xl border-gray-300 pr-12 text-xs sm:text-sm focus:border-[#1f2937] focus:ring-[#1f2937] transition shadow-sm"
                    autocomplete="new-password" />

                <button type="button"
                    @click="showNew = !showNew"
                    tabindex="-1"
                    :aria-label="showNew ? 'Hide new password' : 'Show new password'"
                    class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 hover:text-gray-800 transition cursor-pointer">

                    <svg x-show="!showNew" xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>

                    <svg x-show="showNew" x-cloak xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.828M9.88 5.09A10.94 10.94 0 0112 4.875c4.478 0 8.268 2.943 9.542 7M6.228 6.228A10.97 10.97 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.61 0 3.13-.398 4.464-1.102" />
                    </svg>
                </button>
            </div>

            {{-- Live Strength Bar & Checklist --}}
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

            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-red-700" />
        </div>

        {{-- Confirm Password --}}
        <div>
            <x-input-label for="update_password_password_confirmation"
                :value="__('Confirm Password')"
                class="text-xs sm:text-sm font-semibold text-gray-700" />

            <div class="relative mt-1.5">
                <x-text-input
                    id="update_password_password_confirmation"
                    name="password_confirmation"
                    x-model="confirmPassword"
                    x-bind:type="showConfirm ? 'text' : 'password'"
                    placeholder="Re-enter new password"
                    class="block w-full rounded-xl border-gray-300 pr-12 text-xs sm:text-sm focus:border-[#1f2937] focus:ring-[#1f2937] transition shadow-sm"
                    autocomplete="new-password" />

                <button type="button"
                    @click="showConfirm = !showConfirm"
                    tabindex="-1"
                    :aria-label="showConfirm ? 'Hide confirmation password' : 'Show confirmation password'"
                    class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 hover:text-gray-800 transition cursor-pointer">

                    <svg x-show="!showConfirm" xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>

                    <svg x-show="showConfirm" x-cloak xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.828M9.88 5.09A10.94 10.94 0 0112 4.875c4.478 0 8.268 2.943 9.542 7M6.228 6.228A10.97 10.97 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.61 0 3.13-.398 4.464-1.102" />
                    </svg>
                </button>
            </div>

            {{-- Live Match Indicator --}}
            <p x-show="confirmPassword.length > 0" x-cloak
                class="text-[11px] font-bold mt-2 flex items-center gap-1"
                :class="passwordsMatch ? 'text-emerald-600' : 'text-red-600'">
                <span x-text="passwordsMatch ? '✓ Passwords match' : '✕ Passwords do not match'"></span>
            </p>

            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-red-700" />
        </div>

        {{-- Save Password --}}
        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                class="px-5 py-2.5 rounded-xl bg-[#1f2937] hover:bg-gray-800 text-white text-xs sm:text-sm font-semibold transition focus:outline-none active:scale-[0.99] shadow-sm cursor-pointer">
                {{ __('Save Password') }}
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-xs font-semibold text-amber-700 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ __('Password updated successfully.') }}
                </p>
            @endif
        </div>
    </form>
</section>