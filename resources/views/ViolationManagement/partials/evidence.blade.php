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