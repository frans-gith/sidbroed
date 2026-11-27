<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    /**
     * Mengambil data guru yang sedang login.
     */
    private function getTeacher(): Teacher
    {
        $teacher = Teacher::where('user_id', Auth::id())->first();

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        return $teacher;
    }

    /**
     * Mengambil jadwal mengajar milik guru.
     */
    private function teacherSchedules($teacherId, $date)
    {
        return DB::table('schedules')
            ->join(
                'teacher_subjects',
                'teacher_subjects.id',
                '=',
                'schedules.teacher_subject_id'
            )
            ->join(
                'class_rooms',
                'class_rooms.id',
                '=',
                'teacher_subjects.class_room_id'
            )
            ->join(
                'subjects',
                'subjects.id',
                '=',
                'teacher_subjects.subject_id'
            )
            ->where('teacher_subjects.teacher_id', $teacherId)
            ->where('schedules.is_active', 1)
            ->where(function ($query) use ($date) {
                $query->whereNull('schedules.effective_from')
                    ->orWhereDate('schedules.effective_from', '<=', $date);
            })
            ->where(function ($query) use ($date) {
                $query->whereNull('schedules.effective_until')
                    ->orWhereDate('schedules.effective_until', '>=', $date);
            })
            ->select(
                'schedules.id',
                'schedules.teacher_subject_id',
                'schedules.day_of_week',
                'schedules.start_time',
                'schedules.end_time',
                'schedules.room',
                'class_rooms.id as class_room_id',
                'class_rooms.name as class_name',
                'subjects.name as subject_name',
                'teacher_subjects.academic_year_id'
            )
            ->orderBy('schedules.start_time')
            ->get();
    }

    /**
     * Dashboard utama absensi siswa.
     */
    public function index()
    {
        $teacher = $this->getTeacher();

        $today = now()->toDateString();

        $schedules = $this->teacherSchedules(
            $teacher->id,
            $today
        );

        $todayStats = DB::table('attendances')
            ->join(
                'schedules',
                'schedules.id',
                '=',
                'attendances.schedule_id'
            )
            ->join(
                'teacher_subjects',
                'teacher_subjects.id',
                '=',
                'schedules.teacher_subject_id'
            )
            ->where('teacher_subjects.teacher_id', $teacher->id)
            ->whereDate('attendances.attendance_date', $today)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN attendances.status = 'Hadir' THEN 1 ELSE 0 END) as hadir")
            ->selectRaw("SUM(CASE WHEN attendances.status = 'Izin' THEN 1 ELSE 0 END) as izin")
            ->selectRaw("SUM(CASE WHEN attendances.status = 'Sakit' THEN 1 ELSE 0 END) as sakit")
            ->selectRaw("SUM(CASE WHEN attendances.status = 'Alpa' THEN 1 ELSE 0 END) as alpa")
            ->selectRaw("SUM(CASE WHEN attendances.status = 'Terlambat' THEN 1 ELSE 0 END) as terlambat")
            ->first();

        return view('guru.attendances.index', compact(
            'teacher',
            'schedules',
            'todayStats',
            'today'
        ));
    }

    /**
     * Halaman input absensi siswa.
     */
    public function create(Request $request)
    {
        $teacher = $this->getTeacher();

        $validated = $request->validate([
            'attendance_date' => [
                'nullable',
                'date',
            ],
            'schedule_id' => [
                'nullable',
                'integer',
            ],
        ]);

        $date = $validated['attendance_date']
            ?? now()->toDateString();

        $schedules = $this->teacherSchedules(
            $teacher->id,
            $date
        );

        $selectedSchedule = null;
        $students = collect();

        if (!empty($validated['schedule_id'])) {
            $selectedSchedule = $schedules->firstWhere(
                'id',
                (int) $validated['schedule_id']
            );

            if (!$selectedSchedule) {
                throw ValidationException::withMessages([
                    'schedule_id' => 'Jadwal tidak ditemukan atau bukan jadwal mengajar Anda.',
                ]);
            }

            $students = DB::table('students')
                ->join(
                    'users',
                    'users.id',
                    '=',
                    'students.user_id'
                )
                ->where(
                    'students.class_room_id',
                    $selectedSchedule->class_room_id
                )
                ->where(
                    'students.academic_year_id',
                    $selectedSchedule->academic_year_id
                )
                ->select(
                    'students.id',
                    'students.nipd',
                    'students.nis',
                    'users.name'
                )
                ->orderBy('users.name')
                ->get();

            $existingAttendances = Attendance::where(
                'schedule_id',
                $selectedSchedule->id
            )
                ->whereDate('attendance_date', $date)
                ->get()
                ->keyBy('student_id');

            $students = $students->map(function ($student) use (
                $existingAttendances
            ) {
                $attendance = $existingAttendances->get(
                    $student->id
                );

                $student->attendance_status =
                    $attendance->status ?? 'Hadir';

                $student->attendance_notes =
                    $attendance->notes ?? '';

                return $student;
            });
        }

        return view('guru.attendances.create', compact(
            'teacher',
            'date',
            'schedules',
            'selectedSchedule',
            'students'
        ));
    }

    /**
     * Menyimpan absensi siswa.
     */
    public function store(Request $request)
    {
        $teacher = $this->getTeacher();

        $validated = $request->validate([
            'schedule_id' => [
                'required',
                'integer',
            ],

            'attendance_date' => [
                'required',
                'date',
            ],

            'attendance' => [
                'required',
                'array',
                'min:1',
            ],

            'attendance.*.status' => [
                'required',
                Rule::in([
                    'Hadir',
                    'Izin',
                    'Sakit',
                    'Alpa',
                    'Terlambat',
                ]),
            ],

            'attendance.*.notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $date = $validated['attendance_date'];

        $schedule = $this->teacherSchedules(
            $teacher->id,
            $date
        )->firstWhere(
            'id',
            (int) $validated['schedule_id']
        );

        if (!$schedule) {
            throw ValidationException::withMessages([
                'schedule_id' => 'Jadwal tidak valid atau bukan milik Anda.',
            ]);
        }

        $submittedStudentIds = array_map(
            'intval',
            array_keys($validated['attendance'])
        );

        $validStudentIds = DB::table('students')
            ->where(
                'class_room_id',
                $schedule->class_room_id
            )
            ->where(
                'academic_year_id',
                $schedule->academic_year_id
            )
            ->whereIn('id', $submittedStudentIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        sort($submittedStudentIds);
        sort($validStudentIds);

        if ($submittedStudentIds !== $validStudentIds) {
            throw ValidationException::withMessages([
                'attendance' => 'Daftar siswa tidak sesuai dengan kelas pada jadwal ini. Muat ulang halaman.',
            ]);
        }

        DB::transaction(function () use (
            $validated,
            $schedule,
            $date
        ) {
            foreach ($validated['attendance'] as $studentId => $data) {
                Attendance::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'schedule_id' => $schedule->id,
                        'attendance_date' => $date,
                    ],
                    [
                        'recorded_by' => Auth::id(),
                        'status' => $data['status'],
                        'notes' => $data['notes'] ?? null,
                    ]
                );
            }
        });

        return redirect()
            ->route('guru.attendance.create', [
                'attendance_date' => $date,
                'schedule_id' => $schedule->id,
            ])
            ->with(
                'success',
                'Absensi siswa berhasil disimpan.'
            );
    }

    /**
     * Riwayat absensi siswa.
     */
    public function history(Request $request)
    {
        $teacher = $this->getTeacher();

        $validated = $request->validate([
            'date' => [
                'nullable',
                'date',
            ],

            'class_name' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $query = DB::table('attendances')
            ->join(
                'schedules',
                'schedules.id',
                '=',
                'attendances.schedule_id'
            )
            ->join(
                'teacher_subjects',
                'teacher_subjects.id',
                '=',
                'schedules.teacher_subject_id'
            )
            ->join(
                'class_rooms',
                'class_rooms.id',
                '=',
                'teacher_subjects.class_room_id'
            )
            ->join(
                'subjects',
                'subjects.id',
                '=',
                'teacher_subjects.subject_id'
            )
            ->where(
                'teacher_subjects.teacher_id',
                $teacher->id
            )
            ->select(
                'attendances.attendance_date',
                'schedules.id as schedule_id',
                'schedules.start_time',
                'schedules.end_time',
                'class_rooms.name as class_name',
                'subjects.name as subject_name'
            )
            ->selectRaw('COUNT(attendances.id) as total_siswa')
            ->selectRaw("SUM(CASE WHEN attendances.status = 'Hadir' THEN 1 ELSE 0 END) as total_hadir")
            ->selectRaw("SUM(CASE WHEN attendances.status = 'Izin' THEN 1 ELSE 0 END) as total_izin")
            ->selectRaw("SUM(CASE WHEN attendances.status = 'Sakit' THEN 1 ELSE 0 END) as total_sakit")
            ->selectRaw("SUM(CASE WHEN attendances.status = 'Alpa' THEN 1 ELSE 0 END) as total_alpa")
            ->selectRaw("SUM(CASE WHEN attendances.status = 'Terlambat' THEN 1 ELSE 0 END) as total_terlambat");

        if (!empty($validated['date'])) {
            $query->whereDate(
                'attendances.attendance_date',
                $validated['date']
            );
        }

        if (!empty($validated['class_name'])) {
            $query->where(
                'class_rooms.name',
                $validated['class_name']
            );
        }

        $history = $query
            ->groupBy(
                'attendances.attendance_date',
                'schedules.id',
                'schedules.start_time',
                'schedules.end_time',
                'class_rooms.name',
                'subjects.name'
            )
            ->orderByDesc('attendances.attendance_date')
            ->orderBy('schedules.start_time')
            ->paginate(15)
            ->withQueryString();

        $classes = DB::table('teacher_subjects')
            ->join(
                'class_rooms',
                'class_rooms.id',
                '=',
                'teacher_subjects.class_room_id'
            )
            ->where(
                'teacher_subjects.teacher_id',
                $teacher->id
            )
            ->distinct()
            ->orderBy('class_rooms.name')
            ->pluck('class_rooms.name');

        return view('guru.attendances.history', compact(
            'history',
            'classes'
        ));
    }

    /**
     * Rekapitulasi absensi per siswa dan mata pelajaran.
     */
    public function recap(Request $request)
    {
        $teacher = $this->getTeacher();

        $validated = $request->validate([
            'date_from' => [
                'nullable',
                'date',
            ],

            'date_to' => [
                'nullable',
                'date',
                'after_or_equal:date_from',
            ],

            'class_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'subject_id' => [
                'nullable',
                'integer',
            ],
        ]);

        $query = DB::table('attendances')
            ->join(
                'students',
                'students.id',
                '=',
                'attendances.student_id'
            )
            ->join(
                'users',
                'users.id',
                '=',
                'students.user_id'
            )
            ->join(
                'schedules',
                'schedules.id',
                '=',
                'attendances.schedule_id'
            )
            ->join(
                'teacher_subjects',
                'teacher_subjects.id',
                '=',
                'schedules.teacher_subject_id'
            )
            ->join(
                'class_rooms',
                'class_rooms.id',
                '=',
                'teacher_subjects.class_room_id'
            )
            ->join(
                'subjects',
                'subjects.id',
                '=',
                'teacher_subjects.subject_id'
            )
            ->where(
                'teacher_subjects.teacher_id',
                $teacher->id
            )
            ->select(
                'students.id as student_id',
                'students.nipd',
                'users.name as student_name',
                'class_rooms.name as class_name',
                'subjects.id as subject_id',
                'subjects.name as subject_name'
            )
            ->selectRaw('COUNT(attendances.id) as total_pertemuan')
            ->selectRaw("SUM(CASE WHEN attendances.status = 'Hadir' THEN 1 ELSE 0 END) as total_hadir")
            ->selectRaw("SUM(CASE WHEN attendances.status = 'Izin' THEN 1 ELSE 0 END) as total_izin")
            ->selectRaw("SUM(CASE WHEN attendances.status = 'Sakit' THEN 1 ELSE 0 END) as total_sakit")
            ->selectRaw("SUM(CASE WHEN attendances.status = 'Alpa' THEN 1 ELSE 0 END) as total_alpa")
            ->selectRaw("SUM(CASE WHEN attendances.status = 'Terlambat' THEN 1 ELSE 0 END) as total_terlambat");

        if (!empty($validated['date_from'])) {
            $query->whereDate(
                'attendances.attendance_date',
                '>=',
                $validated['date_from']
            );
        }

        if (!empty($validated['date_to'])) {
            $query->whereDate(
                'attendances.attendance_date',
                '<=',
                $validated['date_to']
            );
        }

        if (!empty($validated['class_name'])) {
            $query->where(
                'class_rooms.name',
                $validated['class_name']
            );
        }

        if (!empty($validated['subject_id'])) {
            $query->where(
                'subjects.id',
                $validated['subject_id']
            );
        }

        $recap = $query
            ->groupBy(
                'students.id',
                'students.nipd',
                'users.name',
                'class_rooms.name',
                'subjects.id',
                'subjects.name'
            )
            ->orderBy('class_rooms.name')
            ->orderBy('users.name')
            ->paginate(20)
            ->withQueryString();

        $classes = DB::table('teacher_subjects')
            ->join(
                'class_rooms',
                'class_rooms.id',
                '=',
                'teacher_subjects.class_room_id'
            )
            ->where(
                'teacher_subjects.teacher_id',
                $teacher->id
            )
            ->distinct()
            ->orderBy('class_rooms.name')
            ->pluck('class_rooms.name');

        $subjects = DB::table('teacher_subjects')
            ->join(
                'subjects',
                'subjects.id',
                '=',
                'teacher_subjects.subject_id'
            )
            ->where(
                'teacher_subjects.teacher_id',
                $teacher->id
            )
            ->select(
                'subjects.id',
                'subjects.name'
            )
            ->distinct()
            ->orderBy('subjects.name')
            ->get();

        return view('guru.attendances.recap', compact(
            'recap',
            'classes',
            'subjects'
        ));
    }
}
