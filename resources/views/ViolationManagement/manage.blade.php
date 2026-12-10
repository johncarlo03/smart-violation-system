<x-app-layout>
    @include('ViolationManagement.partials.notification')
    @php
        $appeal = $latestAppeal ?? $violation->appeals
            ->sortByDesc('created_at')
            ->first();

        $appealPending = $appeal && $appeal->status === 'pending';
        $isPending = str_starts_with($violation->status, 'pending_');
        $role = (int) auth()->user()->role;

        $canReviewAppeal = match ($violation->status) {
            'pending_chairman' => $role === 6,
            'pending_dean' => $role === 7,
            'pending_sao' => $role === 3,
            default => false,
        };

        $formattedStatus = \Illuminate\Support\Str::of($violation->status)
            ->replace('_', ' ')
            ->title()
            ->replace('Sao', 'SAO')
            ->toString();

        $statusClasses = match (true) {
            $isPending => 'bg-amber-50 text-amber-800 border-amber-200',
            $violation->status === 'resolved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            default => 'bg-red-50 text-red-700 border-red-200',
        };

        $studentName = trim($violation->student->name ?? 'S');
        $nameParts = preg_split('/\s+/', $studentName);

        $initials = strtoupper(
            substr($nameParts[0] ?? 'S', 0, 1) .
            (count($nameParts) > 1 ? substr(end($nameParts), 0, 1) : '')
        );
    @endphp

    <div class="py-6 sm:py-10 bg-gray-50 min-h-screen overflow-x-clip">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 min-w-0 space-y-6">

            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 min-w-0">
                <div class="min-w-0">
                    <h2 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight truncate">
                        Manage Violation
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">
                        Review the violation details, evidence, and appeals before taking action.
                    </p>
                </div>

                <a href="{{ route('ViolationManagement.violations.index') }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold uppercase tracking-wider shadow-xs transition shrink-0">
                    <span>&larr; Back to Queue</span>
                </a>
            </div>

            {{-- Flash Alerts --}}
            @if (session('success'))
                <div
                    class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-xs sm:text-sm font-bold text-emerald-800 break-words shadow-xs">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div
                    class="p-4 bg-red-50 border border-red-200 rounded-2xl text-xs sm:text-sm font-semibold text-red-700 space-y-1 break-words shadow-xs">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @include('ViolationManagement.partials.status-card')
            @include('ViolationManagement.partials.student-info')
            @include('ViolationManagement.partials.violation-info')

            @if($violation->evidence_image)
                @include('ViolationManagement.partials.evidence')
            @endif

            @if($appeal)
                @include('ViolationManagement.partials.student-appeal')
            @endif

            @include('ViolationManagement.partials.violation-decision')

        </div>
    </div>

    <script>
        document.querySelectorAll('.js-confirm-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: form.dataset.title,
                    text: form.dataset.text,
                    icon: 'question',
                    width: 'min(92vw, 28rem)',
                    showCancelButton: true,
                    confirmButtonText: form.dataset.confirm,
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: form.dataset.color,
                    cancelButtonColor: '#6b7280',
                    background: '#ffffff',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider',
                        cancelButton: 'px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider'
                    },
                }).then(result => {
                    if (result.isConfirmed) {
                        form.querySelectorAll('button[type="submit"]').forEach(b => b.disabled = true);
                        form.submit();
                    }
                });
            });
        });
    </script>
</x-app-layout>