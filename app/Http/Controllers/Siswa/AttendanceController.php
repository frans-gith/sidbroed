<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $student = DB::table('students')
            ->where('user_id', $user->id)
            ->first();

        abort_if(!$student, 404, 'Data siswa tidak ditemukan.');

        $attendances = collect();
        $tableExists = Schema::hasTable('attendances');

        if (
            $tableExists &&
            Schema::hasColumn('attendances', 'student_id')
        ) {
            $query = Attendance::query()
                ->where('student_id', $student->id);

            // Urutkan berdasarkan tanggal jika kolom tersedia.
            if (Schema::hasColumn('attendances', 'attendance_date')) {
                $query->orderByDesc('attendance_date');
            } elseif (Schema::hasColumn('attendances', 'date')) {
                $query->orderByDesc('date');
            } else {
                $query->orderByDesc('id');
            }

            $attendances = $query->get();
        }

        $totalAttendance = $attendances->count();

        $statusColumn = collect([
            'status',
            'attendance_status',
            'presence_status',
        ])->first(function ($column) use ($tableExists) {
            return $tableExists &&
                Schema::hasColumn('attendances', $column);
        });

        $summary = [
            'hadir' => 0,
            'izin' => 0,
            'sakit' => 0,
            'alpa' => 0,
        ];

        if ($statusColumn) {
            foreach ($attendances as $attendance) {
                $status = strtolower(trim(
                    (string) $attendance->{$statusColumn}
                ));

                if (in_array($status, ['hadir', 'present', 'h'])) {
                    $summary['hadir']++;
                } elseif (in_array($status, ['izin', 'permission', 'i'])) {
                    $summary['izin']++;
                } elseif (in_array($status, ['sakit', 'sick', 's'])) {
                    $summary['sakit']++;
                } elseif (in_array($status, ['alpa', 'alpha', 'absent', 'a'])) {
                    $summary['alpa']++;
                }
            }
        }

        return view('siswa.attendances.index', compact(
            'student',
            'attendances',
            'totalAttendance',
            'summary',
            'statusColumn',
            'tableExists'
        ));
    }
}
