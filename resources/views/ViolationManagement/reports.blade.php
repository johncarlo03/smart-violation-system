<x-app-layout>
    @include('ViolationManagement.partials.notification')
    @php
        $current = request('status');
        $pendingStatuses = [
            'pending_chairman',
            'pending_dean',
            'pending_sao',
        ];
        $tabs = [
            ''          => ['All', $total],
            'pending'   => ['Under Review', $counts['pending'] ?? 0],
            'resolved'  => ['Resolved', $counts['resolved'] ?? 0],
            'dismissed' => ['Dismissed', $counts['dismissed'] ?? 0],
        ];
        $ordinal = fn ($n) => match ((int) $n) { 1 => '1st', 2 => '2nd', 3 => '3rd', default => (int) $n . 'th' };
    @endphp

    <div class="py-6 sm:py-10 bg-gray-50 min-h-screen overflow-x-clip">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 min-w-0">

            {{-- Page Header --}}
            <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="min-w-0">
                    <h2 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight truncate">
                        My Reports
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">
                        Violations you have reported and their current review status.
                    </p>
                </div>

                <a href="{{ route('dashboard') }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold uppercase tracking-wider shadow-xs transition shrink-0">
                    <span>&larr; Back to Dashboard</span>
                </a>
            </div>

            {{-- Main Card --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 overflow-hidden shadow-xs">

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
                                Submitted Incident Logs
                            </h3>
                            <p class="text-xs text-gray-500">
                                Filter by status or search by student name and ID number.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Status Tabs --}}
                <div class="flex gap-1 px-4 sm:px-6 pt-2 border-b border-gray-200 bg-white overflow-x-auto [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
                    @foreach($tabs as $key => [$label, $count])
                        @php
                            $isActive = (string) $current === (string) $key;
                        @endphp
                        <a href="{{ route('reports.mine', array_filter(['status' => $key, 'q' => request('q')])) }}"
                            class="inline-flex items-center gap-2 px-4 py-3 text-xs font-black uppercase tracking-wider border-b-2 -mb-px whitespace-nowrap transition
                                {{ $isActive
                                    ? 'border-indigo-500 text-gray-900'
                                    : 'border-transparent text-gray-500 hover:text-gray-800' }}">
                            <span>{{ $label }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-black border
                                {{ $isActive
                                    ? 'bg-indigo-50 text-indigo-800 border-indigo-200'
                                    : 'bg-gray-100 text-gray-600 border-gray-200/70' }}">
                                {{ number_format($count) }}
                            </span>
                        </a>
                    @endforeach
                </div>

                {{-- Search Bar --}}
                <form method="GET" action="{{ route('reports.mine') }}"
                    class="px-4 sm:px-6 py-4 flex flex-col sm:flex-row gap-3 border-b border-gray-100 bg-gray-50/70">
                    @if($current)
                        <input type="hidden" name="status" value="{{ $current }}">
                    @endif
                    <input type="text" name="q" value="{{ request('q') }}"
                        placeholder="Search by student name or ID number..."
                        class="flex-1 rounded-xl border-gray-200 bg-white text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937] transition">
                    <div class="flex gap-2 shrink-0">
                        <button type="submit"
                            class="flex-1 sm:flex-initial px-5 py-2.5 bg-[#1f2937] hover:bg-gray-800 text-white rounded-xl text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer">
                            Search
                        </button>
                        @if(request('q'))
                            <a href="{{ route('reports.mine', array_filter(['status' => $current])) }}"
                                class="flex-1 sm:flex-initial px-4 py-2.5 border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 rounded-xl text-xs font-bold uppercase tracking-wider flex items-center justify-center transition">
                                Clear
                            </a>
                        @endif
                    </div>
                </form>

                {{-- Mobile Card List (Visible below md) --}}
                <div class="md:hidden divide-y divide-gray-100">
                    @forelse($violations as $v)
                        @php
                            $studentName = trim($v->student->name ?? 'U');
                            $nameParts = preg_split('/\s+/', $studentName);
                            $initials = strtoupper(
                                substr($nameParts[0] ?? 'U', 0, 1) .
                                (count($nameParts) > 1 ? substr(end($nameParts), 0, 1) : '')
                            );
                        @endphp

                        <div class="p-4 space-y-3 hover:bg-gray-50/70 transition-colors">
                            <div class="flex items-start justify-between gap-2.5">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if($v->student?->profile_photo)
                                        <img src="{{ $v->student->profile_photo_url }}"
                                            alt="{{ $v->student->name ?? 'Student' }}"
                                            class="w-11 h-11 rounded-full object-cover border border-indigo-500 shadow-xs shrink-0">
                                    @else
                                        <div class="w-11 h-11 rounded-full bg-[#1f2937] text-indigo-400 border border-indigo-500 flex items-center justify-center font-black text-xs shadow-xs shrink-0">
                                            {{ $initials }}
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <p class="font-bold text-gray-900 text-sm truncate">
                                            {{ $v->student->name ?? 'Unknown student' }}
                                        </p>
                                        <p class="text-xs text-gray-500 mt-0.5 uppercase font-semibold truncate">
                                            {{ $v->student->id_number ?? 'No ID' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="shrink-0 text-right">
                                    @if(in_array($v->status, $pendingStatuses, true))
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Under Review
                                        </span>
                                    @elseif($v->status === 'resolved')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Resolved
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-red-50 text-red-700 border border-red-200">
                                            Dismissed
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="bg-gray-50 rounded-xl p-3 space-y-1.5 border border-gray-100">
                                <div class="flex flex-wrap items-center justify-between gap-1.5">
                                    <span class="text-xs font-bold text-gray-800 break-words">{{ $v->offense->name ?? 'N/A' }}</span>
                                    @if($v->offense->category ?? false)
                                        <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full bg-white border border-gray-200 text-gray-600">
                                            {{ $v->offense->category }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-600 leading-relaxed break-words">
                                    {{ \Illuminate\Support\Str::limit($v->description, 120) ?: '—' }}
                                </p>
                            </div>

                            <div class="flex items-center justify-between gap-2 text-xs text-gray-500 pt-0.5">
                                <span>
                                    {{ $v->created_at->format('M d, Y') }} &bull; {{ $v->created_at->format('h:i A') }}
                                </span>

                                <span class="text-right font-medium">
                                    @if($v->status === 'pending_chairman')
                                        <span class="text-amber-700">Waiting for Chairman</span>
                                    @elseif($v->status === 'pending_dean')
                                        <span class="text-amber-700">Waiting for Dean</span>
                                    @elseif($v->status === 'pending_sao')
                                        <span class="text-amber-700">Waiting for SAO</span>
                                    @elseif($v->status === 'resolved')
                                        @if($v->penalty)
                                            <span class="font-bold text-gray-700">{{ $ordinal($v->penalty->level) }} offense</span>
                                        @endif
                                        @if($v->resolved_at)
                                            <span class="text-gray-400">({{ \Carbon\Carbon::parse($v->resolved_at)->format('M d, Y') }})</span>
                                        @endif
                                    @elseif($v->resolved_at)
                                        <span class="text-gray-400">{{ \Carbon\Carbon::parse($v->resolved_at)->format('M d, Y') }}</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center text-gray-400">
                            @if(request('q') || $current)
                                <p class="font-bold text-sm text-gray-600">No reports match your filters.</p>
                            @else
                                <p class="font-bold text-sm text-gray-600">You haven't reported any violations yet.</p>
                                <p class="text-xs text-gray-400 mt-1">Reports you file will appear here.</p>
                            @endif
                        </div>
                    @endforelse
                </div>

                {{-- Desktop Table (Visible md and up) --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/80 text-gray-500 text-[11px] font-black uppercase tracking-[0.15em] border-b border-gray-200">
                                <th scope="col" class="px-6 py-4">Student</th>
                                <th scope="col" class="px-6 py-4">Offense</th>
                                <th scope="col" class="px-6 py-4">Details</th>
                                <th scope="col" class="px-6 py-4 whitespace-nowrap">Reported</th>
                                <th scope="col" class="px-6 py-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-600">
                            @forelse($violations as $v)
                                @php
                                    $studentName = trim($v->student->name ?? 'U');
                                    $nameParts = preg_split('/\s+/', $studentName);
                                    $initials = strtoupper(
                                        substr($nameParts[0] ?? 'U', 0, 1) .
                                        (count($nameParts) > 1 ? substr(end($nameParts), 0, 1) : '')
                                    );
                                @endphp
                                <tr class="align-top hover:bg-gray-50/80 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3.5">
                                            @if($v->student?->profile_photo)
                                                <img src="{{ $v->student->profile_photo_url }}"
                                                    alt="{{ $v->student->name ?? 'Student' }}"
                                                    class="w-11 h-11 rounded-full object-cover border border-indigo-500 shadow-xs shrink-0">
                                            @else
                                                <div class="w-11 h-11 rounded-full bg-[#1f2937] text-amber-400 border border-amber-500 flex items-center justify-center font-black text-xs shadow-xs shrink-0">
                                                    {{ $initials }}
                                                </div>
                                            @endif
                                            <div>
                                                <p class="font-bold text-gray-900 text-sm">{{ $v->student->name ?? 'Unknown student' }}</p>
                                                <p class="text-xs text-gray-500 mt-0.5 uppercase font-semibold">{{ $v->student->id_number ?? 'No ID' }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="font-bold text-gray-800 text-sm">{{ $v->offense->name ?? 'N/A' }}</p>
                                        @if($v->offense?->category)
                                            <span class="inline-flex mt-1.5 px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-600 text-[10px] font-black uppercase tracking-wider">
                                                {{ $v->offense->category }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 max-w-xs">
                                        <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                                            {{ \Illuminate\Support\Str::limit($v->description, 90) ?: '—' }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="font-bold text-gray-900 text-sm">{{ $v->created_at->format('M d, Y') }}</p>
                                        <p class="text-xs text-gray-500 mt-0.5">{{ $v->created_at->format('h:i A') }}</p>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if(in_array($v->status, $pendingStatuses, true))
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                Under Review
                                            </span>

                                            <p class="text-xs font-medium text-gray-500 mt-1.5">
                                                @switch($v->status)
                                                    @case('pending_chairman')
                                                        Waiting for Chairman
                                                        @break
                                                    @case('pending_dean')
                                                        Waiting for Dean
                                                        @break
                                                    @case('pending_sao')
                                                        Waiting for SAO
                                                        @break
                                                @endswitch
                                            </p>

                                        @elseif($v->status === 'resolved')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Resolved
                                            </span>
                                            <p class="text-xs text-gray-500 mt-1.5">
                                                @if($v->penalty)
                                                    <span class="font-bold text-gray-700">{{ $ordinal($v->penalty->level) }} offense</span>
                                                @endif
                                                @if($v->resolved_at)
                                                    <span class="block text-gray-400 mt-0.5">{{ \Carbon\Carbon::parse($v->resolved_at)->format('M d, Y') }}</span>
                                                @endif
                                            </p>

                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-red-50 text-red-700 border border-red-200">
                                                Dismissed
                                            </span>
                                            @if($v->resolved_at)
                                                <p class="text-xs text-gray-400 mt-1.5">{{ \Carbon\Carbon::parse($v->resolved_at)->format('M d, Y') }}</p>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-14 text-center text-gray-400 text-sm">
                                        @if(request('q') || $current)
                                            <p class="font-bold text-gray-600">No reports match your filters.</p>
                                        @else
                                            <p class="font-bold text-gray-600">You haven't reported any violations yet.</p>
                                            <p class="text-xs text-gray-400 mt-1">Reports you file will appear here.</p>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($violations->hasPages())
                    <div class="px-4 sm:px-6 py-4 bg-gray-50/70 border-t border-gray-100 overflow-x-auto">
                        {{ $violations->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>