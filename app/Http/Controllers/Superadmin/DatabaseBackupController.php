<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;
use OwenIt\Auditing\Models\Audit;
use ZipArchive;

class DatabaseBackupController extends Controller
{

    /**
     * Foreign keys from tables excluded from the dump (audits, login_logs) to users.
     */
    private function detachExcludedForeignKeys(): array
    {
        $rows = DB::select("
        SELECT c.conname AS name,
               cl.relname AS tbl,
               pg_get_constraintdef(c.oid) AS def
        FROM pg_constraint c
        JOIN pg_class cl ON cl.oid = c.conrelid
        JOIN pg_namespace n ON n.oid = cl.relnamespace
        WHERE c.contype = 'f'
          AND n.nspname = 'public'
          AND cl.relname IN ('audits', 'login_logs')
          AND c.confrelid = 'public.users'::regclass
    ");

        foreach ($rows as $row) {
            DB::statement("ALTER TABLE public.\"{$row->tbl}\" DROP CONSTRAINT \"{$row->name}\"");
        }

        return array_map(fn($r) => (array) $r, $rows);
    }

    private function reattachForeignKeys(array $constraints): void
    {
        foreach ($constraints as $c) {
            try {
                // NOT VALID: don't check existing rows, since restored users may have different ids.
                DB::statement(
                    "ALTER TABLE public.\"{$c['tbl']}\" ADD CONSTRAINT \"{$c['name']}\" {$c['def']} NOT VALID"
                );
            } catch (\Throwable $e) {
                Log::warning("Could not re-add constraint {$c['name']}", ['error' => $e->getMessage()]);
            }
        }
    }
    private function recordBackupAudit(Request $request, string $event, array $details): void
    {
        $user = Auth::user();

        Audit::create([
            'user_type' => $user ? get_class($user) : null,
            'user_id' => $user?->id,
            'event' => $event, // 'backup_created' or 'restored'
            'auditable_type' => $user ? get_class($user) : \App\Models\User::class,
            'auditable_id' => $user?->id ?? 0,
            'old_values' => [],
            'new_values' => $details,
            'url' => $request->fullUrl(),
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 1023),
            'tags' => 'system,backup',
        ]);
    }
    /**
     * Supabase Storage folders inside the bucket to include in full backups.
     */
    protected array $storageFolders = ['appeals', 'evidence'];

    private function supabaseHeaders(string $serviceKey, array $extra = []): array
    {
        $headers = array_merge([
            'apikey' => $serviceKey,
        ], $extra);

        // Only send Authorization: Bearer when using a legacy JWT (starts with eyJ)
        if (str_starts_with($serviceKey, 'eyJ')) {
            $headers['Authorization'] = 'Bearer ' . $serviceKey;
        }

        return $headers;
    }

    public function index()
    {
        return view('admin.backups');
    }

    private function buildPgEnv(array $config): array
    {
        $host = (string) $config['host'];
        $resolvedIp = gethostbyname($host);

        $env = array_merge(getenv() ?: [], [
            'PGPASSWORD' => (string) $config['password'],
            'PGSSLMODE' => (string) ($config['sslmode'] ?? 'require'),
        ]);

        if ($resolvedIp !== $host && filter_var($resolvedIp, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $env['PGHOSTADDR'] = $resolvedIp;
        }

        if (PHP_OS_FAMILY === 'Windows') {
            $winDir = getenv('WINDIR') ?: getenv('SystemRoot') ?: 'C:\\Windows';
            $env['WINDIR'] = $winDir;
            $env['SystemRoot'] = $winDir;
            $env['TEMP'] = getenv('TEMP') ?: sys_get_temp_dir();
            $env['TMP'] = getenv('TMP') ?: sys_get_temp_dir();
        }

        return $env;
    }

    /**
     * Get all object paths inside `appeals/` and `evidence/` using Supabase's `storage.objects`
     * table first, falling back to the Storage REST list API (with trailing slash).
     */
    private function getSupabaseObjectPaths(string $supabaseUrl, string $serviceKey, string $bucket): array
    {
        // Primary: Query Supabase's storage.objects metadata table directly via PostgreSQL
        try {
            $patterns = array_map(fn($folder) => trim($folder, '/') . '/%', $this->storageFolders);

            $rows = DB::table('storage.objects')
                ->where('bucket_id', $bucket)
                ->where(function ($query) use ($patterns) {
                    foreach ($patterns as $pattern) {
                        $query->orWhere('name', 'like', $pattern);
                    }
                })
                ->pluck('name')
                ->filter(fn($name) => !str_ends_with($name, '/.emptyFolderPlaceholder'))
                ->values()
                ->all();

            if (!empty($rows)) {
                return $rows;
            }
        } catch (\Throwable $e) {
            Log::info('Direct storage.objects query unavailable, falling back to REST list API', [
                'error' => $e->getMessage(),
            ]);
        }

        // Fallback: Supabase Storage REST list API (requires trailing slash on prefix)
        $files = [];
        foreach ($this->storageFolders as $folder) {
            $files = array_merge($files, $this->listSupabaseFilesRest($supabaseUrl, $serviceKey, $bucket, $folder));
        }

        return array_values(array_unique($files));
    }

    /**
     * Recursively list files via Supabase Storage REST API (with required trailing slash).
     */
    private function listSupabaseFilesRest(string $supabaseUrl, string $serviceKey, string $bucket, string $prefix): array
    {
        $files = [];
        $offset = 0;
        $limit = 100;
        $normalizedPrefix = trim($prefix, '/');

        do {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $serviceKey,
                'apikey' => $serviceKey,
            ])->post("{$supabaseUrl}/storage/v1/object/list/{$bucket}", [
                        'prefix' => $normalizedPrefix . '/', // Trailing slash lists inside the folder
                        'limit' => $limit,
                        'offset' => $offset,
                    ]);

            if ($response->failed()) {
                Log::warning("Failed listing Supabase folder: {$normalizedPrefix}", [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                break;
            }

            $items = $response->json() ?? [];

            foreach ($items as $item) {
                $name = $item['name'] ?? null;
                if (!$name || $name === '.emptyFolderPlaceholder' || $name === $normalizedPrefix) {
                    continue;
                }

                $fullPath = $normalizedPrefix . '/' . ltrim($name, '/');

                if (($item['id'] ?? null) === null) {
                    $files = array_merge($files, $this->listSupabaseFilesRest($supabaseUrl, $serviceKey, $bucket, $fullPath));
                } else {
                    $files[] = $fullPath;
                }
            }

            $offset += $limit;
        } while (count($items) === $limit);

        return $files;
    }

    /**
     * Export PostgreSQL public schema (.dump) + Supabase Storage folders (appeals, evidence) into a single .zip.
     */
    public function download(Request $request)
    {
        $config = config('database.connections.pgsql');
        $pgDump = $config['pg_dump_path'] ?? 'pg_dump';

        $workDir = storage_path('app/private/backups/work_' . uniqid('', true));
        File::ensureDirectoryExists($workDir);

        $dumpPath = $workDir . DIRECTORY_SEPARATOR . 'database.dump';
        $zipFilename = 'ctu_violation_full_backup_' . now()->format('Y-m-d_His') . '.zip';
        $zipPath = storage_path('app/private/backups/' . $zipFilename);

        try {
            // 1. Run pg_dump
            $process = new Process([
                $pgDump,
                '-h',
                (string) $config['host'],
                '-p',
                (string) $config['port'],
                '-U',
                (string) $config['username'],
                '-d',
                (string) $config['database'],
                '-n',
                'public',
                '--exclude-table=public.audits',
                '--exclude-table=public.audits_id_seq',
                '--exclude-table=public.login_logs',
                '--exclude-table=public.login_logs_id_seq',
                '-F',
                'c',
                '--no-owner',
                '--no-acl',
                '-f',
                $dumpPath,
            ]);

            $process->setTimeout(300);
            $process->setEnv($this->buildPgEnv($config));
            $process->run();

            if (!$process->isSuccessful() || !File::exists($dumpPath)) {
                Log::error('PostgreSQL pg_dump failed', [
                    'exit_code' => $process->getExitCode(),
                    'error' => $process->getErrorOutput(),
                ]);

                return back()->with('error', 'Backup failed: ' . trim($process->getErrorOutput() ?: 'Unable to execute pg_dump.'));
            }

            // 2. Create ZIP archive and add database.dump
            $zip = new ZipArchive();
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                return back()->with('error', 'Unable to initialize backup ZIP archive.');
            }

            $zip->addFile($dumpPath, 'database.dump');

            // 3. Download files from Supabase Storage (appeals & evidence) and add to storage/ inside ZIP
            $supabaseUrl = rtrim((string) config('services.supabase.url'), '/');
            $serviceKey = (string) config('services.supabase.key');
            $bucket = (string) config('services.supabase.bucket', 'public-assets');
            $fileCount = 0;
            $skipped = [];

            if ($supabaseUrl !== '' && $serviceKey !== '' && $bucket !== '') {
                $objectPaths = $this->getSupabaseObjectPaths($supabaseUrl, $serviceKey, $bucket);

                foreach ($objectPaths as $objectPath) {
                    $encodedPath = implode('/', array_map('rawurlencode', explode('/', $objectPath)));

                    // 1. Try authenticated endpoint (works for both private & public buckets)
                    $fileResponse = Http::withHeaders($this->supabaseHeaders($serviceKey))
                        ->timeout(60)
                        ->get("{$supabaseUrl}/storage/v1/object/authenticated/{$bucket}/{$encodedPath}");

                    // 2. Fallback to public endpoint without auth headers (for public buckets)
                    if ($fileResponse->failed()) {
                        $fileResponse = Http::timeout(60)
                            ->get("{$supabaseUrl}/storage/v1/object/public/{$bucket}/{$encodedPath}");
                    }

                    if ($fileResponse->successful()) {
                        $zip->addFromString('storage/' . $objectPath, $fileResponse->body());
                        $fileCount++;
                    } else {
                        $skipped[] = $objectPath . ' (HTTP ' . $fileResponse->status() . ': ' . $fileResponse->body() . ')';
                        Log::warning("Skipped unreadable Supabase file: {$objectPath}", [
                            'status' => $fileResponse->status(),
                            'body' => $fileResponse->body(),
                        ]);
                    }
                }
            }

            // Add manifest metadata
            $zip->addFromString('manifest.json', json_encode([
                'app' => 'CTU Smart Violation Management System',
                'created_at' => now()->toIso8601String(),
                'created_by' => Auth::user()?->email,
                'bucket' => $bucket,
                'folders' => $this->storageFolders,
                'storage_files' => $fileCount,
                'skipped_files' => $skipped,
            ], JSON_PRETTY_PRINT));

            $zip->close();
            File::deleteDirectory($workDir);

            $this->recordBackupAudit($request, 'backup_created', [
                'archive_name' => $zipFilename,
                'bucket' => $bucket,
                'storage_files' => $fileCount,
                'skipped_files' => count($skipped),
            ]);

            return response()
                ->download($zipPath, $zipFilename, [
                    'Content-Type' => 'application/zip',
                ])
                ->deleteFileAfterSend(true);

        } catch (\Throwable $e) {
            File::deleteDirectory($workDir);
            if (File::exists($zipPath)) {
                File::delete($zipPath);
            }

            Log::error('Full backup exception', ['error' => $e->getMessage()]);

            return back()->with('error', 'An unexpected error occurred while generating the full backup.');
        }
    }

    /**
     * Restore PostgreSQL database and re-upload appeals/ & evidence/ files from a .zip (or legacy .dump).
     */
    public function restore(Request $request)
    {
        $request->validate([
            'backup_file' => ['required', 'file', 'max:204800'],
            'password' => ['required', 'string'],
        ]);

        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->withErrors([
                'password' => 'The provided administrator password is incorrect.',
            ]);
        }

        $uploadedFile = $request->file('backup_file');
        $extension = strtolower($uploadedFile->getClientOriginalExtension());

        if (!in_array($extension, ['zip', 'dump', 'backup'], true)) {
            return back()->withErrors([
                'backup_file' => 'Invalid file format. Please upload a .zip full backup or .dump archive.',
            ]);
        }

        $workDir = storage_path('app/private/backups/restore_' . uniqid('', true));
        File::ensureDirectoryExists($workDir);

        $uploadedPath = $workDir . DIRECTORY_SEPARATOR . 'uploaded.' . $extension;
        $uploadedFile->move($workDir, 'uploaded.' . $extension);

        $config = config('database.connections.pgsql');
        $pgRestore = $config['pg_restore_path'] ?? 'pg_restore';

        try {
            $dumpPath = $uploadedPath;
            $extractDir = $workDir . DIRECTORY_SEPARATOR . 'extracted';

            if ($extension === 'zip') {
                $zip = new ZipArchive();
                if ($zip->open($uploadedPath) !== true) {
                    return back()->withErrors(['backup_file' => 'Unable to open the uploaded ZIP archive.']);
                }

                File::ensureDirectoryExists($extractDir);
                $zip->extractTo($extractDir);
                $zip->close();

                $dumpPath = $extractDir . DIRECTORY_SEPARATOR . 'database.dump';
                if (!File::exists($dumpPath)) {
                    return back()->withErrors(['backup_file' => 'Invalid backup ZIP: database.dump was not found inside the archive.']);
                }
            }

            $verifyProcess = new Process([$pgRestore, '--list', $dumpPath]);
            $verifyProcess->setEnv($this->buildPgEnv($config));
            $verifyProcess->run();

            if (!$verifyProcess->isSuccessful()) {
                return back()->withErrors([
                    'backup_file' => 'The database archive inside the backup is corrupted or invalid.',
                ]);
            }

            $filteredLines = collect(explode("\n", $verifyProcess->getOutput()))
                ->reject(function (string $line) {
                    return preg_match('/\b(audits|audits_id_seq|login_logs|login_logs_id_seq)\b/', $line) === 1
                        || preg_match('/\bSCHEMA\s+-\s+public\b/', $line) === 1;
                })
                ->implode("\n");

            $listPath = $workDir . DIRECTORY_SEPARATOR . 'restore.list';
            File::put($listPath, $filteredLines);

            $detached = $this->detachExcludedForeignKeys();

            try {
                $restoreProcess = new Process([
                    $pgRestore,
                    '-h',
                    (string) $config['host'],
                    '-p',
                    (string) $config['port'],
                    '-U',
                    (string) $config['username'],
                    '-d',
                    (string) $config['database'],
                    '-L',
                    $listPath, // Use the filtered Table of Contents instead of -n public
                    '--clean',
                    '--if-exists',
                    '--no-owner',
                    '--no-acl',
                    '--single-transaction',
                    $dumpPath,
                ]);
                $restoreProcess->setTimeout(300);
                $restoreProcess->setEnv($this->buildPgEnv($config));
                $restoreProcess->run();
            } finally {
                $this->reattachForeignKeys($detached);
            }

            if (!$restoreProcess->isSuccessful()) {
                Log::error('PostgreSQL pg_restore failed', [
                    'exit_code' => $restoreProcess->getExitCode(),
                    'error' => $restoreProcess->getErrorOutput(),
                ]);

                return back()->with('error', 'Database restoration failed (no changes committed): ' . trim($restoreProcess->getErrorOutput()));
            }

            $restoredFiles = 0;
            $storageRoot = $extractDir . DIRECTORY_SEPARATOR . 'storage';

            if ($extension === 'zip' && File::isDirectory($storageRoot)) {
                $supabaseUrl = rtrim((string) config('services.supabase.url'), '/');
                $serviceKey = (string) config('services.supabase.key');
                $bucket = (string) config('services.supabase.bucket', 'public-assets');

                foreach (File::allFiles($storageRoot) as $file) {
                    $relativePath = str_replace('\\', '/', $file->getRelativePathname());
                    $encodedPath = implode('/', array_map('rawurlencode', explode('/', $relativePath)));
                    $mimeType = File::mimeType($file->getPathname()) ?: 'application/octet-stream';

                    $uploadResponse = Http::withHeaders($this->supabaseHeaders($serviceKey, [
                        'Content-Type' => $mimeType,
                        'x-upsert' => 'true',
                    ]))->timeout(60)
                        ->withBody(File::get($file->getPathname()), $mimeType)
                        ->post("{$supabaseUrl}/storage/v1/object/{$bucket}/{$encodedPath}");

                    if ($uploadResponse->successful()) {
                        $restoredFiles++;
                    } else {
                        Log::warning("Failed restoring Supabase file: {$relativePath}", ['body' => $uploadResponse->body()]);
                    }
                }
            }

            Log::info('Full system restore completed by admin', [
                'user_id' => Auth::id(),
                'restored_files' => $restoredFiles,
            ]);

            $this->recordBackupAudit($request, 'restored', [
                'uploaded_file' => $uploadedFile->getClientOriginalName(),
                'archive_format' => $extension,
                'restored_files' => $restoredFiles,
            ]);

            $message = $extension === 'zip'
                ? "Database and {$restoredFiles} storage file(s) from appeals/ and evidence/ have been restored successfully."
                : 'Database has been restored successfully from the .dump archive.';

            return back()->with('success', $message);

        } catch (\Throwable $e) {
            Log::error('System restore exception', ['error' => $e->getMessage()]);

            return back()->with('error', 'An unexpected error occurred during restoration.');
        } finally {
            File::deleteDirectory($workDir);
        }
    }
}