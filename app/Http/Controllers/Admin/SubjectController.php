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
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $subjects = Subject::query()
            ->with([
                'teacherSubjects.teacher.user',
                'teacherSubjects.classRoom',
                'teacherSubjects.academicYear',
                'teacherSubjects.semester',
            ])
            ->withCount('teacherSubjects')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                if ($request->status === 'active') {
                    $query->where('is_active', true);
                } elseif ($request->status === 'inactive') {
                    $query->where('is_active', false);
                }
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $totalSubjects = Subject::count();
        $activeSubjects = Subject::where('is_active', true)->count();
        $totalAssignments = TeacherSubject::count();

        return view('admin.subjects.index', compact(
            'subjects',
            'totalSubjects',
            'activeSubjects',
            'totalAssignments'
        ));
    }

    public function create()
    {
        $teachers = Teacher::with('user')
            ->get()
            ->sortBy(fn ($teacher) => $teacher->user->name ?? '')
            ->values();

        $classes = ClassRoom::orderBy('grade_level')
            ->orderBy('name')
            ->get();

        $academicYears = AcademicYear::orderByDesc('id')->get();
        $semesters = Semester::with('academicYear')->orderBy('id')->get();

        return view('admin.subjects.create', compact(
            'teachers',
            'classes',
            'academicYears',
            'semesters'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                'unique:subjects,code',
            ],
            'name' => [
                'required',
                'string',
                'max:150',
                'unique:subjects,name',
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],

            'teacher_id' => ['nullable', 'required_with:class_room_id,academic_year_id', 'exists:teachers,id'],
            'class_room_id' => ['nullable', 'required_with:teacher_id,academic_year_id', 'exists:class_rooms,id'],
            'academic_year_id' => ['nullable', 'required_with:teacher_id,class_room_id', 'exists:academic_years,id'],
            'semester_id' => ['nullable', 'exists:semesters,id'],
        ], [
            'code.required' => 'Kode mata pelajaran wajib diisi.',
            'code.unique' => 'Kode mata pelajaran sudah digunakan.',
            'name.required' => 'Nama mata pelajaran wajib diisi.',
            'name.unique' => 'Nama mata pelajaran sudah digunakan.',
            'teacher_id.required_with' => 'Guru pengampu wajib dipilih jika penugasan kelas diisi.',
            'class_room_id.required_with' => 'Kelas wajib dipilih jika guru pengampu diisi.',
            'academic_year_id.required_with' => 'Tahun akademik wajib dipilih jika guru pengampu diisi.',
        ]);

        if (!empty($validated['semester_id']) && !empty($validated['academic_year_id'])) {
            $semesterExists = Semester::where('id', $validated['semester_id'])
                ->where('academic_year_id', $validated['academic_year_id'])
                ->exists();

            if (!$semesterExists) {
                return back()->withInput()->withErrors([
                    'semester_id' => 'Semester tidak sesuai dengan tahun akademik yang dipilih.',
                ]);
            }
        }

        $subject = DB::transaction(function () use ($validated) {
            $subject = Subject::create([
                'code' => $validated['code'],
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'is_active' => $validated['is_active'] ?? true,
            ]);

            if (!empty($validated['teacher_id'])) {
                TeacherSubject::create([
                    'teacher_id' => $validated['teacher_id'],
                    'subject_id' => $subject->id,
                    'class_room_id' => $validated['class_room_id'],
                    'academic_year_id' => $validated['academic_year_id'],
                    'semester_id' => $validated['semester_id'] ?? null,
                ]);
            }

            ActivityLogger::log(
                'Membuat mata pelajaran',
                'Menambahkan mata pelajaran ' . $subject->name
            );

            return $subject;
        });

        return redirect()
            ->route('admin.subjects.show', $subject)
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function show(Subject $subject)
    {
        $subject->load([
            'teacherSubjects.teacher.user',
            'teacherSubjects.classRoom',
            'teacherSubjects.academicYear',
            'teacherSubjects.semester',
        ]);

        $teachers = Teacher::with('user')
            ->get()
            ->sortBy(fn ($teacher) => $teacher->user->name ?? '')
            ->values();

        $classes = ClassRoom::orderBy('grade_level')->orderBy('name')->get();
        $academicYears = AcademicYear::orderByDesc('id')->get();
        $semesters = Semester::with('academicYear')->orderBy('id')->get();

        return view('admin.subjects.show', compact(
            'subject',
            'teachers',
            'classes',
            'academicYears',
            'semesters'
        ));
    }

    public function edit(Subject $subject)
    {
        $subject->load([
            'teacherSubjects.teacher.user',
            'teacherSubjects.classRoom',
            'teacherSubjects.academicYear',
            'teacherSubjects.semester',
        ]);

        // Ambil seluruh guru. Tidak menggunakan filter is_active.
        $teachers = Teacher::with('user')
            ->get()
            ->sortBy(fn ($teacher) => $teacher->user->name ?? '')
            ->values();

        $classes = ClassRoom::orderBy('grade_level')
            ->orderBy('name')
            ->get();

        $academicYears = AcademicYear::orderByDesc('id')->get();

        $semesters = Semester::with('academicYear')
            ->orderBy('id')
            ->get();

        // Gunakan tahun akademik aktif; jika tidak ditemukan, gunakan data terbaru.
        $activeAcademicYear = AcademicYear::where('is_active', true)->first()
            ?? AcademicYear::orderByDesc('id')->first();

        $selectedTeacherIds = [];

        if ($activeAcademicYear) {
            $selectedTeacherIds = $subject->teacherSubjects()
                ->where('academic_year_id', $activeAcademicYear->id)
                ->whereNull('semester_id')
                ->pluck('teacher_id')
                ->unique()
                ->values()
                ->toArray();
        }

        return view('admin.subjects.edit', compact(
            'subject',
            'teachers',
            'classes',
            'academicYears',
            'semesters',
            'activeAcademicYear',
            'selectedTeacherIds'
        ));
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('subjects', 'code')->ignore($subject->id),
            ],
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('subjects', 'name')->ignore($subject->id),
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'teacher_ids' => ['nullable', 'array'],
            'teacher_ids.*' => ['required', 'integer', 'distinct', 'exists:teachers,id'],
        ], [
            'code.required' => 'Kode mata pelajaran wajib diisi.',
            'code.unique' => 'Kode mata pelajaran sudah digunakan.',
            'name.required' => 'Nama mata pelajaran wajib diisi.',
            'name.unique' => 'Nama mata pelajaran sudah digunakan.',
            'teacher_ids.*.exists' => 'Salah satu guru yang dipilih tidak ditemukan.',
        ]);

        $activeAcademicYear = AcademicYear::where('is_active', true)->first()
            ?? AcademicYear::orderByDesc('id')->first();

        if (!$activeAcademicYear) {
            return back()
                ->withInput()
                ->with('error', 'Tahun akademik belum tersedia. Tambahkan tahun akademik terlebih dahulu.');
        }

        $classIds = ClassRoom::pluck('id')->toArray();

        $teacherIds = collect($validated['teacher_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        if (!empty($teacherIds) && empty($classIds)) {
            return back()
                ->withInput()
                ->with('error', 'Belum ada data kelas untuk penugasan guru pengampu.');
        }

        DB::transaction(function () use (
            $validated,
            $subject,
            $activeAcademicYear,
            $classIds,
            $teacherIds
        ) {
            $subject->update([
                'code' => $validated['code'],
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'is_active' => $validated['is_active'] ?? false,
            ]);

            // Hanya mengelola penugasan umum (semester_id NULL)
            // pada tahun akademik aktif. Riwayat tahun sebelumnya
            // dan penugasan semester khusus tidak dihapus.
            $currentAssignments = TeacherSubject::where('subject_id', $subject->id)
                ->where('academic_year_id', $activeAcademicYear->id)
                ->whereNull('semester_id');

            if (empty($teacherIds)) {
                $currentAssignments->delete();
            } else {
                $currentAssignments
                    ->whereNotIn('teacher_id', $teacherIds)
                    ->delete();

                // Satu guru ditugaskan ke setiap kelas yang tersedia.
                foreach ($teacherIds as $teacherId) {
                    foreach ($classIds as $classId) {
                        TeacherSubject::firstOrCreate(
                            [
                                'subject_id' => $subject->id,
                                'teacher_id' => $teacherId,
                                'class_room_id' => $classId,
                                'academic_year_id' => $activeAcademicYear->id,
                                'semester_id' => null,
                            ]
                        );
                    }
                }
            }

            ActivityLogger::log(
                'Memperbarui mata pelajaran',
                'Memperbarui mata pelajaran ' . $subject->name .
                ' dan daftar guru pengampu.'
            );
        });

        return redirect()
            ->route('admin.subjects.edit', $subject)
            ->with('success', 'Mata pelajaran dan guru pengampu berhasil diperbarui.');
    }

    public function toggleStatus(Subject $subject)
    {
        $subject->update([
            'is_active' => !$subject->is_active,
        ]);

        ActivityLogger::log(
            'Mengubah status mata pelajaran',
            'Status mata pelajaran ' . $subject->name . ' diubah.'
        );

        return back()->with('success', 'Status mata pelajaran berhasil diperbarui.');
    }

    public function assignTeacher(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'teacher_id' => ['required', 'exists:teachers,id'],
            'class_room_id' => ['required', 'exists:class_rooms,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'semester_id' => ['nullable', 'exists:semesters,id'],
        ]);

        if (!empty($validated['semester_id'])) {
            $semesterExists = Semester::where('id', $validated['semester_id'])
                ->where('academic_year_id', $validated['academic_year_id'])
                ->exists();

            if (!$semesterExists) {
                return back()->withInput()->withErrors([
                    'semester_id' => 'Semester tidak sesuai dengan tahun akademik.',
                ]);
            }
        }

        $duplicate = TeacherSubject::where('subject_id', $subject->id)
            ->where('teacher_id', $validated['teacher_id'])
            ->where('class_room_id', $validated['class_room_id'])
            ->where('academic_year_id', $validated['academic_year_id'])
            ->where('semester_id', $validated['semester_id'] ?? null)
            ->exists();

        if ($duplicate) {
            return back()->with('error', 'Guru tersebut sudah terdaftar sebagai pengampu untuk kelas dan periode ini.');
        }

        TeacherSubject::create([
            'subject_id' => $subject->id,
            'teacher_id' => $validated['teacher_id'],
            'class_room_id' => $validated['class_room_id'],
            'academic_year_id' => $validated['academic_year_id'],
            'semester_id' => $validated['semester_id'] ?? null,
        ]);

        ActivityLogger::log(
            'Menambahkan guru pengampu',
            'Menambahkan guru pengampu untuk mata pelajaran ' . $subject->name
        );

        return back()->with('success', 'Guru pengampu berhasil ditambahkan.');
    }

    public function removeTeacher(Subject $subject, TeacherSubject $assignment)
    {
        if ((int) $assignment->subject_id !== (int) $subject->id) {
            abort(404);
        }

        $assignment->delete();

        ActivityLogger::log(
            'Menghapus guru pengampu',
            'Menghapus guru pengampu dari mata pelajaran ' . $subject->name
        );

        return back()->with('success', 'Guru pengampu berhasil dihapus.');
    }

    public function destroy(Subject $subject)
    {
        if ($subject->teacherSubjects()->exists()) {
            return back()->with(
                'error',
                'Mata pelajaran tidak dapat dihapus karena masih memiliki guru pengampu.'
            );
        }

        $name = $subject->name;
        $subject->delete();

        ActivityLogger::log(
            'Menghapus mata pelajaran',
            'Menghapus mata pelajaran ' . $name
        );

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
