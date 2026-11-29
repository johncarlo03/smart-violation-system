<x-app-layout>
    <div class="min-h-screen bg-gray-50 flex flex-col md:flex-row">

        @include('layouts.superadmin-nav')

        {{-- Main Content Canvas Window --}}
        <div class="flex-1 flex flex-col min-w-0">
            <main class="p-4 sm:p-6 lg:p-10">

                <div class="max-w-7xl mx-auto"
                     x-data="{
                        showMobileStats: true,
                        isDesktop: window.innerWidth >= 768
                     }"
                     @resize.window="isDesktop = window.innerWidth >= 768">

                    {{-- Header Titles Section --}}
                    <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="min-w-0">
                            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                                Admin Dashboard
                            </h2>
                            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                                Monitor system performance, user directories, and live violation activity across campus.
                            </p>
                        </div>
                    </div>

                    {{-- Mobile Hide/Show Toggle for Analytics Cards (Visible below md) --}}
                    <div class="md:hidden flex items-center justify-between gap-3 mb-4">
                        <span class="text-xs font-black uppercase tracking-wider text-gray-500">
                            Infrastructure Metrics
                        </span>
                        <button type="button"
                            @click="showMobileStats = !showMobileStats"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-bold shadow-xs transition">
                            <span x-text="showMobileStats ? 'Hide Cards' : 'Show Cards'">Hide Cards</span>
                            <svg class="w-4 h-4 transition-transform duration-200"
                                :class="{ 'rotate-180': !showMobileStats }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </div>

                    {{-- Analytics Cards --}}
                    <div x-show="showMobileStats || isDesktop"
                        x-cloak
                        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 sm:gap-5 mb-6 sm:mb-8">

                        {{-- Total System Users --}}
                        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-200/80 hover:shadow-md transition duration-200">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                                        Total Users
                                    </div>
                                    <div class="text-3xl font-black text-gray-900 mt-1.5">
                                        {{ number_format($totalUsers) }}
                                    </div>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Active Teaching Staff --}}
                        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-200/80 hover:shadow-md transition duration-200">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                                        Teaching Staff
                                    </div>
                                    <div class="text-3xl font-black text-amber-600 mt-1.5">
                                        {{ number_format($activeTS) }}
                                    </div>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Active CSO --}}
                        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-200/80 hover:shadow-md transition duration-200">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                                        Active CSO
                                    </div>
                                    <div class="text-3xl font-black text-orange-600 mt-1.5">
                                        {{ number_format($activeCSO) }}
                                    </div>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-orange-50 border border-orange-100 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Active SAO Faculty --}}
                        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-200/80 hover:shadow-md transition duration-200">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                                        SAO Faculty
                                    </div>
                                    <div class="text-3xl font-black text-emerald-600 mt-1.5">
                                        {{ number_format($activeSAO) }}
                                    </div>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Violation Records --}}
                        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-200/80 hover:shadow-md transition duration-200">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">
                                        Violations
                                    </div>
                                    <div class="text-3xl font-black text-red-600 mt-1.5">
                                        {{ number_format($violationRecords) }}
                                    </div>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-red-50 border border-red-100 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Charts --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 mb-6 sm:mb-8">

                        {{-- Left Chart: Top Active Officers --}}
                        <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-xs border border-gray-200/80 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-5 sm:mb-6">
                                    <div>
                                        <h3 class="font-black text-gray-900 text-base sm:text-lg">
                                            Top 5 Reporting Officers
                                        </h3>
                                        <p class="text-xs text-gray-400 mt-0.5">
                                            Ranked by total violation reports logged
                                        </p>
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    @php $maxTotal = $topOfficers->first()->total ?? 0; @endphp
                                    @forelse($topOfficers as $index => $item)
                                        <div>
                                            <div class="flex justify-between items-baseline gap-2 text-xs sm:text-sm mb-1.5">
                                                <div class="flex items-center gap-2 min-w-0">
                                                    <span class="w-5 h-5 rounded-md bg-gray-100 text-gray-600 text-[10px] font-black flex items-center justify-center shrink-0">
                                                        {{ $index + 1 }}
                                                    </span>
                                                    <span class="font-bold text-gray-800 truncate">
                                                        {{ $item->cso->name ?? 'Unknown Officer' }}
                                                    </span>
                                                </div>
                                                <span class="font-black text-indigo-600 text-xs shrink-0">
                                                    {{ $item->total }} {{ Str::plural('report', $item->total) }}
                                                </span>
                                            </div>
                                            <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                                                <div class="bg-gradient-to-r from-indigo-500 to-indigo-700 h-2.5 rounded-full transition-all duration-700"
                                                    style="width: {{ $maxTotal > 0 ? ($item->total / $maxTotal) * 100 : 0 }}%">
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="py-12 text-center">
                                            <p class="text-xs text-gray-400 italic">No logging data recorded yet.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        {{-- Right Chart: Student Counts by Department --}}
                        <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-xs border border-gray-200/80 flex flex-col justify-between">
                            <div>
                                <h3 class="font-black text-gray-900 text-base sm:text-lg">
                                    Student Distribution by Department
                                </h3>
                                <p class="text-xs text-gray-400 mt-0.5 mb-5 sm:mb-6">
                                    Registered student population per college
                                </p>
                            </div>

                            @php $maxDeptTotal = $deptStats->max('total') ?? 0; @endphp
                            <div class="flex items-end justify-around gap-3 h-52 sm:h-56 pt-6 border-b border-gray-100 pb-2">
                                @forelse($deptStats as $dept)
                                    <div class="flex flex-col items-center flex-1 min-w-0 group">
                                        <span class="text-xs font-black text-gray-700 mb-1.5">
                                            {{ $dept->total }}
                                        </span>
                                        <div class="w-full flex justify-center">
                                            <div class="bg-gradient-to-t {{ $dept->barColor ?? 'from-slate-600 to-slate-800' }} w-11 sm:w-14 rounded-t-xl shadow-xs transition-all duration-300 group-hover:opacity-90 group-hover:-translate-y-0.5"
                                                style="height: {{ $maxDeptTotal > 0 ? max(($dept->total / $maxDeptTotal) * 135, 6) : 6 }}px">
                                            </div>
                                        </div>
                                        <span class="text-[11px] mt-2.5 font-black text-gray-800 text-center uppercase tracking-wide truncate w-full">
                                            {{ $dept->acronym ?? 'N/A' }}
                                        </span>
                                    </div>
                                @empty
                                    <div class="w-full py-12 text-center">
                                        <p class="text-xs text-gray-400 italic">No department statistics available.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                    </div>

                    {{-- Table: Global Audit Trail --}}
                    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/80 overflow-hidden">
                        <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div>
                                <h3 class="text-base sm:text-lg font-black text-gray-900">
                                    Recent Violation Activity
                                </h3>
                                <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                                    Recently submitted student incidents logged across campus departments.
                                </p>
                            </div>
                            <a href="{{ route('superadmin.audits.index') }}"
                               class="text-xs font-black uppercase tracking-wider text-indigo-600 hover:text-indigo-800 transition shrink-0">
                                View Full Audit &rarr;
                            </a>
                        </div>

                        {{-- Mobile Card List (Visible below md) --}}
                        <div class="md:hidden divide-y divide-gray-100">
                            @forelse($auditLogs as $log)
                                @php
                                    $studentName = trim($log->student->name ?? 'S');
                                    $nameParts = preg_split('/\s+/', $studentName);
                                    $initials = strtoupper(
                                        substr($nameParts[0] ?? 'S', 0, 1) .
                                        (count($nameParts) > 1 ? substr(end($nameParts), 0, 1) : '')
                                    );

                                    $formattedStatus = \Illuminate\Support\Str::of($log->status)
                                        ->replace('_', ' ')
                                        ->title()
                                        ->replace('Sao', 'SAO');

                                    $statusClasses = match (true) {
                                        str_starts_with($log->status, 'pending_') => 'bg-amber-50 text-amber-800 border-amber-200',
                                        $log->status === 'resolved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        in_array($log->status, ['dismissed', 'void']) => 'bg-red-50 text-red-700 border-red-200',
                                        default => 'bg-gray-100 text-gray-700 border-gray-200',
                                    };
                                @endphp
                                <div class="p-4 space-y-3 hover:bg-gray-50/70 transition duration-200">
                                    <div class="flex items-start justify-between gap-2.5">
                                        <div class="flex items-center gap-3 min-w-0">
                                            @if($log->student?->profile_photo)
                                                <img src="{{ $log->student->profile_photo_url }}"
                                                    alt="{{ $log->student->name ?? 'Student' }}"
                                                    class="w-11 h-11 rounded-full object-cover border border-amber-500 shadow-xs shrink-0">
                                            @else
                                                <div class="w-11 h-11 rounded-full bg-[#1f2937] text-amber-400 border border-amber-500 flex items-center justify-center font-black text-xs shadow-xs shrink-0">
                                                    {{ $initials }}
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <div class="font-bold text-sm text-gray-900 truncate">
                                                    {{ $log->student->name ?? 'System Node Deleted' }}
                                                </div>
                                                <div class="text-xs text-gray-500 mt-0.5 truncate uppercase font-semibold">
                                                    {{ $log->department->acronym ?? 'N/A' }} &bull;
                                                    {{ $log->student->id_number ?? 'No ID' }}
                                                </div>
                                            </div>
                                        </div>

                                        <span class="shrink-0 inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black tracking-wider uppercase border {{ $statusClasses }}">
                                            {{ $formattedStatus }}
                                        </span>
                                    </div>

                                    <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 space-y-1.5">
                                        <div class="flex flex-wrap items-center justify-between gap-1.5">
                                            <span class="font-bold text-xs text-gray-800 break-words">
                                                {{ $log->offense->name ?? 'Raw Record Event' }}
                                            </span>
                                            <span class="px-2 py-0.5 rounded-full bg-white border border-gray-200 text-gray-600 text-[10px] uppercase font-black tracking-wider">
                                                {{ $log->offense->category ?? 'General' }}
                                            </span>
                                        </div>
                                        <div class="flex items-center justify-between gap-2 text-xs text-gray-500">
                                            <span>Logged by <span class="font-semibold text-gray-700">{{ $log->cso->name ?? 'System Process' }}</span></span>
                                            @if($log->created_at)
                                                <span class="text-[11px] text-gray-400 shrink-0">{{ $log->created_at->diffForHumans() }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="px-4 py-14 text-center">
                                    <p class="font-bold text-sm text-gray-500">No violation activity found.</p>
                                </div>
                            @endforelse
                        </div>

                        {{-- Desktop Table (Visible md and up) --}}
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50/80 border-b border-gray-200 text-gray-500 text-[11px] uppercase tracking-[0.15em]">
                                        <th class="px-6 py-4 font-black">Student</th>
                                        <th class="px-6 py-4 font-black">Offense</th>
                                        <th class="px-6 py-4 font-black">Logged By</th>
                                        <th class="px-6 py-4 font-black">Date</th>
                                        <th class="px-6 py-4 font-black text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($auditLogs as $log)
                                        @php
                                            $studentName = trim($log->student->name ?? 'S');
                                            $nameParts = preg_split('/\s+/', $studentName);
                                            $initials = strtoupper(
                                                substr($nameParts[0] ?? 'S', 0, 1) .
                                                (count($nameParts) > 1 ? substr(end($nameParts), 0, 1) : '')
                                            );

                                            $formattedStatus = \Illuminate\Support\Str::of($log->status)
                                                ->replace('_', ' ')
                                                ->title()
                                                ->replace('Sao', 'SAO');

                                            $statusClasses = match (true) {
                                                str_starts_with($log->status, 'pending_') => 'bg-amber-50 text-amber-800 border-amber-200',
                                                $log->status === 'resolved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                in_array($log->status, ['dismissed', 'void']) => 'bg-red-50 text-red-700 border-red-200',
                                                default => 'bg-gray-100 text-gray-700 border-gray-200',
                                            };
                                        @endphp
                                        <tr class="hover:bg-gray-50/80 transition duration-150">
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-3.5">
                                                    @if($log->student?->profile_photo)
                                                        <img src="{{ $log->student->profile_photo_url }}"
                                                            alt="{{ $log->student->name ?? 'Student' }}"
                                                            class="w-11 h-11 rounded-full object-cover border border-amber-500 shadow-xs shrink-0">
                                                    @else
                                                        <div class="w-11 h-11 rounded-full bg-[#1f2937] text-amber-400 border border-amber-500 flex items-center justify-center font-black text-xs shadow-xs shrink-0">
                                                            {{ $initials }}
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <div class="font-bold text-sm text-gray-900">
                                                            {{ $log->student->name ?? 'System Node Deleted' }}
                                                        </div>
                                                        <div class="text-xs text-gray-500 mt-0.5 uppercase font-semibold">
                                                            {{ $log->department->acronym ?? 'N/A' }} &bull;
                                                            {{ $log->student->id_number ?? 'No ID' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="font-bold text-sm text-gray-800">
                                                    {{ $log->offense->name ?? 'Raw Record Event' }}
                                                </div>
                                                <div class="inline-flex mt-1.5 px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-[10px] uppercase font-black tracking-wider">
                                                    {{ $log->offense->category ?? 'General' }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-600 font-medium">
                                                {{ $log->cso->name ?? 'System Process' }}
                                            </td>
                                            <td class="px-6 py-4 text-xs text-gray-500 font-medium whitespace-nowrap">
                                                {{ $log->created_at?->format('M d, Y h:i A') ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-black tracking-wider uppercase border {{ $statusClasses }}">
                                                    {{ $formattedStatus }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-16 text-center">
                                                <p class="font-bold text-sm text-gray-500">No violation activity found.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </main>
        </div>
    </div>
</x-app-layout>