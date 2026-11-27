
@extends('guru.layouts.app')

@section('title', 'Input Nilai Siswa')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Input Nilai Siswa</h1>
        <p class="mt-1 text-sm text-slate-500">Pilih kelas, mata pelajaran, dan semester untuk menginput nilai siswa secara massal.</p>
    </div>

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-bold">Terjadi kesalahan:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form method="GET" action="{{ route('guru.grades.create') }}" class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-700">Kelas dan Mata Pelajaran</label>
                <select name="teacher_subject_id" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm">
                    <option value="">-- Pilih Kelas dan Mata Pelajaran --</option>
                    @foreach($assignments as $a)
                        <option value="{{ $a->id }}" @selected((string) request('teacher_subject_id') === (string) $a->id)>
                            {{ $a->classRoom->name ?? '-' }} — {{ $a->subject->name ?? '-' }} ({{ $a->academicYear->name ?? '-' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">
                    Tampilkan Daftar Siswa
                </button>
            </div>
        </form>
    </div>

    @if($selectedAssignment)
        <form method="POST" action="{{ route('guru.grades.store') }}" class="space-y-6">
            @csrf
            <input type="hidden" name="teacher_subject_id" value="{{ $selectedAssignment->id }}">

            <div class="grid grid-cols-1 gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:grid-cols-3">

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Semester</label>
                    <select name="semester_id" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                        <option value="">-- Pilih Semester --</option>
                        @foreach($semesters as $semester)
                            <option value="{{ $semester->id }}"
                                @selected((string) old('semester_id', $selectedAssignment->semester_id) === (string) $semester->id)>
                                {{ $semester->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Jenis Penilaian</label>
                    <select name="assessment_type" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                        @foreach($assessmentTypes as $key => $label)
                            <option value="{{ $key }}" @selected(old('assessment_type') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Nama Penilaian</label>
                    <input type="text" name="assessment_name" value="{{ old('assessment_name') }}" required
                           placeholder="Contoh: Tugas 1 / UH Bab 2 / UTS"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 class="font-bold text-slate-800">
                            {{ $selectedAssignment->subject->name ?? '-' }} — Kelas {{ $selectedAssignment->classRoom->name ?? '-' }}
                        </h2>
                        <p class="text-xs text-slate-500">Masukkan nilai skala 0 - 100. Siswa dengan kolom nilai kosong tidak akan disimpan.</p>
                    </div>
                    <span class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                        {{ $students->count() }} Siswa
                    </span>
                </div>

                @if($students->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                                <tr>
                                    <th class="px-5 py-4">No.</th>
                                    <th class="px-5 py-4">NIPD</th>
                                    <th class="px-5 py-4">Nama Siswa</th>
                                    <th class="px-5 py-4">Nilai (0-100)</th>
                                    <th class="px-5 py-4">Catatan (Opsional)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($students as $index => $student)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-5 py-3 text-slate-500">{{ $index + 1 }}</td>
                                        <td class="px-5 py-3 font-medium text-slate-700">{{ $student->nipd }}</td>
                                        <td class="px-5 py-3 font-semibold text-slate-800">{{ $student->name }}</td>
                                        <td class="px-5 py-3">
                                            <input type="number" step="0.01" min="0" max="100"
                                                   name="scores[{{ $student->id }}][score]"
                                                   value="{{ old("scores.{$student->id}.score") }}"
                                                   placeholder="0 - 100"
                                                   class="w-32 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                        </td>
                                        <td class="px-5 py-3">
                                            <input type="text"
                                                   name="scores[{{ $student->id }}][notes]"
                                                   value="{{ old("scores.{$student->id}.notes") }}"
                                                   placeholder="Catatan guru..."
                                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-200 p-5">
                        <a href="{{ route('guru.grades.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700">Batal</a>
                        <button type="submit" class="rounded-xl bg-blue-700 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
                            Simpan Nilai Siswa
                        </button>
                    </div>
                @else
                    <div class="p-10 text-center text-sm text-slate-500">Belum ada siswa aktif pada kelas ini.</div>
                @endif
            </div>
        </form>
    @endif
</div>
@endsection
