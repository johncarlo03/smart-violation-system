@if(in_array($violation->status, ['pending_chairman', 'pending_dean', 'pending_sao'], true))
    {{-- RECOMMENDED PENALTY --}}
    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/80 overflow-hidden min-w-0">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex items-center gap-3">
            <div
                class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <div class="min-w-0">
                <h3 class="text-base sm:text-lg font-black text-gray-900">
                    Recommended Penalty
                </h3>
                <p class="text-xs text-gray-500">
                    Automatically determined from the student's previous resolved violations of this offense.
                </p>
            </div>
        </div>

        <div class="p-5 sm:p-6">
            <div class="p-4 sm:p-5 bg-indigo-50/70 border border-indigo-200/80 rounded-xl min-w-0">
                <p class="text-[11px] font-black uppercase tracking-[0.12em] text-indigo-700">
                    Offense Level
                </p>
                <p class="text-lg sm:text-xl font-black text-gray-900 mt-1">
                    {{ \Illuminate\Support\Number::ordinal($offenseNumber) }} Offense
                </p>

                @if($recommendedPenalty)
                    <div class="mt-3.5 pt-3.5 border-t border-indigo-200/60 min-w-0">
                        <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-500">
                            Penalty Description
                        </p>
                        <p class="text-sm font-medium text-gray-800 mt-1 break-words">
                            {{ $recommendedPenalty->penalty_description }}
                        </p>
                    </div>
                @else
                    <div class="mt-3.5 p-3 bg-red-50 border border-red-200 rounded-xl">
                        <p class="text-xs sm:text-sm font-bold text-red-700">
                            No penalty has been configured for this offense level.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ACTION SELECTION --}}
    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/80 overflow-hidden min-w-0">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex items-center gap-3">
            <div
                class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>

            <div>
                <h3 class="text-base sm:text-lg font-black text-gray-900">
                    Violation Decision
                </h3>
                <p class="text-xs text-gray-500">
                    Resolve or dismiss the violation separately from the appeal decision.
                </p>
            </div>
        </div>

        <div class="p-5 sm:p-6">
            {{-- Forward Violation --}}
            @if(
                (auth()->user()->role == 7 && $violation->status === 'pending_dean') ||
                (auth()->user()->role == 6 && $violation->status === 'pending_chairman')
            )
                <div class="mb-5">
                    <form action="{{ route('violations.forward', $violation) }}" method="POST"
                        class="js-confirm-form" data-title="Forward this violation?"
                        data-text="This violation will be forwarded to the next reviewing office."
                        data-confirm="Yes, forward" data-color="#1f2937">

                        @csrf
                        @method('PUT')

                        <button type="submit"
                            class="w-full px-5 py-3 bg-[#1f2937] hover:bg-gray-800 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-xs transition">
                            {{ auth()->user()->role == 6 ? 'Forward to Dean' : 'Forward to SAO' }}
                        </button>
                    </form>
                </div>
            @endif

            {{-- Block violation decision while appeal is pending --}}
            @if($appealPending)
                <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v3m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 2.57h16.94A2 2 0 0022.18 18L13.71 3.86a2 2 0 00-3.42 0z" />
                        </svg>

                        <div>
                            <p class="font-black text-sm text-amber-800">
                                Appeal Decision Required
                            </p>
                            <p class="text-xs text-amber-700 mt-1 leading-relaxed">
                                Resolve and Dismiss actions are unavailable while the student's appeal is pending.
                                Please complete the appeal review first.
                            </p>
                        </div>
                    </div>
                </div>
            @else
                {{-- Normal Violation Actions --}}
                <div x-data="{ action: '' }">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        {{-- RESOLVE --}}
                        <button type="button" @click="action = 'resolve'" :aria-pressed="action === 'resolve'"
                            :class="action === 'resolve'
                                ? 'border-emerald-500 bg-emerald-50 ring-2 ring-emerald-100'
                                : 'border-gray-200 hover:bg-gray-50'"
                            class="p-4 sm:p-5 border rounded-xl text-left transition cursor-pointer">

                            <div class="flex items-start gap-3">
                                <div
                                    class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-black text-sm text-gray-900">
                                            Resolve Violation
                                        </p>

                                        <span x-show="action === 'resolve'" x-cloak
                                            class="text-[10px] font-black uppercase px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                                            Selected
                                        </span>
                                    </div>

                                    <p class="text-xs text-gray-500 mt-1">
                                        Confirm that the student has completed the imposed penalty and officially close the violation case.
                                    </p>
                                </div>
                            </div>
                        </button>

                        {{-- DISMISS --}}
                        <button type="button" @click="action = 'dismiss'" :aria-pressed="action === 'dismiss'"
                            :class="action === 'dismiss'
                                ? 'border-red-500 bg-red-50 ring-2 ring-red-100'
                                : 'border-gray-200 hover:bg-gray-50'"
                            class="p-4 sm:p-5 border rounded-xl text-left transition cursor-pointer">

                            <div class="flex items-start gap-3">
                                <div
                                    class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-black text-sm text-gray-900">
                                            Dismiss Violation
                                        </p>

                                        <span x-show="action === 'dismiss'" x-cloak
                                            class="text-[10px] font-black uppercase px-2 py-0.5 rounded-full bg-red-100 text-red-800">
                                            Selected
                                        </span>
                                    </div>

                                    <p class="text-xs text-gray-500 mt-1">
                                        Determine that the violation is invalid and no penalty should apply.
                                    </p>
                                </div>
                            </div>
                        </button>
                    </div>

                    {{-- RESOLVE FORM --}}
                    <div x-show="action === 'resolve'" x-transition x-cloak class="mt-5 pt-5 border-t border-gray-100">
                        @if($recommendedPenalty)
                            <div class="p-4 mb-5 bg-indigo-50/70 border border-indigo-200/80 rounded-xl">
                                <p class="text-[11px] font-black uppercase tracking-[0.12em] text-indigo-700">
                                    Recommended Penalty
                                </p>

                                <p class="text-sm font-bold text-gray-900 mt-1">
                                    {{ $recommendedPenalty->penalty_description }}
                                </p>
                            </div>

                            <form action="{{ route('violations.resolve', $violation) }}" method="POST"
                                class="js-confirm-form" data-title="Resolve this violation?"
                                data-text="The recommended penalty will be applied to {{ $violation->student->name }}."
                                data-confirm="Yes, resolve" data-color="#059669">

                                @csrf
                                @method('PUT')

                                <div class="mb-5">
                                    <label for="resolution_notes"
                                        class="block text-[11px] font-black uppercase tracking-[0.12em] text-gray-500 mb-2">
                                        Resolution Notes
                                    </label>

                                    <textarea id="resolution_notes" name="resolution_notes" rows="4" required
                                        maxlength="1000"
                                        class="w-full rounded-xl border-gray-200 text-base sm:text-sm font-medium text-gray-800 shadow-xs focus:border-emerald-500 focus:ring-emerald-500"
                                        placeholder="Enter notes regarding the action taken...">{{ old('resolution_notes') }}</textarea>
                                </div>

                                <button type="submit"
                                    class="w-full sm:w-auto px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-xs transition">
                                    Apply Penalty &amp; Resolve
                                </button>
                            </form>
                        @else
                            <div class="p-4 bg-red-50 border border-red-200 rounded-xl">
                                <p class="text-xs sm:text-sm font-bold text-red-700">
                                    This violation cannot be resolved because no penalty has been configured for the
                                    current offense level.
                                </p>
                            </div>
                        @endif
                    </div>

                    {{-- DISMISS FORM --}}
                    <div x-show="action === 'dismiss'" x-transition x-cloak class="mt-5 pt-5 border-t border-gray-100">
                        <form action="{{ route('violations.dismiss', $violation) }}" method="POST"
                            class="js-confirm-form" data-title="Dismiss this violation?"
                            data-text="The violation will be dismissed and no penalty will apply."
                            data-confirm="Yes, dismiss" data-color="#dc2626">

                            @csrf
                            @method('PUT')

                            <div class="mb-5">
                                <label for="dismissal_reason"
                                    class="block text-[11px] font-black uppercase tracking-[0.12em] text-gray-500 mb-2">
                                    Dismissal Reason
                                </label>

                                <textarea id="dismissal_reason" name="dismissal_reason" rows="4" required
                                    maxlength="1000"
                                    class="w-full rounded-xl border-gray-200 text-base sm:text-sm font-medium text-gray-800 shadow-xs focus:border-red-500 focus:ring-red-500"
                                    placeholder="Explain why this violation is being dismissed...">{{ old('dismissal_reason') }}</textarea>
                            </div>

                            <button type="submit"
                                class="w-full sm:w-auto px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-xs transition">
                                Dismiss Violation
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
@else
    {{-- PROCESSING INFORMATION (COMPLETED) --}}
    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/80 overflow-hidden min-w-0">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex items-center gap-3">
            <div
                class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-base sm:text-lg font-black text-gray-900">
                Processing Information
            </h3>
        </div>

        <div class="p-5 sm:p-6 space-y-5 min-w-0">
            @if($violation->status === 'resolved')
                <div class="min-w-0">
                    <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                        Applied Penalty
                    </p>
                    @if($violation->penalty)
                        <p class="font-black text-sm text-gray-900 mt-1">
                            {{ \Illuminate\Support\Number::ordinal($violation->penalty->level) }} Offense
                        </p>
                        <p class="text-sm text-gray-600 mt-1 break-words">
                            {{ $violation->penalty->penalty_description }}
                        </p>
                    @else
                        <p class="text-sm text-gray-500 mt-1">No penalty recorded.</p>
                    @endif
                </div>
            @endif

            @if($violation->resolution_notes)
                <div class="min-w-0">
                    <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400 mb-2">
                        {{ $violation->status === 'dismissed' ? 'Dismissal Reason' : 'Resolution Notes' }}
                    </p>
                    <div class="bg-gray-50 border border-gray-200/80 rounded-xl p-4">
                        <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line break-words">
                            {{ $violation->resolution_notes }}
                        </p>
                    </div>
                </div>
            @endif

            @if($violation->resolved_at)
                <div class="min-w-0">
                    <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                        Date Processed
                    </p>
                    <p class="font-bold text-sm text-gray-800 mt-1">
                        {{ $violation->resolved_at->format('F d, Y h:i A') }}
                    </p>
                </div>
            @endif
        </div>
    </div>
@endif