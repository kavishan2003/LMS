<?php

use App\Http\Controllers\ALStudentSubjectController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\OLStudentSubjectController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentMarkController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\SubjectMaterialController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\PreventDuplicateSubjectSelection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    // 1. Show "Forgot Password" email input form
    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])
        ->name('password.request');

    // 2. Send password reset link to email
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])
        ->name('password.email');

    // 3. Show "Reset Password" form (user clicks this link from their email)
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('password.reset');

    // 4. Update the new password in database
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])
        ->name('password.update');
    Route::get('/', function () {
        return view('auth.login');
    });

    Route::post('/register', [AuthController::class, 'store'])->name('register.store');

    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    // 1. STUDENT ONBOARDING ROUTES
    Route::middleware([PreventDuplicateSubjectSelection::class])->group(function () {
        Route::get('/pre', function (Request $request) {
            if ($request->user()->role !== 'student') {
                return redirect()->route('teacher.create');
            }

            return view('auth.Prequestions');
        })->name('prequestions');

        Route::get('/pre/ol', [OLStudentSubjectController::class, 'index'])->name('OLform');
        Route::post('/pre/ol', [OLStudentSubjectController::class, 'create'])->name('OLform.create');

        Route::get('/pre/al', [ALStudentSubjectController::class, 'index'])->name('ALform.index');
        Route::post('/pre/al', [ALStudentSubjectController::class, 'create'])->name('ALform.create');

        // 2. TEACHER ONBOARDING ROUTES (only teachers)
        Route::get('/pre/teacher', [TeacherController::class, 'create'])->name('teacher.create');
        Route::post('/pre/teacher', [TeacherController::class, 'store'])->name('teacher.store');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/dashboard/inbox', function () {
        return view('pages.inbox');
    })->name('inbox');

    Route::get('dashboard/profile', [UserController::class, 'show'])->name('profile.show');

    // Route::get('dashboard/users', function () {
    //     return view('pages.users');
    // })->name('users');

    Route::get('dashboard/subjects', [SubjectController::class, 'index'])->name('subjects');

    Route::get('/dashboard/subjects/{subject_code}', [SubjectController::class, 'show'])
        ->name('subjects.show');

    // Route::get('dashboard/users', [UserController::class, 'index'])->name('users');

    // Route::get('dashboard/feedback', function () {
    //     return view('pages.feedback');
    // })->name('feedback');

    Route::get('dashboard/ContactTeachers', [TeacherController::class, 'index'])->name('ContactTeachers');

    Route::get('/dashboard/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');

    Route::get('dashboard/passFailCalculator', function () {
        return view('pages.passFailCalculator');
    })->name('passFailCalculator');

    // Materials (Lessons, Drive, YouTube, Past Papers)
    Route::post('/subjects/{subject_code}/materials', [SubjectMaterialController::class, 'store'])->name('materials.store');
    Route::delete('/materials/{material}', [SubjectMaterialController::class, 'destroy'])->name('materials.destroy');

    // Assignments & Dropbox Submissions
    Route::post('/subjects/{subject_code}/assignments', [AssignmentController::class, 'store'])->name('assignments.store');
    Route::delete('/assignments/{assignment}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');
    Route::post('/assignments/{assignment}/submit', [AssignmentController::class, 'submit'])->name('assignments.submit');

    // Student Marks Update
    Route::post('/subjects/{subject_code}/marks', [StudentMarkController::class, 'storeOrUpdate'])->name('marks.update');

    // Event Routes
    Route::get('/dashboard/calendar', [EventController::class, 'index'])->name('calendar.index');

    Route::post('/dashboard/events', [EventController::class, 'store'])->name('events.store');

    Route::put('/dashboard/events/{event}', [EventController::class, 'update'])->name('events.update');

    Route::delete('/dashboard/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');

    // Feedback routes
    Route::get('/dashboard/feedback', [FeedbackController::class, 'index'])->name('feedback.index');

    Route::post('/dashboard/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

    Route::delete('/dashboard/feedback/{feedback}', [FeedbackController::class, 'destroy'])->name('feedback.destroy');

    // Profile Settings Routes
    Route::get('/dashboard/profile', [ProfileController::class, 'index'])->name('profile.show');
    Route::post('/dashboard/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/dashboard/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');
    Route::put('/dashboard/profile/general', [ProfileController::class, 'updateGeneral'])->name('profile.general.update');
    Route::put('/dashboard/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::delete('/dashboard/profile', [ProfileController::class, 'destroyAccount'])->name('profile.destroy');

});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::get('/register', function () {
    return view('auth.register');
})->name('register');
