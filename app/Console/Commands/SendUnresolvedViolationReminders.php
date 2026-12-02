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

        $this->info('Checking eligible violations...');

        Violation::whereIn('status', [
            'pending_chairman',
            'pending_dean',
            'pending_sao',
        ])
            ->where('created_at', '<=', $cutoffDate)
            ->whereNull('reminder_sent_at')
            ->chunkById(20, function ($violations) {

                foreach ($violations as $violation) {

                    try {

                        $violation->loadMissing(['student', 'offense']);

                        $email = $violation->student?->email;

                        if (!$email) {
                            Log::warning('Reminder skipped: missing student email.', [
                                'violation_id' => $violation->id,
                            ]);

                            continue;
                        }

                        // Send the email first.
                        Mail::to($email)->send(
                            new UnresolvedViolationReminder($violation)
                        );

                        // Immediately update the database.
                        $updated = Violation::whereKey($violation->id)
                            ->whereNull('reminder_sent_at')
                            ->update([
                                'reminder_sent_at' => now(),
                            ]);

                        if ($updated) {
                            $this->info(
                                "Reminder sent and recorded for violation #{$violation->id}"
                            );
                        } else {
                            Log::warning('Reminder sent but timestamp was not updated.', [
                                'violation_id' => $violation->id,
                            ]);
                        }

                    } catch (\Throwable $e) {

                        Log::error('Violation reminder processing failed.', [
                            'violation_id' => $violation->id,
                            'error' => $e->getMessage(),
                        ]);

                        $this->error(
                            "Failed processing violation #{$violation->id}"
                        );
                    }
                }
            });

        $this->info('Reminder processing completed.');

        return self::SUCCESS;
    }
}
