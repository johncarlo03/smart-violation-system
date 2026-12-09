<x-app-layout>
    <div class="flex min-h-screen bg-gray-50" x-data="{
            downloading: false,
            copied: false,
            restoreModalOpen: {{ $errors->has('backup_file') || $errors->has('password') ? 'true' : 'false' }},
            restoring: false,
            fileName: '',
            async triggerFullBackup(url) {
                if (this.downloading) return;
                this.downloading = true;

                try {
                    const response = await fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });

                    const contentType = response.headers.get('content-type') || '';

                    // If the server redirected back with an HTML page (error flash), reload to display it
                    if (!response.ok || contentType.includes('text/html')) {
                        window.location.reload();
                        return;
                    }

                    const blob = await response.blob();
                    const disposition = response.headers.get('content-disposition') || '';
                    const match = disposition.match(/filename[^;=\n]*=((['&quot;]).*?\2|[^;\n]*)/);
                    const filename = match ? match[1].replace(/['&quot;]/g, '') : 'ctu_violation_full_backup.zip';

                    const blobUrl = window.URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = blobUrl;
                    link.download = filename;
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                    window.URL.revokeObjectURL(blobUrl);

                    this.downloading = false;

                    if (window.Swal) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Full Backup Ready',
                            text: 'Your database dump and Supabase Storage archive (' + filename + ') has been downloaded.',
                            confirmButtonColor: '#1f2937'
                        });
                    }
                } catch (e) {
                    this.downloading = false;
                    if (window.Swal) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Backup Interrupted',
                            text: 'Unable to complete the backup download. Please check your connection and try again.',
                            confirmButtonColor: '#b91c1c'
                        });
                    }
                }
            },
            copyCommand() {
                const cmd = 'pg_restore -h YOUR_HOST -p 5432 -U postgres.YOUR_REF -d postgres -n public --clean --if-exists --no-owner --no-acl --single-transaction database.dump';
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
                                System Backup &amp; Recovery
                            </h1>
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200/80">
                                Full Snapshot
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1">
                            Create, download, and restore complete <code class="font-mono text-gray-700">.zip</code> snapshots containing your PostgreSQL database (<code class="font-mono text-gray-700">database.dump</code>) and Supabase Storage files (<code class="font-mono text-gray-700">appeals/</code> &amp; <code class="font-mono text-gray-700">evidence/</code>).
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
                            <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">Backup Scope</p>
                            <h2 class="text-base sm:text-lg font-black text-gray-900 mt-0.5">Database + Storage</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Public schema + <code class="font-mono text-gray-700">appeals/</code> &amp; <code class="font-mono text-gray-700">evidence/</code></p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 flex items-start gap-3.5">
                        <div
                            class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-black uppercase tracking-[0.12em] text-gray-400">Archive Package</p>
                            <h2 class="text-base sm:text-lg font-black text-gray-900 mt-0.5">Full ZIP Bundle (.zip)</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Includes <code class="font-mono text-gray-700">database.dump</code>, files &amp; <code class="font-mono text-gray-700">manifest.json</code></p>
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
                            <h2 class="text-base sm:text-lg font-black text-gray-900 mt-0.5">Atomic + Upsert Sync</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Transactional DB restore + storage file sync</p>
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
                                <h2 class="text-base sm:text-lg font-black text-gray-900">Create Full System Backup</h2>
                                <p class="text-xs text-gray-500">Bundle database records and uploaded images into one <code class="font-mono">.zip</code>.</p>
                            </div>
                        </div>

                        <div class="p-5 sm:p-6 space-y-5 flex-1 flex flex-col justify-between">
                            <div
                                class="bg-indigo-50/70 border border-indigo-200/80 rounded-xl p-4 flex items-start gap-3">
                                <svg class="w-5 h-5 text-indigo-600 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-xs sm:text-sm text-indigo-950 leading-relaxed">
                                    <strong class="font-extrabold">Complete Snapshot:</strong> Exports the PostgreSQL <code class="font-mono text-xs font-bold">public</code> schema via <code class="px-1.5 py-0.5 rounded bg-white/80 border border-indigo-200 font-mono text-xs text-indigo-800">pg_dump</code>, fetches all files from Supabase <code class="font-mono text-xs font-bold">appeals/</code> and <code class="font-mono text-xs font-bold">evidence/</code>, and streams a single <code class="font-mono text-xs font-bold">.zip</code> archive to your device.
                                </p>
                            </div>

                            <div class="space-y-2.5 pt-1">
                                <button type="button"
                                    @click="triggerFullBackup('{{ route('admin.backups.download') }}')"
                                    :disabled="downloading"
                                    class="w-full inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-xl bg-[#1f2937] hover:bg-gray-800 text-white text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer disabled:opacity-60">
                                    <svg x-show="!downloading" class="w-4 h-4 shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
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
                                    <span x-text="downloading ? 'Packaging Full Backup...' : 'Download Full Backup (.ZIP)'">
                                        Download Full Backup (.ZIP)
                                    </span>
                                </button>

                                <p class="text-[11px] text-gray-500 text-center">
                                    Output: <code class="font-mono text-gray-700">ctu_violation_full_backup_YYYY-MM-DD_HHMMSS.zip</code>
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Restore Database & Storage Card --}}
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
                                <h2 class="text-base sm:text-lg font-black text-gray-900">Restore System from Backup</h2>
                                <p class="text-xs text-gray-500">Upload a <code class="font-mono">.zip</code> full backup or legacy <code class="font-mono">.dump</code> file.</p>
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
                                    <strong class="font-extrabold">Destructive Action:</strong> Restoring replaces all tables in the <code class="font-mono text-xs font-bold">public</code> schema inside a single atomic transaction and re-uploads all archived <code class="font-mono text-xs font-bold">appeals/</code> and <code class="font-mono text-xs font-bold">evidence/</code> files to Supabase Storage.
                                </p>
                            </div>

                            <div class="space-y-2.5 pt-1">
                                <button type="button" @click="restoreModalOpen = true"
                                    class="w-full inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-xl bg-red-700 hover:bg-red-800 text-white text-xs font-black uppercase tracking-wider shadow-xs transition cursor-pointer">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                    </svg>
                                    <span>Restore System Snapshot</span>
                                </button>

                                <p class="text-[11px] text-gray-500 text-center">
                                    Requires administrator password confirmation &bull; Max upload 200 MB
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
                                <h2 class="text-base font-black text-gray-900">Archive Contents &amp; Coverage</h2>
                                <p class="text-xs text-gray-500">What is packaged inside each <code class="font-mono">.zip</code> snapshot.</p>
                            </div>
                        </div>

                        <div class="p-5 sm:p-6 space-y-5 flex-1 flex flex-col justify-between">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                {{-- Included --}}
                                <div class="bg-emerald-50/50 border border-emerald-200/70 rounded-xl p-4">
                                    <h3
                                        class="text-[11px] font-black uppercase tracking-[0.12em] text-emerald-800 mb-3">
                                        Included in .ZIP
                                    </h3>
                                    <ul class="space-y-2.5 text-xs font-medium text-gray-700">
                                        <li class="flex items-start gap-2">
                                            <span
                                                class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&#10003;</span>
                                            <span>All PostgreSQL tables, records, indexes &amp; sequences (<code class="font-mono text-[11px]">database.dump</code>)</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <span
                                                class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&#10003;</span>
                                            <span>Violation evidence photos (<code class="font-mono text-[11px]">storage/evidence/</code>)</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <span
                                                class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&#10003;</span>
                                            <span>Student appeal attachments (<code class="font-mono text-[11px]">storage/appeals/</code>)</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <span
                                                class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&#10003;</span>
                                            <span>Snapshot audit metadata (<code class="font-mono text-[11px]">manifest.json</code>)</span>
                                        </li>
                                    </ul>
                                </div>

                                {{-- Not Included --}}
                                <div class="bg-red-50/40 border border-red-200/70 rounded-xl p-4">
                                    <h3 class="text-[11px] font-black uppercase tracking-[0.12em] text-red-700 mb-3">
                                        Excluded
                                    </h3>
                                    <ul class="space-y-2.5 text-xs font-medium text-gray-700">
                                        <li class="flex items-start gap-2">
                                            <span
                                                class="w-4 h-4 rounded-full bg-red-100 text-red-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&times;</span>
                                            <span>Supabase internal system schemas (<code class="font-mono text-[11px]">auth</code>, <code class="font-mono text-[11px]">storage</code>)</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <span
                                                class="w-4 h-4 rounded-full bg-red-100 text-red-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&times;</span>
                                            <span>Laravel application source code</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <span
                                                class="w-4 h-4 rounded-full bg-red-100 text-red-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">&times;</span>
                                            <span>Server <code class="font-mono">.env</code> secrets and API keys</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div
                                class="bg-indigo-50/70 border border-indigo-200/80 rounded-xl p-3.5 flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-indigo-700 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-xs text-indigo-950 leading-relaxed">
                                    <strong class="font-extrabold">Synchronized Recovery:</strong> Because database records and Supabase Storage files are captured together in one archive, restoring a <code class="font-mono text-xs">.zip</code> keeps file paths in <code class="font-mono text-xs">violations</code> and <code class="font-mono text-xs">appeals</code> 100% aligned with your bucket objects.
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
                                <p class="text-xs text-gray-500">Automated full restore via portal or manual database CLI.</p>
                            </div>
                        </div>

                        <div class="p-5 sm:p-6 space-y-5 flex-1 flex flex-col justify-between">
                            <ol class="space-y-3 text-xs sm:text-sm text-gray-700">
                                <li class="flex items-start gap-3">
                                    <span
                                        class="w-6 h-6 rounded-lg bg-gray-100 border border-gray-200 text-gray-800 font-black text-xs flex items-center justify-center shrink-0">1</span>
                                    <span class="pt-0.5">Download a current <code class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded">.zip</code> snapshot first as a safety checkpoint before restoring.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span
                                        class="w-6 h-6 rounded-lg bg-gray-100 border border-gray-200 text-gray-800 font-black text-xs flex items-center justify-center shrink-0">2</span>
                                    <span class="pt-0.5">Click <strong class="font-bold text-gray-900">Restore System Snapshot</strong>, choose your <code class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded">.zip</code> (or <code class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded">.dump</code>) file, and enter your admin password.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span
                                        class="w-6 h-6 rounded-lg bg-gray-100 border border-gray-200 text-gray-800 font-black text-xs flex items-center justify-center shrink-0">3</span>
                                    <span class="pt-0.5">The server verifies <code class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded">database.dump</code>, restores PostgreSQL atomically, and re-uploads <code class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded">appeals/</code> &amp; <code class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded">evidence/</code> files.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span
                                        class="w-6 h-6 rounded-lg bg-gray-100 border border-gray-200 text-gray-800 font-black text-xs flex items-center justify-center shrink-0">4</span>
                                    <span class="pt-0.5">Verify record counts and attached violation/appeal images once the confirmation alert appears.</span>
                                </li>
                            </ol>

                            <div class="bg-[#1f2937] rounded-xl p-4 text-gray-100 space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-black uppercase tracking-[0.14em] text-indigo-300">
                                        Manual CLI Database Command (Optional)
                                    </span>
                                    <button type="button" @click="copyCommand()"
                                        class="px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-[10px] font-black uppercase tracking-wider text-white transition cursor-pointer">
                                        <span x-show="!copied">Copy Command</span>
                                        <span x-show="copied" x-cloak class="text-emerald-300">Copied!</span>
                                    </button>
                                </div>
                                <code
                                    class="block font-mono text-xs text-gray-100 bg-black/25 px-3 py-2.5 rounded-lg break-all select-all">
                                    pg_restore -h YOUR_HOST -p 5432 -U postgres.YOUR_REF -d postgres -n public --clean --if-exists --no-owner --no-acl --single-transaction database.dump
                                </code>
                                <p class="text-[11px] text-gray-400">
                                    Extract <code class="text-gray-300">database.dump</code> from the <code class="text-gray-300">.zip</code> first if restoring manually via terminal.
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
                            Full backup archives contain sensitive student personally identifiable information (PII), disciplinary records, and uploaded evidence photos protected under the Data Privacy Act (RA 10173). Store downloaded <code class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded">.zip</code> snapshots in encrypted, access-controlled storage and delete temporary local copies when no longer needed.
                        </p>
                    </div>
                </div>

            </div>
        </div>

        {{-- Full-Screen Loading Overlay (Active during Backup or Restore) --}}
        <div x-show="downloading || restoring" x-cloak
            class="fixed inset-0 z-[70] bg-gray-900/75 backdrop-blur-xs flex items-center justify-center p-4"
            role="status" aria-live="polite">
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-2xl max-w-md w-full p-6 sm:p-8 text-center space-y-4">
                <div class="w-14 h-14 mx-auto rounded-2xl flex items-center justify-center"
                    :class="restoring ? 'bg-red-50 text-red-700 border border-red-200/80' : 'bg-indigo-50 text-indigo-600 border border-indigo-200/80'">
                    <svg class="w-7 h-7 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                </div>

                <div class="space-y-1.5">
                    <h3 class="text-base sm:text-lg font-black text-gray-900"
                        x-text="restoring ? 'Restoring Database & Storage Files...' : 'Generating Full System Backup...'">
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-500 leading-relaxed"
                        x-text="restoring
                            ? 'Validating archive, restoring PostgreSQL public schema, and syncing appeals/ and evidence/ files to Supabase Storage. Do not close or refresh this page.'
                            : 'Dumping PostgreSQL tables and packaging appeals/ and evidence/ files from Supabase Storage into a .zip archive. Please wait...'">
                    </p>
                </div>

                <div class="pt-1">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider"
                        :class="restoring ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-indigo-50 text-indigo-700 border border-indigo-200'">
                        <span class="w-1.5 h-1.5 rounded-full animate-ping"
                            :class="restoring ? 'bg-red-600' : 'bg-indigo-600'"></span>
                        Processing &bull; Please do not close this tab
                    </span>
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
                            <h3 class="text-sm sm:text-base font-black text-gray-900">Confirm System Restoration</h3>
                            <p class="text-[11px] text-gray-500">Overwrites database records and syncs storage files.</p>
                        </div>
                    </div>
                    <button type="button" @click="if (!restoring) restoreModalOpen = false"
                        class="w-8 h-8 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center text-xl leading-none transition cursor-pointer">
                        &times;
                    </button>
                </div>

                <form method="POST" action="{{ route('admin.backups.restore') }}" enctype="multipart/form-data"
                    @submit="restoring = true; restoreModalOpen = false" class="p-5 sm:p-6 space-y-4">
                    @csrf

                    <div>
                        <label for="backup_file"
                            class="block text-[11px] font-black uppercase tracking-[0.12em] text-gray-500 mb-2">
                            Backup Archive (.zip or .dump) <span class="text-red-600">*</span>
                        </label>
                        <input id="backup_file" type="file" name="backup_file" accept=".zip,.dump,.backup" required
                            @change="fileName = $event.target.files[0]?.name || ''" class="block w-full text-xs sm:text-sm text-gray-600 border border-gray-200 bg-gray-50/50 rounded-xl p-2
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
                            <span>Overwrite &amp; Restore System</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    {{-- SweetAlert2 Flash Notifications --}}
    @if (session('status') || session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (window.Swal) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Restoration Complete',
                        text: @js(session('status') ?? session('success')),
                        confirmButtonColor: '#1f2937'
                    });
                }
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Operation Failed',
                        text: @js(session('error')),
                        confirmButtonColor: '#b91c1c'
                    });
                }
            });
        </script>
    @endif
</x-app-layout>