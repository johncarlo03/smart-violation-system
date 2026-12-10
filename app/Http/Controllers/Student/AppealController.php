<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Appeal;
use App\Models\Violation;
use Illuminate\Http\Request;
use App\Notifications\ViolationAssigned;
use Illuminate\Support\Facades\Log;
use App\Models\User;



class AppealController extends Controller
{

    private function notifyAppealReviewers(Violation $violation): void
    {
        $violation->loadMissing('student');

        // Identify the office currently responsible for this violation.
        $office = match ($violation->status) {
            'pending_chairman' => 'chairman',
            'pending_dean' => 'dean',
            'pending_sao' => 'sao',
            default => null,
        };

        if (!$office) {
            return;
        }

        $role = match ($office) {
            'chairman' => 6,
            'dean' => 7,
            'sao' => 3,
        };

        $users = User::where('role', $role);

        // Chairman and Dean are restricted to the violation's department.
        if (in_array($office, ['chairman', 'dean'], true)) {
            $users->where('department_id', $violation->department_id);
        }

        // Chairman is additionally restricted to the student's course.
        if ($office === 'chairman') {
            $courseId = $violation->student?->course_id;

            if (!$courseId) {
                return;
            }

            $users->where('course_id', $courseId);
        }

        $users->get()->each(function ($user) use ($violation) {
            try {
                $user->notify(
                    new ViolationAssigned($violation, 'appealed')
                );
            } catch (\Throwable $e) {
                Log::warning('Failed to send student appeal notification.', [
                    'user_id' => $user->id,
                    'violation_id' => $violation->id,
                    'error' => $e->getMessage(),
                ]);
            }
        });
    }
    public function store(Request $request, Violation $violation)
    {
        // Make sure this violation belongs to the logged-in student
        if ($violation->student_id !== auth()->id()) {
            abort(403);
        }

        // Only resolved violations can be appealed
        if (
            !in_array($violation->status, [
                'pending_chairman',
                'pending_dean',
                'pending_sao',
            ])
        ) {
            return back()->with('error', 'Only pending violations can be appealed.');
        }

        // Don't allow another pending appeal
        $existingAppeal = Appeal::where('violation_id', $violation->id)
            ->where('status', 'pending')
            ->exists();

        if ($existingAppeal) {
            return back()->with(
                'error',
                'You already have a pending appeal for this violation.'
            );
        }

        $validated = $request->validate([
            'reason' => [
                'required',
                'string',
                'min:20',
                'max:2000',
            ],

            'evidence_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        $evidencePath = null;

        if ($request->hasFile('evidence_image')) {
            $evidencePath = $request
                ->file('evidence_image')
                ->store('appeals', 'supabase');
        }

        Appeal::create([
            'violation_id' => $violation->id,
            'student_id' => auth()->id(),
            'reason' => $validated['reason'],
            'evidence_image' => $evidencePath,
            'status' => 'pending',
        ]);

        $this->notifyAppealReviewers($violation);

        return back()->with(
            'success',
            'Your appeal has been submitted successfully.'
        );
    }
}