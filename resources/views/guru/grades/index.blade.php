@extends('guru.layouts.app')

@section('title', 'Daftar Nilai Siswa')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Daftar Nilai Siswa</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola, ubah, dan pantau seluruh nilai akademik yang Anda masukkan.</p>
        </div>

        <a href="{{ route('guru.grades.create', ['teacher_subject_id' => request('teacher_subject_id')]) }}"
           class="inline-flex items-center justify-center rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">
            + Input Nilai Baru
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-400">Total Penilaian</p>
            <p class="mt-2 text-2xl font-bold text-slate-800">{{ number_format($totalGrades) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-400">Rata-rata Nilai</p>
            <p class="mt-2 text-2xl font-bold text-blue-700">{{ number_format($averageScore, 2) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-400">Nilai Tertinggi</p>
            <p class="mt-2 text-2xl font-bold text-emerald-700">{{ number_format($highestScore, 2) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-400">Nilai Terendah</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">{{ number_format($lowestScore, 2) }}</p>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form action="{{ route('guru.grades.index') }}" method="GET" class="grid grid-cols-1 gap-3 md:grid-cols-12">
            <div class="md:col-span-4">
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Kelas & Mata Pelajaran</label>
                <select name="teacher_subject_id" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="">Semua Kelas & Mapel</option>
                    @foreach($assignments as $a)
                        <option value="{{ $a->id }}" @selected((string) request('teacher_subject_id') === (string) $a->id)>
                            {{ $a->classRoom->name ?? '-' }} - {{ $a->subject->name ?? '-' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Jenis Penilaian</label>
                <select name="assessment_type" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="">Semua Jenis</option>
                    @foreach($assessmentTypes as $key => $label)
                        <option value="{{ $key }}" @selected(request('assessment_type') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Cari Siswa / Penilaian</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama siswa, NIPD, atau tugas..."
                       class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            </div>

            <div class="flex items-end gap-2 md:col-span-2">
                <button type="submit" class="flex-1 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                    Filter
                </button>
                <a href="{{ route('guru.grades.index') }}" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @if($grades->count())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-4">Siswa</th>
                            <th class="px-5 py-4">Kelas & Mapel</th>
                            <th class="px-5 py-4">Penilaian</th>
                            <th class="px-5 py-4">Jenis</th>
                            <th class="px-5 py-4">Semester</th>
                            <th class="px-5 py-4">Nilai</th>
                            <th class="px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($grades as $grade)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-slate-800">{{ $grade->student->user->name ?? '-' }}</div>
                                    <div class="text-xs text-slate-400">NIPD: {{ $grade->student->nipd ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-medium text-slate-700">{{ $grade->teacherSubject->subject->name ?? '-' }}</div>
                                    <div class="text-xs text-slate-400">{{ $grade->teacherSubject->classRoom->name ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-4 font-medium text-slate-700">{{ $grade->assessment_name }}</td>
                                <td class="px-5 py-4">
                                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold uppercase text-slate-700">
                                        {{ $assessmentTypes[$grade->assessment_type] ?? $grade->assessment_type }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-slate-600">{{ $grade->semester->name ?? '-' }}</td>
                                <td class="px-5 py-4">
                                    <span class="rounded-lg px-3 py-1 text-sm font-bold {{ $grade->score >= 75 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ number_format((float) $grade->score, 2) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('guru.grades.show', $grade) }}" class="text-xs font-semibold text-blue-700 hover:underline mr-2">Detail</a>
                                    <a href="{{ route('guru.grades.edit', $grade) }}" class="text-xs font-semibold text-amber-700 hover:underline mr-2">Edit</a>
                                    <form action="{{ route('guru.grades.destroy', $grade) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus data nilai ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-4">{{ $grades->links() }}</div>
        @else
            <div class="p-12 text-center text-sm text-slate-500">Belum ada data nilai tercatat untuk filter ini.</div>
        @endif
    </div>
</div>
@endsection
