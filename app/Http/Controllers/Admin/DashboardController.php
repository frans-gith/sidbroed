<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\ClassRoom;
use App\Models\Schedule;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $activeStudents = Student::whereHas('user', fn ($q) => $q->where('is_active', true))->count();

        $totalTeachers = Teacher::count();
        $activeTeachers = Teacher::whereHas('user', fn ($q) => $q->where('is_active', true))->count();

        $totalClasses = ClassRoom::where('is_active', true)->count();
        $totalSubjects = Subject::where('is_active', true)->count();
        $totalSchedules = Schedule::where('is_active', true)->count();
        $totalAnnouncements = Announcement::where('is_published', true)->count();

        $activeAcademicYear = AcademicYear::where('is_active', true)->first();
        $activeSemester = Semester::where('is_active', true)->first();

        $recentAnnouncements = Announcement::with('creator')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $recentLogs = ActivityLog::with('user')
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalStudents',
            'activeStudents',
            'totalTeachers',
            'activeTeachers',
            'totalClasses',
            'totalSubjects',
            'totalSchedules',
            'totalAnnouncements',
            'activeAcademicYear',
            'activeSemester',
            'recentAnnouncements',
            'recentLogs'
        ));
    }
}
