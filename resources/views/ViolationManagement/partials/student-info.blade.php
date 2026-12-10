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