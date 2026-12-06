<x-app-layout>
    <div class="flex min-h-screen bg-gray-50"
        x-data="{
            downloading: false,
            copied: false,
            restoreModalOpen: {{ $errors->has('backup_file') || $errors->has('password') ? 'true' : 'false' }},
            restoring: false,
            fileName: '',
            startDownload() {
                if (this.downloading) return;
                this.downloading = true;
                setTimeout(() => { this.downloading = false; }, 6000);
            },
            copyCommand() {
                const cmd = 'pg_restore -h YOUR_HOST -p 5432 -U postgres.YOUR_REF -d postgres -n public --clean --if-exists --no-owner --no-acl --single-transaction backup.dump';
                navigator.clipboard.writeText(cmd).then(() => {
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 2000);
                });
            }
        }">

        {{-- Left Sidebar --}}
        @include('layouts.admin-nav')

        {{-- Main Content Area --}}
        <div class="flex-1 min-w-0 py-6 sm:py-10 overflow-x-clip">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8 min-w-0">

                {{-- Page Header --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 min-w-0">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <h1 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                                Database Backup &amp; Recovery
                            </h1>
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200/80">
                                System Maintenance
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1">
                            Create, download, and restore PostgreSQL custom-format (<code class="font-mono text-gray-700">.dump</code>) snapshots for the CTU Smart Violation Management System.
                        </p>
                    </div>
                </div>

                {{-- Session Error Alert --}}
                @if (session('error'))
                    <div
                        class="p-4 bg-red-50 border border-red-200 rounded-2xl text-red-700 text-xs sm:text-sm font-bold flex items-start gap-2.5 shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-red-600 mt-1.5 shrink-0"></span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                {{-- Session Success Alert --}}
                @if (session('status') || session('success'))
                    <div
                        class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-800 text-xs sm:text-sm font-bold flex items-start gap-2.5 shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 mt-1.5 shrink-0"></span>
                        <span>{{ session('status') ?? session('success') }}</span>
                    </div>
                @endif

                {{-- Backup Overview Metadata Cards --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 flex items-start gap-3.5">
                        <div
                            class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">Database Target</p>
                            <h2 class="text-base sm:text-lg font-black text-gray-900 mt-0.5">Public Schema</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Supabase PostgreSQL tables &amp; sequences</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 flex items-start gap-3.5">
                        <div
                            class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">Archive Format</p>
                            <h2 class="text-base sm:text-lg font-black text-gray-900 mt-0.5">Custom Format (.dump)</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Compressed <code class="font-mono text-gray-700">pg_dump -Fc</code> archive (max 100 MB)</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 flex items-start gap-3.5">
                        <div
                            class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">Restore Safety</p>
                            <h2 class="text-base sm:text-lg font-black text-gray-900 mt-0.5">Atomic Transaction</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Pre-verified &amp; rolled back automatically on error</p>
                        </div>
                    </div>
                </div>

                {{-- Primary Actions: Backup & Restore (2-Column Grid) --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    {{-- Create & Download Backup Card --}}
                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden flex flex-col">
                        <div
                            class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-100 bg-gray-50/70 flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-base sm:text-lg font-black text-gray-900">Create Database Backup</h2>
                                <p class="text-xs text-gray-500">Export and download a snapshot directly to your workstation.</p>
                            </div>
                        </div>

                        <div class="p-5 sm:p-6 space-y-5 flex-1 flex flex-col justify-between">
                            <div class="bg-indigo-50/70 border border-indigo-200/80 rounded-xl p-4 flex items-start gap-3">
                                <svg class="w-5 h-5 text-indigo-600 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-xs sm:text-sm text-indigo-950 leading-relaxed">
                                    <strong class="font-extrabold">On-Demand Export:</strong> Runs <code
                                        class="px-1.5 py-0.5 rounded bg-white/80 border border-indigo-200 font-mono text-xs text-indigo-800">pg_dump</code> against your Supabase database, streams the <code class="font-mono text-xs font-bold">.dump</code> file to your browser, and deletes the temporary server file immediately after transfer.
                                </p>
                            </div>

                            <div class="space-y-2.5 pt-1">
                                <a href="{{ route('admin.backups.download') }}" @click="startDownload()"
                                    :class="downloading ? 'opacity-60 pointer-events-none' : ''"
                                    class="w-full inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-xl bg-[#1f2937] hover:bg-gray-800 text-white text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer">
                                    <svg x-show="!downloading" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                    <svg x-show="downloading" x-cloak class="w-4 h-4 animate-spin shrink-0" fill="none"
                                        viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                    </svg>
                                    <span x-text="downloading ? 'Generating Backup...' : 'Download Database Backup'">
                                        Download Database Backup
                                    </span>
                                </a>

                                <p class="text-[11px] text-gray-500 text-center">
                                    File format: <code class="font-mono text-gray-700">ctu_violation_backup_YYYY-MM-DD_HHMMSS.dump</code>
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Restore Database Card --}}
                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden flex flex-col">
                        <div
                            class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-100 bg-gray-50/70 flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-xl bg-red-50 border border-red-200/80 text-red-700 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-base sm:text-lg font-black text-gray-900">Restore Database from Backup</h2>
                                <p class="text-xs text-gray-500">Upload a valid <code class="font-mono">.dump</code> archive to restore the public schema.</p>
                            </div>
                        </div>

                        <div class="p-5 sm:p-6 space-y-5 flex-1 flex flex-col justify-between">
                            <div class="bg-red-50/70 border border-red-200/80 rounded-xl p-4 flex items-start gap-3">
                                <svg class="w-5 h-5 text-red-700 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <p class="text-xs sm:text-sm text-red-950 leading-relaxed">
                                    <strong class="font-extrabold">Destructive Action:</strong> Restoring drops and recreates all tables and records in the <code class="font-mono text-xs font-bold">public</code> schema inside a single transaction. Always download a fresh backup before restoring.
                                </p>
                            </div>

                            <div class="space-y-2.5 pt-1">
                                <button type="button" @click="restoreModalOpen = true"
                                    class="w-full inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-xl bg-red-700 hover:bg-red-800 text-white text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                    </svg>
                                    <span>Restore Database Snapshot</span>
                                </button>

                                <p class="text-[11px] text-gray-500 text-center">
                                    Requires administrator password confirmation &bull; Accepts <code class="font-mono text-gray-700">.dump</code> or <code class="font-mono text-gray-700">.backup</code>
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Backup Coverage & Recovery Guide (2-Column Grid) --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    {{-- Backup Coverage --}}
                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden flex flex-col">
                        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex items-center gap-3">
                            <div
                                class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-black text-gray-900">Backup Coverage</h2>
                                <p class="text-xs text-gray-500">What is included and excluded in each snapshot.</p>
                            </div>
                        </div>

                        <div class="p-5 sm:p-6 space-y-5 flex-1 flex flex-col justify-between">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                {{-- Included --}}
                                <div class="bg-emerald-50/50 border border-emerald-200/70 rounded-xl p-4">
                                    <h3
                                        class="text-[11px] font-black uppercase tracking-[0.12em] text-emerald-800 mb-3">
                                        Included
                                    </h3>
                                    <ul class="space-y-2.5 text-xs font-medium text-gray-700">
                                        <li class="flex items-start gap-2">
                                            <span
                                                class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&#10003;</span>
                                            <span>Application tables (users, violations, offenses, appeals)</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <span
                                                class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&#10003;</span>
                                            <span>All database records and table rows</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <span
                                                class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&#10003;</span>
                                            <span>Primary keys, sequences, and indexes</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <span
                                                class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&#10003;</span>
                                            <span>Foreign key constraints and schema definitions</span>
                                        </li>
                                    </ul>
                                </div>

                                {{-- Not Included --}}
                                <div class="bg-red-50/40 border border-red-200/70 rounded-xl p-4">
                                    <h3 class="text-[11px] font-black uppercase tracking-[0.12em] text-red-700 mb-3">
                                        Not Included
                                    </h3>
                                    <ul class="space-y-2.5 text-xs font-medium text-gray-700">
                                        <li class="flex items-start gap-2">
                                            <span
                                                class="w-4 h-4 rounded-full bg-red-100 text-red-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&times;</span>
                                            <span>Supabase Storage files (evidence &amp; profile photos)</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <span
                                                class="w-4 h-4 rounded-full bg-red-100 text-red-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&times;</span>
                                            <span>Supabase internal managed schemas</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <span
                                                class="w-4 h-4 rounded-full bg-red-100 text-red-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&times;</span>
                                            <span>Laravel application source code</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <span
                                                class="w-4 h-4 rounded-full bg-red-100 text-red-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&times;</span>
                                            <span>Server <code class="font-mono">.env</code> variables and API keys</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div
                                class="bg-amber-50/80 border border-amber-200/80 rounded-xl p-3.5 flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-amber-700 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <p class="text-xs text-amber-900 leading-relaxed">
                                    <strong class="font-extrabold">Storage Note:</strong> Uploaded violation evidence photos and appeal attachments reside in Supabase Storage and must be backed up separately from the database archive.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Database Recovery Guide --}}
                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden flex flex-col">
                        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex items-center gap-3">
                            <div
                                class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-black text-gray-900">How Restoration Works</h2>
                                <p class="text-xs text-gray-500">Restore via the portal button above or manually via CLI.</p>
                            </div>
                        </div>

                        <div class="p-5 sm:p-6 space-y-5 flex-1 flex flex-col justify-between">
                            <ol class="space-y-3 text-xs sm:text-sm text-gray-700">
                                <li class="flex items-start gap-3">
                                    <span
                                        class="w-6 h-6 rounded-lg bg-gray-100 border border-gray-200 text-gray-800 font-black text-xs flex items-center justify-center shrink-0">1</span>
                                    <span class="pt-0.5">Download a current backup first as a safety checkpoint before overwriting data.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span
                                        class="w-6 h-6 rounded-lg bg-gray-100 border border-gray-200 text-gray-800 font-black text-xs flex items-center justify-center shrink-0">2</span>
                                    <span class="pt-0.5">Click <strong class="font-bold text-gray-900">Restore Database Snapshot</strong>, select your <code class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded">.dump</code> file, and enter your admin password.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span
                                        class="w-6 h-6 rounded-lg bg-gray-100 border border-gray-200 text-gray-800 font-black text-xs flex items-center justify-center shrink-0">3</span>
                                    <span class="pt-0.5">The server validates the archive with <code class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded">pg_restore --list</code> and restores inside a single atomic transaction.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span
                                        class="w-6 h-6 rounded-lg bg-gray-100 border border-gray-200 text-gray-800 font-black text-xs flex items-center justify-center shrink-0">4</span>
                                    <span class="pt-0.5">Verify record counts on your dashboard (<code class="font-mono text-xs">users</code>, <code class="font-mono text-xs">violations</code>, <code class="font-mono text-xs">offenses</code>) once complete.</span>
                                </li>
                            </ol>

                            <div class="bg-[#1f2937] rounded-xl p-4 text-gray-100 space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-black uppercase tracking-[0.14em] text-indigo-300">
                                        Manual CLI Command (Optional)
                                    </span>
                                    <button type="button" @click="copyCommand()"
                                        class="px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-[10px] font-black uppercase tracking-wider text-white transition cursor-pointer">
                                        <span x-show="!copied">Copy Command</span>
                                        <span x-show="copied" x-cloak class="text-emerald-300">Copied!</span>
                                    </button>
                                </div>
                                <code
                                    class="block font-mono text-xs text-gray-100 bg-black/25 px-3 py-2.5 rounded-lg break-all select-all">
                                    pg_restore -h YOUR_HOST -p 5432 -U postgres.YOUR_REF -d postgres -n public --clean --if-exists --no-owner --no-acl --single-transaction backup.dump
                                </code>
                                <p class="text-[11px] text-gray-400">
                                    Use Supabase's <strong class="text-gray-300">Session Pooler</strong> (port <code class="text-gray-300">5432</code>) if restoring from a local terminal.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Security & Data Privacy Notice --}}
                <div
                    class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 sm:p-6 flex items-start gap-3.5">
                    <div
                        class="w-10 h-10 rounded-xl bg-gray-100 border border-gray-200 text-gray-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm sm:text-base font-black text-gray-900">
                            Data Privacy &amp; Backup Security
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-600 mt-1 leading-relaxed">
                            Database snapshots contain sensitive student personally identifiable information (PII) and
                            disciplinary records protected under the Data Privacy Act. Store downloaded <code
                                class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded">.dump</code> archives in
                            encrypted, access-controlled storage and delete local temporary copies when no longer
                            needed.
                        </p>
                    </div>
                </div>

            </div>
        </div>

        {{-- Restore Confirmation Modal --}}
        <div x-show="restoreModalOpen" x-cloak
            class="fixed inset-0 z-50 bg-gray-900/60 flex items-center justify-center p-4 sm:p-6 overflow-y-auto"
            role="dialog" aria-modal="true">

            <div @click.away="if (!restoring) restoreModalOpen = false"
                class="bg-white rounded-2xl border border-gray-200/80 shadow-2xl max-w-lg w-full overflow-hidden my-auto">

                <div
                    class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <div
                            class="w-8 h-8 rounded-xl bg-red-50 border border-red-200/80 text-red-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm sm:text-base font-black text-gray-900">Confirm Database Restoration</h3>
                            <p class="text-[11px] text-gray-500">This will overwrite live database records.</p>
                        </div>
                    </div>
                    <button type="button" @click="if (!restoring) restoreModalOpen = false"
                        class="w-8 h-8 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center text-xl leading-none transition cursor-pointer">
                        &times;
                    </button>
                </div>

                <form method="POST" action="{{ route('admin.backups.restore') }}" enctype="multipart/form-data"
                    @submit="restoring = true" class="p-5 sm:p-6 space-y-4">
                    @csrf

                    <div>
                        <label for="backup_file"
                            class="block text-[11px] font-black uppercase tracking-[0.12em] text-gray-500 mb-2">
                            Backup Archive (.dump) <span class="text-red-600">*</span>
                        </label>
                        <input id="backup_file" type="file" name="backup_file" accept=".dump,.backup" required
                            @change="fileName = $event.target.files[0]?.name || ''"
                            class="block w-full text-xs sm:text-sm text-gray-600 border border-gray-200 bg-gray-50/50 rounded-xl p-2
                                file:mr-3 file:py-1.5 file:px-3.5 file:rounded-lg file:border-0
                                file:text-xs file:font-black file:uppercase file:tracking-wider
                                file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition cursor-pointer">
                        @error('backup_file')
                            <p class="text-xs font-semibold text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="confirm_password"
                            class="block text-[11px] font-black uppercase tracking-[0.12em] text-gray-500 mb-2">
                            Administrator Password <span class="text-red-600">*</span>
                        </label>
                        <input id="confirm_password" type="password" name="password" required
                            placeholder="Enter your password to authorize restore"
                            class="w-full rounded-xl border-gray-200 bg-gray-50/50 text-base sm:text-sm font-medium text-gray-800 shadow-xs focus:bg-white focus:border-[#1f2937] focus:ring-[#1f2937] transition">
                        @error('password')
                            <p class="text-xs font-semibold text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex flex-col-reverse sm:flex-row justify-end gap-2.5">
                        <button type="button" @click="if (!restoring) restoreModalOpen = false" :disabled="restoring"
                            class="w-full sm:w-auto px-4 py-2.5 rounded-xl border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold uppercase tracking-wider transition cursor-pointer disabled:opacity-50">
                            Cancel
                        </button>
                        <button type="submit" :disabled="restoring"
                            class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-red-700 hover:bg-red-800 text-white text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer disabled:opacity-60">
                            <span x-show="!restoring">Overwrite &amp; Restore Database</span>
                            <span x-show="restoring" x-cloak>Restoring Database...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>