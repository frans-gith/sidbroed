<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | 1. Identitas Guru
        |--------------------------------------------------------------------------
        */

        $teacher = DB::table('teachers')
            ->where('user_id', $user->id)
            ->first();

        if (!$teacher) {
            abort(403, 'Data guru belum terhubung dengan akun pengguna ini.');
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Tahun Ajaran dan Semester Aktif
        |--------------------------------------------------------------------------
        */

        $academicYear = DB::table('academic_years')
            ->where('is_active', 1)
            ->first();

        $semester = null;

        if ($academicYear) {
            $semester = DB::table('semesters')
                ->where('academic_year_id', $academicYear->id)
                ->where('is_active', 1)
                ->first();
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Penugasan Mengajar Guru
        |--------------------------------------------------------------------------
        */

        $teachingQuery = DB::table('teacher_subjects as ts')
            ->where('ts.teacher_id', $teacher->id);

        if ($academicYear) {
            $teachingQuery->where(
                'ts.academic_year_id',
                $academicYear->id
            );
        }

        if ($semester) {
            $teachingQuery->where(
                'ts.semester_id',
                $semester->id
            );
        }

        $teachingAssignments = $teachingQuery->get();

        $classRoomIds = $teachingAssignments
            ->pluck('class_room_id')
            ->filter()
            ->unique()
            ->values();

        $subjectIds = $teachingAssignments
            ->pluck('subject_id')
            ->filter()
            ->unique()
            ->values();

        $totalClasses = $classRoomIds->count();

        $totalSubjects = $subjectIds->count();

        /*
        |--------------------------------------------------------------------------
        | 4. Menghitung Jumlah Siswa
        |--------------------------------------------------------------------------
        */

        $totalStudents = 0;

        if ($classRoomIds->isNotEmpty()) {
            $studentQuery = DB::table('students')
                ->whereIn('class_room_id', $classRoomIds);

            if ($academicYear) {
                $studentQuery->where(
                    'academic_year_id',
                    $academicYear->id
                );
            }

            $totalStudents = $studentQuery
                ->distinct()
                ->count('id');
        }

        /*
        |--------------------------------------------------------------------------
        | 5. Mengambil Jadwal Mengajar
        |--------------------------------------------------------------------------
        */

        $scheduleQuery = DB::table('schedules as s')
            ->join(
                'teacher_subjects as ts',
                'ts.id',
                '=',
                's.teacher_subject_id'
            )
            ->leftJoin(
                'subjects as sub',
                'sub.id',
                '=',
                'ts.subject_id'
            )
            ->leftJoin(
                'class_rooms as cr',
                'cr.id',
                '=',
                'ts.class_room_id'
            )
            ->where('ts.teacher_id', $teacher->id)
            ->where('s.is_active', 1);

        if ($academicYear) {
            $scheduleQuery->where(
                'ts.academic_year_id',
                $academicYear->id
            );
        }

        if ($semester) {
            $scheduleQuery->where(
                'ts.semester_id',
                $semester->id
            );
        }

        $schedules = $scheduleQuery
            ->select(
                's.id',
                's.day_of_week',
                's.start_time',
                's.end_time',
                's.room',
                's.notes',
                's.effective_from',
                's.effective_until',
                'sub.name as subject_name',
                'cr.name as class_name'
            )
            ->orderBy('s.start_time')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 6. Filter Jadwal Berdasarkan Masa Berlaku
        |--------------------------------------------------------------------------
        */

        $todayDate = now()->toDateString();

        $schedules = $schedules
            ->filter(function ($schedule) use ($todayDate) {

                if (
                    $schedule->effective_from &&
                    $schedule->effective_from > $todayDate
                ) {
                    return false;
                }

                if (
                    $schedule->effective_until &&
                    $schedule->effective_until < $todayDate
                ) {
                    return false;
                }

                return true;
            })
            ->values();

        // Variabel ini sekarang didefinisikan sebelum digunakan.
        $totalSchedules = $schedules->count();

        /*
        |--------------------------------------------------------------------------
        | 7. Konversi Nama Hari
        |--------------------------------------------------------------------------
        */

        $dayNames = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $normalizeDay = function ($value) use ($dayNames) {

            $value = trim((string) $value);

            if (is_numeric($value)) {
                return $dayNames[(int) $value] ?? $value;
            }

            $map = [
                'monday' => 'Senin',
                'tuesday' => 'Selasa',
                'wednesday' => 'Rabu',
                'thursday' => 'Kamis',
                'friday' => 'Jumat',
                'saturday' => 'Sabtu',
                'sunday' => 'Minggu',

                'senin' => 'Senin',
                'selasa' => 'Selasa',
                'rabu' => 'Rabu',
                'kamis' => 'Kamis',
                'jumat' => 'Jumat',
                'jum\'at' => 'Jumat',
                'sabtu' => 'Sabtu',
                'minggu' => 'Minggu',
            ];

            return $map[strtolower($value)] ?? $value;
        };

        /*
        |--------------------------------------------------------------------------
        | 8. Jadwal Hari Ini
        |--------------------------------------------------------------------------
        */

        $todayNumber = (int) now()->format('N');

        $todayName = $dayNames[$todayNumber] ?? 'Senin';

        $todaySchedules = $schedules
            ->filter(function ($schedule) use (
                $normalizeDay,
                $todayName
            ) {
                return $normalizeDay(
                    $schedule->day_of_week
                ) === $todayName;
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 9. Jadwal Mengajar Berikutnya
        |--------------------------------------------------------------------------
        */

        $upcomingSchedules = $schedules
            ->map(function ($schedule) use ($normalizeDay) {

                $schedule->day_label = $normalizeDay(
                    $schedule->day_of_week
                );

                return $schedule;
            })
            ->sortBy(function ($schedule) use (
                $dayNames,
                $todayNumber
            ) {

                $dayNumber = array_search(
                    $schedule->day_label,
                    $dayNames,
                    true
                );

                if (!$dayNumber) {
                    $dayNumber = 8;
                }

                $distance = (
                    $dayNumber - $todayNumber + 7
                ) % 7;

                return sprintf(
                    '%02d-%s',
                    $distance,
                    $schedule->start_time
                );
            })
            ->take(8)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 10. Kirim Data ke Dashboard
        |--------------------------------------------------------------------------
        */

        return view('guru.dashboard.index', [
            'user' => $user,
            'teacher' => $teacher,

            'academicYear' => $academicYear,
            'semester' => $semester,

            'totalSchedules' => $totalSchedules,
            'totalStudents' => $totalStudents,
            'totalSubjects' => $totalSubjects,
            'totalClasses' => $totalClasses,

            'todaySchedules' => $todaySchedules,
            'upcomingSchedules' => $upcomingSchedules,
            'todayName' => $todayName,
        ]);
    }
}
