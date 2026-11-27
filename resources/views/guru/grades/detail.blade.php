@extends('guru.layouts.app')

@section('title', 'Detail Nilai Siswa')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Detail Nilai Siswa</h1>
            <p class="mt-1 text-sm text-slate-500">Informasi lengkap penilaian akademik siswa.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('guru.grades.edit', $grade) }}" class="rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">Edit</a>
            <a href="{{ route('guru.grades.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700">Kembali</a>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 pb-5">
            <div>
                <p class="text-xs font-semibold uppercase text-slate-400">Nama Siswa</p>
                <h2 class="mt-1 text-xl font-bold text-slate-800">{{ $grade->student->user->name ?? '-' }}</h2>
                <p class="text-sm text-slate-500">NIPD: {{ $grade->student->nipd ?? '-' }} | Kelas {{ $grade->teacherSubject->classRoom->name ?? '-' }}</p>
            </div>
            <div class="rounded-2xl px-5 py-3 text-center {{ $grade->score >= 75 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                <p class="text-xs font-semibold uppercase">Skor</p>
                <p class="text-3xl font-extrabold">{{ number_format((float) $grade->score, 2) }}</p>
            </div>
        </div>

        <dl class="mt-5 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-xs text-slate-400">Mata Pelajaran</dt>
                <dd class="mt-1 font-semibold text-slate-800">{{ $grade->teacherSubject->subject->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-400">Semester / Tahun Ajaran</dt>
                <dd class="mt-1 font-semibold text-slate-800">{{ $grade->semester->name ?? '-' }} ({{ $grade->teacherSubject->academicYear->name ?? '-' }})</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-400">Jenis Penilaian</dt>
                <dd class="mt-1 font-semibold text-slate-800">{{ $assessmentTypes[$grade->assessment_type] ?? strtoupper($grade->assessment_type) }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-400">Nama Penilaian</dt>
                <dd class="mt-1 font-semibold text-slate-800">{{ $grade->assessment_name }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs text-slate-400">Catatan Guru</dt>
                <dd class="mt-1 rounded-xl bg-slate-50 p-3 text-slate-700">{{ $grade->notes ?: 'Tidak ada catatan tambahan.' }}</dd>
            </div>
        </dl>
    </div>
</div>
@endsection
