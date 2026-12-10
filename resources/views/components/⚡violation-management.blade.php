<?php

use App\Models\Violation;
use App\Models\Department;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

new class extends Component {

    #[Locked]
    public string $office;

    #[Locked]
    public ?int $departmentId = null;

    #[Locked]
    public ?int $courseId = null;
    

    public function mount(): void
    {
        $user = auth()->user();

        $this->office = match ((int) $user->role) {
            7 => 'dean',
            6 => 'chairman',
            3 => 'sao',
            default => abort(403),
        };

        $this->departmentId = $user->department_id
            ? (int) $user->department_id
            : null;

        $this->courseId = $user->course_id
            ? (int) $user->course_id
            : null;

        if (
            in_array($this->office, ['chairman', 'dean'], true)
            && $this->departmentId === null
        ) {
            abort(403, 'Your account has no assigned department.');
        }

        if ($this->office === 'chairman' && $this->courseId === null) {
            abort(403, 'Your account has no assigned course.');
        }
    }

    private function getUserOffice(): string
    {
        return match ((int) auth()->user()->role) {
            7 => 'dean',
            6 => 'chairman',
            3 => 'sao',
            default => abort(403, 'Unauthorized access.'),
        };
    }

    private function getPendingStatus(): string
    {
        return match ($this->getUserOffice()) {
            'chairman' => 'pending_chairman',
            'dean' => 'pending_dean',
            'sao' => 'pending_sao',
        };
    }

    #[Computed]
    public function summaryStats()
    {
        $pendingStatus = $this->getPendingStatus();

        return $this->inPeriod()
            ->leftJoin('offenses', 'violations.offense_id', '=', 'offenses.id')
            ->selectRaw('
                COUNT(violations.id) AS total,
                COUNT(violations.id) FILTER (
                    WHERE violations.status = ?
                ) AS pending,
                COUNT(violations.id) FILTER (
                    WHERE offenses.category IN (?, ?)
                    AND violations.status = ?
                ) AS major
            ', [
                $pendingStatus,
                'Serious',
                'Very Serious',
                $pendingStatus,
            ])
            ->first();
    }

    #[Computed]
    public function totalViolations()
    {
        return $this->summaryStats->total;
    }

    #[Computed]
    public function pendingReview()
    {
        return $this->summaryStats->pending;
    }

    #[Computed]
    public function majorIncidents()
    {
        return $this->summaryStats->major;
    }

    public function getListeners(): array
    {
        if ($this->office === 'sao') {
            return [
                'echo-private:office.sao,.ViolationUpdated' => 'refreshDashboard',
            ];
        }

        if ($this->office === 'chairman') {
            return [
                "echo-private:office.chairman.department.{$this->departmentId}.course.{$this->courseId},.ViolationUpdated"
                => 'refreshDashboard',
            ];
        }

        return [
            "echo-private:office.dean.department.{$this->departmentId},.ViolationUpdated"
            => 'refreshDashboard',
        ];
    }

    public function refreshDashboard($event = []): void
    {
        $event = is_array($event) ? $event : [];
        $user = auth()->user();

        if (
            (int) $user->role === 6
            && isset($event['course_id'])
            && (int) $event['course_id'] !== (int) $user->course_id
        ) {
            return;
        }

        unset(
            $this->summaryStats,
            $this->totalViolations,
            $this->pendingReview,
            $this->majorIncidents,
            $this->topOffenses,
            $this->deptStats,
            $this->violations
        );

        $this->dispatch(
            'show-violation-toast',
            message: $event['message'] ?? 'A violation has been updated.',
            student: $event['student'] ?? 'Student',
            offense: $event['offense'] ?? 'Violation',
            action: $event['action'] ?? 'updated'
        );
    }

    #[Computed]
    public function topOffenses()
    {
        return $this->inPeriod()
            ->join('offenses', 'violations.offense_id', '=', 'offenses.id')
            ->selectRaw('
                violations.offense_id,
                offenses.name as offense_name,
                COUNT(violations.id) as total
            ')
            ->where('violations.status', '!=', 'void')
            ->groupBy('violations.offense_id', 'offenses.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();
    }

    #[Computed]
    public function deptStats()
    {
        $office = $this->getUserOffice();
        $pendingStatus = $this->getPendingStatus();

        return Department::withCount([
            'violations as total' => function ($query) use ($office, $pendingStatus) {
                $query->where(function ($q) use ($office, $pendingStatus) {
                    $q->where('status', $pendingStatus)
                        ->orWhere(function ($q) use ($office) {
                            $q->whereIn('status', ['dismissed', 'resolved'])
                                ->where('resolved_by', $office);
                        });
                })
                    ->when(
                        $this->periodStart,
                        fn($q, $start) => $q->where('violations.created_at', '>=', $start)
                    );
            },
        ])->get()->map(function ($d) {
            $colors = [
                1 => 'from-red-600 to-red-800',
                2 => 'from-slate-600 to-slate-800',
                3 => 'from-amber-400 to-amber-600',
                4 => 'from-orange-500 to-red-600',
            ];

            $d->barColor = $colors[$d->id] ?? 'from-slate-600 to-slate-800';
            $d->acronym = $d->acronym ?? 'N/A';

            return $d;
        });
    }

    public function statusBadge(Violation $v): array
    {
        if ($v->has_pending_appeal) {
            return [
                'label' => 'Appealed',
                'classes' => 'bg-orange-50 text-orange-800 border-orange-200',
                'appealed' => true,
            ];
        }

        if (str_starts_with($v->status, 'pending_')) {
            $label = Str::of($v->status)
                ->replace('_', ' ')
                ->title()
                ->replace('Sao', 'SAO')
                ->toString();

            return [
                'label' => $label,
                'classes' => 'bg-amber-50 text-amber-800 border-amber-200',
                'appealed' => false,
            ];
        }

        return match ($v->status) {
            'resolved' => [
                'label' => 'Resolved',
                'classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'appealed' => false,
            ],
            'dismissed' => [
                'label' => 'Dismissed',
                'classes' => 'bg-red-50 text-red-700 border-red-200',
                'appealed' => false,
            ],
            default => [
                'label' => Str::of($v->status)->replace('_', ' ')->title()->toString(),
                'classes' => 'bg-gray-100 text-gray-700 border-gray-200',
                'appealed' => false,
            ],
        };
    }

    #[Computed]
    public function violations()
    {
        return $this->inPeriod()
            ->with([
                'student',
                'cso',
                'department',
                'offense',
            ])
            ->withExists([
                'appeals as has_pending_appeal' => fn($q) =>
                    $q->where('status', 'pending'),
            ])
            ->orderByDesc('has_pending_appeal')
            ->latest()
            ->take(5)
            ->get();
    }

    #[Url(as: 'period')]
    public string $period = 'all';

    public function setPeriod(string $period): void
    {
        $this->period = in_array($period, ['day', 'week', 'month', 'year', 'all'], true)
            ? $period
            : 'month';
    }

    #[Computed]
    public function periodStart()
    {
        return match ($this->period) {
            'day' => now()->startOfDay(),
            'week' => now()->startOfWeek(),
            'year' => now()->startOfYear(),
            'all' => null,
            default => now()->startOfMonth(),
        };
    }

    #[Computed]
    public function periodLabel(): string
    {
        return match ($this->period) {
            'day' => 'Today',
            'week' => 'This week',
            'year' => 'This year',
            'all' => 'All time',
            default => 'This month',
        };
    }

    private function inPeriod(): Builder
    {
        $office = $this->getUserOffice();
        $pendingStatus = $this->getPendingStatus();

        return Violation::query()
            ->when(
                in_array($office, ['chairman', 'dean'], true),
                fn($query) => $query->where('violations.department_id', $this->departmentId)
            )
            ->when(
                $office === 'chairman',
                fn($query) => $query->whereHas('student', function ($studentQuery) {
                    $studentQuery->where('course_id', $this->courseId);
                })
            )
            ->where(function ($query) use ($office, $pendingStatus) {
                $query->where('violations.status', $pendingStatus)
                    ->orWhere(function ($query) use ($office) {
                        $query->whereIn('violations.status', ['dismissed', 'resolved'])
                            ->where('violations.resolved_by', $office);
                    });
            })
            ->when(
                $this->periodStart,
                fn($query, $start) => $query->where('violations.created_at', '>=', $start)
            );
    }
};
?>

<div class="space-y-6 sm:space-y-8">

    {{-- Header & Period Filter --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="min-w-0">
            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                Violation Overview
            </h2>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                Showing <span class="font-bold text-gray-900">{{ $this->periodLabel }}</span> &bull; Monitor assigned
                cases and review queue.
            </p>
        </div>

        <div class="flex sm:inline-flex overflow-x-auto bg-white border border-gray-200/80 rounded-xl p-1 shadow-xs shrink-0 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden"
            role="group" aria-label="Time period">
            @foreach(['day' => 'Today', 'week' => 'Week', 'month' => 'Month', 'year' => 'Year', 'all' => 'All'] as $key => $label)
                <button type="button" wire:click="setPeriod('{{ $key }}')"
                    class="px-3.5 py-1.5 text-xs font-black uppercase tracking-wider rounded-lg transition cursor-pointer
                                                                    {{ $this->period === $key ? 'bg-[#1f2937] text-white shadow-xs' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-100' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- Summary Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
        <div
            class="bg-white rounded-2xl p-5 border border-gray-200/80 shadow-xs hover:shadow-md transition duration-200">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">Total Records</div>
                    <div class="text-3xl font-black text-gray-900 mt-1.5">{{ number_format($this->totalViolations) }}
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
                    <div class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">Pending Review</div>
                    <div class="text-3xl font-black text-amber-600 mt-1.5">{{ number_format($this->pendingReview) }}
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
                    <div class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">Major Incidents</div>
                    <div class="text-3xl font-black text-red-700 mt-1.5">{{ number_format($this->majorIncidents) }}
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

    {{-- Analytics Row --}}
    <div class="grid grid-cols-1 {{ $office === 'sao' ? 'md:grid-cols-2' : '' }} gap-4 sm:gap-6">
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-gray-200/80 shadow-xs flex flex-col justify-between">
            <div>
                <h3 class="font-black text-gray-900 text-base sm:text-lg">Top 5 Common Violations</h3>
                <p class="text-xs text-gray-400 mt-0.5 mb-5 sm:mb-6">Most frequently logged infractions in this period
                </p>

                <div class="space-y-4">
                    @php $maxTotal = $this->topOffenses->first()->total ?? 0; @endphp
                    @forelse($this->topOffenses as $index => $item)
                        <div>
                            <div class="flex justify-between items-baseline gap-2 text-xs sm:text-sm mb-1.5">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span
                                        class="w-5 h-5 rounded-md bg-gray-100 text-gray-600 text-[10px] font-black flex items-center justify-center shrink-0">
                                        {{ $index + 1 }}
                                    </span>
                                    <span
                                        class="font-bold text-gray-800 truncate">{{ $item->offense_name ?? 'Unknown' }}</span>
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
                        <p class="text-xs text-center text-gray-400 italic py-8">No violations recorded yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        @if ($office === 'sao')
            <div class="bg-white rounded-2xl p-5 sm:p-6 border border-gray-200/80 shadow-xs flex flex-col justify-between">
                <div>
                    <h3 class="font-black text-gray-900 text-base sm:text-lg">Reports by Department</h3>
                    <p class="text-xs text-gray-400 mt-0.5 mb-5 sm:mb-6">Violation distribution across colleges</p>
                </div>

                <div class="flex items-end justify-around gap-3 h-52 sm:h-56 pt-6 border-b border-gray-100 pb-2">
                    @php $maxDeptTotal = $this->deptStats->max('total') ?? 0; @endphp
                    @foreach($this->deptStats as $dept)
                        <div class="flex flex-col items-center flex-1 min-w-0 group">
                            <span class="text-xs font-black text-gray-700 mb-1.5">{{ $dept->total }}</span>
                            <div class="w-full flex justify-center">
                                <div class="bg-gradient-to-t {{ $dept->barColor }} w-11 sm:w-14 rounded-t-xl shadow-xs transition-all duration-300 group-hover:opacity-90 group-hover:-translate-y-0.5"
                                    style="height: {{ $maxDeptTotal > 0 ? max(($dept->total / $maxDeptTotal) * 135, $dept->total > 0 ? 8 : 6) : 6 }}px">
                                </div>
                            </div>
                            <span
                                class="text-[11px] mt-2.5 font-black text-gray-800 text-center uppercase tracking-wide truncate w-full">
                                @php
                                    $acronyms = [
                                        'College of Technology' => 'COT',
                                        'College of Engineering' => 'COE',
                                        'College of Management and Entrepreneurship' => 'CME',
                                        'College of Education, Arts, and Sciences' => 'CEAS',
                                    ];
                                @endphp
                                {{ $acronyms[$dept->name] ?? $dept->acronym }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Recent Violation Queue --}}
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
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
                    <h3 class="text-base sm:text-lg font-black text-gray-900 truncate">Recent Violation Queue</h3>
                    <p class="text-xs text-gray-500">Review recently submitted student incidents.</p>
                </div>
            </div>
            <span
                class="shrink-0 text-xs font-bold px-3 py-1 rounded-full bg-white border border-gray-200 text-gray-600">
                Latest {{ $this->violations->count() }}
            </span>
        </div>

        {{-- Mobile Card List (Visible below md) --}}
        <div class="md:hidden divide-y divide-gray-100">
            @forelse($this->violations as $v)
                @php
                    $badge = $this->statusBadge($v);
                @endphp

                <div class="p-4 space-y-3 hover:bg-gray-50/70 transition-colors">
                    {{-- Top Row: Avatar, Student Info & Status --}}
                    <div class="flex items-start justify-between gap-2.5">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($v->student?->profile_photo)
                                <img src="{{ $v->student->profile_photo_url }}" alt="{{ $v->student?->name ?? 'Student' }}"
                                    class="w-11 h-11 rounded-full object-cover border border-amber-500 shadow-xs shrink-0">
                            @else
                                <div
                                    class="w-11 h-11 rounded-full bg-[#1f2937] text-amber-400 border border-amber-500 flex items-center justify-center font-black text-xs shadow-xs shrink-0">
                                    {{ strtoupper(substr($v->student->name ?? '?', 0, 1)) }}
                                </div>
                            @endif

                            <div class="min-w-0">
                                <div class="font-bold text-sm text-gray-900 truncate">
                                    {{ $v->student->name ?? 'Unknown Student' }}
                                </div>
                                <div class="text-xs text-gray-500 mt-0.5 truncate uppercase font-semibold">
                                    {{ $v->department->acronym ?? 'N/A' }} &bull; {{ $v->student->id_number ?? 'No ID' }}
                                </div>
                            </div>
                        </div>

                        <span
                            class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black tracking-wider uppercase border {{ $badge['classes'] }}">
                            @if($badge['appealed'])
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                                </svg>
                            @endif
                            {{ $badge['label'] }}
                        </span>
                    </div>

                    {{-- Middle Box: Offense & Reporter --}}
                    <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 space-y-1.5">
                        <div class="flex flex-wrap items-center justify-between gap-1.5">
                            <span
                                class="font-bold text-xs text-gray-800 break-words">{{ $v->offense->name ?? 'N/A' }}</span>
                            @if($v->offense?->category)
                                <span
                                    class="px-2 py-0.5 rounded-full bg-white border border-gray-200 text-gray-600 text-[10px] uppercase font-black tracking-wider">
                                    {{ $v->offense->category }}
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-500">
                            Reported by <span class="font-semibold text-gray-700">{{ $v->cso->name ?? 'Unknown' }}</span>
                        </p>
                    </div>

                    {{-- Bottom Row: Action Buttons --}}
                    <div class="flex items-center gap-2 pt-0.5">
                        @if($v->evidence_image_url)
                            <button type="button" onclick="openEvidenceModal('{{ $v->evidence_image_url }}')"
                                class="flex-1 inline-flex items-center justify-center px-3 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold uppercase tracking-wider hover:bg-amber-100 transition cursor-pointer">
                                View Photo
                            </button>
                        @endif
                        <a href="{{ route('violations.manage', $v->uuid) }}"
                            class="flex-1 inline-flex items-center justify-center px-3 py-2 rounded-xl bg-[#1f2937] text-white text-xs font-bold uppercase tracking-wider hover:bg-gray-800 transition">
                            Manage
                        </a>
                    </div>
                </div>
            @empty
                <div class="px-4 py-14 text-center">
                    <p class="font-bold text-sm text-gray-600">No violation records yet</p>
                    <p class="text-xs text-gray-400 mt-1">Reports will appear here once submitted.</p>
                </div>
            @endforelse
        </div>

        {{-- Desktop Table (Visible md and up) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="bg-gray-50/80 border-b border-gray-200 text-gray-500 text-[11px] uppercase tracking-[0.15em]">
                        <th class="px-6 py-4 font-black">Student</th>
                        <th class="px-6 py-4 font-black">Offense</th>
                        <th class="px-6 py-4 font-black">Reported By</th>
                        <th class="px-6 py-4 font-black text-center">Status</th>
                        <th class="px-6 py-4 font-black text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($this->violations as $v)
                        @php
                            $badge = $this->statusBadge($v);
                        @endphp
                        <tr class="hover:bg-gray-50/80 transition duration-150">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5">
                                    @if($v->student?->profile_photo)
                                        <img src="{{ $v->student->profile_photo_url }}" alt="{{ $v->student->name }}"
                                            class="w-11 h-11 rounded-full object-cover border border-amber-500 shadow-xs shrink-0">
                                    @else
                                        <div
                                            class="w-11 h-11 rounded-full bg-[#1f2937] text-amber-400 border border-amber-500 flex items-center justify-center font-black text-xs shadow-xs shrink-0">
                                            {{ strtoupper(substr($v->student->name ?? '?', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-bold text-sm text-gray-900">
                                            {{ $v->student->name ?? 'Unknown Student' }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-0.5 uppercase font-semibold">
                                            {{ $v->department->acronym ?? 'N/A' }} &bull;
                                            {{ $v->student->id_number ?? 'No ID' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-sm text-gray-800">{{ $v->offense->name ?? 'N/A' }}</div>
                                @if($v->offense?->category)
                                    <div
                                        class="inline-flex mt-1.5 px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-600 text-[10px] uppercase font-black tracking-wider">
                                        {{ $v->offense->category }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 font-medium">{{ $v->cso->name ?? 'Unknown' }}</td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black tracking-wider uppercase border {{ $badge['classes'] }}">
                                    @if($badge['appealed'])
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                                        </svg>
                                    @endif
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    @if($v->evidence_image_url)
                                        <button type="button" onclick="openEvidenceModal('{{ $v->evidence_image_url }}')"
                                            class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold uppercase tracking-wider hover:bg-amber-100 transition cursor-pointer">
                                            View Photo
                                        </button>
                                    @endif
                                    <a href="{{ route('violations.manage', $v->uuid) }}"
                                        class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-[#1f2937] text-white text-xs font-bold uppercase tracking-wider hover:bg-gray-800 shadow-xs transition">
                                        Manage
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-16 text-center">
                                <p class="font-bold text-sm text-gray-600">No violation records yet</p>
                                <p class="text-xs text-gray-400 mt-1">Reports will appear here once submitted.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>