<?php

use App\Models\Course;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\SAO\SAOAdminController;
use App\Http\Controllers\SAO\EnrollmentCodeController;
use App\Http\Controllers\Teacher\ReportsController;
use App\Http\Controllers\CSO\ViolationController;

use App\Http\Controllers\Student\ChatbotController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\Student\AppealController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UsersCreationController;
use App\Http\Controllers\Admin\OffensesCreationController;
use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\DatabaseBackupController;
use App\Http\Controllers\Auth\AdminTwoFactorController;
use App\Http\Middleware\EnsureAdminTwoFactorIsVerified;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\Request;


Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/violation', function () {
    return view('ViolationManagement/violation-reporting');
})->middleware(['auth', 'verified', 'role:2,3,5,6,7', EnsureAdminTwoFactorIsVerified::class])
    ->name('ViolationManagement.violation-reporting');

Route::get('/violations/dashboard', [SAOAdminController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:3,6,7', EnsureAdminTwoFactorIsVerified::class])
    ->name('ViolationManagement.dashboard');

// Two-Factor Authentication routes (Roles 3, 4, 6, 7)
Route::middleware(['auth', 'verified', 'role:3,4,6,7'])
    ->prefix('two-factor')
    ->name('admin.2fa.')
    ->group(function () {

        Route::get('/setup', [
            AdminTwoFactorController::class,
            'setup'
        ])->name('setup');

        Route::post('/enable', [
            AdminTwoFactorController::class,
            'enable'
        ])->middleware('throttle:5,1')->name('enable');

        Route::get('/challenge', [
            AdminTwoFactorController::class,
            'challenge'
        ])->name('challenge');

        Route::post('/verify', [
            AdminTwoFactorController::class,
            'verify'
        ])->middleware('throttle:5,1')->name('verify');
    });

Route::middleware(['auth', 'verified', 'role:4', EnsureAdminTwoFactorIsVerified::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/audits', [AuditController::class, 'index'])
            ->name('audits.index');

        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UsersCreationController::class, 'index'])->name('index');
            Route::get('/create', [UsersCreationController::class, 'create']);
            Route::post('/', [UsersCreationController::class, 'store'])->name('store');
            Route::delete('/{user}', [UsersCreationController::class, 'destroy'])->name('destroy');
            Route::put('/{id}', [UsersCreationController::class, 'update'])->name('update');
            Route::post('/{user}/reset-2fa', [UsersCreationController::class, 'resetTwoFactor'])
                ->name('users.reset-2fa');
        });

        Route::prefix('offenses')->name('offenses.')->group(function () {
            Route::get('/', [OffensesCreationController::class, 'index'])->name('index');
            Route::post('create', [OffensesCreationController::class, 'store'])->name('store');
            Route::delete('{offense}', [OffensesCreationController::class, 'destroy'])->name('destroy');
            Route::put('/{id}', [OffensesCreationController::class, 'update'])->name('update');
        });

        Route::get('/backups', [DatabaseBackupController::class, 'index'])
            ->name('backups.index');

        // Generate & Download .dump file
        Route::get('/backups/download', [DatabaseBackupController::class, 'download'])
            ->name('backups.download');

        // Upload & Restore .dump file
        Route::post('/backups/restore', [DatabaseBackupController::class, 'restore'])
            ->name('backups.restore');

        // Enrollment Code Management
        Route::prefix('eligible-students')->name('eligible-students.')->group(function () {
            Route::get('/', [EnrollmentCodeController::class, 'index'])->name('index');

            Route::post('/{eligibleStudent}/generate-code', [EnrollmentCodeController::class, 'generate'])->name('generate');
        });

        Route::post('/eligible-students/import', [EnrollmentCodeController::class, 'import'])
            ->name('eligible-students.import');

        Route::post('/users/{user}/reset-2fa', [UsersCreationController::class, 'resetTwoFactor'])->name('users.reset-2fa');
    });

Route::get('/dashboard', function () {
    return match ((int) Auth::user()->role) {
        7, 6, 3 => redirect()->route('ViolationManagement.dashboard'),
        5, 2 => redirect()->route('ViolationManagement.violation-reporting'),
        4 => redirect()->route('admin.dashboard'),
        1 => app(StudentController::class)->index(),
        default => abort(403, 'Unauthorized Role'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified', EnsureAdminTwoFactorIsVerified::class])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'role:1'])->group(function () {

    Route::post(
        '/student/violations/{violation}/appeal',
        [AppealController::class, 'store']
    )->name('student.violations.appeal');

});

Route::get('/students/search', [StudentController::class, 'search'])
    ->name('students.search')
    ->middleware(['auth', 'verified', 'role:2,3,5,6,7', EnsureAdminTwoFactorIsVerified::class]);

Route::middleware(['auth', 'verified', 'role:2,3,5,6,7', EnsureAdminTwoFactorIsVerified::class])->group(function () {
    Route::post('/violations', [ViolationController::class, 'store'])
        ->name('violations.store');

    Route::get('/violations/records', [ViolationController::class, 'index'])
        ->name('ViolationManagement.violations.index');

    Route::get('/violations/reports', [ReportsController::class, 'index'])
        ->name('ViolationManagement.reports.index');

    Route::get('/my-reports', [ReportsController::class, 'index'])->name('reports.mine');
});

Route::middleware(['auth', 'verified', 'role:3,6,7', EnsureAdminTwoFactorIsVerified::class])->group(function () {
    Route::get('/violations/{violation:uuid}/manage', [ViolationController::class, 'manage'])
        ->name('violations.manage');

    Route::put('/violations/{violation:uuid}/resolve', [ViolationController::class, 'resolve'])
        ->name('violations.resolve');

    Route::put('/violations/{violation:uuid}/dismiss', [ViolationController::class, 'dismiss'])
        ->name('violations.dismiss');

    Route::post('/violations/{violation:uuid}/appeal/approve', [ViolationController::class, 'approveAppeal'])->name('violations.appeal.approve');

    Route::post('/violations/{violation:uuid}/appeal/reject', [ViolationController::class, 'rejectAppeal'])->name('violations.appeal.reject');

    Route::put('/violations/{violation:uuid}/forward', [ViolationController::class, 'forward'] )->name('violations.forward');

});

// SAO Enrollment Code Management
Route::middleware(['auth', 'verified', 'role:3', EnsureAdminTwoFactorIsVerified::class])
    ->prefix('sao/eligible-students')
    ->name('sao.eligible-students.')
    ->group(function () {

        Route::get('/', [
            EnrollmentCodeController::class,
            'index'
        ])->name('index');

        Route::post('/{eligibleStudent}/generate-code', [
            EnrollmentCodeController::class,
            'generate'
        ])->name('generate');

        Route::post('/import', [EnrollmentCodeController::class, 'import'])
            ->name('import');

    });

Route::get('/departments/{department}/courses', function ($departmentId) {

    return Course::where(
        'department_id',
        $departmentId
    )->get();

})->middleware(['auth', 'verified']);

Route::middleware(['auth', 'verified', 'role:1', 'throttle:20,1'])->group(function () {
    Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->name('chatbot.ask');
});

Route::get('/internal/run-violation-reminders', function (Request $request) {

    $secret = config('services.cron.secret');

    abort_unless(
        $secret && hash_equals(
            $secret,
            (string) $request->header('X-Cron-Secret')
        ),
        403
    );

    Artisan::call('violations:send-reminders');

    return response()->json([
        'success' => true,
        'output' => Artisan::output(),
    ]);

});

require __DIR__ . '/auth.php';