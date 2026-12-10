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