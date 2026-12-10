<div class="bg-white rounded-2xl shadow-xs border border-gray-200/80 overflow-hidden min-w-0">

    <div
        class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">

        <div class="flex items-center gap-3 min-w-0">
            <div
                class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
            </div>

            <div class="min-w-0">
                <h3 class="text-base sm:text-lg font-black text-gray-900">
                    Student Appeal
                </h3>
                <p class="text-xs text-gray-500">
                    Review the student's appeal and decision.
                </p>
            </div>
        </div>

        <span class="self-start sm:self-auto px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider border
            {{ $appeal->status === 'pending'
                ? 'bg-orange-50 text-orange-800 border-orange-200'
                : ($appeal->status === 'approved'
                    ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                    : 'bg-red-50 text-red-700 border-red-200') }}">
            {{ match ($appeal->status) {
                'pending' => 'Pending Review',
                'approved' => 'Accepted',
                'denied' => 'Rejected',
                default => ucfirst($appeal->status),
            } }}
        </span>
    </div>

    <div class="p-5 sm:p-6 space-y-5">

        {{-- Appeal Information --}}
        <div class="bg-gray-50 border border-gray-200/80 rounded-xl p-4 sm:p-5 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                        Submitted By
                    </p>
                    <p class="font-bold text-sm text-gray-900 mt-1">
                        {{ $appeal->student->name ?? $violation->student->name }}
                    </p>
                </div>

                <div>
                    <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                        Date Submitted
                    </p>
                    <p class="font-bold text-sm text-gray-800 mt-1">
                        {{ $appeal->created_at->format('F d, Y h:i A') }}
                    </p>
                </div>
            </div>

            <div>
                <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400 mb-2">
                    Reason for Appeal
                </p>

                <div class="bg-white border border-gray-200/80 rounded-xl p-4">
                    <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line break-words">
                        {{ $appeal->reason }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Appeal Evidence --}}
        @if($appeal->evidence_image)
            <div>
                <div class="flex items-center justify-between gap-2 mb-2">
                    <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                        Supporting Evidence
                    </p>

                    <a href="{{ $appeal->evidence_image_url }}" target="_blank" rel="noopener"
                        class="text-xs font-black uppercase tracking-wider text-indigo-700 hover:text-indigo-800">
                        Open Full Size
                    </a>
                </div>

                <a href="{{ $appeal->evidence_image_url }}" target="_blank" rel="noopener" class="block">
                    <img src="{{ $appeal->evidence_image_url }}" alt="Appeal supporting evidence"
                        class="max-w-xl w-full max-h-96 rounded-xl border border-gray-200 shadow-xs object-contain bg-gray-50">
                </a>
            </div>
        @endif

        {{-- Appeal Decision Response --}}
        @if($appeal->sao_response)
            <div>
                <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400 mb-2">
                    Review Response
                </p>

                <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4">
                    <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line break-words">
                        {{ $appeal->sao_response }}
                    </p>

                    @if($appeal->reviewed_at)
                        <p class="text-xs text-gray-500 mt-3">
                            Reviewed on {{ $appeal->reviewed_at->format('F d, Y h:i A') }}
                            @if($appeal->reviewer)
                                by {{ $appeal->reviewer->name }}
                            @endif
                        </p>
                    @endif
                </div>
            </div>
        @endif

        {{-- Separate Appeal Decision Forms --}}
        @if($appealPending && $canReviewAppeal)
            <div class="pt-5 border-t border-gray-100" x-data="{ decision: '' }">

                <div class="mb-4">
                    <h4 class="font-black text-sm text-gray-900">
                        Appeal Decision
                    </h4>
                    <p class="text-xs text-gray-500 mt-1">
                        Accept or reject the appeal independently of the violation decision.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    {{-- ACCEPT APPEAL --}}
                    <button type="button" @click="decision = 'approve'" :aria-pressed="decision === 'approve'"
                        :class="decision === 'approve'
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
                                        Accept Appeal
                                    </p>

                                    <span x-show="decision === 'approve'" x-cloak
                                        class="text-[10px] font-black uppercase px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                                        Selected
                                    </span>
                                </div>

                                <p class="text-xs text-gray-500 mt-1">
                                    The student's appeal is valid.
                                </p>
                            </div>
                        </div>
                    </button>

                    {{-- REJECT APPEAL --}}
                    <button type="button" @click="decision = 'reject'" :aria-pressed="decision === 'reject'"
                        :class="decision === 'reject'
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
                                        Reject Appeal
                                    </p>

                                    <span x-show="decision === 'reject'" x-cloak
                                        class="text-[10px] font-black uppercase px-2 py-0.5 rounded-full bg-red-100 text-red-800">
                                        Selected
                                    </span>
                                </div>

                                <p class="text-xs text-gray-500 mt-1">
                                    The student's appeal is not accepted.
                                </p>
                            </div>
                        </div>
                    </button>
                </div>

                {{-- Accept Appeal Form --}}
                <div x-show="decision === 'approve'" x-cloak x-transition class="mt-5 pt-5 border-t border-gray-100">
                    <form action="{{ route('violations.appeal.approve', $violation) }}" method="POST"
                        class="js-confirm-form" data-title="Accept this appeal?"
                        data-text="The appeal will be marked as accepted. The violation will remain pending for a separate decision."
                        data-confirm="Yes, accept appeal" data-color="#059669">

                        @csrf

                        <div class="mb-5">
                            <label for="approve_sao_response"
                                class="block text-[11px] font-black uppercase tracking-[0.12em] text-gray-500 mb-2">
                                Response Notes
                            </label>

                            <textarea id="approve_sao_response" name="sao_response" rows="4" required maxlength="1000"
                                class="w-full rounded-xl border-gray-200 text-base sm:text-sm font-medium text-gray-800 shadow-xs focus:border-emerald-500 focus:ring-emerald-500"
                                placeholder="Explain why this appeal is accepted...">{{ old('sao_response') }}</textarea>
                        </div>

                        <button type="submit"
                            class="w-full sm:w-auto px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-xs transition">
                            Accept Appeal
                        </button>
                    </form>
                </div>

                {{-- Reject Appeal Form --}}
                <div x-show="decision === 'reject'" x-cloak x-transition class="mt-5 pt-5 border-t border-gray-100">
                    <form action="{{ route('violations.appeal.reject', $violation) }}" method="POST"
                        class="js-confirm-form" data-title="Reject this appeal?"
                        data-text="The appeal will be marked as rejected. The violation will remain pending for a separate decision."
                        data-confirm="Yes, reject appeal" data-color="#dc2626">

                        @csrf

                        <div class="mb-5">
                            <label for="reject_sao_response"
                                class="block text-[11px] font-black uppercase tracking-[0.12em] text-gray-500 mb-2">
                                Response Notes
                            </label>

                            <textarea id="reject_sao_response" name="sao_response" rows="4" required maxlength="1000"
                                class="w-full rounded-xl border-gray-200 text-base sm:text-sm font-medium text-gray-800 shadow-xs focus:border-red-500 focus:ring-red-500"
                                placeholder="Explain why this appeal is rejected...">{{ old('sao_response') }}</textarea>
                        </div>

                        <button type="submit"
                            class="w-full sm:w-auto px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-xs transition">
                            Reject Appeal
                        </button>
                    </form>
                </div>
            </div>
        @elseif($appealPending)
            <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl">
                <p class="text-sm font-bold text-amber-800">
                    This appeal is awaiting review.
                </p>
                <p class="text-xs text-amber-700 mt-1">
                    Only the assigned reviewing office can accept or reject this appeal.
                </p>
            </div>
        @endif

    </div>
</div>