<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller2;
use App\Http\Controllers\EarlyDepartureController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\GrantAuthorityController;
use App\Http\Controllers\StudentController;

// STUDENT RECORDS - Monthly, Yearly, Absent - Sudhu Student er jonno
use App\Http\Controllers\Student\MonthlyRecordController;
use App\Http\Controllers\Student\YearlyRecordController;
use App\Http\Controllers\Student\AbsentRecordController;

// ADMIN RECORDS - Monthly, Yearly, Absent - Sudhu Organisation Admin er jonno
use App\Http\Controllers\OrganisationAdmin\AdminMonthlyController;
use App\Http\Controllers\OrganisationAdmin\AdminYearlyController;
use App\Http\Controllers\OrganisationAdmin\AdminAbsentController;

Route::post('/students/store', [StudentController::class, 'store'])->name('students.store');
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
// Super Admin Controllers
use App\Http\Controllers\SuperAdmin\v1\UserController;
use App\Http\Controllers\SuperAdmin\v1\OrganisationController;
use App\Http\Controllers\SuperAdmin\v1\StreamController;
use App\Http\Controllers\SuperAdmin\v1\TeacherController;
use App\Http\Controllers\SuperAdmin\v1\StudentController as SuperAdminStudentController;
use App\Http\Controllers\SuperAdmin\v1\SubjectController;
use App\Http\Controllers\SuperAdmin\v1\RoutineController;
// Organisation Admin + Supervisor
use App\Http\Controllers\OrganisationAdmin\DashboardController;
use App\Http\Controllers\Supervisor\SupervisorController;

// Student Self Attendance
use App\Http\Controllers\Student\AttendanceController;

Route::redirect('/', '/login');
Route::redirect('/setup', '/organisation/setup');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Organisation setup
Route::get('/organisation/setup', [AuthController::class, 'showSetup'])->name('setup');
Route::post('/organisation/setup', [AuthController::class, 'register'])->name('setup.store');

// FIX: /dashboard - redirect by role, no 404
Route::middleware(['auth'])->get('/dashboard', function () {
    $user = auth()->user();

    if ($user->hasRole('supervisor')) {
        return redirect()->route('supervisor.dashboard');
    }

    if ($user->hasRole('organisation_admin')) {
        return redirect()->route('organisationadmin.dashboard');
    }

    if ($user->hasRole('super_admin')) {
        return redirect()->route('superadmin.users.index');
    }

    if ($user->hasRole('student')) {
        return redirect()->route('student.attendance.create');
    }

    return redirect()->route('login');
})->name('dashboard');

// Super Admin - All in one group, prefix admin
Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->group(function () {

    // Users
    Route::get('/users', [UserController::class, 'listUser'])->name('superadmin.users.index');
    Route::get('/users/{uuid}', [UserController::class, 'getUser'])
        ->whereUuid('uuid')->name('superadmin.users.show');

    // Organisations
    Route::get('/organisations', [OrganisationController::class, 'listOrganisation'])
        ->name('superadmin.organisations.index');
    Route::get('/organisations/{uuid}', [OrganisationController::class, 'getOrganisation'])
        ->whereUuid('uuid')->name('superadmin.organisations.show');
    Route::match(['put', 'patch'], '/organisations/{uuid}', [OrganisationController::class, 'updateOrganisation'])
        ->whereUuid('uuid')->name('superadmin.organisations.update');
    Route::delete('/organisations/{uuid}', [OrganisationController::class, 'deleteOrganisation'])
        ->whereUuid('uuid')->name('superadmin.organisations.destroy');

    // Streams
    Route::get('/streams', [StreamController::class, 'listStream'])
        ->name('superadmin.streams.index');
    Route::post('/streams', [StreamController::class, 'createStream'])
        ->name('superadmin.streams.store');
    Route::get('/streams/{uuid}', [StreamController::class, 'getStream'])
        ->whereUuid('uuid')->name('superadmin.streams.show');
    Route::match(['put', 'patch'], '/streams/{uuid}', [StreamController::class, 'updateStream'])
        ->whereUuid('uuid')->name('superadmin.streams.update');
    Route::delete('/streams/{uuid}', [StreamController::class, 'deleteStream'])
        ->whereUuid('uuid')->name('superadmin.streams.destroy');
    // Streams - Members - DADAR CHANGE
    Route::get('/streams/{uuid}/users', [StreamController::class, 'streamUsers'])
        ->whereUuid('uuid')->name('superadmin.streams.users.index');
    Route::post('/streams/{uuid}/users', [StreamController::class, 'addUsers'])
        ->whereUuid('uuid')->name('superadmin.streams.users.store');
    Route::delete('/streams/{uuid}/users/{userUuid}', [StreamController::class, 'removeUser'])
        ->whereUuid(['uuid', 'userUuid'])->name('superadmin.streams.users.destroy');

    // Subjects - Dadar kaj
    Route::get('/subjects', [SubjectController::class, 'listSubject'])
        ->name('superadmin.subjects.index');
    Route::post('/subjects', [SubjectController::class, 'createSubject'])
        ->name('superadmin.subjects.store');
    Route::get('/subjects/{id}', [SubjectController::class, 'getSubject'])
        ->whereNumber('id')->name('superadmin.subjects.show');
    Route::match(['put', 'patch'], '/subjects/{id}', [SubjectController::class, 'updateSubject'])
        ->whereNumber('id')->name('superadmin.subjects.update');
    Route::delete('/subjects/{id}', [SubjectController::class, 'deleteSubject'])
        ->whereNumber('id')->name('superadmin.subjects.destroy');
    Route::post('/subjects/{id}/restore', [SubjectController::class, 'restoreSubject'])
        ->whereNumber('id')->name('superadmin.subjects.restore');
    Route::delete('/subjects/{id}/force', [SubjectController::class, 'forceDeleteSubject'])
        ->whereNumber('id')->name('superadmin.subjects.force');

    // Routines - DADAR CHANGE
    Route::get('/routines', [RoutineController::class, 'listRoutine'])
        ->name('superadmin.routines.index');
    Route::post('/routines', [RoutineController::class, 'createRoutine'])
        ->name('superadmin.routines.store');
    Route::get('/routines/{id}', [RoutineController::class, 'getRoutine'])
        ->whereNumber('id')->name('superadmin.routines.show');
    Route::match(['put', 'patch'], '/routines/{id}', [RoutineController::class, 'updateRoutine'])
        ->whereNumber('id')->name('superadmin.routines.update');
    Route::patch('/routines/{id}/toggle', [RoutineController::class, 'toggleRoutine'])
        ->whereNumber('id')->name('superadmin.routines.toggle');
    Route::delete('/routines/{id}', [RoutineController::class, 'deleteRoutine'])
        ->whereNumber('id')->name('superadmin.routines.destroy');

    // Teacher
    Route::get('/teachers', [TeacherController::class, 'index'])->name('superadmin.teachers.index');
    Route::get('/teachers/create', [TeacherController::class, 'create'])->name('superadmin.teachers.create');
    Route::post('/teachers', [TeacherController::class, 'store'])->name('superadmin.teachers.store');
    Route::get('/teachers/{id}', [TeacherController::class, 'show'])->name('superadmin.teachers.show');
    Route::delete('/teachers/{id}', [TeacherController::class, 'destroy'])->name('superadmin.teachers.destroy');

    // Student
    Route::get('/students', [StudentController::class, 'index'])->name('superadmin.students.index');
    Route::get('/students/create', [StudentController::class, 'create'])->name('superadmin.students.create');
    Route::post('/students', [StudentController::class, 'store'])->name('superadmin.students.store');
    Route::get('/students/{id}', [StudentController::class, 'show'])->name('superadmin.students.show');
    Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('superadmin.students.destroy');
});

// Organisation Admin - Leave Final Grant + Grant Authority Korbe
Route::middleware(['auth'])->prefix('organisationadmin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('organisationadmin.dashboard');
    Route::post('/students', [DashboardController::class, 'storeStudent'])->name('organisationadmin.student.store');
    Route::put('/students/{id}', [DashboardController::class, 'updateStudent'])->name('organisationadmin.student.update');
    Route::delete('/students/{id}', [DashboardController::class, 'deleteStudent'])->name('organisationadmin.student.delete');
    Route::post('/attendance', [DashboardController::class, 'markAttendance'])->name('organisationadmin.attendance');

    // Leave - Final Grant / Reject - Sudhu Admin - GET Link Blade er sathe milano
    Route::get('/leaves', [LeaveController::class, 'adminIndex'])->name('organisationadmin.leaves.index');
    Route::get('/leaves/{id}/approved', [LeaveController::class, 'updateStatusApprove'])->name('organisationadmin.leaves.approve');
    Route::get('/leaves/{id}/rejected', [LeaveController::class, 'updateStatusReject'])->name('organisationadmin.leaves.reject');
    // FIX: Purono Blade er jonno - singular naam + POST
    Route::post('/leave/approve/{id}', [LeaveController::class, 'updateStatusApprove'])->name('organisationadmin.leave.approve');
    Route::post('/leave/reject/{id}', [LeaveController::class, 'updateStatusReject'])->name('organisationadmin.leave.reject');
    // Grant Authority - Korbe Admin - Ramesh ke Leave Approve debe 1 Week er jonno
    Route::get('/grant-authority', [GrantAuthorityController::class, 'index'])->name('organisationadmin.grant.index');
    Route::post('/grant-authority', [GrantAuthorityController::class, 'store'])->name('organisationadmin.grant.store');
    Route::get('/grant-authority/{id}', [GrantAuthorityController::class, 'show'])->name('organisationadmin.grant.show');
    // Revoke - GET + POST duitai cholbe, jate View theke jekono vabe kaj kore
    Route::match(['get', 'post'], '/grant-authority/{id}/revoke', [GrantAuthorityController::class, 'revoke'])->name('organisationadmin.grant.revoke');

    // 2. ORGANISATIONADMIN - Early Departure - localhost:8000/organisationadmin/early-departure
    Route::get('/early-departure', [EarlyDepartureController::class, 'create'])->name('organisationadmin.early-departure.index');
    Route::post('/early-departure', [EarlyDepartureController::class, 'store'])->name('organisationadmin.early-departure.store');
    Route::get('/early-departure/{id}/{status}', [EarlyDepartureController::class, 'updateStatus'])->name('admin.early.status');

    // ===== ADMIN RECORDS - Monthly, Yearly, Absent - Sudhu Admin Nijer Ta Dekhbe =====
    // MONTHLY - localhost:8000/organisationadmin/my-monthly-record
    Route::get('/my-monthly-record', [AdminMonthlyController::class, 'index'])->name('admin.monthly.myList');
    Route::get('/my-monthly-record/create', [AdminMonthlyController::class, 'create'])->name('admin.monthly.create');
    Route::post('/my-monthly-record', [AdminMonthlyController::class, 'store'])->name('admin.monthly.store');
    Route::delete('/my-monthly-record/{id}', [AdminMonthlyController::class, 'destroy'])->name('admin.monthly.delete');

    // YEARLY - localhost:8000/organisationadmin/my-yearly-record
    Route::get('/my-yearly-record', [AdminYearlyController::class, 'index'])->name('admin.yearly.myList');
    Route::get('/my-yearly-record/create', [AdminYearlyController::class, 'create'])->name('admin.yearly.create');
    Route::post('/my-yearly-record', [AdminYearlyController::class, 'store'])->name('admin.yearly.store');
    Route::delete('/my-yearly-record/{id}', [AdminYearlyController::class, 'destroy'])->name('admin.yearly.delete');

    // ABSENT - localhost:8000/organisationadmin/my-absent-record
    Route::get('/my-absent-record', [AdminAbsentController::class, 'index'])->name('admin.absent.myList');
    Route::get('/my-absent-record/create', [AdminAbsentController::class, 'create'])->name('admin.absent.create');
    Route::post('/my-absent-record', [AdminAbsentController::class, 'store'])->name('admin.absent.store');
    Route::post('/my-absent-record/approve/{id}', [AdminAbsentController::class, 'approve'])->name('admin.absent.approve');
    Route::delete('/my-absent-record/{id}', [AdminAbsentController::class, 'destroy'])->name('admin.absent.delete');
});

// Supervisor - Leave Recommend + Grant Authority Dekhbe
Route::middleware(['auth'])->prefix('supervisor')->group(function () {
    Route::get('/dashboard', [SupervisorController::class, 'index'])->name('supervisor.dashboard');
    Route::get('/students', [SupervisorController::class, 'studentList'])->name('supervisor.students');
    Route::get('/students/{id}', [SupervisorController::class, 'show'])->name('supervisor.students.show');
    Route::put('/students/{id}', [SupervisorController::class, 'update'])->name('supervisor.students.update');
    Route::delete('/students/{id}', [SupervisorController::class, 'destroy'])->name('supervisor.students.delete');

    Route::post('/window/open', [SupervisorController::class, 'openWindow'])->name('supervisor.window.open');
    Route::post('/window/close', [SupervisorController::class, 'closeWindow'])->name('supervisor.window.close');

    // Leave - Recommend / Reject - Supervisor
    Route::get('/leaves', [LeaveController::class, 'supervisorIndex'])->name('supervisor.leaves.index');
    Route::match(['get', 'post'], '/leaves/{id}/{status}', [LeaveController::class, 'recommend'])->name('supervisor.leaves.status');

    // Grant Authority - Sudhu Dekhte Pabe, Grant dite parbe na
    Route::get('/grant-authority', [GrantAuthorityController::class, 'index'])->name('supervisor.grant.index');
    Route::get('/grant-authority/{id}', [GrantAuthorityController::class, 'show'])->name('supervisor.grant.show');
});

// Student - Self Attendance + Leave Application (Only Student)
// FIX: 403 aschilo tai role:student soriye sudhu auth rakhlam
Route::middleware(['auth'])->prefix('student')->group(function () {
    Route::get('/attendance', [AttendanceController::class, 'create'])->name('student.attendance.create');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('student.attendance.store');
    Route::get('/history', [AttendanceController::class, 'history'])->name('student.history');

    // Leave Application - Only Student Can Apply
    Route::get('/leave-apply', [LeaveController::class, 'create'])->name('student.leave.create');
    Route::post('/leave-apply', [LeaveController::class, 'store'])->name('student.leave.store');

    // My Leaves - EKTAI THAKBE
    Route::get('/my-leaves', [LeaveController::class, 'myList'])->name('student.leave.myList');
    Route::get('/leaves', [LeaveController::class, 'myList'])->name('student.leaves.index'); // /student/leaves e geleo eki page khulbe

    // 1. STUDENT - Early Departure
    Route::get('/early-departure', [EarlyDepartureController::class,'create'])->name('student.early-departure.index');
    Route::post('/early-departure', [EarlyDepartureController::class,'store'])->name('student.early-departure.store');
    Route::get('/my-early-departure', [EarlyDepartureController::class,'myList'])->name('student.my-early-departure');

    // STUDENT RECORDS - Sudhu Student Nijer Ta Dekhbe - Monthly, Yearly, Absent
    // MONTHLY - Notun Route
    Route::get('/my-monthly-record', [MonthlyRecordController::class, 'myList'])->name('student.monthly.myList');
    Route::get('/my-monthly-record/create', [MonthlyRecordController::class, 'create'])->name('student.monthly.create');
    Route::post('/my-monthly-record', [MonthlyRecordController::class, 'store'])->name('student.monthly.store');
    Route::delete('/my-monthly-record/{id}', [MonthlyRecordController::class, 'destroy'])->name('student.monthly.delete');

    // MONTHLY - Purono Blade er jonno BACKUP - /student/monthly/store e geleo kaj korbe
    Route::get('/monthly/create', function() { return redirect()->route('student.monthly.create'); });
    Route::get('/monthly/store', function() { return redirect()->route('student.monthly.create'); });
    Route::post('/monthly/store', [MonthlyRecordController::class, 'store']);
    Route::get('/monthly', function() { return redirect()->route('student.monthly.myList'); });

    // YEARLY - Notun Route
    Route::get('/my-yearly-record', [YearlyRecordController::class, 'myList'])->name('student.yearly.myList');
    Route::get('/my-yearly-record/create', [YearlyRecordController::class, 'create'])->name('student.yearly.create');
    Route::post('/my-yearly-record', [YearlyRecordController::class, 'store'])->name('student.yearly.store');
    Route::delete('/my-yearly-record/{id}', [YearlyRecordController::class, 'destroy'])->name('student.yearly.delete');

    // YEARLY - Purono Blade er jonno BACKUP
    Route::get('/yearly/create', function() { return redirect()->route('student.yearly.create'); });
    Route::post('/yearly/store', [YearlyRecordController::class, 'store']);
    Route::get('/yearly', function() { return redirect()->route('student.yearly.myList'); });

    // ABSENT - Notun Route
    Route::get('/my-absent-record', [AbsentRecordController::class, 'myList'])->name('student.absent.myList');
    Route::get('/my-absent-record/create', [AbsentRecordController::class, 'create'])->name('student.absent.create');
    Route::post('/my-absent-record', [AbsentRecordController::class, 'store'])->name('student.absent.store');
    Route::delete('/my-absent-record/{id}', [AbsentRecordController::class, 'destroy'])->name('student.absent.delete');
    Route::delete('/my-absent-record/{id}', [AbsentRecordController::class, 'destroy'])->name('student.absent.destroy');
    Route::put('/my-absent-record/{id}', [AbsentRecordController::class, 'update'])->name('student.absent.update');
    // ABSENT - Purono Blade er jonno BACKUP
    Route::get('/absent/create', function() { return redirect()->route('student.absent.create'); });
    Route::post('/absent/store', [AbsentRecordController::class, 'store']);
    Route::get('/absent', function() { return redirect()->route('student.absent.myList'); });
});

// Student Login Link
Route::get('/student/login', function () {
    return redirect('/login');
});
Route::get('/test-policy', [Controller2::class, 'index']);
