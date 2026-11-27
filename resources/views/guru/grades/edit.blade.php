@extends('guru.layouts.app')

@section('title', 'Edit Nilai Siswa')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Edit Nilai Siswa</h1>
            <p class="mt-1 text-sm text-slate-500">Perbarui skor atau keterangan penilaian siswa.</p>
        </div>
        <a href="{{ route('guru.grades.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700">Kembali</a>
    </div>

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-6 grid grid-cols-1 gap-4 rounded-xl bg-slate-50 p-4 sm:grid-cols-3 text-sm">
            <div>
                <p class="text-xs text-slate-400">Nama Siswa</p>
                <p class="font-bold text-slate-800">{{ $grade->student->user->name ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400">Kelas</p>
                <p class="font-bold text-slate-800">{{ $grade->teacherSubject->classRoom->name ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400">Mata Pelajaran</p>
                <p class="font-bold text-slate-800">{{ $grade->teacherSubject->subject->name ?? '-' }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('guru.grades.update', $grade) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Semester</label>
                    <select name="semester_id" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                        @foreach($semesters as $sem)
                            <option value="{{ $sem->id }}" @selected((string) old('semester_id', $grade->semester_id) === (string) $sem->id)>
                                {{ $sem->name }} ({{ $sem->academicYear->name ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Jenis Penilaian</label>
                    <select name="assessment_type" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                        @foreach($assessmentTypes as $key => $label)
                            <option value="{{ $key }}" @selected(old('assessment_type', $grade->assessment_type) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Penilaian</label>
                    <input type="text" name="assessment_name" value="{{ old('assessment_name', $grade->assessment_name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Nilai (0 - 100)</label>
                    <input type="number" step="0.01" min="0" max="100" name="score" value="{{ old('score', $grade->score) }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Catatan</label>
                <textarea name="notes" rows="3" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('notes', $grade->notes) }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('guru.grades.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700">Batal</a>
                <button type="submit" class="rounded-xl bg-blue-700 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
