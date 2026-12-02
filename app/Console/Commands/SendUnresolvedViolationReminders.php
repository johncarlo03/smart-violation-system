<?php

namespace App\Console\Commands;

use App\Mail\UnresolvedViolationReminder;
use App\Models\Violation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendUnresolvedViolationReminders extends Command
{
    protected $signature = 'violations:send-reminders';

    protected $description = 'Send email reminders for unresolved violations after 7 days';

    public function handle(): int
    {
        $cutoffDate = now()->subDays(7);

        $candidates = Violation::with(['student', 'offense'])
            ->whereIn('status', [
                'pending_chairman',
                'pending_dean',
                'pending_sao',
            ])
            ->where('created_at', '<=', $cutoffDate)
            ->whereNull('reminder_sent_at')
            ->get();

        $this->info('Eligible violations found: ' . $candidates->count());

        foreach ($candidates as $violation) {
            $email = $violation->student?->email;

            if (!$email) {
                $this->warn(
                    "No student email found for violation #{$violation->id}"
                );

                Log::warning('Violation reminder skipped: student email missing.', [
                    'violation_id' => $violation->id,
                ]);

                continue;
            }

            try {
                Mail::to($email)->send(
                    new UnresolvedViolationReminder($violation)
                );

                $violation->update([
                    'reminder_sent_at' => now(),
                ]);

                $this->info(
                    "Reminder sent for violation #{$violation->id} to {$email}"
                );

            } catch (\Throwable $e) {
                $this->error(
                    "Failed to send reminder for violation #{$violation->id}"
                );

                Log::error('Violation reminder email failed.', [
                    'violation_id' => $violation->id,
                    'email' => $email,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return self::SUCCESS;
    }
}
