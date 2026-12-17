<?php

use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\IntakeController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceReportController;
use App\Http\Controllers\TrainingClassController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentReasonController;
use App\Http\Controllers\AdminReasonController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\StudentMiddleware;
use App\Http\Middleware\ForcePasswordChange;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Presentation Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/credit', [HomeController::class, 'credit'])->name('credit');

// Guest Authentication Routes
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendTempPassword'])->name('password.temp');
});

// Authenticated User Routes
Route::middleware(['auth'])->group(function () {
    // Logout (Preferred POST route)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    // Temporary GET logout route for legacy compatibility
    Route::get('/logout', [AuthController::class, 'logout']);

    // Profile and Password Updates
    Route::get('/change-profile', [AuthController::class, 'showChangeProfile'])->name('profile.change');
    Route::post('/change-profile', [AuthController::class, 'changeProfile']);

    // Protected Admin Routes
    Route::middleware([AdminMiddleware::class, ForcePasswordChange::class])->group(function () {
        
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/admin/attendance/report', [AttendanceReportController::class, 'index'])->name('admin.attendance.report');
        Route::resource('/admin/intakes', IntakeController::class)->names('admin.intakes');
        Route::resource('/admin/batches', BatchController::class)
            ->except(['edit', 'update'])
            ->names('admin.batches');
        Route::get('/admin/students/batches', [StudentController::class, 'batchesByIntake'])->name('admin.students.batches');
        Route::resource('/admin/students', StudentController::class)->names('admin.students');
        Route::get('/admin/classes/batches', [TrainingClassController::class, 'batchesByIntake'])->name('admin.classes.batches');
        Route::resource('/admin/classes', TrainingClassController::class)
            ->only(['index', 'create', 'store', 'destroy'])
            ->names('admin.classes');
        Route::get('/admin/attendance/{class}/mark', [AttendanceController::class, 'mark'])->name('admin.attendance.mark');
        Route::post('/admin/attendance/{class}/mark', [AttendanceController::class, 'store'])->name('admin.attendance.store');
        Route::get('/admin/reasons', [AdminReasonController::class, 'index'])->name('admin.reasons.index');
        Route::post('/admin/dashboard/image/update', [AdminDashboardController::class, 'updateImage'])->name('admin.dashboard.image.update');
        Route::post('/admin/dashboard/image/clear', [AdminDashboardController::class, 'clearImage'])->name('admin.dashboard.image.clear');
    });

    // Protected Student Routes
    Route::middleware([StudentMiddleware::class, ForcePasswordChange::class])->group(function () {
        Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
        Route::post('/student/phone', [StudentDashboardController::class, 'updatePhone'])->name('student.phone.update');
        Route::get('/student/reason/{class}', [StudentReasonController::class, 'create'])->name('student.reason.create');
        Route::post('/student/reason/{class}', [StudentReasonController::class, 'store'])->name('student.reason.store');
    });
});
