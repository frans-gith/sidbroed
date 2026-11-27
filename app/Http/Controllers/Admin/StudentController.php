<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentClassHistory;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * 5.1.c Melihat daftar data siswa.
     */
    public function index(Request $request)
    {
        $query = Student::with(['user', 'classRoom', 'academicYear']);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nipd', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('class_room_id')) {
            $query->where('class_room_id', (int) $request->class_room_id);
        }

        if ($request->filled('status')) {
            $isActive = $request->status === 'active';
            $query->whereHas('user', fn ($uq) => $uq->where('is_active', $isActive));
        }

        $students = $query->orderByDesc('id')->paginate(15)->withQueryString();
        $classes = ClassRoom::orderBy('grade_level')->orderBy('name')->get();

        return view('admin.students.index', compact('students', 'classes'));
    }

    /**
     * Form tambah siswa.
     */
    public function create()
    {
        $classes = ClassRoom::where('is_active', true)->orderBy('grade_level')->orderBy('name')->get();
        $academicYears = AcademicYear::orderByDesc('is_active')->orderByDesc('name')->get();

        return view('admin.students.create', compact('classes', 'academicYears'));
    }

    /**
     * 5.1.a Menambah data siswa.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'nipd' => ['required', 'string', 'max:30', 'unique:students,nipd'],
            'nis' => ['nullable', 'string', 'max:30', 'unique:students,nis'],
            'nisn' => ['nullable', 'string', 'max:30', 'unique:students,nisn'],
            'class_room_id' => ['nullable', 'integer', 'exists:class_rooms,id'],
            'academic_year_id' => ['nullable', 'integer', 'exists:academic_years,id'],
            'birth_place' => ['nullable', 'string', 'max:150'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:2000'],
            'parent_name' => ['nullable', 'string', 'max:150'],
            'parent_phone' => ['nullable', 'string', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $academicYearId = $validated['academic_year_id']
            ?? AcademicYear::where('is_active', true)->value('id');

        $student = DB::transaction(function () use ($validated, $academicYearId, $request) {
            $user = User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'siswa',
                'is_active' => $request->boolean('is_active', true),
            ]);

            $student = Student::create([
                'user_id' => $user->id,
                'nipd' => $validated['nipd'],
                'nis' => $validated['nis'] ?? null,
                'nisn' => $validated['nisn'] ?? null,
                'class_room_id' => $validated['class_room_id'] ?? null,
                'academic_year_id' => $academicYearId,
                'birth_place' => $validated['birth_place'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'parent_name' => $validated['parent_name'] ?? null,
                'parent_phone' => $validated['parent_phone'] ?? null,
            ]);

            if ($student->class_room_id && $student->academic_year_id) {
                StudentClassHistory::create([
                    'student_id' => $student->id,
                    'class_room_id' => $student->class_room_id,
                    'academic_year_id' => $student->academic_year_id,
                    'semester_id' => Semester::where('academic_year_id', $student->academic_year_id)->where('is_active', true)->value('id'),
                    'start_date' => now()->toDateString(),
                    'is_current' => true,
                ]);
            }

            ActivityLogger::log('create_student', "Menambah siswa {$user->name} (NIPD: {$student->nipd})", $student, $request);

            return $student;
        });

        return redirect()
            ->route('admin.students.show', $student)
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    /**
     * 5.1.c Melihat detail data siswa.
     */
    public function show(Student $student)
    {
        $student->load([
            'user',
            'classRoom',
            'academicYear',
            'classHistories.classRoom',
            'classHistories.academicYear',
            'classHistories.semester',
        ]);

        return view('admin.students.show', compact('student'));
    }

    /**
     * Form ubah siswa & kelas siswa.
     */
    public function edit(Student $student)
    {
        $student->load(['user', 'classRoom', 'academicYear']);
        $classes = ClassRoom::orderBy('grade_level')->orderBy('name')->get();
        $academicYears = AcademicYear::orderByDesc('is_active')->orderByDesc('name')->get();

        return view('admin.students.edit', compact('student', 'classes', 'academicYears'));
    }

    /**
     * 5.1.b Mengubah data siswa & 5.1.e Mengelola data kelas siswa.
     */
    public function update(Request $request, Student $student)
    {
        $student->load('user');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($student->user_id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($student->user_id)],
            'password' => ['nullable', 'string', 'min:6'],
            'nipd' => ['required', 'string', 'max:30', Rule::unique('students', 'nipd')->ignore($student->id)],
            'nis' => ['nullable', 'string', 'max:30', Rule::unique('students', 'nis')->ignore($student->id)],
            'nisn' => ['nullable', 'string', 'max:30', Rule::unique('students', 'nisn')->ignore($student->id)],
            'class_room_id' => ['nullable', 'integer', 'exists:class_rooms,id'],
            'academic_year_id' => ['nullable', 'integer', 'exists:academic_years,id'],
            'birth_place' => ['nullable', 'string', 'max:150'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:2000'],
            'parent_name' => ['nullable', 'string', 'max:150'],
            'parent_phone' => ['nullable', 'string', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($student, $validated, $request) {
            $oldClassId = $student->class_room_id;
            $oldYearId = $student->academic_year_id;

            $userData = [
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'is_active' => $request->boolean('is_active'),
            ];
            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }
            $student->user->update($userData);

            $newClassId = $validated['class_room_id'] ?? null;
            $newYearId = $validated['academic_year_id'] ?? $oldYearId;

            $student->update([
                'nipd' => $validated['nipd'],
                'nis' => $validated['nis'] ?? null,
                'nisn' => $validated['nisn'] ?? null,
                'class_room_id' => $newClassId,
                'academic_year_id' => $newYearId,
                'birth_place' => $validated['birth_place'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'parent_name' => $validated['parent_name'] ?? null,
                'parent_phone' => $validated['parent_phone'] ?? null,
            ]);

            if ((int) $oldClassId !== (int) $newClassId || (int) $oldYearId !== (int) $newYearId) {
                StudentClassHistory::where('student_id', $student->id)
                    ->where('is_current', true)
                    ->update([
                        'is_current' => false,
                        'end_date' => now()->toDateString(),
                    ]);

                if ($newClassId && $newYearId) {
                    StudentClassHistory::create([
                        'student_id' => $student->id,
                        'class_room_id' => $newClassId,
                        'academic_year_id' => $newYearId,
                        'semester_id' => Semester::where('academic_year_id', $newYearId)->where('is_active', true)->value('id'),
                        'start_date' => now()->toDateString(),
                        'is_current' => true,
                    ]);
                }
            }

            ActivityLogger::log('update_student', "Memperbarui data siswa {$student->user->name} (NIPD: {$student->nipd})", $student, $request);
        });

        return redirect()
            ->route('admin.students.show', $student)
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * 5.1.d Menonaktifkan atau mengaktifkan kembali data siswa.
     */
    public function toggleStatus(Request $request, Student $student)
    {
        $student->load('user');
        $newState = !$student->user->is_active;

        $student->user->update(['is_active' => $newState]);

        $label = $newState ? 'mengaktifkan' : 'menonaktifkan';
        ActivityLogger::log('toggle_student_status', "Admin {$label} akun siswa {$student->user->name}", $student, $request);

        return back()->with('success', 'Status akun siswa berhasil diperbarui.');
    }

    /**
     * 5.1.d Menghapus data siswa.
     */
    public function destroy(Request $request, Student $student)
    {
        $student->load('user');
        $name = $student->user->name ?? $student->nipd;

        DB::transaction(function () use ($student, $name, $request) {
            ActivityLogger::log('delete_student', "Menghapus data siswa {$name} (NIPD: {$student->nipd})", $student, $request);
            $user = $student->user;
            $student->delete();
            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('admin.students.index')
            ->with('success', "Data siswa {$name} berhasil dihapus.");
    }
}
