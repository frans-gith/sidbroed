<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Guru\DashboardController;
use App\Http\Controllers\Guru\StudentController;
use App\Http\Controllers\Guru\AttendanceController;
use App\Http\Controllers\Guru\GradeController;
use App\Http\Controllers\Guru\ScheduleController;
use App\Http\Controllers\Guru\ProfileController;

Route::middleware(['auth', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Data siswa
        Route::get('/students', [StudentController::class, 'index'])
            ->name('students.index');

        Route::get('/students/{id}', [StudentController::class, 'show'])
            ->whereNumber('id')
            ->name('students.show');

        // Absensi siswa
        Route::get('/attendance', [AttendanceController::class, 'index'])
            ->name('attendance.index');

        Route::get('/attendance/create', [AttendanceController::class, 'create'])
            ->name('attendance.create');

        Route::post('/attendance', [AttendanceController::class, 'store'])
            ->name('attendance.store');

        Route::get('/attendance/history', [AttendanceController::class, 'history'])
            ->name('attendance.history');

        Route::get('/attendance/recap', [AttendanceController::class, 'recap'])
            ->name('attendance.recap');

        // Pengelolaan Nilai
        Route::get('/grades/select', [GradeController::class, 'select'])
            ->name('grades.select');

        Route::get('/grades/analysis', [GradeController::class, 'analysis'])
            ->name('grades.analysis');

        Route::get('/grades/recap', [GradeController::class, 'recap'])
            ->name('grades.recap');

        Route::get('/grades', [GradeController::class, 'index'])
            ->name('grades.index');

        Route::get('/grades/create', [GradeController::class, 'create'])
            ->name('grades.create');

        Route::post('/grades', [GradeController::class, 'store'])
            ->name('grades.store');

        Route::get('/grades/{grade}', [GradeController::class, 'show'])
            ->whereNumber('grade')
            ->name('grades.show');

        Route::get('/grades/{grade}/edit', [GradeController::class, 'edit'])
            ->whereNumber('grade')
            ->name('grades.edit');

        Route::put('/grades/{grade}', [GradeController::class, 'update'])
            ->whereNumber('grade')
            ->name('grades.update');

        Route::delete('/grades/{grade}', [GradeController::class, 'destroy'])
            ->whereNumber('grade')
            ->name('grades.destroy');

        // Pengelolaan Jadwal
        Route::get('/schedules', [ScheduleController::class, 'index'])
            ->name('schedules.index');

        Route::get('/schedules/subjects', [ScheduleController::class, 'subjects'])
            ->name('schedules.subjects');

        Route::get('/schedules/classes', [ScheduleController::class, 'classes'])
            ->name('schedules.classes');

        // Profil Guru
        Route::get('/profile', [ProfileController::class, 'show'])
            ->name('profile.show');

        Route::get('/profile/edit', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');
    });
