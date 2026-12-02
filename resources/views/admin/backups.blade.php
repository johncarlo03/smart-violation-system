<x-app-layout>
    <div class="flex min-h-screen bg-gray-50"
        x-data="{
            downloading: false,
            copied: false,
            startDownload() {
                if (this.downloading) return;
                this.downloading = true;
                setTimeout(() => { this.downloading = false; }, 6000);
            },
            copyCommand() {
                const cmd = 'pg_restore -U postgres -d backup_test --no-owner --no-acl backup.dump';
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
                {{-- Page Header & Cards go here --}}

            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 min-w-0">
                <div class="min-w-0">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h1 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                            Database Backup &amp; Recovery
                        </h1>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200/80">
                            System Maintenance
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">
                        Generate, download, and restore PostgreSQL database snapshots for the CTU Smart Violation Management System.
                    </p>
                </div>
            </div>

            {{-- Session Error Alert --}}
            @if (session('error'))
                <div class="p-4 bg-red-50 border border-red-200 rounded-2xl text-red-700 text-xs sm:text-sm font-bold flex items-start gap-2.5 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-red-600 mt-1.5 shrink-0"></span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Session Success Alert --}}
            @if (session('status') || session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-800 text-xs sm:text-sm font-bold flex items-start gap-2.5 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-600 mt-1.5 shrink-0"></span>
                    <span>{{ session('status') ?? session('success') }}</span>
                </div>
            @endif

            {{-- Backup Overview Metadata Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">Backup Scope</p>
                        <h2 class="text-base sm:text-lg font-black text-gray-900 mt-0.5">Database Only</h2>
                        <p class="text-xs text-gray-500 mt-0.5">PostgreSQL public schema &amp; records</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">Archive Format</p>
                        <h2 class="text-base sm:text-lg font-black text-gray-900 mt-0.5">Custom Format (.dump)</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Compressed &amp; compatible with <code class="font-mono text-gray-700">pg_restore</code></p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">Destination</p>
                        <h2 class="text-base sm:text-lg font-black text-gray-900 mt-0.5">Local Workstation</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Direct browser download via HTTPS</p>
                    </div>
                </div>
            </div>

            {{-- Create & Download Backup Card --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
                <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-100 bg-gray-50/70 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-base sm:text-lg font-black text-gray-900">Create Database Backup</h2>
                        <p class="text-xs text-gray-500">Generate and download a fresh snapshot of the Supabase PostgreSQL database.</p>
                    </div>
                </div>

                <div class="p-5 sm:p-6 space-y-5">
                    <div class="bg-indigo-50/70 border border-indigo-200/80 rounded-xl p-4 flex items-start gap-3">
                        <svg class="w-5 h-5 text-indigo-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-xs sm:text-sm text-indigo-950 leading-relaxed">
                            <strong class="font-extrabold">How it works:</strong> The server connects to your Supabase PostgreSQL instance, runs <code class="px-1.5 py-0.5 rounded bg-white/80 border border-indigo-200 font-mono text-xs text-indigo-800">pg_dump</code> in custom archive format, and streams the resulting <code class="font-mono text-xs font-bold">.dump</code> file directly to your browser.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center gap-3 pt-1">
                        <a href="{{ route('admin.backups.download') }}"
                            @click="startDownload()"
                            :class="downloading ? 'opacity-60 pointer-events-none' : ''"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-xl bg-[#1f2937] hover:bg-gray-800 text-white text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer">
                            <svg x-show="!downloading" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <svg x-show="downloading" x-cloak class="w-4 h-4 animate-spin shrink-0" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span x-text="downloading ? 'Generating Backup...' : 'Download Database Backup'">Download Database Backup</span>
                        </a>

                        <p class="text-xs text-gray-500">
                            Generated on demand. Large databases may take a few seconds before the browser download prompt appears.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Backup Coverage & Recovery Guide (2-Column Grid on Large Screens) --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Backup Coverage --}}
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden flex flex-col">
                    <div class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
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
                                <h3 class="text-[11px] font-black uppercase tracking-[0.12em] text-emerald-800 mb-3">
                                    Included
                                </h3>
                                <ul class="space-y-2.5 text-xs font-medium text-gray-700">
                                    <li class="flex items-start gap-2">
                                        <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&#10003;</span>
                                        <span>Application tables (users, violations, offenses, appeals)</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&#10003;</span>
                                        <span>All database records and table rows</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&#10003;</span>
                                        <span>Primary keys, sequences, and indexes</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&#10003;</span>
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
                                        <span class="w-4 h-4 rounded-full bg-red-100 text-red-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&times;</span>
                                        <span>Supabase Storage files (evidence &amp; profile photos)</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="w-4 h-4 rounded-full bg-red-100 text-red-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&times;</span>
                                        <span>Supabase internal managed schemas</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="w-4 h-4 rounded-full bg-red-100 text-red-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&times;</span>
                                        <span>Laravel application source code</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="w-4 h-4 rounded-full bg-red-100 text-red-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&times;</span>
                                        <span>Server <code class="font-mono">.env</code> variables and API keys</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="bg-amber-50/80 border border-amber-200/80 rounded-xl p-3.5 flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-amber-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <p class="text-xs text-amber-900 leading-relaxed">
                                <strong class="font-extrabold">Storage Note:</strong> Uploaded violation evidence photos and appeal attachments reside in Supabase Storage and should be backed up separately from the SQL dump.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Database Recovery Guide --}}
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden flex flex-col">
                    <div class="px-5 sm:px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-black text-gray-900">Database Recovery Guide</h2>
                            <p class="text-xs text-gray-500">Restore a <code class="font-mono">.dump</code> archive using PostgreSQL <code class="font-mono">pg_restore</code>.</p>
                        </div>
                    </div>

                    <div class="p-5 sm:p-6 space-y-5 flex-1 flex flex-col justify-between">
                        <ol class="space-y-3 text-xs sm:text-sm text-gray-700">
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-lg bg-gray-100 border border-gray-200 text-gray-800 font-black text-xs flex items-center justify-center shrink-0">1</span>
                                <span class="pt-0.5">Download and verify the integrity of the <code class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded">.dump</code> backup file.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-lg bg-gray-100 border border-gray-200 text-gray-800 font-black text-xs flex items-center justify-center shrink-0">2</span>
                                <span class="pt-0.5">Create a clean target PostgreSQL database before restoring to avoid conflicts.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-lg bg-gray-100 border border-gray-200 text-gray-800 font-black text-xs flex items-center justify-center shrink-0">3</span>
                                <span class="pt-0.5">Run <code class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded">pg_restore</code> with <code class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded">--no-owner --no-acl</code> for Supabase compatibility.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-lg bg-gray-100 border border-gray-200 text-gray-800 font-black text-xs flex items-center justify-center shrink-0">4</span>
                                <span class="pt-0.5">Verify row counts across critical tables (<code class="font-mono text-xs">users</code>, <code class="font-mono text-xs">violations</code>, <code class="font-mono text-xs">offenses</code>).</span>
                            </li>
                        </ol>

                        <div class="bg-[#1f2937] rounded-xl p-4 text-gray-100 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-black uppercase tracking-[0.14em] text-indigo-300">
                                    Example Restoration Command
                                </span>
                                <button type="button" @click="copyCommand()"
                                    class="px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-[10px] font-black uppercase tracking-wider text-white transition cursor-pointer">
                                    <span x-show="!copied">Copy Command</span>
                                    <span x-show="copied" x-cloak class="text-emerald-300">Copied!</span>
                                </button>
                            </div>
                            <code class="block font-mono text-xs text-gray-100 bg-black/25 px-3 py-2.5 rounded-lg break-all select-all">
                                pg_restore -U postgres -d backup_test --no-owner --no-acl backup.dump
                            </code>
                            <p class="text-[11px] text-gray-400">
                                Replace <code class="text-gray-300">postgres</code>, <code class="text-gray-300">backup_test</code>, and <code class="text-gray-300">backup.dump</code> with your target credentials and filename.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Security & Data Privacy Notice --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 sm:p-6 flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-gray-100 border border-gray-200 text-gray-700 flex items-center justify-center shrink-0">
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
                        Database snapshots contain sensitive student personally identifiable information (PII) and disciplinary records protected under the Data Privacy Act. Store downloaded <code class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded">.dump</code> archives in encrypted, access-controlled storage and delete local temporary copies when no longer needed.
                    </p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>