<?php

namespace App\Http\Controllers\CSO;

use App\Events\ViolationUpdated;
use App\Notifications\ViolationAssigned;
use App\Http\Controllers\Controller;
use App\Models\Violation;
use Illuminate\Http\Request;
use Illuminate\Support\Number;
use App\Models\User;
use \App\Models\Offense;

class ViolationController extends Controller
{

    private function getUserOffice(): string
    {
        return match ((int) auth()->user()->role) {
            7 => 'dean',
            6 => 'chairman',
            3 => 'sao',
            default => abort(403, 'Unauthorized access.'),
        };
    }

    private function getPendingStatus(): string
    {
        return match ($this->getUserOffice()) {
            'chairman' => 'pending_chairman',
            'dean' => 'pending_dean',
            'sao' => 'pending_sao',
        };
    }

    protected function safeBroadcastViolation(Violation $violation, string $office, string $action): void
    {
        try {
            ViolationUpdated::dispatch($violation, $office, $action);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Reverb broadcast failed ({$action})", [
                'violation_id' => $violation->id,
                'error' => $e->getMessage(),
            ]);
        }
    }


    public function index()
    {
        $office = $this->getUserOffice();
        $pendingStatus = $this->getPendingStatus();

        $user = auth()->user();

        $departmentId = $user->department_id;
        $courseId = $user->course_id;

        $filterByDepartment = in_array(
            $office,
            ['dean', 'chairman'],
            true
        );

        // Dean and Chairman must have an assigned department.
        if ($filterByDepartment && !$departmentId) {
            abort(403, 'Your account has no assigned department.');
        }

        // Chairman must also have an assigned course.
        if ($office === 'chairman' && !$courseId) {
            abort(403, 'Your account has no assigned course.');
        }

        // Reusable department and course filtering.
        $applyAccessFilters = function ($query) use ($office, $departmentId, $courseId) {
            $query->when(
                in_array($office, ['dean', 'chairman'], true),
                fn($q) => $q->where('violations.department_id', $departmentId)
            );

            // Only Chairman is restricted to their assigned course.
            $query->when(
                $office === 'chairman',
                fn($q) => $q->whereHas('student', function ($studentQuery) use ($courseId) {
                    $studentQuery->where('course_id', $courseId);
                })
            );

            return $query;
        };

        // Total violations.
        $totalViolations = $applyAccessFilters(Violation::query())
            ->where(function ($query) use ($pendingStatus, $office) {
                $query->where('status', $pendingStatus)
                    ->orWhere(function ($query) use ($office) {
                        $query->whereIn('status', ['dismissed', 'resolved'])
                            ->where('resolved_by', $office);
                    });
            })
            ->count();

        // Pending violations.
        $pendingReview = $applyAccessFilters(Violation::query())
            ->where('status', $pendingStatus)
            ->count();

        // Serious and Very Serious pending violations.
        $majorIncidents = $applyAccessFilters(Violation::query())
            ->whereHas('offense', function ($query) {
                $query->whereIn('category', ['Serious', 'Very Serious']);
            })
            ->where('status', $pendingStatus)
            ->count();

        return view('ViolationManagement.violations', compact(
            'totalViolations',
            'pendingReview',
            'majorIncidents'
        ));
    }



    public function store(Request $request)
    {

        $user = auth()->user();

        $status = match ((int) $user->role) {
            2, 3, 7 => 'pending_sao',
            5 => 'pending_chairman',
            6 => 'pending_dean',


            default => throw new \Exception('Unauthorized role to report a violation.'),
        };

        $request->validate([
            'student_id' => 'required|exists:users,id',
            'offense_id' => 'required|exists:offenses,id',
            'description' => 'required|string',
            'evidence_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $student = User::findOrFail($request->student_id);
        $offense = Offense::findOrFail($request->offense_id);

        $alreadyReported = Violation::where('student_id', $student->id)
            ->where('offense_id', $request->offense_id)
            ->whereDate('created_at', today())
            ->whereIn('status', ['pending_chairman', 'pending_sao', 'pending_dean', 'resolved'])
            ->exists();

        if ($alreadyReported) {
            return back()
                ->withInput()
                ->withErrors([
                    'offense_id' => "{$student->name} has already been reported for this offense today.",
                ]);
        }

        $imagePath = null;

        if ($request->hasFile('evidence_image')) {
            $imagePath = $request
                ->file('evidence_image')
                ->store('evidence', 'supabase');
        }

        // $previousViolations = Violation::where('student_id', $student->id)
        //     ->where('offense_id', $offense->id)
        //     ->whereIn('status', ['pending_chairman', 'pending_sao', 'pending_dean', 'resolved'])
        //     ->count();

        // $offenseNumber = $previousViolations + 1;
        // $penaltyLevel = min($offenseNumber, 3);

        // $penalty = $offense->penalties()
        //     ->where('level', $penaltyLevel)
        //     ->first();

        $violation = Violation::create([
            'student_id' => $student->id,
            'cso_id' => auth()->id(),
            'department_id' => $student->department_id,
            'offense_id' => $request->offense_id,
            // 'penalty_id' => $penalty?->id,
            'description' => $request->description,
            'evidence_image' => $imagePath,
            'status' => $status,
        ]);

        $office = $this->officeForStatus($status);

        $this->notifyOffice($office, $violation, 'reported');

        $this->safeBroadcastViolation($violation, $office, 'reported');

        return back()->with(
            'status',
            'Violation has been recorded successfully.'
        );
    }

    public function forward(Violation $violation)
    {
        $user = auth()->user();

        if (
            $user->role == 6 &&
            $violation->status === 'pending_chairman'
        ) {
            $violation->update([
                'status' => 'pending_dean',
            ]);

            $this->notifyOffice('dean', $violation, 'forwarded');

            $this->safeBroadcastViolation($violation, 'dean', 'forwarded');

            return redirect()
                ->route('ViolationManagement.violations.index')
                ->with('success', 'Violation successfully forwarded to the Dean.');
        }

        // Dean: pending_dean → pending_sao
        if (
            $user->role == 7 &&
            $violation->status === 'pending_dean'
        ) {
            $violation->update([
                'status' => 'pending_sao',
            ]);

            $this->notifyOffice('sao', $violation, 'forwarded');

            $this->safeBroadcastViolation($violation, 'sao', 'reported');

            return redirect()
                ->route('ViolationManagement.violations.index')
                ->with('success', 'Violation successfully forwarded to the SAO.');
        }

        abort(403, 'You are not authorized to forward this violation.');
    }

    private function authorizeViolationManagement(Violation $violation, bool $allowProcessed = false)
    {
        $user = auth()->user();
        $role = (int) $user->role;

        // 1. Pending violations: only the currently assigned office role can access.
        $allowedRole = match ($violation->status) {
            'pending_chairman' => 6,
            'pending_dean' => 7,
            'pending_sao' => 3,
            default => null,
        };

        if ($allowedRole !== null && $role === $allowedRole) {
            return null;
        }

        // 2. Processed violations (resolved / dismissed): allow read-only viewing on manage().
        if ($allowProcessed && in_array($violation->status, ['resolved', 'dismissed'], true)) {
            $office = match ($role) {
                7 => 'dean',
                6 => 'chairman',
                3 => 'sao',
                default => null,
            };

            $hasScopeAccess = match ($office) {
                'sao' => true,
                'dean' => $user->department_id && (int) $violation->department_id === (int) $user->department_id,
                'chairman' => $user->department_id
                    && $user->course_id
                    && (int) $violation->department_id === (int) $user->department_id
                    && (int) $violation->student?->course_id === (int) $user->course_id,
                default => false,
            };

            if ($hasScopeAccess) {
                return null;
            }
        }

        return redirect()
            ->route('ViolationManagement.dashboard')
            ->with('access_denied', 'You are not authorized to manage this violation.');
    }

    public function manage(Violation $violation)
    {
        if ($redirect = $this->authorizeViolationManagement($violation, allowProcessed: true)) {
            return $redirect;
        }

        $violation->load([
            'student',
            'offense.penalties',
            'department',
            'student.course',
            'cso',
            'penalty',
            'appeals.student',
            'appeals.reviewer'
        ]);

        $previousViolations = Violation::where('student_id', $violation->student_id)
            ->where('offense_id', $violation->offense_id)
            ->where('id', '!=', $violation->id)
            ->where('status', 'resolved')
            ->count();

        $offenseNumber = $previousViolations + 1;

        $penaltyLevel = min($offenseNumber, 3);

        $recommendedPenalty = $violation->offense
            ->penalties()
            ->where('level', $penaltyLevel)
            ->first();

        $latestAppeal = $violation->appeals
            ->sortByDesc('created_at')
            ->first();

        return view('ViolationManagement.manage', compact(
            'violation',
            'offenseNumber',
            'recommendedPenalty',
            'latestAppeal'
        ));
    }

    public function resolve(Request $request, Violation $violation)
    {

        if ($violation->appeals()->where('status', 'pending')->exists()) {
            return back()->withErrors([
                'appeal' => 'Please review the pending student appeal before processing this violation.',
            ]);
        }

        if ($redirect = $this->authorizeViolationManagement($violation)) {
            return $redirect;
        }
        $office = $this->getUserOffice();

        // if ($violation->status !== 'pending_sao') {
        //     return back()->withErrors([
        //         'violation' => 'This violation is not currently awaiting SAO review.',
        //     ]);
        // }
        $expectedStatus = $this->getPendingStatus();

        if ($violation->status !== $expectedStatus) {
            return back()->withErrors([
                'violation' => 'This violation is not currently assigned to your office.',
            ]);
        }

        $validated = $request->validate([
            'resolution_notes' => [
                'required',
                'string',
                'max:1000'
            ],
        ]);

        $previousViolations = Violation::where('student_id', $violation->student_id)
            ->where('offense_id', $violation->offense_id)
            ->where('id', '!=', $violation->id)
            ->where('status', 'resolved')
            ->count();

        $offenseNumber = $previousViolations + 1;

        $penaltyLevel = min($offenseNumber, 3);

        $penalty = $violation->offense
            ->penalties()
            ->where('level', $penaltyLevel)
            ->first();

        if (!$penalty) {
            return back()
                ->withInput()
                ->withErrors([
                    'penalty' => "No penalty has been configured for {$penaltyLevel} offense."
                ]);
        } // can be removed

        $violation->update([
            'status' => 'resolved',
            'resolved_by' => $office,
            'penalty_id' => $penalty->id,
            'resolution_notes' => $validated['resolution_notes'],
            'resolved_at' => now(),
        ]);

        $this->safeBroadcastViolation($violation, $office, 'updated');

        return back()->with(
            'success',
            'Violation resolved successfully as ' . Number::ordinal($offenseNumber) . ' offense.'
        );
    }


    public function dismiss(Request $request, Violation $violation)
    {

        if ($violation->appeals()->where('status', 'pending')->exists()) {
            return back()->withErrors([
                'appeal' => 'Please review the pending student appeal before processing this violation.',
            ]);
        }

        if ($redirect = $this->authorizeViolationManagement($violation)) {
            return $redirect;
        }

        $office = $this->getUserOffice();
        $expectedStatus = $this->getPendingStatus();

        if ($violation->status !== $expectedStatus) {
            return back()->withErrors([
                'violation' => 'This violation has already been processed.',
            ]);
        }

        $validated = $request->validate([
            'dismissal_reason' => [
                'required',
                'string',
                'max:1000'
            ],
        ]);

        $violation->update([
            'status' => 'dismissed',
            'resolved_by' => $office,
            'penalty_id' => null,
            'resolution_notes' => $validated['dismissal_reason'],
            'resolved_at' => now(),
        ]);

        $this->safeBroadcastViolation($violation, $office, 'updated');

        return back()->with('success', 'Violation has been dismissed.');
    }


    public function approveAppeal(Request $request, Violation $violation)
    {
        // Verify that the current user is the assigned reviewer.
        if ($redirect = $this->authorizeViolationManagement($violation)) {
            return $redirect;
        }

        $office = $this->getUserOffice();

        $validated = $request->validate([
            'sao_response' => 'required|string|max:1000',
        ]);

        $appeal = $violation->appeals()
            ->where('status', 'pending')
            ->latest()
            ->first();

        if (!$appeal) {
            return back()->withErrors([
                'appeal' => 'There is no pending appeal to approve.',
            ]);
        }

        // Update the appeal and automatically dismiss the violation.
        \Illuminate\Support\Facades\DB::transaction(function () use ($appeal, $violation, $validated, $office) {
            $appeal->update([
                'status' => 'approved',
                'sao_response' => $validated['sao_response'],
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);

            $violation->update([
                'status' => 'dismissed',
                'resolved_by' => $office,
                'penalty_id' => null,
                'resolution_notes' => $validated['sao_response'],
                'resolved_at' => now(),
            ]);
        });

        $this->safeBroadcastViolation(
            $violation,
            $office,
            'appeal_approved'
        );

        return back()->with(
            'success',
            'Student appeal has been accepted. The violation has automatically been dismissed.'
        );
    }


    public function rejectAppeal(Request $request, Violation $violation)
    {
        // Only SAO can review appeals.
        abort_unless((int) auth()->user()->role === 3, 403);

        if ($redirect = $this->authorizeViolationManagement($violation)) {
            return $redirect;
        }

        $validated = $request->validate([
            'sao_response' => 'required|string|max:1000',
        ]);

        $appeal = $violation->appeals()
            ->where('status', 'pending')
            ->latest()
            ->first();

        if (!$appeal) {
            return back()->withErrors([
                'appeal' => 'There is no pending appeal to reject.',
            ]);
        }

        $appeal->update([
            'status' => 'denied',
            'sao_response' => $validated['sao_response'],
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        $this->safeBroadcastViolation($violation, 'sao', 'appeal_rejected');

        return back()->with('success', 'Student appeal has been rejected.');
    }

    private function officeForStatus(string $status): string
    {
        return match ($status) {
            'pending_chairman' => 'chairman',
            'pending_dean' => 'dean',
            'pending_sao' => 'sao',
            default => throw new \InvalidArgumentException(
                "Unknown violation status: {$status}"
            ),
        };
    }

    private function notifyOffice(
        string $office,
        Violation $violation,
        string $action
    ): void {
        $violation->loadMissing('student');

        $role = match ($office) {
            'dean' => 7,
            'chairman' => 6,
            'sao' => 3,
            default => null,
        };

        if ($role === null) {
            return;
        }

        $users = User::where('role', $role);

        // Dean: only users assigned to the violation's department.
        // Chairman: also restricted to the student's course/program.
        if (in_array($office, ['chairman', 'dean'], true)) {
            $users->where(
                'department_id',
                $violation->department_id
            );
        }

        if ($office === 'chairman') {
            $courseId = $violation->student?->course_id;

            // Do not send a Chairman notification if the student
            // has no assigned course/program.
            if (!$courseId) {
                return;
            }

            $users->where('course_id', $courseId);
        }

        // SAO receives notifications across all departments.
        $users->get()->each(function ($user) use ($violation, $action) {
            try {
                $user->notify(
                    new ViolationAssigned(
                        $violation,
                        $action
                    )
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Failed to send ViolationAssigned notification (Reverb/Mail may be offline).', [
                    'user_id' => $user->id,
                    'violation_id' => $violation->id,
                    'error' => $e->getMessage(),
                ]);
            }
        });
    }

}