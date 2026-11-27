<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Semester;
use App\Models\Teacher;
use App\Models\TeacherSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class GradeController extends Controller
{
    public const ASSESSMENT_TYPES = [
        'tugas' => 'Tugas',
        'ulangan' => 'Ulangan Harian',
        'uts' => 'UTS',
        'uas' => 'UAS',
        'praktik' => 'Praktik',
    ];

    /**
     * Mengambil profil guru yang sedang login.
     */
    private function getTeacher(): Teacher
    {
        $teacher = Teacher::where('user_id', Auth::id())->first();

        abort_if(!$teacher, 403, 'Data guru tidak ditemukan.');

        return $teacher;
    }

    /**
     * Mengambil penugasan mengajar milik guru beserta relasinya.
     */
    private function getTeacherAssignments(Teacher $teacher)
    {
        return TeacherSubject::with([
            'subject',
            'classRoom',
            'academicYear',
            'semester',
        ])
            ->where('teacher_id', $teacher->id)
            ->orderByDesc('academic_year_id')
            ->orderBy('class_room_id')
            ->get();
    }

    /**
     * Memastikan penugasan mengajar benar-benar milik guru yang login.
     */
    private function authorizeAssignment(
        Teacher $teacher,
        int $teacherSubjectId
    ): TeacherSubject {
        $assignment = TeacherSubject::with([
            'subject',
            'classRoom',
            'academicYear',
            'semester',
        ])
            ->where('id', $teacherSubjectId)
            ->where('teacher_id', $teacher->id)
            ->first();

        abort_if(
            !$assignment,
            403,
            'Penugasan mengajar tidak valid atau bukan milik Anda.'
        );

        return $assignment;
    }

    /**
     * Mengambil siswa aktif berdasarkan kelas penugasan.
     *
     * Tidak menggunakan academic_year_id karena data siswa
     * saat ini memiliki academic_year_id NULL.
     */
    private function getStudentsByClass(int $classRoomId)
    {
        return DB::table('students')
            ->join('users', 'users.id', '=', 'students.user_id')
            ->where('students.class_room_id', $classRoomId)
            ->where('users.is_active', true)
            ->select(
                'students.id',
                'students.nipd',
                'students.nis',
                'students.nisn',
                'students.class_room_id',
                'users.name'
            )
            ->orderBy('users.name')
            ->get();
    }

    /**
     * Memastikan data nilai milik penugasan guru yang login.
     */
    private function authorizeGrade(
        Teacher $teacher,
        Grade $grade
    ): Grade {
        $grade->loadMissing([
            'student.user',
            'student.classRoom',
            'teacherSubject.subject',
            'teacherSubject.classRoom',
            'teacherSubject.academicYear',
            'semester',
        ]);

        abort_if(
            !$grade->teacherSubject ||
            (int) $grade->teacherSubject->teacher_id !== (int) $teacher->id,
            403,
            'Anda tidak memiliki akses terhadap data nilai ini.'
        );

        return $grade;
    }

    /**
     * Menu Pilih Kelas dan Mata Pelajaran untuk pengelolaan nilai.
     */
    public function select()
    {
        $teacher = $this->getTeacher();

        $assignments = $this->getTeacherAssignments($teacher);

        $studentCounts = DB::table('students')
            ->select(
                'class_room_id',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('class_room_id')
            ->get()
            ->keyBy('class_room_id');

        $gradeCounts = Grade::whereIn(
            'teacher_subject_id',
            $assignments->pluck('id')
        )
            ->select(
                'teacher_subject_id',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('teacher_subject_id')
            ->pluck('total', 'teacher_subject_id');

        return view('guru.grades.select', compact(
            'teacher',
            'assignments',
            'studentCounts',
            'gradeCounts'
        ));
    }

    /**
     * Daftar nilai seluruh siswa pada kelas yang diajar guru.
     */
    public function index(Request $request)
    {
        $teacher = $this->getTeacher();

        $assignments = $this->getTeacherAssignments($teacher);

        $assignmentIds = $assignments->pluck('id');

        $query = Grade::query()
            ->with([
                'student.user',
                'student.classRoom',
                'teacherSubject.subject',
                'teacherSubject.classRoom',
                'semester',
            ])
            ->whereIn('teacher_subject_id', $assignmentIds);

        if ($request->filled('teacher_subject_id')) {
            $query->where(
                'teacher_subject_id',
                (int) $request->teacher_subject_id
            );
        }

        if ($request->filled('assessment_type')) {
            $query->where(
                'assessment_type',
                $request->assessment_type
            );
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where(
                    'assessment_name',
                    'like',
                    "%{$search}%"
                )
                    ->orWhereHas('student', function ($sq) use ($search) {
                        $sq->where(
                            'nipd',
                            'like',
                            "%{$search}%"
                        )
                            ->orWhereHas('user', function ($uq) use ($search) {
                                $uq->where(
                                    'name',
                                    'like',
                                    "%{$search}%"
                                );
                            });
                    });
            });
        }

        $totalGrades = (clone $query)->count();

        $averageScore = $totalGrades > 0
            ? round((float) (clone $query)->avg('score'), 2)
            : 0;

        $highestScore = $totalGrades > 0
            ? (float) (clone $query)->max('score')
            : 0;

        $lowestScore = $totalGrades > 0
            ? (float) (clone $query)->min('score')
            : 0;

        $grades = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $assessmentTypes = self::ASSESSMENT_TYPES;

        return view('guru.grades.index', compact(
            'grades',
            'assignments',
            'assessmentTypes',
            'totalGrades',
            'averageScore',
            'highestScore',
            'lowestScore'
        ));
    }

    /**
     * Form input nilai siswa per kelas dan mata pelajaran.
     * Semester dipilih berdasarkan tahun ajaran penugasan.
     */
    public function create(Request $request)
    {
        $teacher = $this->getTeacher();

        $assignments = $this->getTeacherAssignments($teacher);

        $assessmentTypes = self::ASSESSMENT_TYPES;

        $selectedAssignment = null;

        $students = collect();

        $semesters = collect();

        if ($request->filled('teacher_subject_id')) {
            $selectedAssignment = $this->authorizeAssignment(
                $teacher,
                (int) $request->teacher_subject_id
            );

            // Mengambil semester berdasarkan tahun ajaran penugasan.
            $semesters = Semester::where(
                'academic_year_id',
                $selectedAssignment->academic_year_id
            )
                ->orderBy('semester_number')
                ->get();

            $students = $this->getStudentsByClass(
                (int) $selectedAssignment->class_room_id
            );
        }

        return view('guru.grades.create', compact(
            'teacher',
            'assignments',
            'selectedAssignment',
            'students',
            'assessmentTypes',
            'semesters'
        ));
    }

    /**
     * Menyimpan input nilai siswa secara massal dalam satu kelas.
     * Semester mengikuti pilihan guru pada formulir.
     */
    public function store(Request $request)
    {
        $teacher = $this->getTeacher();

        $validated = $request->validate([
            'teacher_subject_id' => [
                'required',
                'integer',
            ],
            'semester_id' => [
                'required',
                'integer',
                'exists:semesters,id',
            ],
            'assessment_type' => [
                'required',
                Rule::in(array_keys(self::ASSESSMENT_TYPES)),
            ],
            'assessment_name' => [
                'required',
                'string',
                'max:100',
            ],
            'scores' => [
                'required',
                'array',
                'min:1',
            ],
            'scores.*.score' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],
            'scores.*.notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'teacher_subject_id.required' =>
                'Kelas dan mata pelajaran wajib dipilih.',
            'semester_id.required' =>
                'Semester wajib dipilih.',
            'semester_id.exists' =>
                'Semester yang dipilih tidak valid.',
            'assessment_type.required' =>
                'Jenis penilaian wajib dipilih.',
            'assessment_name.required' =>
                'Nama penilaian wajib diisi.',
            'scores.*.score.numeric' =>
                'Nilai harus berupa angka.',
            'scores.*.score.min' =>
                'Nilai minimal adalah 0.',
            'scores.*.score.max' =>
                'Nilai maksimal adalah 100.',
        ]);

        $assignment = $this->authorizeAssignment(
            $teacher,
            (int) $validated['teacher_subject_id']
        );

        // Pastikan semester sesuai dengan tahun ajaran penugasan.
        $semester = Semester::where('id', $validated['semester_id'])
            ->where('academic_year_id', $assignment->academic_year_id)
            ->first();

        if (!$semester) {
            throw ValidationException::withMessages([
                'semester_id' =>
                    'Semester yang dipilih tidak sesuai dengan tahun ajaran penugasan.',
            ]);
        }

        $filledScores = collect($validated['scores'])
            ->filter(function ($entry) {
                return isset($entry['score']) &&
                    $entry['score'] !== '' &&
                    $entry['score'] !== null;
            });

        if ($filledScores->isEmpty()) {
            throw ValidationException::withMessages([
                'scores' => 'Minimal satu nilai siswa harus diisi.',
            ]);
        }

        $submittedIds = $filledScores
            ->keys()
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        // Validasi siswa berdasarkan kelas penugasan.
        $validStudentIds = DB::table('students')
            ->join('users', 'users.id', '=', 'students.user_id')
            ->where('students.class_room_id', $assignment->class_room_id)
            ->where('users.is_active', true)
            ->whereIn('students.id', $submittedIds)
            ->pluck('students.id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (count($validStudentIds) !== count($submittedIds)) {
            throw ValidationException::withMessages([
                'scores' =>
                    'Terdapat siswa yang tidak aktif atau tidak sesuai dengan kelas penugasan.',
            ]);
        }

        $semesterId = (int) $semester->id;

        DB::transaction(function () use (
            $filledScores,
            $assignment,
            $validated,
            $semesterId
        ) {
            foreach ($filledScores as $studentId => $entry) {
                Grade::updateOrCreate(
                    [
                        'student_id' => (int) $studentId,
                        'teacher_subject_id' => $assignment->id,
                        'semester_id' => $semesterId,
                        'assessment_type' => $validated['assessment_type'],
                        'assessment_name' => trim(
                            $validated['assessment_name']
                        ),
                    ],
                    [
                        'entered_by' => Auth::id(),
                        'score' => round(
                            (float) $entry['score'],
                            2
                        ),
                        'notes' => $entry['notes'] ?? null,
                    ]
                );
            }
        });

        return redirect()
            ->route('guru.grades.index', [
                'teacher_subject_id' => $assignment->id,
            ])
            ->with(
                'success',
                'Nilai '.$filledScores->count().' siswa berhasil disimpan.'
            );
    }

    /**
     * Detail nilai siswa.
     */
    public function show(Grade $grade)
    {
        $teacher = $this->getTeacher();

        $grade = $this->authorizeGrade($teacher, $grade);

        $assessmentTypes = self::ASSESSMENT_TYPES;

        return view('guru.grades.detail', compact(
            'grade',
            'assessmentTypes'
        ));
    }

    /**
     * Form ubah nilai siswa.
     */
    public function edit(Grade $grade)
    {
        $teacher = $this->getTeacher();

        $grade = $this->authorizeGrade($teacher, $grade);

        $assessmentTypes = self::ASSESSMENT_TYPES;

        $semesters = Semester::with('academicYear')
            ->orderByDesc('is_active')
            ->get();

        return view('guru.grades.edit', compact(
            'grade',
            'assessmentTypes',
            'semesters'
        ));
    }

    /**
     * Menyimpan pembaruan nilai siswa.
     */
    public function update(Request $request, Grade $grade)
    {
        $teacher = $this->getTeacher();

        $grade = $this->authorizeGrade($teacher, $grade);

        $validated = $request->validate([
            'semester_id' => [
                'required',
                'integer',
                'exists:semesters,id',
            ],
            'assessment_type' => [
                'required',
                Rule::in(array_keys(self::ASSESSMENT_TYPES)),
            ],
            'assessment_name' => [
                'required',
                'string',
                'max:100',
            ],
            'score' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $grade->update([
            'semester_id' => (int) $validated['semester_id'],
            'assessment_type' => $validated['assessment_type'],
            'assessment_name' => trim(
                $validated['assessment_name']
            ),
            'score' => round(
                (float) $validated['score'],
                2
            ),
            'notes' => $validated['notes'] ?? null,
            'entered_by' => Auth::id(),
        ]);

        return redirect()
            ->route('guru.grades.index', [
                'teacher_subject_id' => $grade->teacher_subject_id,
            ])
            ->with(
                'success',
                'Nilai siswa berhasil diperbarui.'
            );
    }

    /**
     * Menghapus nilai siswa.
     */
    public function destroy(Grade $grade)
    {
        $teacher = $this->getTeacher();

        $grade = $this->authorizeGrade($teacher, $grade);

        $assignmentId = $grade->teacher_subject_id;

        $grade->delete();

        return redirect()
            ->route('guru.grades.index', [
                'teacher_subject_id' => $assignmentId,
            ])
            ->with(
                'success',
                'Data nilai berhasil dihapus.'
            );
    }

    /**
     * Analisis hasil penilaian per asesmen.
     */
    public function analysis(Request $request)
    {
        $teacher = $this->getTeacher();

        $assignments = $this->getTeacherAssignments($teacher);

        $kkm = max(
            0,
            min(100, (float) $request->get('kkm', 75))
        );

        $query = Grade::with([
            'teacherSubject.subject',
            'teacherSubject.classRoom',
        ])
            ->whereIn(
                'teacher_subject_id',
                $assignments->pluck('id')
            );

        if ($request->filled('teacher_subject_id')) {
            $query->where(
                'teacher_subject_id',
                (int) $request->teacher_subject_id
            );
        }

        if ($request->filled('assessment_type')) {
            $query->where(
                'assessment_type',
                $request->assessment_type
            );
        }

        $allGrades = $query->get();

        $analyses = $allGrades
            ->groupBy(function ($g) {
                return $g->teacher_subject_id.'|'.
                    $g->assessment_type.'|'.
                    $g->assessment_name;
            })
            ->map(function ($group) use ($kkm) {
                $first = $group->first();

                $count = $group->count();

                $passed = $group
                    ->filter(fn ($g) => (float) $g->score >= $kkm)
                    ->count();

                return (object) [
                    'subject_name' =>
                        $first->teacherSubject->subject->name ?? '-',

                    'class_name' =>
                        $first->teacherSubject->classRoom->name ?? '-',

                    'assessment_type' =>
                        $first->assessment_type,

                    'assessment_name' =>
                        $first->assessment_name,

                    'total_students' => $count,

                    'average' =>
                        round((float) $group->avg('score'), 2),

                    'highest' =>
                        round((float) $group->max('score'), 2),

                    'lowest' =>
                        round((float) $group->min('score'), 2),

                    'passed_count' => $passed,

                    'remedial_count' => $count - $passed,

                    'pass_rate' => $count > 0
                        ? round(($passed / $count) * 100, 1)
                        : 0,

                    'excellent_count' =>
                        $group->filter(
                            fn ($g) => (float) $g->score >= 85
                        )->count(),

                    'good_count' =>
                        $group->filter(
                            fn ($g) =>
                                (float) $g->score >= 75 &&
                                (float) $g->score < 85
                        )->count(),

                    'fair_count' =>
                        $group->filter(
                            fn ($g) =>
                                (float) $g->score >= 60 &&
                                (float) $g->score < 75
                        )->count(),

                    'poor_count' =>
                        $group->filter(
                            fn ($g) => (float) $g->score < 60
                        )->count(),
                ];
            })
            ->values();

        $assessmentTypes = self::ASSESSMENT_TYPES;

        return view('guru.grades.analysis', compact(
            'assignments',
            'analyses',
            'kkm',
            'assessmentTypes'
        ));
    }

    /**
     * Rekapitulasi nilai siswa per kelas dan mata pelajaran.
     */
    public function recap(Request $request)
    {
        $teacher = $this->getTeacher();

        $assignments = $this->getTeacherAssignments($teacher);

        $selectedAssignment = null;

        $recapRows = collect();

        $selectedId = $request->get(
            'teacher_subject_id',
            $assignments->first()?->id
        );

        if ($selectedId) {
            $selectedAssignment = $this->authorizeAssignment(
                $teacher,
                (int) $selectedId
            );

            // Siswa diambil berdasarkan kelas tanpa academic_year_id.
            $students = $this->getStudentsByClass(
                (int) $selectedAssignment->class_room_id
            );

            $gradesByStudent = Grade::where(
                'teacher_subject_id',
                $selectedAssignment->id
            )
                ->get()
                ->groupBy('student_id');

            $recapRows = $students->map(function ($student) use (
                $gradesByStudent
            ) {
                $studentGrades = $gradesByStudent->get(
                    $student->id,
                    collect()
                );

                $byType = [];

                foreach (array_keys(self::ASSESSMENT_TYPES) as $type) {
                    $typeGrades = $studentGrades->where(
                        'assessment_type',
                        $type
                    );

                    $byType[$type] = $typeGrades->isNotEmpty()
                        ? round((float) $typeGrades->avg('score'), 2)
                        : null;
                }

                return (object) [
                    'student_id' => $student->id,
                    'nipd' => $student->nipd,
                    'name' => $student->name,
                    'by_type' => $byType,
                    'total_assessments' => $studentGrades->count(),
                    'overall_average' => $studentGrades->isNotEmpty()
                        ? round(
                            (float) $studentGrades->avg('score'),
                            2
                        )
                        : null,
                ];
            });
        }

        $assessmentTypes = self::ASSESSMENT_TYPES;

        return view('guru.grades.recap', compact(
            'assignments',
            'selectedAssignment',
            'recapRows',
            'assessmentTypes'
        ));
    }
}
