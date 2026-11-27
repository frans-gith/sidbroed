<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
    public const DAY_NAMES = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    private function getTeacher(): Teacher
    {
        $teacher = Teacher::where('user_id', Auth::id())->first();

        abort_if(!$teacher, 403, 'Data guru tidak ditemukan.');

        return $teacher;
    }

    /**
     * Halaman jadwal mengajar guru.
     */
    public function index(Request $request)
    {
        $teacher = $this->getTeacher();

        $academicYear = DB::table('academic_years')->where('is_active', 1)->first();
        $semester = $academicYear
            ? DB::table('semesters')->where('academic_year_id', $academicYear->id)->where('is_active', 1)->first()
            : null;

        $query = DB::table('schedules as s')
            ->join('teacher_subjects as ts', 'ts.id', '=', 's.teacher_subject_id')
            ->join('subjects as sub', 'sub.id', '=', 'ts.subject_id')
            ->join('class_rooms as cr', 'cr.id', '=', 'ts.class_room_id')
            ->leftJoin('academic_years as ay', 'ay.id', '=', 'ts.academic_year_id')
            ->where('ts.teacher_id', $teacher->id)
            ->where('s.is_active', 1)
            ->select([
                's.id',
                's.day_of_week',
                's.start_time',
                's.end_time',
                's.room',
                's.notes',
                's.effective_from',
                's.effective_until',
                'sub.name as subject_name',
                'sub.code as subject_code',
                'cr.id as class_room_id',
                'cr.name as class_name',
                'ay.name as academic_year_name',
            ]);

        if ($request->filled('day_of_week')) {
            $query->where('s.day_of_week', (int) $request->day_of_week);
        }

        if ($request->filled('class_room_id')) {
            $query->where('cr.id', (int) $request->class_room_id);
        }

        $schedules = $query
            ->orderBy('s.day_of_week')
            ->orderBy('s.start_time')
            ->get();

        $classes = DB::table('teacher_subjects')
            ->join('class_rooms', 'class_rooms.id', '=', 'teacher_subjects.class_room_id')
            ->where('teacher_subjects.teacher_id', $teacher->id)
            ->select('class_rooms.id', 'class_rooms.name')
            ->distinct()
            ->orderBy('class_rooms.name')
            ->get();

        $dayNames = self::DAY_NAMES;

        return view('guru.schedules.index', compact(
            'teacher',
            'academicYear',
            'semester',
            'schedules',
            'classes',
            'dayNames'
        ));
    }

    /**
     * Halaman informasi mata pelajaran yang diampu guru.
     */
    public function subjects()
    {
        $teacher = $this->getTeacher();

        $subjects = DB::table('teacher_subjects as ts')
            ->join('subjects as sub', 'sub.id', '=', 'ts.subject_id')
            ->join('class_rooms as cr', 'cr.id', '=', 'ts.class_room_id')
            ->leftJoin('academic_years as ay', 'ay.id', '=', 'ts.academic_year_id')
            ->leftJoin('semesters as sem', 'sem.id', '=', 'ts.semester_id')
            ->where('ts.teacher_id', $teacher->id)
            ->select([
                'ts.id as assignment_id',
                'sub.id as subject_id',
                'sub.code as subject_code',
                'sub.name as subject_name',
                'sub.description',
                'sub.is_active',
                'cr.name as class_name',
                'cr.grade_level',
                'ay.name as academic_year_name',
                'sem.name as semester_name',
            ])
            ->orderBy('sub.name')
            ->orderBy('cr.name')
            ->get();

        return view('guru.schedules.subjects', compact('teacher', 'subjects'));
    }

    /**
     * Halaman informasi kelas dan ruang yang diajar guru.
     */
    public function classes()
    {
        $teacher = $this->getTeacher();

        $classes = DB::table('teacher_subjects as ts')
            ->join('class_rooms as cr', 'cr.id', '=', 'ts.class_room_id')
            ->leftJoin('teachers as ht', 'ht.id', '=', 'cr.homeroom_teacher_id')
            ->leftJoin('users as htu', 'htu.id', '=', 'ht.user_id')
            ->leftJoin('schedules as s', function ($join) {
                $join->on('s.teacher_subject_id', '=', 'ts.id')
                    ->where('s.is_active', '=', 1);
            })
            ->where('ts.teacher_id', $teacher->id)
            ->select([
                'cr.id',
                'cr.name',
                'cr.grade_level',
                'cr.capacity',
                'cr.is_active',
                'htu.name as homeroom_teacher_name',
            ])
            ->selectRaw('COUNT(DISTINCT ts.subject_id) as subject_count')
            ->selectRaw("GROUP_CONCAT(DISTINCT s.room SEPARATOR ', ') as rooms")
            ->groupBy('cr.id', 'cr.name', 'cr.grade_level', 'cr.capacity', 'cr.is_active', 'htu.name')
            ->orderBy('cr.grade_level')
            ->orderBy('cr.name')
            ->get()
            ->map(function ($class) {
                $class->student_count = DB::table('students')
                    ->where('class_room_id', $class->id)
                    ->count();

                return $class;
            });

        return view('guru.schedules.classes', compact('teacher', 'classes'));
    }
}
