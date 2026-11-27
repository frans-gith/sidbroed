<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentClassHistory;
use App\Models\Teacher;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ClassRoomController extends Controller
{
    public const GRADE_LEVELS = [
        10 => 'Kelas X (Tingkat 10)',
        11 => 'Kelas XI (Tingkat 11)',
        12 => 'Kelas XII (Tingkat 12)',
    ];

    /**
     * Daftar kelas.
     */
    public function index(Request $request)
    {
        $query = ClassRoom::with(['homeroomTeacher.user'])
            ->withCount('students');

        if ($request->filled('grade_level')) {
            $query->where('grade_level', (int) $request->grade_level);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.trim($request->search).'%');
        }

        $classes = $query->orderBy('grade_level')->orderBy('name')->paginate(15)->withQueryString();
        $gradeLevels = self::GRADE_LEVELS;

        return view('admin.classes.index', compact('classes', 'gradeLevels'));
    }

    /**
     * Form tambah kelas.
     */
    public function create()
    {
        $teachers = Teacher::with('user')->orderBy('id')->get();
        $gradeLevels = self::GRADE_LEVELS;

        return view('admin.classes.create', compact('teachers', 'gradeLevels'));
    }

    /**
     * 5.3.a Menambah kelas & 5.3.c Mengelola tingkat kelas.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:class_rooms,name'],
            'grade_level' => ['required', 'integer', 'min:1', 'max:12'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:100'],
            'homeroom_teacher_id' => ['nullable', 'integer', 'exists:teachers,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $classRoom = ClassRoom::create([
            'name' => $validated['name'],
            'grade_level' => (int) $validated['grade_level'],
            'capacity' => $validated['capacity'] ?? null,
            'homeroom_teacher_id' => $validated['homeroom_teacher_id'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLogger::log('create_class', "Menambah kelas {$classRoom->name} (Tingkat {$classRoom->grade_level})", $classRoom, $request);

        return redirect()
            ->route('admin.classes.show', $classRoom)
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    /**
     * Detail kelas.
     */
    public function show(ClassRoom $classRoom)
    {
        $classRoom->load([
            'homeroomTeacher.user',
            'students.user',
            'teacherAssignments.subject',
            'teacherAssignments.teacher.user',
        ]);

        return view('admin.classes.show', compact('classRoom'));
    }

    /**
     * Form ubah kelas.
     */
    public function edit(ClassRoom $classRoom)
    {
        $teachers = Teacher::with('user')->orderBy('id')->get();
        $gradeLevels = self::GRADE_LEVELS;

        return view('admin.classes.edit', compact('classRoom', 'teachers', 'gradeLevels'));
    }

    /**
     * 5.3.b Mengubah kelas & 5.3.c Mengelola tingkat kelas.
     */
    public function update(Request $request, ClassRoom $classRoom)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('class_rooms', 'name')->ignore($classRoom->id)],
            'grade_level' => ['required', 'integer', 'min:1', 'max:12'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:100'],
            'homeroom_teacher_id' => ['nullable', 'integer', 'exists:teachers,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $classRoom->update([
            'name' => $validated['name'],
            'grade_level' => (int) $validated['grade_level'],
            'capacity' => $validated['capacity'] ?? null,
            'homeroom_teacher_id' => $validated['homeroom_teacher_id'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLogger::log('update_class', "Memperbarui kelas {$classRoom->name}", $classRoom, $request);

        return redirect()
            ->route('admin.classes.show', $classRoom)
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    /**
     * 5.3.d Halaman pengelolaan anggota kelas.
     */
    public function members(ClassRoom $classRoom)
    {
        $classRoom->load(['homeroomTeacher.user', 'students.user', 'students.academicYear']);

        $availableStudents = Student::with(['user', 'classRoom'])
            ->where(function ($q) use ($classRoom) {
                $q->whereNull('class_room_id')
                    ->orWhere('class_room_id', '!=', $classRoom->id);
            })
            ->whereHas('user', fn ($uq) => $uq->where('is_active', true))
            ->orderBy('nipd')
            ->get();

        $academicYears = AcademicYear::orderByDesc('is_active')->orderByDesc('name')->get();

        return view('admin.classes.members', compact(
            'classRoom',
            'availableStudents',
            'academicYears'
        ));
    }

    /**
     * 5.3.d Menambah atau memindahkan siswa menjadi anggota kelas.
     */
    public function addMember(Request $request, ClassRoom $classRoom)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'academic_year_id' => ['nullable', 'integer', 'exists:academic_years,id'],
        ]);

        $currentCount = $classRoom->students()->count();
        if ($classRoom->capacity && $currentCount >= $classRoom->capacity) {
            return back()->with('error', "Kapasitas kelas {$classRoom->name} sudah penuh ({$classRoom->capacity} siswa).");
        }

        $student = Student::with('user')->findOrFail($validated['student_id']);
        $yearId = $validated['academic_year_id']
            ?? $student->academic_year_id
            ?? AcademicYear::where('is_active', true)->value('id');

        DB::transaction(function () use ($student, $classRoom, $yearId, $request) {
            StudentClassHistory::where('student_id', $student->id)
                ->where('is_current', true)
                ->update([
                    'is_current' => false,
                    'end_date' => now()->toDateString(),
                ]);

            $student->update([
                'class_room_id' => $classRoom->id,
                'academic_year_id' => $yearId,
            ]);

            if ($yearId) {
                StudentClassHistory::create([
                    'student_id' => $student->id,
                    'class_room_id' => $classRoom->id,
                    'academic_year_id' => $yearId,
                    'semester_id' => Semester::where('academic_year_id', $yearId)->where('is_active', true)->value('id'),
                    'start_date' => now()->toDateString(),
                    'is_current' => true,
                ]);
            }

            ActivityLogger::log('add_class_member', "Memasukkan siswa {$student->user->name} ke kelas {$classRoom->name}", $classRoom, $request);
        });

        return back()->with('success', "Siswa {$student->user->name} berhasil ditambahkan ke kelas {$classRoom->name}.");
    }

    /**
     * 5.3.d Mengeluarkan siswa dari kelas.
     */
    public function removeMember(Request $request, ClassRoom $classRoom, Student $student)
    {
        abort_if((int) $student->class_room_id !== (int) $classRoom->id, 404);

        $student->load('user');

        DB::transaction(function () use ($student, $classRoom, $request) {
            StudentClassHistory::where('student_id', $student->id)
                ->where('class_room_id', $classRoom->id)
                ->where('is_current', true)
                ->update([
                    'is_current' => false,
                    'end_date' => now()->toDateString(),
                ]);

            $student->update(['class_room_id' => null]);

            ActivityLogger::log('remove_class_member', "Mengeluarkan siswa {$student->user->name} dari kelas {$classRoom->name}", $classRoom, $request);
        });

        return back()->with('success', "Siswa {$student->user->name} dikeluarkan dari kelas {$classRoom->name}.");
    }

    /**
     * Menghapus kelas.
     */
    public function destroy(Request $request, ClassRoom $classRoom)
    {
        $name = $classRoom->name;
        ActivityLogger::log('delete_class', "Menghapus kelas {$name}", $classRoom, $request);
        $classRoom->delete();

        return redirect()
            ->route('admin.classes.index')
            ->with('success', "Kelas {$name} berhasil dihapus.");
    }
}
