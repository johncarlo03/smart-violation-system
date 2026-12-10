<x-app-layout>
    @php
        $appeal = $latestAppeal ?? $violation->appeals
            ->sortByDesc('created_at')
            ->first();

        $appealPending = $appeal && $appeal->status === 'pending';
        $isPending = str_starts_with($violation->status, 'pending_');
        $role = (int) auth()->user()->role;

        $canReviewAppeal = match ($violation->status) {
            'pending_chairman' => $role === 6,
            'pending_dean' => $role === 7,
            'pending_sao' => $role === 3,
            default => false,
        };

        $formattedStatus = \Illuminate\Support\Str::of($violation->status)
            ->replace('_', ' ')
            ->title()
            ->replace('Sao', 'SAO')
            ->toString();

        $statusClasses = match (true) {
            $isPending => 'bg-amber-50 text-amber-800 border-amber-200',
            $violation->status === 'resolved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            default => 'bg-red-50 text-red-700 border-red-200',
        };

        $studentName = trim($violation->student->name ?? 'S');
        $nameParts = preg_split('/\s+/', $studentName);

        $initials = strtoupper(
            substr($nameParts[0] ?? 'S', 0, 1) .
            (count($nameParts) > 1 ? substr(end($nameParts), 0, 1) : '')
        );
    @endphp

    <div class="py-6 sm:py-10 bg-gray-50 min-h-screen overflow-x-clip">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 min-w-0 space-y-6">

            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 min-w-0">
                <div class="min-w-0">
                    <h2 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight truncate">
                        Manage Violation
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">
                        Review the violation details, evidence, and appeals before taking action.
                    </p>
                </div>

                <a href="{{ route('ViolationManagement.violations.index') }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold uppercase tracking-wider shadow-xs transition shrink-0">
                    <span>&larr; Back to Queue</span>
                </a>
            </div>

            {{-- Flash Alerts --}}
            @if (session('success'))
                <div
                    class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-xs sm:text-sm font-bold text-emerald-800 break-words shadow-xs">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div
                    class="p-4 bg-red-50 border border-red-200 rounded-2xl text-xs sm:text-sm font-semibold text-red-700 space-y-1 break-words shadow-xs">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- STATUS CARD --}}
            <div class="bg-white rounded-2xl shadow-xs border border-gray-200/80 p-5 sm:p-6 min-w-0">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 min-w-0">
                    <div class="min-w-0">
                        <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                            Violation Status
                        </p>
                        <p class="text-xl sm:text-2xl font-black text-gray-900 mt-1 break-words">
                            {{ $formattedStatus }}
                        </p>
                    </div>

                    <span
                        class="self-start sm:self-auto inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-black uppercase tracking-wider border shrink-0 {{ $statusClasses }}">
                        @if($isPending)
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                        @elseif($violation->status === 'resolved')
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        @endif
                        {{ $formattedStatus }}
                    </span>
                </div>
            </div>

            {{-- STUDENT INFORMATION --}}
            <div class="bg-white rounded-2xl shadow-xs border border-gray-200/80 overflow-hidden min-w-0">
                <div class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h3 class="text-base sm:text-lg font-black text-gray-900">
                        Student Information
                    </h3>
                </div>

                <div class="p-5 sm:p-6">
                    <div class="flex items-center gap-4 pb-5 mb-5 border-b border-gray-100">
                        @if($violation->student?->profile_photo)
                            <img src="{{ $violation->student->profile_photo_url }}" alt="{{ $violation->student->name }}"
                                class="w-14 h-14 rounded-full object-cover border border-amber-500 shadow-xs shrink-0">
                        @else
                            <div
                                class="w-14 h-14 rounded-full bg-[#1f2937] text-amber-400 border border-amber-500 flex items-center justify-center font-black text-sm shadow-xs shrink-0">
                                {{ $initials }}
                            </div>
                        @endif

                        <div class="min-w-0">
                            <p class="font-black text-base sm:text-lg text-gray-900 break-words">
                                {{ $violation->student->name }}
                            </p>
                            <p class="text-xs font-bold uppercase tracking-wider text-gray-500 mt-0.5">
                                ID: {{ $violation->student->id_number }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                        <div class="min-w-0">
                            <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                                Department
                            </p>
                            <p class="font-bold text-sm text-gray-800 mt-1 break-words">
                                {{ $violation->department->name ?? 'N/A' }}
                            </p>
                        </div>

                        <div class="min-w-0">
                            <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                                Program
                            </p>
                            <p class="font-bold text-sm text-gray-800 mt-1 break-words">
                                {{ $violation->student?->course?->name ?? 'N/A' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- VIOLATION INFORMATION --}}
            <div class="bg-white rounded-2xl shadow-xs border border-gray-200/80 overflow-hidden min-w-0">
                <div class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="text-base sm:text-lg font-black text-gray-900">
                        Violation Information
                    </h3>
                </div>

                <div class="p-5 sm:p-6 grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                    <div class="min-w-0">
                        <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                            Offense
                        </p>
                        <p class="font-bold text-sm text-gray-900 mt-1 break-words">
                            {{ $violation->offense->name ?? 'N/A' }}
                        </p>
                    </div>

                    <div class="min-w-0">
                        <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                            Category
                        </p>
                        <div class="mt-1">
                            <span
                                class="inline-flex px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-700 text-xs font-black uppercase tracking-wider">
                                {{ $violation->offense->category ?? 'N/A' }}
                            </span>
                        </div>
                    </div>

                    <div class="min-w-0">
                        <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                            Date Reported
                        </p>
                        <p class="font-bold text-sm text-gray-800 mt-1">
                            {{ $violation->created_at->format('F d, Y h:i A') }}
                        </p>
                    </div>

                    <div class="min-w-0">
                        <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                            Reported By
                        </p>
                        <p class="font-bold text-sm text-gray-800 mt-1 break-words">
                            {{ $violation->cso->name ?? 'N/A' }}
                        </p>
                    </div>

                    <div class="md:col-span-2 min-w-0">
                        <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400 mb-2">
                            Reporter's Description
                        </p>
                        <div class="bg-gray-50 border border-gray-200/80 rounded-xl p-4">
                            <p class="text-sm text-gray-700 leading-relaxed break-words">
                                {{ $violation->description ?: 'No description provided.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- EVIDENCE --}}
            @if($violation->evidence_image)
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/80 overflow-hidden min-w-0">
                    <div
                        class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div
                                class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h3 class="text-base sm:text-lg font-black text-gray-900">
                                Evidence
                            </h3>
                        </div>

                        <a href="{{ $violation->evidence_image_url }}" target="_blank" rel="noopener"
                            class="text-xs font-black uppercase tracking-wider text-indigo-700 hover:text-amber-800 shrink-0">
                            Open Full Size
                        </a>
                    </div>

                    <div class="p-5 sm:p-6">
                        <a href="{{ $violation->evidence_image_url }}" target="_blank" rel="noopener" class="block">
                            <img src="{{ $violation->evidence_image_url }}"
                                class="max-w-xl w-full max-h-96 rounded-xl border border-gray-200/80 shadow-xs object-contain bg-gray-50"
                                alt="Violation evidence">
                        </a>
                    </div>
                </div>
            @endif

            {{-- STUDENT APPEAL --}}
            {{-- STUDENT APPEAL --}}
            @if($appeal)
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
                                            SAO Response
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

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">

                                            <button type="button" @click="decision = 'approve'" :class="decision === 'approve'
                                                ? 'border-emerald-500 bg-emerald-50 ring-2 ring-emerald-100'
                                                : 'border-gray-200 hover:bg-gray-50'"
                                                class="border rounded-xl p-4 text-left transition">

                                                <p class="font-black text-sm text-emerald-700">
                                                    Accept Appeal
                                                </p>
                                                <p class="text-xs text-gray-500 mt-1">
                                                    The student's appeal is valid.
                                                </p>
                                            </button>

                                            <button type="button" @click="decision = 'reject'" :class="decision === 'reject'
                                                ? 'border-red-500 bg-red-50 ring-2 ring-red-100'
                                                : 'border-gray-200 hover:bg-gray-50'"
                                                class="border rounded-xl p-4 text-left transition">

                                                <p class="font-black text-sm text-red-700">
                                                    Reject Appeal
                                                </p>
                                                <p class="text-xs text-gray-500 mt-1">
                                                    The student's appeal is not accepted.
                                                </p>
                                            </button>
                                        </div>

                                        {{-- Accept Appeal Form --}}
                                        <div x-show="decision === 'approve'" x-cloak x-transition>
                                            <form action="{{ route('violations.appeal.approve', $violation) }}" method="POST"
                                                class="js-confirm-form" data-title="Accept this appeal?"
                                                data-text="The appeal will be marked as accepted. The violation will remain pending for a separate decision."
                                                data-confirm="Yes, accept appeal" data-color="#059669">

                                                @csrf

                                                <label
                                                    class="block text-[11px] font-black uppercase tracking-[0.12em] text-gray-500 mb-2">
                                                    SAO Response
                                                </label>

                                                <textarea name="sao_response" rows="4" required maxlength="1000"
                                                    class="w-full rounded-xl border-gray-200 text-sm font-medium text-gray-800 shadow-xs focus:border-emerald-500 focus:ring-emerald-500"
                                                    placeholder="Explain why this appeal is accepted...">{{ old('sao_response') }}</textarea>

                                                <button type="submit"
                                                    class="mt-4 w-full sm:w-auto px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-xs transition">
                                                    Accept Appeal
                                                </button>
                                            </form>
                                        </div>

                                        {{-- Reject Appeal Form --}}
                                        <div x-show="decision === 'reject'" x-cloak x-transition>
                                            <form action="{{ route('violations.appeal.reject', $violation) }}" method="POST"
                                                class="js-confirm-form" data-title="Reject this appeal?"
                                                data-text="The appeal will be marked as rejected. The violation will remain pending for a separate decision."
                                                data-confirm="Yes, reject appeal" data-color="#dc2626">

                                                @csrf

                                                <label
                                                    class="block text-[11px] font-black uppercase tracking-[0.12em] text-gray-500 mb-2">
                                                    SAO Response
                                                </label>

                                                <textarea name="sao_response" rows="4" required maxlength="1000"
                                                    class="w-full rounded-xl border-gray-200 text-sm font-medium text-gray-800 shadow-xs focus:border-red-500 focus:ring-red-500"
                                                    placeholder="Explain why this appeal is rejected...">{{ old('sao_response') }}</textarea>

                                                <button type="submit"
                                                    class="mt-4 w-full sm:w-auto px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-xs transition">
                                                    Reject Appeal
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                @elseif($appealPending)

                                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl">
                                        <p class="text-sm font-bold text-amber-800">
                                            This appeal is awaiting SAO review.
                                        </p>
                                        <p class="text-xs text-amber-700 mt-1">
                                            Only the SAO can accept or reject this appeal.
                                        </p>
                                    </div>

                                @endif

                            </div>
                        </div>
            @endif

            {{-- PENDING VIOLATION --}}
            @if(
                    in_array($violation->status, [
                        'pending_chairman',
                        'pending_dean',
                        'pending_sao',
                    ], true)
                )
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
                                                    Confirm the violation and apply the recommended penalty.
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
                                <div x-show="action === 'resolve'" x-transition x-cloak
                                    class="mt-5 pt-5 border-t border-gray-100">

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
                                <div x-show="action === 'dismiss'" x-transition x-cloak
                                    class="mt-5 pt-5 border-t border-gray-100">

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

                        {{-- @if($latestAppeal)
                        <div class="pt-4 border-t border-gray-100 min-w-0">
                            <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400 mb-2">
                                Student Appeal
                            </p>
                            <div class="bg-gray-50 border border-gray-200/80 rounded-xl p-4 space-y-2">
                                <p class="text-sm text-gray-700 whitespace-pre-line break-words">
                                    {{ $latestAppeal->reason }}
                                </p>
                                <p class="text-xs text-gray-500 break-words">
                                    Status: <span class="font-bold text-gray-800">{{ ucwords(str_replace('_', ' ',
                                        $latestAppeal->status)) }}</span>
                                    @if($latestAppeal->sao_response)
                                    <br>Response: <span class="font-medium text-gray-700">{{ $latestAppeal->sao_response
                                        }}</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        @endif --}}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.querySelectorAll('.js-confirm-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: form.dataset.title,
                    text: form.dataset.text,
                    icon: 'question',
                    width: 'min(92vw, 28rem)',
                    showCancelButton: true,
                    confirmButtonText: form.dataset.confirm,
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: form.dataset.color,
                    cancelButtonColor: '#6b7280',
                    background: '#ffffff',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider',
                        cancelButton: 'px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider'
                    },
                }).then(result => {
                    if (result.isConfirmed) {
                        form.querySelectorAll('button[type="submit"]').forEach(b => b.disabled = true);
                        form.submit();
                    }
                });
            });
        });
    </script>
</x-app-layout>