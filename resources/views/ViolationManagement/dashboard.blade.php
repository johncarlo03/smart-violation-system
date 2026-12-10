<x-app-layout>
    @if (session()->has('access_denied'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'warning',
                    title: 'Access Denied',
                    text: @json(session('access_denied')),
                    confirmButtonText: 'Okay',
                    confirmButtonColor: '#1f2937',
                    background: '#ffffff',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider'
                    }
                });
            });
        </script>
    @endif

    <!-- Real-time Violation Notification -->
    @include('ViolationManagement.partials.notification')

    <div class="py-6 sm:py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <livewire:violation-management />
        </div>
    </div>

    {{-- Evidence Modal --}}
    <div id="evidenceModal"
        class="fixed inset-0 z-[70] hidden bg-gray-900/60 flex items-center justify-center p-3 sm:p-4 overflow-y-auto">

        <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto border border-gray-200/80">
            <div class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex justify-between items-center gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-200/80 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-base sm:text-lg font-black text-gray-900 truncate">
                            Violation Evidence
                        </h3>
                        <p class="text-xs text-gray-500">
                            Attached proof submitted with the report.
                        </p>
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
                    class="w-full sm:w-auto px-5 py-2.5 bg-[#1f2937] hover:bg-gray-800 text-white text-xs font-black uppercase tracking-wider rounded-xl transition shadow-xs cursor-pointer">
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

    function playNotificationChime() {
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            const ctx = new AudioCtx();

            const playTone = (freq, startTime, duration) => {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();

                osc.type = 'sine';
                osc.frequency.setValueAtTime(freq, startTime);

                gain.gain.setValueAtTime(0.15, startTime);
                gain.gain.exponentialRampToValueAtTime(0.001, startTime + duration);

                osc.connect(gain);
                gain.connect(ctx.destination);

                osc.start(startTime);
                osc.stop(startTime + duration);
            };

            const now = ctx.currentTime;
            playTone(587.33, now, 0.18);        // D5
            playTone(880.00, now + 0.12, 0.35); // A5
        } catch (e) {
            // Browser blocked autoplay before user interaction
        }
    }
</script>