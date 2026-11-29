@if($violations->isEmpty())
    <div class="text-center py-12 text-gray-400 text-xs sm:text-sm font-medium">
        {{ $empty }}
    </div>
@else
    {{-- Mobile View: Stacked Cards --}}
    <div class="space-y-3 sm:hidden">
        @foreach($violations as $violation)
            @php
                $offense = $violation->offense_number;
                $latestAppeal = $violation->appeals->sortByDesc('created_at')->first();
                $pendingAppeal = $violation->appeals->where('status', 'pending')->first();

                $offenseLabel = match ((int) $offense) {
                    1 => '1st Offense',
                    2 => '2nd Offense',
                    3 => '3rd Offense',
                    default => $offense ? $offense . 'th Offense' : null,
                };

                $statusClasses = match ($type) {
                    'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
                    'resolved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    default => 'bg-red-50 text-red-700 border-red-200',
                };
            @endphp

            <div class="bg-gray-50/70 border border-gray-200/80 rounded-2xl p-4 space-y-3">
                <div class="flex items-start justify-between gap-2.5">
                    <div class="min-w-0 flex-1">
                        <span class="text-[10px] font-black uppercase tracking-wider text-gray-400 block mb-0.5">
                            Offense
                        </span>

                        <h5 class="text-sm font-bold text-gray-900 leading-snug break-words">
                            {{ $violation->offense->name ?? 'Unspecified offense' }}
                        </h5>

                        @if($offenseLabel)
                            <span
                                class="inline-flex mt-1.5 items-center rounded-full bg-indigo-50 border border-indigo-200/80 px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider text-indigo-700">
                                {{ $offenseLabel }}
                            </span>
                        @endif
                    </div>

                    <span
                        class="shrink-0 inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $statusClasses }}">
                        {{ ucfirst($type) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-2.5 text-xs pt-3 border-t border-gray-200/70">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-wider text-gray-400 block mb-0.5">
                            Penalty
                        </span>

                        @if($violation->status === 'resolved')
                            <span class="font-bold text-emerald-700">
                                {{ $violation->penalty->penalty_description ?? 'No penalty assigned' }}
                            </span>
                        @elseif(in_array($violation->status, ['pending_chairman', 'pending_dean', 'pending_sao'], true))
                            @if($violation->recommended_penalty)
                                <span class="font-bold text-amber-700">
                                    {{ $violation->recommended_penalty->penalty_description }}
                                </span>
                                <span class="block mt-1 text-[11px] text-gray-500">
                                    @if ($violation->status === 'pending_chairman')
                                        Expected penalty &mdash; subject to <strong class="text-gray-700">Chairman's</strong> decision
                                    @elseif ($violation->status === 'pending_dean')
                                        Expected penalty &mdash; subject to <strong class="text-gray-700">Dean's</strong> decision
                                    @elseif ($violation->status === 'pending_sao')
                                        Expected penalty &mdash; subject to <strong class="text-gray-700">Student Affairs Office</strong>
                                        decision
                                    @endif
                                </span>
                            @else
                                <span class="text-gray-500 font-medium">
                                    Awaiting SAO decision
                                </span>
                            @endif
                        @elseif($violation->status === 'dismissed')
                            <span class="font-medium text-gray-500">
                                No penalty &mdash; dismissed
                            </span>
                        @endif
                    </div>
                </div>

                <div class="flex items-center justify-between gap-2 pt-3 border-t border-gray-200/70">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-wider text-gray-400 block mb-0.5">
                            Reported
                        </span>
                        <span class="text-xs font-bold text-gray-800">
                            {{ $violation->created_at->format('M d, Y') }}
                        </span>
                    </div>

                    <div class="shrink-0">
                        @if($pendingAppeal)
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                Appeal Under Review
                            </span>
                        @elseif($latestAppeal && $latestAppeal->status === 'approved')
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Appeal Approved
                            </span>
                        @elseif($latestAppeal && $latestAppeal->status === 'denied')
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-red-50 text-red-700 border border-red-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                Appeal Denied
                            </span>
                        @elseif($type === 'pending')
                            <button type="button" onclick="openAppealModal({{ $violation->id }})"
                                class="px-4 py-2 rounded-xl bg-[#1f2937] hover:bg-gray-800 text-white text-xs font-bold uppercase tracking-wider shadow-xs transition cursor-pointer">
                                Submit Appeal
                            </button>
                        @else
                            <span class="text-xs text-gray-400 font-semibold uppercase tracking-wider">
                                Locked
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Desktop View: Standard Table Layout --}}
    <div class="hidden sm:block overflow-x-auto rounded-xl border border-gray-200/80">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr
                    class="bg-gray-50/80 border-b border-gray-200 text-[11px] font-black text-gray-500 uppercase tracking-[0.15em]">
                    <th class="py-3.5 px-5">Offense</th>
                    <th class="py-3.5 px-5">Penalty</th>
                    <th class="py-3.5 px-5 whitespace-nowrap">Reported</th>
                    <th class="py-3.5 px-5 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @foreach($violations as $violation)
                    @php
                        $offense = $violation->offense_number;
                        $latestAppeal = $violation->appeals->sortByDesc('created_at')->first();
                        $pendingAppeal = $violation->appeals->where('status', 'pending')->first();

                        $offenseLabel = match ((int) $offense) {
                            1 => '1st Offense',
                            2 => '2nd Offense',
                            3 => '3rd Offense',
                            default => $offense ? $offense . 'th Offense' : null,
                        };
                    @endphp
                    <tr class="hover:bg-gray-50/80 transition-colors">
                        <td class="py-4 px-5 font-bold text-gray-900">
                            <div>
                                <div>{{ $violation->offense->name ?? 'Unspecified offense' }}</div>

                                @if($offenseLabel)
                                    <span
                                        class="inline-flex mt-1.5 items-center rounded-full bg-indigo-50 border border-indigo-200/80 px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider text-indigo-700">
                                        {{ $offenseLabel }}
                                    </span>
                                @endif
                            </div>
                        </td>

                        <td class="py-4 px-5 text-gray-600">
                            @if($violation->status === 'resolved')
                                <span class="font-bold text-emerald-700">
                                    {{ $violation->penalty->penalty_description ?? 'No penalty assigned' }}
                                </span>
                            @elseif(in_array($violation->status, ['pending_chairman', 'pending_dean', 'pending_sao'], true))
                                <div>
                                    <span class="font-bold text-amber-700">
                                        {{ $violation->recommended_penalty->penalty_description ?? 'Awaiting SAO decision' }}
                                    </span>

                                    @if($violation->recommended_penalty)
                                        <span class="block mt-1 text-[11px] text-gray-500">
                                            @if ($violation->status === 'pending_chairman')
                                                Expected penalty &mdash; subject to <strong class="text-gray-700">Chairman's</strong>
                                                decision
                                            @elseif ($violation->status === 'pending_dean')
                                                Expected penalty &mdash; subject to <strong class="text-gray-700">Dean's</strong> decision
                                            @elseif ($violation->status === 'pending_sao')
                                                Expected penalty &mdash; subject to <strong class="text-gray-700">Student Affairs
                                                    Office</strong> decision
                                            @endif
                                        </span>
                                    @endif
                                </div>
                            @elseif($violation->status === 'dismissed')
                                <span class="font-medium text-gray-500">
                                    No penalty &mdash; dismissed
                                </span>
                            @endif
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap">
                            <p class="text-sm font-semibold text-gray-800">{{ $violation->created_at->format('M d, Y') }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $violation->created_at->format('h:i A') }}</p>
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap text-center">
                            @if($pendingAppeal)
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    Under Review
                                </span>
                            @elseif($latestAppeal && $latestAppeal->status === 'approved')
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Approved
                                </span>
                            @elseif($latestAppeal && $latestAppeal->status === 'denied')
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-red-50 text-red-700 border border-red-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                    Denied
                                </span>
                            @elseif($type === 'pending')
                                <button type="button" onclick="openAppealModal({{ $violation->id }})"
                                    class="px-4 py-2 rounded-xl bg-[#1f2937] hover:bg-gray-800 text-white text-xs font-bold uppercase tracking-wider shadow-xs transition cursor-pointer">
                                    Submit Appeal
                                </button>
                            @else
                                <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Locked
                                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif