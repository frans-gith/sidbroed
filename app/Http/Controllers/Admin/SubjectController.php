<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Semester;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherSubject;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    /**
     * Daftar mata pelajaran.
     */
    public function index(Request $request)
    {
        $query = Subject::withCount('teacherSubjects');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $subjects = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.subjects.index', compact('subjects'));
    }

    /**
     * Form tambah mata pelajaran.
     */
    public function create()
    {
        return view('admin.subjects.create');
    }

    /**
     * 5.4.a Menambah mata pelajaran.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:subjects,code'],
            'name' => ['required', 'string', 'max:100', 'unique:subjects,name'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $subject = Subject::create([
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLogger::log('create_subject', "Menambah mata pelajaran {$subject->name} ({$subject->code})", $subject, $request);

        return redirect()
            ->route('admin.subjects.show', $subject)
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    /**
     * Detail mata pelajaran & penugasan guru pengampu.
     */
    public function show(Subject $subject)
    {
        $subject->load([
            'teacherSubjects.teacher.user',
            'teacherSubjects.classRoom',
            'teacherSubjects.academicYear',
            'teacherSubjects.semester',
        ]);

        $teachers = Teacher::with('user')
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->orderBy('id')
            ->get();
        $classes = ClassRoom::where('is_active', true)->orderBy('grade_level')->orderBy('name')->get();
        $academicYears = AcademicYear::orderByDesc('is_active')->orderByDesc('name')->get();
        $semesters = Semester::with('academicYear')->orderByDesc('is_active')->orderBy('semester_number')->get();

        return view('admin.subjects.show', compact(
            'subject',
            'teachers',
            'classes',
            'academicYears',
            'semesters'
        ));
    }

    /**
     * Form ubah mata pelajaran.
     */
    public function edit(Subject $subject)
    {
        return view('admin.subjects.edit', compact('subject'));
    }

    /**
     * 5.4.b Mengubah mata pelajaran.
     */
    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('subjects', 'code')->ignore($subject->id)],
            'name' => ['required', 'string', 'max:100', Rule::unique('subjects', 'name')->ignore($subject->id)],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $subject->update([
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLogger::log('update_subject', "Memperbarui mata pelajaran {$subject->name}", $subject, $request);

        return redirect()
            ->route('admin.subjects.show', $subject)
            ->with('success', 'Data mata pelajaran berhasil diperbarui.');
    }

    /**
     * 5.4.d Mengatur status mata pelajaran.
     */
    public function toggleStatus(Request $request, Subject $subject)
    {
        $subject->update(['is_active' => !$subject->is_active]);

        $statusText = $subject->is_active ? 'diaktifkan' : 'dinonaktifkan';
        ActivityLogger::log('toggle_subject_status', "Mata pelajaran {$subject->name} {$statusText}", $subject, $request);

        return back()->with('success', "Mata pelajaran {$subject->name} berhasil {$statusText}.");
    }

    /**
     * 5.4.c Menentukan guru pengampu mata pelajaran.
     */
    public function assignTeacher(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'teacher_id' => ['required', 'integer', 'exists:teachers,id'],
            'class_room_id' => ['required', 'integer', 'exists:class_rooms,id'],
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'semester_id' => ['nullable', 'integer', 'exists:semesters,id'],
        ]);

        $exists = TeacherSubject::where('teacher_id', $validated['teacher_id'])
            ->where('subject_id', $subject->id)
            ->where('class_room_id', $validated['class_room_id'])
            ->where('academic_year_id', $validated['academic_year_id'])
            ->where('semester_id', $validated['semester_id'] ?? null)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Penugasan guru pengampu tersebut sudah terdaftar.');
        }

        $assignment = TeacherSubject::create([
            'teacher_id' => (int) $validated['teacher_id'],
            'subject_id' => $subject->id,
            'class_room_id' => (int) $validated['class_room_id'],
            'academic_year_id' => (int) $validated['academic_year_id'],
            'semester_id' => $validated['semester_id'] ?? null,
        ]);

        ActivityLogger::log('assign_subject_teacher', "Menetapkan guru pengampu pada mata pelajaran {$subject->name}", $assignment, $request);

        return back()->with('success', 'Guru pengampu berhasil ditetapkan.');
    }

    /**
     * Menghapus penugasan guru pengampu.
     */
    public function removeTeacher(Request $request, Subject $subject, TeacherSubject $assignment)
    {
        abort_if((int) $assignment->subject_id !== (int) $subject->id, 404);

        ActivityLogger::log('remove_subject_teacher', "Menghapus penugasan guru pengampu dari {$subject->name}", $assignment, $request);
        $assignment->delete();

        return back()->with('success', 'Penugasan guru pengampu berhasil dihapus.');
    }

    /**
     * Menghapus mata pelajaran.
     */
    public function destroy(Request $request, Subject $subject)
    {
        $name = $subject->name;
        ActivityLogger::log('delete_subject', "Menghapus mata pelajaran {$name}", $subject, $request);
        $subject->delete();

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', "Mata pelajaran {$name} berhasil dihapus.");
    }
}
