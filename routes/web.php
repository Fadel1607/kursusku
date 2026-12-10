<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::get('/', [HomeController::class, 'index'])->name('home');

// ======================================================
// PUBLIC REGISTRATION (Visitor - tanpa login)
// ======================================================
Route::get('/daftar', [EnrollmentController::class, 'publicForm'])
    ->name('registration.form');

Route::post('/daftar', [EnrollmentController::class, 'publicStore'])
    ->name('registration.store');

// Auth (hanya untuk tamu)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard (harus login)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Endpoint Ajax availability (tetap publik)
Route::get('/courses/{course}/availability', function (int $course) {
    $availability = [
        1 => [
            'course'    => 'Web Dasar',
            'remaining' => 12,
        ],
        2 => [
            'course'    => 'PHP Dasar',
            'remaining' => 8,
        ],
        3 => [
            'course'    => 'Laravel Dasar',
            'remaining' => 4,
        ],
    ];

    abort_unless(isset($availability[$course]), 404);

    return response()->json($availability[$course]);
})->name('courses.availability');

// ======================================================
// AREA STAFF (Admin & Operator)
// ======================================================
Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    // Export Kursus (diletakkan sebelum resource agar tidak bentrok dengan {course})
    Route::get('/courses/export/csv', [ExportController::class, 'coursesCsv'])
        ->name('courses.export.csv');
    Route::get('/courses/export/pdf', [ExportController::class, 'coursesPdf'])
        ->name('courses.export.pdf');

    // Course (index, create, store, show, edit, update)
    Route::resource('courses', CourseController::class)->except(['destroy']);

    // Participant (index, create, store, edit, update)
    Route::resource('participants', ParticipantController::class)->except(['show', 'destroy']);

    // Profil akun sendiri
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Export Enrollment
    Route::get('/enrollments/export/csv', [ExportController::class, 'enrollmentsCsv'])
        ->name('enrollments.export.csv');
    Route::get('/enrollments/export/pdf', [ExportController::class, 'enrollmentsPdf'])
        ->name('enrollments.export.pdf');

    // Enrollment (untuk staff)
    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'create', 'store']);
});

// ======================================================
// AREA KHUSUS ADMIN
// ======================================================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->name('courses.destroy');

    Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])
        ->name('participants.destroy');

    Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])
        ->name('enrollments.destroy');

    // Kelola Akun Staff
    Route::resource('staff', StaffController::class)->except(['show']);

    // Audit Log Aktivitas Admin
    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->name('audit-logs.index');
    Route::get('/audit-logs/export/csv', [ExportController::class, 'auditLogsCsv'])
        ->name('audit-logs.export.csv');
    Route::get('/audit-logs/export/pdf', [ExportController::class, 'auditLogsPdf'])
        ->name('audit-logs.export.pdf');
});

// Redirect lama
Route::redirect('/pendaftaran', '/enrollments/create');