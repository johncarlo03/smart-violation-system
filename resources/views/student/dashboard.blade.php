<x-app-layout>
    <script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.2/dist/browser-image-compression.js"></script>

    @php
        $user = Auth::user();
        $cleared = $pendingViolations->isEmpty();
        $defaultTab = $pendingViolations->isNotEmpty() ? 'pending'
            : ($resolvedViolations->isNotEmpty() ? 'resolved' : 'pending');
    @endphp

    <div class="py-6 sm:py-10 bg-gray-50 min-h-screen overflow-x-clip">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8 min-w-0">

            {{-- Page Header & Student Info --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 min-w-0">
                <div class="min-w-0">
                    <h2 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight flex items-center gap-2.5 flex-wrap">
                        <span>Welcome back, {{ $user->name }}</span>
                        <svg class="w-6 h-6 text-indigo-600 shrink-0 inline-block animate-wave origin-[70%_70%]"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5a1.5 1.5 0 013 0v5.5m0 0V8a1.5 1.5 0 013 0v4.5" />
                        </svg>
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">
                        {{ $user->course->name ?? 'Student' }}
                        @if($user->year_level) &bull; Year {{ $user->year_level }} @endif
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 self-start sm:self-auto bg-white px-4 py-2 rounded-xl border border-gray-200/80 shadow-xs text-xs shrink-0">
                    <span class="font-black uppercase tracking-wider text-gray-400">Student ID</span>
                    <span class="font-black text-black-700 tracking-wide">{{ $user->id_number ?? $user->id }}</span>
                </div>
            </div>

            {{-- Clearance Status Banner --}}
            <section aria-label="Clearance status"
                class="rounded-2xl border p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5 transition-all duration-200 shadow-xs
                {{ $cleared ? 'bg-emerald-50/80 border-emerald-200/80' : 'bg-amber-50/80 border-amber-200/80' }}">

                <div class="flex items-start sm:items-center gap-4 min-w-0">
                    <div class="shrink-0 w-12 h-12 sm:w-14 sm:h-14 rounded-2xl flex items-center justify-center shadow-xs
                        {{ $cleared ? 'bg-emerald-600 text-white' : 'bg-amber-600 text-white' }}">
                        @if($cleared)
                            <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        @else
                            <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M12 9v4m0 4h.01M10.3 3.9L2.4 18a2 2 0 001.7 3h15.8a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z" />
                            </svg>
                        @endif
                    </div>

                    <div class="min-w-0">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider mb-1
                            {{ $cleared ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $cleared ? 'Clearance Status: Good Standing' : 'Action Required' }}
                        </span>

                        @if($cleared)
                            <h3 class="text-lg sm:text-xl font-black text-emerald-950">Cleared with SAO</h3>
                            <p class="text-xs sm:text-sm text-emerald-800/90 mt-0.5">
                                You have no active or pending violations on record.
                            </p>
                        @else
                            <h3 class="text-lg sm:text-xl font-black text-amber-950">
                                {{ $pendingViolations->count() }} Pending
                                {{ Str::plural('Violation', $pendingViolations->count()) }}
                            </h3>
                            <p class="text-xs sm:text-sm text-amber-900/80 mt-0.5">
                                Review your record below. You may submit an appeal while violations are pending.
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Summary Counters --}}
                <div class="grid grid-cols-3 gap-2.5 sm:gap-3 pt-4 lg:pt-0 border-t lg:border-t-0 border-black/5 shrink-0">
                    <div class="bg-white/85 px-3.5 py-2.5 rounded-xl border border-black/5 text-center min-w-[5.25rem]">
                        <dt class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Resolved</dt>
                        <dd class="text-lg sm:text-xl font-black text-gray-900 mt-0.5">
                            {{ number_format($resolvedViolations->count()) }}
                        </dd>
                    </div>
                    <div class="bg-white/85 px-3.5 py-2.5 rounded-xl border border-black/5 text-center min-w-[5.25rem]">
                        <dt class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Dismissed</dt>
                        <dd class="text-lg sm:text-xl font-black text-gray-900 mt-0.5">
                            {{ number_format($dismissedViolations->count()) }}
                        </dd>
                    </div>
                    <div class="bg-white/85 px-3.5 py-2.5 rounded-xl border border-black/5 text-center min-w-[5.25rem]">
                        <dt class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Total</dt>
                        <dd class="text-lg sm:text-xl font-black text-gray-900 mt-0.5">
                            {{ number_format($totalViolationsCount) }}
                        </dd>
                    </div>
                </div>
            </section>

            {{-- Records Section --}}
            <section x-data="{ tab: '{{ $defaultTab }}' }"
                class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">

                {{-- Card Header --}}
                <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-100 bg-gray-50/70 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-base sm:text-lg font-black text-gray-900 truncate">
                                Violation Records
                            </h3>
                            <p class="text-xs text-gray-500">
                                Track offenses, assigned penalties, and review status updates.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Status Tabs --}}
                <div role="tablist"
                    class="flex gap-1 px-4 sm:px-6 pt-2 border-b border-gray-200 bg-white overflow-x-auto [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
                    @foreach([
                        'pending' => ['Pending', $pendingViolations->count()],
                        'resolved' => ['Resolved', $resolvedViolations->count()],
                        'dismissed' => ['Dismissed', $dismissedViolations->count()],
                    ] as $key => [$label, $count])
                        <button type="button" role="tab" @click="tab = '{{ $key }}'" :aria-selected="tab === '{{ $key }}'"
                            :class="tab === '{{ $key }}'
                                ? 'border-indigo-600 text-gray-900'
                                : 'border-transparent text-gray-500 hover:text-gray-800'"
                            class="inline-flex items-center gap-2 px-4 py-3 text-xs font-black uppercase tracking-wider border-b-2 -mb-px whitespace-nowrap transition focus:outline-none cursor-pointer">
                            <span>{{ $label }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-black border transition"
                                :class="tab === '{{ $key }}'
                                    ? 'bg-indigo-50 text-indigo-700 border-indigo-200'
                                    : 'bg-gray-100 text-gray-600 border-gray-200/70'">
                                {{ number_format($count) }}
                            </span>
                        </button>
                    @endforeach
                </div>

                {{-- Tab Content Panels --}}
                <div class="p-4 sm:p-6">
                    <div x-show="tab === 'pending'" x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" role="tabpanel">
                        @include('student.partials.violations-table', [
                            'violations' => $pendingViolations,
                            'type' => 'pending',
                            'empty' => 'No pending violations. You are in good standing.',
                        ])
                    </div>

                    <div x-show="tab === 'resolved'" x-cloak x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" role="tabpanel">
                        @include('student.partials.violations-table', [
                            'violations' => $resolvedViolations,
                            'type' => 'resolved',
                            'empty' => 'No resolved violations yet.',
                        ])
                    </div>

                    <div x-show="tab === 'dismissed'" x-cloak x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" role="tabpanel">
                        @include('student.partials.violations-table', [
                            'violations' => $dismissedViolations,
                            'type' => 'dismissed',
                            'empty' => 'No dismissed violations.',
                        ])
                    </div>
                </div>
            </section>
        </div>
    </div>

    <style>
        @keyframes wave {
            0%, 100% {
                transform: rotate(0deg) translateZ(0);
            }
            20%, 60% {
                transform: rotate(14deg) translateZ(0);
            }
            40%, 80% {
                transform: rotate(-8deg) translateZ(0);
            }
        }

        @media (prefers-reduced-motion: no-preference) {
            .animate-wave {
                animation: wave 2.5s infinite ease-in-out;
                will-change: transform;
            }
        }
    </style>

    @include('student.partials.appeal-modal')
    @include('student.partials.chatbot')

    <script>
        function openAppealModal(violationId) {
            window.dispatchEvent(new CustomEvent('open-appeal', { detail: violationId }));
        }
    </script>
</x-app-layout>