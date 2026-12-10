<?php

namespace App\Notifications;

use App\Models\Violation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class ViolationAssigned extends Notification
{
    use Queueable;

    public function __construct(
        public Violation $violation,
        public string $action = 'reported'
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    private function notificationData(): array
    {
        $this->violation->loadMissing(['student', 'offense']);

        return [
            'violation_id' => $this->violation->id,
            'department_id' => $this->violation->department_id,
            'course_id' => $this->violation->student?->course_id,

            'student' => $this->violation->student?->name,
            'offense' => $this->violation->offense?->name,
            'status' => $this->violation->status,
            'action' => $this->action,

            'message' => match ($this->action) {
                'reported' => 'A new violation has been reported.',
                'forwarded' => 'A violation has been forwarded to your office.',
                'appealed' => 'A student has submitted an appeal for a violation assigned to your office.',
                default => 'A violation has been updated.',
            },
        ];
    }

    public function toDatabase(object $notifiable): array
    {
        return $this->notificationData();
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage(
            $this->notificationData()
        );
    }

    public function toArray(object $notifiable): array
    {
        return $this->notificationData();
    }
}
