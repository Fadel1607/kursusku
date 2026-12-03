<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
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

    // Course (index, create, store, show, edit, update)
    Route::resource('courses', CourseController::class)->except(['destroy']);

    // Enrollment (untuk staff)
    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'create', 'store']);
});

// Hanya Admin yang boleh hapus Course & Enrollment
Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('courses.destroy');

Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('enrollments.destroy');

// Redirect lama
Route::redirect('/pendaftaran', '/enrollments/create');