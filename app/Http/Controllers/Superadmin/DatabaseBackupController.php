<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class DatabaseBackupController extends Controller
{
    public function index()
    {
        return view('admin.backups');
    }

    /**
     * Build environment variables for pg_dump / pg_restore so Windows
     * preserves DNS resolution and Supabase receives credentials cleanly.
     */
    private function buildPgEnv(array $config): array
    {
        $host = (string) $config['host'];
        $resolvedIp = gethostbyname($host);

        $env = array_merge(getenv() ?: [], [
            'PGPASSWORD' => (string) $config['password'],
            'PGSSLMODE'  => (string) ($config['sslmode'] ?? 'require'),
        ]);

        // Pass resolved IPv4 via PGHOSTADDR so pg_dump skips child-process DNS lookup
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
     * Generate a PostgreSQL custom-format (.dump) backup and stream it to the browser.
     */
    public function download()
    {
        $config = config('database.connections.pgsql');
        $pgDump = $config['pg_dump_path'] ?? 'pg_dump';

        $backupDir = storage_path('app/private/backups');
        File::ensureDirectoryExists($backupDir);

        $filename = 'ctu_violation_backup_' . now()->format('Y-m-d_His') . '.dump';
        $filePath = $backupDir . DIRECTORY_SEPARATOR . $filename;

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
            'public',      // Export only the Laravel public schema (excludes Supabase internal schemas)
            '-F',
            'c',           // Custom compressed archive format (.dump)
            '--no-owner',  // Portable across Supabase/local Postgres roles
            '--no-acl',
            '-f',
            $filePath,
        ]);

        $process->setTimeout(300); // 5 minutes max
        $process->setEnv($this->buildPgEnv($config));

        try {
            $process->run();

            if (!$process->isSuccessful() || !File::exists($filePath)) {
                Log::error('PostgreSQL pg_dump failed', [
                    'exit_code' => $process->getExitCode(),
                    'error'     => $process->getErrorOutput(),
                ]);

                return back()->with('error', 'Backup failed: ' . trim($process->getErrorOutput() ?: 'Unable to execute pg_dump. Check server logs.'));
            }

            return response()
                ->download($filePath, $filename, [
                    'Content-Type' => 'application/octet-stream',
                ])
                ->deleteFileAfterSend(true);

        } catch (\Throwable $e) {
            if (File::exists($filePath)) {
                File::delete($filePath);
            }

            Log::error('Database backup exception', ['error' => $e->getMessage()]);

            return back()->with('error', 'An unexpected error occurred while generating the backup.');
        }
    }

    /**
     * Validate and restore a PostgreSQL .dump file into the active database.
     */
    public function restore(Request $request)
    {
        $request->validate([
            'backup_file' => ['required', 'file', 'max:102400'], // Max 100MB
            'password'    => ['required', 'string'],
        ]);

        // 1. Verify Admin password before overwriting live data
        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->withErrors([
                'password' => 'The provided administrator password is incorrect.',
            ]);
        }

        // 2. Verify file extension (.dump or .backup)
        $uploadedFile = $request->file('backup_file');
        $extension = strtolower($uploadedFile->getClientOriginalExtension());

        if (!in_array($extension, ['dump', 'backup'], true)) {
            return back()->withErrors([
                'backup_file' => 'Invalid file format. Please upload a PostgreSQL .dump file.',
            ]);
        }

        $tempDir = storage_path('app/private/backups/restores');
        File::ensureDirectoryExists($tempDir);

        $tempFilename = 'restore_' . uniqid('', true) . '.dump';
        $tempPath = $tempDir . DIRECTORY_SEPARATOR . $tempFilename;
        $uploadedFile->move($tempDir, $tempFilename);

        $config = config('database.connections.pgsql');
        $pgRestore = $config['pg_restore_path'] ?? 'pg_restore';

        // 3. Validate the archive structure first using `pg_restore --list`
        $verifyProcess = new Process([$pgRestore, '--list', $tempPath]);
        $verifyProcess->setEnv($this->buildPgEnv($config));
        $verifyProcess->run();

        if (!$verifyProcess->isSuccessful()) {
            File::delete($tempPath);

            return back()->withErrors([
                'backup_file' => 'The uploaded file is corrupted or is not a valid PostgreSQL custom archive.',
            ]);
        }

        // 4. Execute restoration (--clean --if-exists drops & recreates public objects cleanly)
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
            '-n',
            'public',
            '--clean',
            '--if-exists',
            '--no-owner',
            '--no-acl',
            '--single-transaction', // Rolls back completely if any statement fails
            $tempPath,
        ]);

        $restoreProcess->setTimeout(300);
        $restoreProcess->setEnv($this->buildPgEnv($config));

        try {
            $restoreProcess->run();

            if (!$restoreProcess->isSuccessful()) {
                Log::error('PostgreSQL pg_restore failed', [
                    'exit_code' => $restoreProcess->getExitCode(),
                    'error'     => $restoreProcess->getErrorOutput(),
                ]);

                return back()->with('error', 'Database restoration failed (no changes were committed): ' . trim($restoreProcess->getErrorOutput()));
            }

            Log::info('Database restored successfully by admin', ['user_id' => Auth::id()]);

            return back()->with('success', 'Database has been restored successfully from the uploaded backup.');

        } catch (\Throwable $e) {
            Log::error('Database restore exception', ['error' => $e->getMessage()]);

            return back()->with('error', 'An unexpected error occurred during restoration.');
        } finally {
            if (File::exists($tempPath)) {
                File::delete($tempPath);
            }
        }
    }
}