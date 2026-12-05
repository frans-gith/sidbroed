
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\AcademicCalendarController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\ClassRoomController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\SchoolEventController;
use App\Http\Controllers\Admin\SemesterController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TeacherController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | 5.1 Pengelolaan Data Siswa
        |--------------------------------------------------------------------------
        */

        Route::resource('students', StudentController::class);

        Route::patch('students/{student}/toggle-status', [StudentController::class, 'toggleStatus'])
            ->name('students.toggle-status');


        /*
        |--------------------------------------------------------------------------
        | 5.2 Pengelolaan Data Guru
        |--------------------------------------------------------------------------
        */

        Route::resource('teachers', TeacherController::class);

        Route::patch('teachers/{teacher}/toggle-status', [TeacherController::class, 'toggleStatus'])
            ->name('teachers.toggle-status');


        /*
        |--------------------------------------------------------------------------
        | 5.3 Pengelolaan Data Kelas
        |--------------------------------------------------------------------------
        */

        Route::resource('classes', ClassRoomController::class)
            ->parameters([
                'classes' => 'classRoom',
            ]);

        Route::get('classes/{classRoom}/members', [ClassRoomController::class, 'members'])
            ->name('classes.members');

        Route::post('classes/{classRoom}/members', [ClassRoomController::class, 'addMember'])
            ->name('classes.members.add');

        Route::delete('classes/{classRoom}/members/{student}', [ClassRoomController::class, 'removeMember'])
            ->name('classes.members.remove');


        /*
        |--------------------------------------------------------------------------
        | 5.4 Pengelolaan Mata Pelajaran
        |--------------------------------------------------------------------------
        */

        Route::resource('subjects', SubjectController::class);

        // Aktifkan / Nonaktifkan Mata Pelajaran
        Route::patch('subjects/{subject}/toggle-status', [SubjectController::class, 'toggleStatus'])
            ->name('subjects.toggle-status');

        // Tambahkan Guru Pengampu
        Route::post('subjects/{subject}/assign-teacher', [SubjectController::class, 'assignTeacher'])
            ->name('subjects.assign-teacher');

        // Hapus Penugasan Guru Pengampu
        Route::delete('subjects/{subject}/assignments/{assignment}', [SubjectController::class, 'removeTeacher'])
            ->name('subjects.remove-teacher');


        /*
        |--------------------------------------------------------------------------
        | 5.5 Pengelolaan Tahun Akademik
        |--------------------------------------------------------------------------
        */

        Route::resource('academic-years', AcademicYearController::class)
            ->parameters([
                'academic-years' => 'academicYear',
            ])
            ->except(['show']);

        Route::patch('academic-years/{academicYear}/activate', [AcademicYearController::class, 'activate'])
            ->name('academic-years.activate');


        /*
        |--------------------------------------------------------------------------
        | Pengelolaan Semester
        |--------------------------------------------------------------------------
        */

        Route::resource('semesters', SemesterController::class)
            ->except(['show']);

        Route::patch('semesters/{semester}/activate', [SemesterController::class, 'activate'])
            ->name('semesters.activate');


        /*
        |--------------------------------------------------------------------------
        | Pengelolaan Agenda Sekolah
        |--------------------------------------------------------------------------
        */

        Route::resource('school-events', SchoolEventController::class);

        Route::patch('school-events/{schoolEvent}/toggle-publish', [SchoolEventController::class, 'togglePublish'])
            ->name('school-events.toggle-publish');


        /*
        |--------------------------------------------------------------------------
        | Pengelolaan Kalender Akademik
        |--------------------------------------------------------------------------
        */

        Route::resource('academic-calendar', AcademicCalendarController::class)
            ->except(['show']);

        Route::patch('academic-calendar/{academicCalendar}/toggle-publish', [AcademicCalendarController::class, 'togglePublish'])
            ->name('academic-calendar.toggle-publish');


        /*
        |--------------------------------------------------------------------------
        | Pengelolaan Pengumuman
        |--------------------------------------------------------------------------
        */

        Route::resource('announcements', AnnouncementController::class);

        Route::patch('announcements/{announcement}/toggle-publish', [AnnouncementController::class, 'togglePublish'])
            ->name('announcements.toggle-publish');


        /*
        |--------------------------------------------------------------------------
        | Pengelolaan Jadwal Pelajaran
        |--------------------------------------------------------------------------
        */

        Route::resource('schedules', ScheduleController::class);

        Route::patch('schedules/{schedule}/toggle-status', [ScheduleController::class, 'toggleStatus'])
            ->name('schedules.toggle-status');


        /*
        |--------------------------------------------------------------------------
        | Log Aktivitas
        |--------------------------------------------------------------------------
        */

        Route::get('activity-logs', [ActivityLogController::class, 'index'])
            ->name('activity-logs.index');

        Route::get('activity-logs/{activityLog}', [ActivityLogController::class, 'show'])
            ->name('activity-logs.show');

    });
