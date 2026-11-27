<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    /**
     * Mengambil data guru yang sedang login.
     */
    private function getTeacher(): Teacher
    {
        $teacher = Teacher::where('user_id', Auth::id())->first();

        abort_if(!$teacher, 403, 'Data guru tidak ditemukan.');

        return $teacher;
    }

    /**
     * Mengambil kelas yang ditugaskan kepada guru.
     * Tidak menggunakan academic_year_id siswa karena
     * seluruh data siswa saat ini masih NULL pada kolom tersebut.
     */
    private function getTeacherClassIds(Teacher $teacher)
    {
        return DB::table('teacher_subjects')
            ->where('teacher_id', $teacher->id)
            ->select('class_room_id')
            ->distinct();
    }

    /**
     * Daftar siswa dari kelas yang diajar guru.
     */
    public function index(Request $request)
    {
        $teacher = $this->getTeacher();

        $classIds = $this->getTeacherClassIds($teacher);

        $studentsQuery = Student::query()
            ->with([
                'user',
                'classRoom',
                'academicYear',
            ])
            ->whereIn('class_room_id', $classIds);

        // Pencarian siswa.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $studentsQuery->where(function ($query) use ($search) {
                $query->where('nipd', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%");
                    });
            });
        }

        // Filter kelas.
        if ($request->filled('class_room_id')) {
            $studentsQuery->where(
                'class_room_id',
                $request->class_room_id
            );
        }

        // Total siswa sebelum pagination.
        $totalStudents = (clone $studentsQuery)->count();

        $students = $studentsQuery
            ->orderBy('class_room_id')
            ->orderBy('nipd')
            ->paginate(15)
            ->withQueryString();

        // Hanya kelas yang ditugaskan kepada guru.
        $classes = DB::table('class_rooms')
            ->whereIn('id', $this->getTeacherClassIds($teacher))
            ->orderBy('name')
            ->get();

        return view('guru.students.index', compact(
            'students',
            'classes',
            'totalStudents'
        ));
    }

    /**
     * Detail siswa.
     * Guru hanya dapat membuka siswa dari kelas yang diajar.
     */
    public function show($id)
    {
        $teacher = $this->getTeacher();

        $student = Student::with([
            'user',
            'classRoom',
            'academicYear',
            'classHistories.classRoom',
            'classHistories.academicYear',
        ])
            ->whereKey($id)
            ->whereIn(
                'class_room_id',
                $this->getTeacherClassIds($teacher)
            )
            ->firstOrFail();

        return view('guru.students.show', compact('student'));
    }
}
