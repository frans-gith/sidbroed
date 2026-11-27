<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    /**
     * Menampilkan seluruh nilai milik siswa yang login.
     */
    public function index(Request $request)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $query = Grade::query()
            ->join('teacher_subjects as ts', 'ts.id', '=', 'grades.teacher_subject_id')
            ->join('subjects as sub', 'sub.id', '=', 'ts.subject_id')
            ->join('teachers as t', 't.id', '=', 'ts.teacher_id')
            ->join('users as guru', 'guru.id', '=', 't.user_id')
            ->where('grades.student_id', $student->id)
            ->select([
                'grades.*',
                'sub.name as subject_name',
                'sub.code as subject_code',
                'guru.name as teacher_name',
            ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('sub.name', 'like', "%{$search}%")
                    ->orWhere('grades.assessment_name', 'like', "%{$search}%")
                    ->orWhere('guru.name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('grades.assessment_type', $request->type);
        }

        $grades = $query
            ->orderBy('sub.name')
            ->orderByDesc('grades.created_at')
            ->get();

        $totalGrades = $grades->count();

        $averageGrade = $totalGrades > 0
            ? round($grades->avg('score'), 2)
            : 0;

        $highestGrade = $totalGrades > 0
            ? $grades->max('score')
            : 0;

        $lowestGrade = $totalGrades > 0
            ? $grades->min('score')
            : 0;

        return view('siswa.grades.index', compact(
            'student',
            'grades',
            'totalGrades',
            'averageGrade',
            'highestGrade',
            'lowestGrade'
        ));
    }

    /**
     * Menampilkan detail nilai.
     */
    public function show($id)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $grade = Grade::query()
            ->join('teacher_subjects as ts', 'ts.id', '=', 'grades.teacher_subject_id')
            ->join('subjects as sub', 'sub.id', '=', 'ts.subject_id')
            ->join('teachers as t', 't.id', '=', 'ts.teacher_id')
            ->join('users as guru', 'guru.id', '=', 't.user_id')
            ->where('grades.id', $id)
            ->where('grades.student_id', $student->id)
            ->select([
                'grades.*',
                'sub.name as subject_name',
                'sub.code as subject_code',
                'guru.name as teacher_name',
            ])
            ->firstOrFail();

        return view('siswa.grades.detail', compact(
            'student',
            'grade'
        ));
    }
}