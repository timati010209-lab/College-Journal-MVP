<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TeacherAssignmentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\GradeController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/demo/{role}', function (string $role) {
    $login = match ($role) {
        'admin' => 'AdminDemo',
        'teacher' => 'MIvanova',
        'student' => 'S000000001',
        default => abort(404),
    };

    $user = User::where('login', $login)->firstOrFail();
    Auth::login($user);

    return redirect($user->isAdmin() ? route('admin.dashboard') : route('dashboard'));
})->name('demo.login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [GradeController::class, 'index'])->name('dashboard');
    Route::get('/grades', [GradeController::class, 'index'])->name('grades.index');
    Route::post('/grades', [GradeController::class, 'store'])->name('grades.store');
    Route::put('/grades/{grade}', [GradeController::class, 'update'])->name('grades.update');
    Route::get('/students/{student}/report', [GradeController::class, 'getStudentReport'])->name('students.report');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('users', UserController::class)->except(['create', 'edit']);
        Route::resource('groups', GroupController::class)->except(['create', 'edit']);
        Route::resource('subjects', SubjectController::class)->except(['create', 'edit']);
        Route::resource('teacher-assignments', TeacherAssignmentController::class)->except(['create', 'edit', 'show']);
    });
});
