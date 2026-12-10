<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Models\EligibleStudent;
use Illuminate\Http\JsonResponse;


class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     * (Departments and courses are supplied by a view composer, see AppServiceProvider.)
     */
    public function create(): View
    {
        return view('auth.register');
    }

    public function preview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_number' => ['required', 'string'],
            'claim_code' => ['required', 'string', 'size:10'],
        ]);

        $student = EligibleStudent::with(['department', 'course'])
            ->where('student_id', $validated['id_number'])
            ->first();

        if (
            !$student ||
            $student->claimed_at !== null ||
            !$student->claim_code_expires_at ||
            $student->claim_code_expires_at->isPast() ||
            !Hash::check(
                strtoupper(trim($validated['claim_code'])),
                $student->claim_code_hash
            )
        ) {
            return response()->json([
                'message' => 'Invalid student ID or enrollment code. Please check your details.',
            ], 422);
        }

        return response()->json([
            'name' => $student->full_name,
            'id_number' => $student->student_id,
            'department' => $student->department->name ?? 'N/A',
            'course' => $student->course->name ?? 'N/A',
            'year_level' => $student->year_level ?? 'N/A',
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_number' => [
                'required',
                'string',
                'max:255',
                'unique:users,id_number',
            ],

            'claim_code' => [
                'required',
                'string',
                'size:10',
            ],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        $user = DB::transaction(function () use ($validated) {

            // Find and lock the official student record.
            $student = EligibleStudent::where(
                'student_id',
                $validated['id_number']
            )
                ->lockForUpdate()
                ->first();

            if (!$student) {
                throw ValidationException::withMessages([
                    'id_number' => 'Student record not found. Please contact SAO.',
                ]);
            }

            // Prevent duplicate registration.
            if ($student->claimed_at !== null) {
                throw ValidationException::withMessages([
                    'id_number' => 'This student record has already been registered.',
                ]);
            }

            // Check verification code expiration.
            if (
                $student->claim_code_expires_at &&
                $student->claim_code_expires_at->isPast()
            ) {
                throw ValidationException::withMessages([
                    'claim_code' => 'Your verification code has expired. Please contact SAO.',
                ]);
            }

            // Verify the submitted code against its stored hash.
            if (
                !Hash::check(
                    strtoupper(trim($validated['claim_code'])),
                    $student->claim_code_hash
                )
            ) {
                throw ValidationException::withMessages([
                    'claim_code' => 'Invalid enrollment verification code.',
                ]);
            }

            // Create the account using official student information.
            $user = new User([
                'name' => $student->full_name,
                'id_number' => $student->student_id,
                'email' => $validated['email'],
                'department_id' => $student->department_id,
                'course_id' => $student->course_id,
                'year_level' => $student->year_level,
                'password' => Hash::make($validated['password']),
            ]);

            // Public registration is always for students.
            $user->role = 1;
            $user->save();

            // Mark the official student record as registered.
            $student->update([
                'claimed_at' => now(),
                'user_id' => $user->id,
            ]);

            return $user;
        });

        event(new Registered($user));

        $request->session()->put(
            'verification_resend_available_at',
            now()->addSeconds(60)->timestamp
        );

        Auth::login($user);

        return redirect()->route('verification.notice');
    }
}