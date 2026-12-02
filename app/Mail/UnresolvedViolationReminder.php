<?php

namespace App\Mail;

use App\Models\Violation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UnresolvedViolationReminder extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Violation $violation
    ) {}

    public function build()
    {
        return $this->subject('Reminder: Your Unresolved Violation')
            ->view('emails.unresolved-violation-reminder');
    }
}