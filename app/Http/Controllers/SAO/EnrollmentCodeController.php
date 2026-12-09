<?php

namespace App\Http\Controllers\SAO;

use App\Http\Controllers\Controller;
use App\Models\EligibleStudent;
use App\Models\EnrollmentCodeLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class EnrollmentCodeController extends Controller
{
    /**
     * Display eligible students and code issuance history.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $students = EligibleStudent::query()
            ->with([
                'user',
                'department',
                'course',
                'logs.issuer',
            ])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('student_id', 'ilike', "%{$search}%")
                        ->orWhere('full_name', 'ilike', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('sao.eligible-students.index', compact(
            'students',
            'search'
        ));
    }

    /**
     * Generate or reissue a one-time enrollment code.
     */
    public function generate(EligibleStudent $eligibleStudent)
    {
        $code = Str::upper(Str::random(10));

        DB::transaction(function () use ($eligibleStudent, $code) {

            $student = EligibleStudent::whereKey($eligibleStudent->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($student->claimed_at !== null) {
                abort(403, 'This student has already registered.');
            }

            $action = EnrollmentCodeLog::where(
                'eligible_student_id',
                $student->id
            )->exists() ? 'reissued' : 'generated';

            // Replace the previous code. Its hash is no longer valid.
            $student->update([
                'claim_code_hash' => Hash::make($code),
                'claim_code_expires_at' => now()->addDays(30),
            ]);

            EnrollmentCodeLog::create([
                'eligible_student_id' => $student->id,
                'issued_by' => auth()->id(),
                'action' => $action,
            ]);
        });

        // Show the plaintext code only once to the authorized staff member.
        return back()->with('issued_code', [
            'student_name' => $eligibleStudent->full_name,
            'student_id' => $eligibleStudent->student_id,
            'code' => $code,
        ]);
    }


    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'roster' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $file = $request->file('roster');
        $handle = fopen($file->getRealPath(), 'r');

        if (!$handle) {
            return back()->with('error', 'Unable to read the uploaded CSV file.');
        }

        // Read CSV header.
        $headers = fgetcsv($handle, 0, ',', '"', '\\');

        if (!$headers) {
            fclose($handle);

            return back()->with('error', 'The uploaded CSV file is empty.');
        }

        // Remove BOM and normalize headers.
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

        $headers = array_map(
            fn($header) => strtolower(trim($header)),
            $headers
        );

        $requiredHeaders = [
            'student_id',
            'full_name',
            'department_id',
            'course_id',
            'year_level',
        ];

        if (
            count($headers) !== count(array_unique($headers)) ||
            array_diff($requiredHeaders, $headers)
        ) {
            fclose($handle);

            return back()->with(
                'error',
                'Invalid CSV headers. Required columns: ' .
                implode(', ', $requiredHeaders)
            );
        }

        $imported = 0;
        $skipped = 0;
        $errors = [];
        $seenStudentIds = [];

        $rowNumber = 1;

        while (($row = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {

            $rowNumber++;

            // Skip completely empty rows.
            if (
                count(array_filter(
                    $row,
                    fn($value) => trim((string) $value) !== ''
                )) === 0
            ) {
                continue;
            }

            // Check if the number of columns matches the header.
            if (count($row) !== count($headers)) {
                $errors[] = "Row {$rowNumber}: Incorrect number of columns.";
                continue;
            }

            $record = array_combine($headers, array_map(
                fn($value) => trim((string) $value),
                $row
            ));

            $studentId = $record['student_id'];

            // Prevent duplicate IDs within the uploaded CSV.
            if (isset($seenStudentIds[$studentId])) {
                $skipped++;
                continue;
            }

            $seenStudentIds[$studentId] = true;

            // Never overwrite existing eligible student records.
            // This also protects students who have already registered.
            if (EligibleStudent::where('student_id', $studentId)->exists()) {
                $skipped++;
                continue;
            }

            // Validate the individual CSV record.
            $validator = Validator::make($record, [
                'student_id' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'full_name' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'department_id' => [
                    'required',
                    'integer',
                    Rule::exists('departments', 'id'),
                ],

                'course_id' => [
                    'required',
                    'integer',
                    Rule::exists('courses', 'id')
                        ->where('department_id', $record['department_id'] ?? null),
                ],

                'year_level' => [
                    'required',
                    Rule::in(['1', '2', '3', '4']),
                ],
            ]);

            if ($validator->fails()) {
                $errors[] = "Row {$rowNumber} ({$studentId}): " .
                    implode(' ', $validator->errors()->all());

                continue;
            }

            try {
                DB::transaction(function () use ($record) {

                    EligibleStudent::create([
                        'student_id' => $record['student_id'],
                        'full_name' => $record['full_name'],
                        'department_id' => $record['department_id'],
                        'course_id' => $record['course_id'],
                        'year_level' => $record['year_level'],

                        // Generate an inaccessible placeholder hash.
                        // SAO will generate the actual code later.
                        'claim_code_hash' => Hash::make(Str::random(64)),

                        'claim_code_expires_at' => null,
                        'claimed_at' => null,
                        'user_id' => null,
                    ]);

                });

                $imported++;

            } catch (\Illuminate\Database\QueryException $e) {

                // Protect against a duplicate ID inserted concurrently.
                if (EligibleStudent::where('student_id', $studentId)->exists()) {
                    $skipped++;
                } else {
                    $errors[] = "Row {$rowNumber} ({$studentId}): Unable to import record.";
                }
            }
        }

        fclose($handle);

        return back()->with('import_summary', [
            'imported' => $imported,
            'skipped' => $skipped,
            'error_count' => count($errors),
            'errors' => array_slice($errors, 0, 50),
        ]);
    }

}
