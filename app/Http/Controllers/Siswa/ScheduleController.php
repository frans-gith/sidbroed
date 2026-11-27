<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class ScheduleController extends Controller
{
    /**
     * Mengambil data siswa yang sedang login beserta nama kelas.
     */
    private function getStudent()
    {
        return DB::table('students')
            ->leftJoin(
                'class_rooms',
                'students.class_room_id',
                '=',
                'class_rooms.id'
            )
            ->where('students.user_id', Auth::id())
            ->select([
                'students.*',
                'class_rooms.name as class_name',
            ])
            ->first();
    }

    /**
     * Halaman jadwal pelajaran siswa.
     */
    public function index()
    {
        $student = $this->getStudent();

        if (!$student) {
            return redirect()
                ->route('siswa.dashboard')
                ->with('error', 'Data siswa tidak ditemukan. Hubungi administrator sekolah.');
        }

        if (!$student->class_room_id) {
            return redirect()
                ->route('siswa.dashboard')
                ->with('error', 'Kelas Anda belum ditentukan. Hubungi administrator sekolah.');
        }

        $now = Carbon::now('Asia/Jakarta');
        $today = $now->toDateString();

        // ISO day: Senin = 1, Selasa = 2, ... Minggu = 7.
        $todayDayNumber = $now->dayOfWeekIso;

        $dayNames = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $todayName = $dayNames[$todayDayNumber];

        $academicYearId = $student->academic_year_id;

        if (!$academicYearId) {
            $academicYearId = DB::table('academic_years')
                ->where('is_active', 1)
                ->value('id');
        }

        $query = DB::table('schedules')
            ->join(
                'teacher_subjects',
                'schedules.teacher_subject_id',
                '=',
                'teacher_subjects.id'
            )
            ->join(
                'subjects',
                'teacher_subjects.subject_id',
                '=',
                'subjects.id'
            )
            ->join(
                'teachers',
                'teacher_subjects.teacher_id',
                '=',
                'teachers.id'
            )
            ->join(
                'users',
                'teachers.user_id',
                '=',
                'users.id'
            )
            ->where(
                'teacher_subjects.class_room_id',
                $student->class_room_id
            )
            ->where('schedules.is_active', 1)
            ->where(function ($q) use ($today) {
                $q->whereNull('schedules.effective_from')
                    ->orWhereDate('schedules.effective_from', '<=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('schedules.effective_until')
                    ->orWhereDate('schedules.effective_until', '>=', $today);
            });

        if ($academicYearId) {
            $query->where(
                'teacher_subjects.academic_year_id',
                $academicYearId
            );
        }

        $schedules = $query
            ->select([
                'schedules.id',
                'schedules.day_of_week',
                'schedules.start_time',
                'schedules.end_time',
                'schedules.room',
                'schedules.notes',
                'subjects.name as subject_name',
                'subjects.code as subject_code',
                'users.name as teacher_name',
                'class_rooms.name as class_name',
            ])
            ->leftJoin(
                'class_rooms',
                'teacher_subjects.class_room_id',
                '=',
                'class_rooms.id'
            )
            ->orderBy('schedules.day_of_week')
            ->orderBy('schedules.start_time')
            ->get();

        return view('siswa.schedules.index', compact(
            'student',
            'schedules',
            'todayName',
            'todayDayNumber'
        ));
    }

    /**
     * Halaman daftar mata pelajaran siswa.
     */
    public function subjects()
    {
        $student = $this->getStudent();

        if (!$student) {
            return redirect()
                ->route('siswa.dashboard')
                ->with('error', 'Data siswa tidak ditemukan. Hubungi administrator sekolah.');
        }

        if (!$student->class_room_id) {
            return redirect()
                ->route('siswa.dashboard')
                ->with('error', 'Kelas Anda belum ditentukan. Hubungi administrator sekolah.');
        }

        $academicYearId = $student->academic_year_id;

        if (!$academicYearId) {
            $academicYearId = DB::table('academic_years')
                ->where('is_active', 1)
                ->value('id');
        }

        $query = DB::table('teacher_subjects')
            ->join(
                'subjects',
                'teacher_subjects.subject_id',
                '=',
                'subjects.id'
            )
            ->leftJoin(
                'class_rooms',
                'teacher_subjects.class_room_id',
                '=',
                'class_rooms.id'
            )
            ->where(
                'teacher_subjects.class_room_id',
                $student->class_room_id
            )
            ->where('subjects.is_active', 1);

        if ($academicYearId) {
            $query->where(
                'teacher_subjects.academic_year_id',
                $academicYearId
            );
        }

        $subjects = $query
            ->select([
                'subjects.id',
                'subjects.name',
                'subjects.code',
                'subjects.description',
                'class_rooms.name as class_name',
            ])
            ->distinct()
            ->orderBy('subjects.name')
            ->get();

        return view('siswa.subjects.index', compact(
            'student',
            'subjects'
        ));
    }
}
