
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Siswa\DashboardController;
use App\Http\Controllers\Siswa\ScheduleController;
use App\Http\Controllers\Siswa\GradeController;
use App\Http\Controllers\Siswa\AttendanceController;
use App\Http\Controllers\Siswa\AnnouncementController;
use App\Http\Controllers\Siswa\ProfileController;

Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | AKADEMIK
        |--------------------------------------------------------------------------
        */

        // Jadwal Pelajaran
        Route::get('/jadwal', [ScheduleController::class, 'index'])
            ->name('schedules.index');

        // Mata Pelajaran
        Route::get('/mata-pelajaran', [ScheduleController::class, 'subjects'])
            ->name('subjects.index');

        // Nilai Akademik
        Route::get('/nilai', [GradeController::class, 'index'])
            ->name('grades.index');

        // Detail Nilai Akademik
        Route::get('/nilai/{id}', [GradeController::class, 'show'])
            ->name('grades.show');

        // Ujian
        Route::get('/ujian', [DashboardController::class, 'exams'])
            ->name('exams.index');

        // Kehadiran
        Route::get('/kehadiran', [AttendanceController::class, 'index'])
            ->name('attendances.index');


        /*
        |--------------------------------------------------------------------------
        | INFORMASI SEKOLAH
        |--------------------------------------------------------------------------
        */

        // Pengumuman
        Route::get('/pengumuman', [AnnouncementController::class, 'index'])
            ->name('announcements.index');

        Route::get('/pengumuman/{announcement:slug}', [AnnouncementController::class, 'show'])
            ->name('announcements.show');

        // Kalender Akademik
        Route::get('/kalender-akademik', [AnnouncementController::class, 'calendar'])
            ->name('calendar.index');

        // Agenda Sekolah
        Route::get('/agenda', [AnnouncementController::class, 'agenda'])
            ->name('agenda.index');


        /*
        |--------------------------------------------------------------------------
        | DATA SISWA
        |--------------------------------------------------------------------------
        */

        // Profil Saya - Menampilkan Profil
        Route::get('/profil', [ProfileController::class, 'index'])
            ->name('profile.index');

        // Profil Saya - Menyimpan Perubahan Profil
        Route::put('/profil', [ProfileController::class, 'update'])
            ->name('profile.update');

    });
