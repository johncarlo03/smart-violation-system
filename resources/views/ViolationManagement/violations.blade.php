<x-app-layout>
    <div class="py-6 sm:py-10 bg-gray-50 min-h-screen overflow-x-clip">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 min-w-0">
            @include('ViolationManagement.partials.notification')

            {{-- Page Header --}}
            <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="min-w-0">
                    <h2 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight truncate">
                        Violation Management
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">
                        Review, manage, and resolve student violation reports and appeals.
                    </p>
                </div>

                @if (in_array((int) auth()->user()->role, [2, 3, 5, 6, 7], true))
                    <a href="{{ route('ViolationManagement.violation-reporting') }}"
                        class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-4 py-2.5 bg-[#1f2937] hover:bg-gray-800 rounded-xl text-xs font-black text-white uppercase tracking-wider shadow-xs transition shrink-0">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>New Violation Report</span>
                    </a>
                @endif
            </div>

            {{-- Summary Metric Cards --}}
            @if (auth()->user()->role != 2)
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5 mb-6 sm:mb-8">
                    <div
                        class="bg-white rounded-2xl p-5 border border-gray-200/80 shadow-xs hover:shadow-md transition duration-200">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                                    Total Records
                                </div>
                                <div class="text-3xl font-black text-gray-900 mt-1.5">
                                    {{ number_format($totalViolations) }}
                                </div>
                            </div>
                            <div
                                class="w-12 h-12 rounded-2xl bg-gray-100 border border-gray-200/80 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6 text-[#1f2937]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white rounded-2xl p-5 border border-gray-200/80 shadow-xs hover:shadow-md transition duration-200">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                                    Pending Review
                                </div>
                                <div class="text-3xl font-black text-amber-600 mt-1.5">
                                    {{ number_format($pendingReview) }}
                                </div>
                            </div>
                            <div
                                class="w-12 h-12 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white rounded-2xl p-5 border border-gray-200/80 shadow-xs hover:shadow-md transition duration-200">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                                    Major Incidents
                                </div>
                                <div class="text-3xl font-black text-red-700 mt-1.5">
                                    {{ number_format($majorIncidents) }}
                                </div>
                            </div>
                            <div
                                class="w-12 h-12 rounded-2xl bg-red-50 border border-red-100 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6 text-red-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Violation Queue Card --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden min-w-0">
                <div
                    class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-100 bg-gray-50/70 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div
                            class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-200/80 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-base sm:text-lg font-black text-gray-900 truncate">
                                Violation Queue
                            </h3>
                            <p class="text-xs text-gray-500">
                                Search, filter, and process assigned violation records.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="min-w-0">
                    <livewire:manage-table />
                </div>
            </div>
        </div>
    </div>

    {{-- Evidence Modal --}}
    <div id="evidenceModal"
        class="fixed inset-0 z-[70] hidden bg-gray-900/60 flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
        <div
            class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto border border-gray-200/80 my-auto">
            <div
                class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex justify-between items-center gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div
                        class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-200/80 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-base sm:text-lg font-black text-gray-900 truncate">Violation Evidence</h3>
                        <p class="text-xs text-gray-500">Attached proof submitted with the report.</p>
                    </div>
                </div>

                <button type="button" onclick="closeEvidenceModal()"
                    class="w-8 h-8 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center text-xl leading-none transition shrink-0 cursor-pointer"
                    aria-label="Close modal">&times;</button>
            </div>

            <div class="p-4 sm:p-5 bg-gray-50/50">
                <img id="evidence_preview_img" src="" alt="Violation Evidence"
                    class="w-full h-auto max-h-[65vh] sm:max-h-[70vh] object-contain rounded-xl mx-auto border border-gray-200/60 bg-white">
            </div>

            <div class="px-5 py-4 bg-white flex justify-end border-t border-gray-100">
                <button type="button" onclick="closeEvidenceModal()"
                    class="w-full sm:w-auto px-5 py-2.5 bg-[#1f2937] hover:bg-gray-800 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-xs transition cursor-pointer">
                    Close Preview
                </button>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    function openEvidenceModal(imageUrl) {
        const modal = document.getElementById('evidenceModal');
        const img = document.getElementById('evidence_preview_img');

        img.src = imageUrl;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeEvidenceModal() {
        const modal = document.getElementById('evidenceModal');
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }

    document.getElementById('evidenceModal').addEventListener('click', function (event) {
        if (event.target === this) {
            closeEvidenceModal();
        }
    });
</script>