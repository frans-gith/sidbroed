<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AcademicYearController extends Controller
{
    public function index()
    {
        $academicYears = AcademicYear::withCount('semesters')
            ->orderByDesc('start_date')
            ->paginate(10);

        $totalAcademicYears = AcademicYear::count();

        $activeAcademicYear = AcademicYear::where('is_active', true)->first();

        return view('admin.academic-years.index', compact(
            'academicYears',
            'totalAcademicYears',
            'activeAcademicYear'
        ));
    }

    public function create()
    {
        return view('admin.academic-years.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:20',
                'regex:/^\d{4}\/\d{4}$/',
                'unique:academic_years,name',
            ],
            'start_date' => [
                'required',
                'date',
            ],
            'end_date' => [
                'required',
                'date',
                'after:start_date',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ], [
            'name.required' => 'Nama tahun akademik wajib diisi.',
            'name.max' => 'Nama tahun akademik maksimal 20 karakter.',
            'name.regex' => 'Format tahun akademik harus seperti 2026/2027.',
            'name.unique' => 'Tahun akademik tersebut sudah terdaftar.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'end_date.required' => 'Tanggal selesai wajib diisi.',
            'end_date.after' => 'Tanggal selesai harus setelah tanggal mulai.',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $isActive = $request->boolean('is_active');

            if ($isActive) {
                AcademicYear::query()->update(['is_active' => false]);
            }

            AcademicYear::create([
                'name' => $validated['name'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'is_active' => $isActive,
            ]);
        });

        return redirect()
            ->route('admin.academic-years.index')
            ->with('success', 'Tahun akademik berhasil ditambahkan.');
    }

    public function edit(AcademicYear $academicYear)
    {
        return view('admin.academic-years.edit', compact('academicYear'));
    }

    public function update(Request $request, AcademicYear $academicYear)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:20',
                'regex:/^\d{4}\/\d{4}$/',
                Rule::unique('academic_years', 'name')->ignore($academicYear->id),
            ],
            'start_date' => [
                'required',
                'date',
            ],
            'end_date' => [
                'required',
                'date',
                'after:start_date',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ], [
            'name.required' => 'Nama tahun akademik wajib diisi.',
            'name.max' => 'Nama tahun akademik maksimal 20 karakter.',
            'name.regex' => 'Format tahun akademik harus seperti 2026/2027.',
            'name.unique' => 'Tahun akademik tersebut sudah terdaftar.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'end_date.required' => 'Tanggal selesai wajib diisi.',
            'end_date.after' => 'Tanggal selesai harus setelah tanggal mulai.',
        ]);

        DB::transaction(function () use ($validated, $request, $academicYear) {
            $isActive = $request->boolean('is_active');

            if ($isActive) {
                AcademicYear::where('id', '!=', $academicYear->id)
                    ->update(['is_active' => false]);
            }

            $academicYear->update([
                'name' => $validated['name'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'is_active' => $isActive,
            ]);
        });

        return redirect()
            ->route('admin.academic-years.index')
            ->with('success', 'Tahun akademik berhasil diperbarui.');
    }

    public function activate(AcademicYear $academicYear)
    {
        DB::transaction(function () use ($academicYear) {
            AcademicYear::query()->update(['is_active' => false]);

            $academicYear->update(['is_active' => true]);
        });

        return redirect()
            ->route('admin.academic-years.index')
            ->with('success', 'Tahun akademik ' . $academicYear->name . ' berhasil diaktifkan.');
    }

    public function destroy(AcademicYear $academicYear)
    {
        if ($academicYear->is_active) {
            return redirect()
                ->route('admin.academic-years.index')
                ->with('error', 'Tahun akademik yang sedang aktif tidak dapat dihapus.');
        }

        if ($academicYear->semesters()->exists()) {
            return redirect()
                ->route('admin.academic-years.index')
                ->with('error', 'Tahun akademik tidak dapat dihapus karena masih memiliki data semester.');
        }

        $academicYear->delete();

        return redirect()
            ->route('admin.academic-years.index')
            ->with('success', 'Tahun akademik berhasil dihapus.');
    }
}
