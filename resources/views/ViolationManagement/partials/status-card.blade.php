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