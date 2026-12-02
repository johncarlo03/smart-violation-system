<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

class DatabaseBackupController extends Controller
{
    public function download()
    {
        $db = config('database.connections.pgsql');

        $directory = storage_path('app/private/temp-backups');

        if (!is_dir($directory)) {
            mkdir($directory, 0700, true);
        }

        $filename = 'ctu-smart-violation-' .
            now()->format('Y-m-d_H-i-s') . '.dump';

        $path = $directory . '/' . Str::uuid() . '.dump';

        $process = new Process([
            'pg_dump',
            '--host=' . $db['host'],
            '--port=' . $db['port'],
            '--username=' . $db['username'],
            '--dbname=' . $db['database'],
            '--format=custom',
            '--schema=public',
            '--no-owner',
            '--no-acl',
            '--no-password',
            '--file=' . $path,
        ]);

        $process->setTimeout(600);

        try {
            $process->run(null, [
                'PGPASSWORD' => $db['password'],
                'PGSSLMODE' => 'require',
            ]);

            if (!$process->isSuccessful() || !file_exists($path)) {
                throw new \RuntimeException(
                    'Database backup failed: ' . $process->getErrorOutput()
                );
            }

            return response()
                ->download($path, $filename, [
                    'Content-Type' => 'application/octet-stream',
                ])
                ->deleteFileAfterSend(true);

        } catch (\Throwable $e) {
            if (file_exists($path)) {
                unlink($path);
            }

            \Log::error('Database backup failed', [
                'error' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Database backup failed. Check the application logs.'
            );
        }
    }
}