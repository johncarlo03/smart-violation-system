@php
    $roleMeta = [
        1 => ['label' => 'Student', 'classes' => 'bg-gray-100 text-gray-800 border-gray-200'],
        2 => ['label' => 'CSO Officer', 'classes' => 'bg-orange-50 text-orange-800 border-orange-200'],
        3 => ['label' => 'SAO Faculty', 'classes' => 'bg-emerald-50 text-emerald-800 border-emerald-200'],
        4 => ['label' => 'Admin', 'classes' => 'bg-red-50 text-red-700 border-red-200'],
        5 => ['label' => 'Teaching Staff', 'classes' => 'bg-amber-50 text-amber-800 border-amber-200'],
        6 => ['label' => 'Chairman', 'classes' => 'bg-amber-50 text-amber-800 border-amber-200'],
        7 => ['label' => 'Dean', 'classes' => 'bg-amber-50 text-amber-800 border-amber-200'],
    ];

    $device = function (?string $ua) {
        if (!$ua) return '—';
        $browser = match (true) {
            str_contains($ua, 'Edg')     => 'Edge',
            str_contains($ua, 'OPR')     => 'Opera',
            str_contains($ua, 'Firefox') => 'Firefox',
            str_contains($ua, 'Chrome')  => 'Chrome',
            str_contains($ua, 'Safari')  => 'Safari',
            default                      => 'Unknown browser',
        };
        $os = match (true) {
            str_contains($ua, 'Windows')                              => 'Windows',
            str_contains($ua, 'Android')                              => 'Android',
            str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')  => 'iOS',
            str_contains($ua, 'Mac OS')                               => 'macOS',
            str_contains($ua, 'Linux')                                => 'Linux',
            default                                                   => 'Unknown OS',
        };
        return "$browser on $os";
    };
@endphp

{{-- Filters --}}
<form method="GET" class="bg-white rounded-2xl shadow-xs border border-gray-200/80 p-4 sm:p-5 mb-6">
    <input type="hidden" name="tab" value="logins">

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
        <div class="sm:col-span-2 min-w-0">
            <label class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">Email or IP</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search email or IP address..."
                class="w-full rounded-xl border-gray-200 text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937]">
        </div>

        <div class="min-w-0">
            <label class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">Event</label>
            <select name="event"
                class="w-full rounded-xl border-gray-200 text-base sm:text-sm font-medium text-gray-800 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937]">
                <option value="">All events</option>
                @foreach(['login' => 'Login', 'logout' => 'Logout', 'failed' => 'Failed attempt'] as $key => $label)
                    <option value="{{ $key }}" @selected(request('event') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="min-w-0">
            <label class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">From</label>
            <input type="date" name="from" value="{{ request('from') }}"
                class="w-full rounded-xl border-gray-200 text-base sm:text-sm font-medium text-gray-800 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937]">
        </div>

        <div class="min-w-0">
            <label class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-1.5">To</label>
            <input type="date" name="to" value="{{ request('to') }}"
                class="w-full rounded-xl border-gray-200 text-base sm:text-sm font-medium text-gray-800 shadow-xs focus:border-[#1f2937] focus:ring-[#1f2937]">
        </div>

        <div class="flex gap-2">
            <button type="submit"
                class="flex-1 sm:flex-initial px-4 py-2.5 bg-[#1f2937] hover:bg-gray-800 text-white rounded-xl text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer">
                Filter
            </button>
            <a href="{{ url()->current() }}?tab=logins"
                class="flex-1 sm:flex-initial px-4 py-2.5 border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 rounded-xl text-xs font-bold uppercase tracking-wider flex items-center justify-center transition">
                Reset
            </a>
        </div>
    </div>

    <div class="mt-4 pt-3 border-t border-gray-100">
        <label class="inline-flex items-center gap-2 text-xs font-bold text-gray-600 cursor-pointer">
            <input type="checkbox" name="privileged" value="1" @checked(request()->boolean('privileged'))
                class="rounded border-gray-300 text-[#1f2937] focus:ring-[#1f2937]">
            SAO and Admin accounts only
        </label>
    </div>

    @error('from') <p class="text-xs font-bold text-red-700 mt-2">{{ $message }}</p> @enderror
    @error('to') <p class="text-xs font-bold text-red-700 mt-2">{{ $message }}</p> @enderror
</form>

{{-- Failed attempts today alert --}}
@if($failedToday > 0)
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-2xl text-xs sm:text-sm text-red-800 flex flex-wrap items-center justify-between gap-3 shadow-xs">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center text-red-700 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <p><span class="font-black">{{ $failedToday }}</span> failed {{ \Illuminate\Support\Str::plural('login attempt', $failedToday) }} recorded today.</p>
        </div>
        <a href="{{ url()->current() }}?tab=logins&event=failed"
            class="px-3 py-1.5 rounded-xl bg-white border border-red-200 text-red-700 hover:bg-red-100 text-xs font-black uppercase tracking-wider transition whitespace-nowrap">
            Show Failed Attempts
        </a>
    </div>
@endif

{{-- Log Card --}}
<div class="w-full bg-white rounded-2xl shadow-xs border border-gray-200/80 overflow-hidden">
    <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-100 bg-gray-50/70 flex flex-wrap justify-between items-center gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-200/80 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                </svg>
            </div>
            <div class="min-w-0">
                <h3 class="text-base sm:text-lg font-black text-gray-900 truncate">Sign-in Activity</h3>
                <p class="text-xs text-gray-500">Authentication sessions, logouts, and failed access attempts.</p>
            </div>
        </div>
        <span class="px-3 py-1 rounded-full bg-white border border-gray-200 text-xs font-bold text-gray-600 shrink-0">
            {{ number_format($logins->total()) }} {{ \Illuminate\Support\Str::plural('entry', $logins->total()) }}
        </span>
    </div>

    {{-- Mobile Card List (Visible below md) --}}
    <div class="md:hidden divide-y divide-gray-100">
        @forelse($logins as $log)
            @php
                $privileged = in_array((int) $log->role, [3, 4], true);
                $role = $log->role ? ($roleMeta[(int) $log->role] ?? ['label' => 'Role ' . $log->role, 'classes' => 'bg-gray-100 text-gray-700 border-gray-200']) : null;
                $badge = match ($log->event) {
                    'login'  => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                    'logout' => 'bg-gray-100 text-gray-700 border-gray-200',
                    'failed' => 'bg-red-50 text-red-700 border-red-200',
                    default  => 'bg-gray-100 text-gray-700 border-gray-200',
                };
                $eventLabel = $log->event === 'failed' ? 'Failed attempt' : ucfirst($log->event);
            @endphp

            <div class="p-4 space-y-3 {{ $privileged ? 'bg-amber-50/30' : 'hover:bg-gray-50/70' }} transition-colors">
                <div class="flex items-start justify-between gap-2.5">
                    <div class="min-w-0">
                        @if($log->user)
                            <p class="font-bold text-sm text-gray-900 truncate">{{ $log->user->name }}</p>
                            <p class="text-xs text-gray-500 truncate mt-0.5">{{ $log->email }}</p>
                        @else
                            <p class="font-bold text-sm text-gray-900 truncate">{{ $log->email ?: 'Unknown' }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">No matching account</p>
                        @endif
                    </div>

                    <span class="shrink-0 inline-flex px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $badge }}">
                        {{ $eventLabel }}
                    </span>
                </div>

                <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 space-y-1.5 text-xs text-gray-600">
                    <div class="flex items-center justify-between gap-2">
                        <span>{{ $log->created_at->format('M d, Y') }} &bull; {{ $log->created_at->format('h:i:s A') }}</span>
                        @if($role)
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $role['classes'] }}">
                                {{ $role['label'] }}
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between gap-2 text-gray-500 pt-1 border-t border-gray-200/70">
                        <span class="font-mono">{{ $log->ip_address ?: '—' }}</span>
                        <span>{{ $device($log->user_agent) }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="px-4 py-12 text-center text-sm text-gray-400">
                No sign-in activity matches these filters.
            </div>
        @endforelse
    </div>

    {{-- Desktop Table (Visible md and up) --}}
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50/80 text-gray-500 text-[11px] font-black uppercase tracking-[0.15em] border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 whitespace-nowrap">When</th>
                    <th class="px-6 py-4">Account</th>
                    <th class="px-6 py-4">Role</th>
                    <th class="px-6 py-4">Event</th>
                    <th class="px-6 py-4">IP Address</th>
                    <th class="px-6 py-4">Device</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($logins as $log)
                    @php
                        $privileged = in_array((int) $log->role, [3, 4], true);
                        $role = $log->role ? ($roleMeta[(int) $log->role] ?? ['label' => 'Role ' . $log->role, 'classes' => 'bg-gray-100 text-gray-700 border-gray-200']) : null;
                        $badge = match ($log->event) {
                            'login'  => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                            'logout' => 'bg-gray-100 text-gray-700 border-gray-200',
                            'failed' => 'bg-red-50 text-red-700 border-red-200',
                            default  => 'bg-gray-100 text-gray-700 border-gray-200',
                        };
                        $eventLabel = $log->event === 'failed' ? 'Failed attempt' : ucfirst($log->event);
                    @endphp
                    <tr class="align-top {{ $privileged ? 'bg-amber-50/30 hover:bg-amber-50/50' : 'hover:bg-gray-50/80' }} transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <p class="font-bold text-gray-900 text-sm">{{ $log->created_at->format('M d, Y') }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $log->created_at->format('h:i:s A') }}</p>
                        </td>

                        <td class="px-6 py-4">
                            @if($log->user)
                                <p class="font-bold text-gray-900 text-sm">{{ $log->user->name }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $log->email }}</p>
                            @else
                                <p class="font-bold text-gray-900 text-sm">{{ $log->email ?: 'Unknown' }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">No matching account</p>
                            @endif
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($role)
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-black uppercase tracking-wider border {{ $role['classes'] }}">
                                    {{ $role['label'] }}
                                </span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-black uppercase tracking-wider border {{ $badge }}">
                                {{ $eventLabel }}
                            </span>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-xs font-mono text-gray-600">{{ $log->ip_address ?: '—' }}</td>

                        <td class="px-6 py-4 text-xs text-gray-600" title="{{ $log->user_agent }}">{{ $device($log->user_agent) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400 text-sm">
                            No sign-in activity matches these filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logins->hasPages())
        <div class="px-4 sm:px-6 py-4 bg-gray-50/70 border-t border-gray-100 overflow-x-auto">
            {{ $logins->links() }}
        </div>
    @endif
</div>