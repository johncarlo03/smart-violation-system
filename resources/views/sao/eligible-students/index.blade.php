<x-app-layout>
    @php
        $isAdmin = (int) auth()->user()->role === 4;
        $routePrefix = $isAdmin
            ? 'admin.eligible-students'
            : 'sao.eligible-students';
    @endphp

    <div x-data="{ openImportModal: {{ $errors->has('roster') ? 'true' : 'false' }} }"
        @keydown.escape.window="openImportModal = false"
        class="min-h-screen bg-gray-50 {{ $isAdmin ? 'flex flex-col md:flex-row' : '' }}">

        @if($isAdmin)
            @include('layouts.admin-nav')
        @endif

        <div class="{{ $isAdmin ? 'flex-1 flex flex-col min-w-0' : '' }}">
            <main class="{{ $isAdmin ? 'p-4 sm:p-6 lg:p-10' : 'py-6 sm:py-10 px-4 sm:px-6 lg:px-8' }}">
                <div class="max-w-7xl mx-auto">

                    {{-- Page Header --}}
                    <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="min-w-0">
                            <h1 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                                Enrollment Code Management
                            </h1>
                            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                                Manage eligible student records and issue one-time registration claim codes.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto shrink-0">
                            <button type="button" @click="openImportModal = true"
                                class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                <span>Import CSV Roster</span>
                            </button>
                        </div>
                    </div>

                    {{-- One-Time Generated Code Banner --}}
                    @if(session('issued_code'))
                        <div x-data="{ copied: false }"
                            class="mb-6 sm:mb-8 bg-white rounded-2xl shadow-xs border border-emerald-200/90 overflow-hidden">
                            <div class="h-1.5 w-full bg-gradient-to-r from-emerald-600 via-emerald-500 to-amber-500"></div>

                            <div class="p-5 sm:p-6 bg-emerald-50/50">
                                <div class="flex items-start gap-3.5">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-emerald-100 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                        </svg>
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <h2 class="text-base sm:text-lg font-black text-emerald-950 tracking-tight">
                                            Enrollment Code Generated Successfully
                                        </h2>

                                        <div
                                            class="mt-2 flex flex-wrap items-center gap-x-5 gap-y-1 text-xs sm:text-sm text-emerald-900">
                                            <p>
                                                <span
                                                    class="font-bold text-emerald-700 uppercase text-[11px] tracking-wider">Student:</span>
                                                <span class="font-bold">{{ session('issued_code.student_name') }}</span>
                                            </p>
                                            <p>
                                                <span
                                                    class="font-bold text-emerald-700 uppercase text-[11px] tracking-wider">Student
                                                    ID:</span>
                                                <span
                                                    class="font-mono font-bold">{{ session('issued_code.student_id') }}</span>
                                            </p>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-3 mt-4">
                                            <code id="issued-code"
                                                class="px-4 py-2.5 text-lg sm:text-xl font-mono font-black tracking-[0.25em] bg-white border border-emerald-200 rounded-xl text-gray-900 shadow-2xs select-all">{{ trim(session('issued_code.code')) }}</code>

                                            <button type="button"
                                                @click="navigator.clipboard.writeText(document.getElementById('issued-code').innerText.trim()); copied = true; setTimeout(() => copied = false, 2500)"
                                                class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-xs transition cursor-pointer">
                                                <svg x-show="!copied" class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                </svg>
                                                <svg x-show="copied" x-cloak class="w-4 h-4" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M5 13l4 4L19 7" />
                                                </svg>
                                                <span x-text="copied ? 'Copied!' : 'Copy Code'"></span>
                                            </button>
                                        </div>

                                        <p class="text-xs font-medium text-emerald-800/90 mt-3 flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                            <span>
                                                This code expires in <strong>30 days</strong>. Share it privately with the
                                                student—it will not be shown again after leaving or refreshing this page.
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Import Results --}}
                    @if(session('import_summary'))
                        @php
                            $summary = session('import_summary');
                        @endphp

                        <div class="mb-6 bg-white rounded-2xl shadow-xs border border-emerald-200/90 overflow-hidden">
                            <div class="h-1.5 w-full bg-gradient-to-r from-emerald-600 via-emerald-500 to-indigo-500"></div>

                            <div class="p-5 sm:p-6 bg-emerald-50/40">
                                <div class="flex items-center gap-3 mb-4">
                                    <div
                                        class="w-9 h-9 rounded-xl bg-emerald-100 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <h3 class="text-base sm:text-lg font-black text-emerald-950 tracking-tight">
                                        Student Roster Import Completed
                                    </h3>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                                    <div class="bg-white rounded-xl border border-emerald-200/80 p-4 shadow-2xs">
                                        <p class="text-[11px] font-black uppercase tracking-wider text-gray-500">Imported</p>
                                        <p class="text-2xl font-black text-emerald-700 mt-1">
                                            {{ $summary['imported'] }}
                                        </p>
                                    </div>

                                    <div class="bg-white rounded-xl border border-amber-200/80 p-4 shadow-2xs">
                                        <p class="text-[11px] font-black uppercase tracking-wider text-gray-500">Skipped</p>
                                        <p class="text-2xl font-black text-amber-600 mt-1">
                                            {{ $summary['skipped'] }}
                                        </p>
                                    </div>

                                    <div class="bg-white rounded-xl border border-red-200/80 p-4 shadow-2xs">
                                        <p class="text-[11px] font-black uppercase tracking-wider text-gray-500">Invalid
                                            Records</p>
                                        <p class="text-2xl font-black text-red-600 mt-1">
                                            {{ $summary['error_count'] }}
                                        </p>
                                    </div>
                                </div>

                                @if(count($summary['errors']))
                                    <div class="mt-4 p-4 rounded-xl bg-red-50/90 border border-red-200">
                                        <h4 class="text-xs font-black uppercase tracking-wider text-red-800 mb-2">
                                            Import Errors (first 50)
                                        </h4>

                                        <ul
                                            class="list-disc list-inside text-xs sm:text-sm font-medium text-red-700 space-y-1 max-h-48 overflow-y-auto">
                                            @foreach($summary['errors'] as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- General Flash Error --}}
                    @if(session('error'))
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-2xl flex items-center gap-3 shadow-xs">
                            <div
                                class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center text-red-700 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="text-xs sm:text-sm font-semibold text-red-800 break-words">{{ session('error') }}</p>
                        </div>
                    @endif

                    {{-- Search & Filter Card --}}
                    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/80 p-4 sm:p-5 mb-6">
                        <form method="GET" action="{{ route($routePrefix . '.index') }}"
                            class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <div class="relative flex-1 min-w-0">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <input type="text" name="search" value="{{ $search }}"
                                    placeholder="Search by student ID or full name..."
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-200 text-base sm:text-sm font-medium text-gray-800 placeholder:text-gray-400 shadow-2xs focus:border-[#1f2937] focus:ring-[#1f2937] transition">
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button type="submit"
                                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#1f2937] hover:bg-gray-800 text-white rounded-xl text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer">
                                    <span>Search</span>
                                </button>

                                @if(!empty($search))
                                    <a href="{{ route($routePrefix . '.index') }}"
                                        class="flex-1 sm:flex-none inline-flex items-center justify-center px-4 py-2.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-xl text-xs font-bold uppercase tracking-wider transition">
                                        Reset
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>

                    {{-- Student Roster Table Card --}}
                    <div class="w-full bg-white rounded-2xl shadow-xs border border-gray-200/80 overflow-hidden">
                        <div
                            class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-100 bg-gray-50/70 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h2 class="text-base sm:text-lg font-black text-gray-900 truncate">
                                        Eligible Student Records
                                    </h2>
                                    <p class="text-xs text-gray-500">
                                        Only students listed in the official enrollment roster can receive registration
                                        codes.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50/80">
                                    <tr>
                                        <th
                                            class="px-5 py-3.5 text-left text-[11px] font-black uppercase tracking-wider text-gray-500">
                                            Student
                                        </th>
                                        <th
                                            class="px-5 py-3.5 text-left text-[11px] font-black uppercase tracking-wider text-gray-500">
                                            Department / Course
                                        </th>
                                        <th
                                            class="px-5 py-3.5 text-left text-[11px] font-black uppercase tracking-wider text-gray-500">
                                            Registration
                                        </th>
                                        <th
                                            class="px-5 py-3.5 text-left text-[11px] font-black uppercase tracking-wider text-gray-500">
                                            Last Code Activity
                                        </th>
                                        <th
                                            class="px-5 py-3.5 text-right text-[11px] font-black uppercase tracking-wider text-gray-500">
                                            Action
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @forelse($students as $student)
                                        @php
                                            $latestLog = $student->logs
                                                ->sortByDesc('created_at')
                                                ->first();
                                        @endphp

                                        <tr class="hover:bg-gray-50/70 transition-colors">
                                            {{-- Student --}}
                                            <td class="px-5 py-4 whitespace-nowrap">
                                                <div class="text-sm font-bold text-gray-900">
                                                    {{ $student->full_name }}
                                                </div>
                                                <div class="text-xs font-mono font-semibold text-gray-500 mt-0.5">
                                                    ID: {{ $student->student_id }}
                                                </div>
                                            </td>

                                            {{-- Department / Course --}}
                                            <td class="px-5 py-4 text-xs sm:text-sm text-gray-600 space-y-0.5">
                                                <div>
                                                    <span class="font-bold text-gray-700">Dept:</span>
                                                    {{ $student->department->name ?? 'N/A' }}
                                                </div>
                                                <div>
                                                    <span class="font-bold text-gray-700">Course:</span>
                                                    {{ $student->course->name ?? 'N/A' }}
                                                </div>
                                                <div>
                                                    <span class="font-bold text-gray-700">Year Level:</span>
                                                    {{ $student->year_level ?? 'N/A' }}
                                                </div>
                                            </td>

                                            {{-- Registration Status --}}
                                            <td class="px-5 py-4 whitespace-nowrap">
                                                @if($student->claimed_at)
                                                    <span
                                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                        Registered
                                                    </span>
                                                @else
                                                    <span
                                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200/80">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                        Not Registered
                                                    </span>
                                                @endif
                                            </td>

                                            {{-- Last Code Activity --}}
                                            <td class="px-5 py-4 whitespace-nowrap text-xs sm:text-sm text-gray-600">
                                                @if($latestLog)
                                                    <div class="font-bold text-gray-800">
                                                        {{ ucfirst($latestLog->action) }}
                                                    </div>
                                                    <div class="text-xs text-gray-500">
                                                        {{ $latestLog->created_at->format('M d, Y · h:i A') }}
                                                    </div>
                                                    <div class="text-[11px] font-medium text-gray-400 mt-0.5">
                                                        By: {{ $latestLog->issuer->name ?? 'Unknown' }}
                                                    </div>
                                                @else
                                                    <span class="text-xs font-medium text-gray-400 italic">
                                                        No code issued
                                                    </span>
                                                @endif
                                            </td>

                                            {{-- Action --}}
                                            <td class="px-5 py-4 whitespace-nowrap text-right">
                                                @if(!$student->claimed_at)
                                                    <form method="POST"
                                                        action="{{ route($routePrefix . '.generate', $student) }}"
                                                        class="inline-block generate-code-form"
                                                        data-student="{{ $student->full_name }}"
                                                        data-has-log="{{ $latestLog ? '1' : '0' }}">
                                                        @csrf

                                                        <button type="submit"
                                                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-black uppercase tracking-wider shadow-2xs transition cursor-pointer {{ $latestLog ? 'bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-indigo-600 hover:bg-indigo-700 text-white' }}">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                                            </svg>
                                                            <span>{{ $latestLog ? 'Reissue Code' : 'Generate Code' }}</span>
                                                        </button>
                                                    </form>
                                                @else
                                                    <span
                                                        class="inline-flex items-center gap-1 text-xs font-bold text-gray-400">
                                                        <svg class="w-3.5 h-3.5 text-emerald-500" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                        Already claimed
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-5 py-12 text-center">
                                                <p class="text-sm font-bold text-gray-500">
                                                    No eligible student records found.
                                                </p>
                                                <p class="text-xs text-gray-400 mt-1">
                                                    Try clearing your search filter or import the enrollment roster.
                                                </p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if($students->hasPages())
                            <div class="px-5 py-4 border-t border-gray-100 bg-gray-50/50">
                                {{ $students->links() }}
                            </div>
                        @endif
                    </div>

                </div>
            </main>
        </div>

        {{-- CSV Import Modal --}}
        <div x-show="openImportModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">

            <div @click.outside="openImportModal = false"
                class="w-full max-w-lg bg-white rounded-2xl shadow-2xl border border-gray-200/80 overflow-hidden">

                {{-- Modal Header --}}
                <div class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div
                            class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-base font-black text-gray-900 truncate">
                                Import Student Roster
                            </h3>
                            <p class="text-xs text-gray-500">
                                Upload an official CTU enrollment CSV file.
                            </p>
                        </div>
                    </div>

                    <button type="button" @click="openImportModal = false"
                        class="w-8 h-8 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center text-xl leading-none transition cursor-pointer"
                        aria-label="Close modal">&times;</button>
                </div>

                {{-- Modal Form --}}
                <form method="POST" action="{{ route($routePrefix . '.import') }}" enctype="multipart/form-data"
                    id="import-roster-form" class="p-5 sm:p-6 space-y-4">
                    @csrf

                    <div>
                        <label for="roster"
                            class="block text-xs font-black uppercase tracking-wider text-gray-600 mb-2">
                            Select CSV File <span class="text-red-600">*</span>
                        </label>

                        <input type="file" id="roster" name="roster" accept=".csv,text/csv" required
                            class="block w-full text-xs sm:text-sm font-medium text-gray-700 border border-gray-200 rounded-xl bg-gray-50/50 cursor-pointer shadow-2xs focus:outline-none focus:border-indigo-600 focus:ring-indigo-600 file:mr-4 file:py-2.5 file:px-4 file:border-0 file:bg-indigo-50 file:text-indigo-700 file:text-xs file:font-black file:uppercase file:tracking-wider hover:file:bg-indigo-100 transition">

                        <div
                            class="mt-3 p-3 rounded-xl bg-gray-50 border border-gray-200/80 text-xs text-gray-500 space-y-1">
                            <p>Max file size: <strong class="text-gray-700">5 MB</strong> (existing records will not be
                                overwritten).</p>
                            <p>Required columns:</p>
                            <code
                                class="block px-2 py-1 rounded bg-white border border-gray-200 font-mono text-[11px] text-gray-700">
                                student_id, full_name, department_id, course_id, year_level
                            </code>
                        </div>

                        @error('roster')
                            <p class="text-xs font-bold text-red-700 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-2.5">
                        <button type="button" @click="openImportModal = false"
                            class="px-4 py-2.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-xl text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                            Cancel
                        </button>

                        <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer">
                            <span>Import Records</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const importForm = document.getElementById('import-roster-form');
        if (importForm) {
            importForm.addEventListener('submit', function (event) {
                event.preventDefault();

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Import Student Roster?',
                        text: 'Import student records from this CSV file? Existing student records will not be overwritten.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#4f46e5',
                        cancelButtonColor: '#4b5563',
                        confirmButtonText: 'Yes, import CSV',
                        cancelButtonText: 'Cancel',
                        background: '#ffffff',
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider',
                            cancelButton: 'px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            importForm.submit();
                        }
                    });
                } else if (confirm('Import the student records from this CSV file? Existing student records will not be overwritten.')) {
                    importForm.submit();
                }
            });
        }

        document.querySelectorAll('.generate-code-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                const studentName = form.dataset.student || 'this student';
                const isReissue = form.dataset.hasLog === '1';

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: isReissue ? 'Reissue Enrollment Code?' : 'Generate Enrollment Code?',
                        text: isReissue
                            ? `This will generate a new code for ${studentName} and immediately invalidate their previous code.`
                            : `Generate a one-time 30-day registration code for ${studentName}?`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#4f46e5',
                        cancelButtonColor: '#4b5563',
                        confirmButtonText: isReissue ? 'Yes, reissue code' : 'Yes, generate code',
                        cancelButtonText: 'Cancel',
                        background: '#ffffff',
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider',
                            cancelButton: 'px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                } else if (confirm('Generate or replace this student’s enrollment code? The previous code will become invalid.')) {
                    form.submit();
                }
            });
        });
    });
</script>