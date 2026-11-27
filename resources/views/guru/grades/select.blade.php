@extends('guru.layouts.app')

@section('title', 'Pilih Kelas dan Mata Pelajaran')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Pilih Kelas dan Mata Pelajaran</h1>
            <p class="mt-1 text-sm text-slate-500">Pilih penugasan kelas dan mata pelajaran untuk mulai mengelola nilai siswa.</p>
        </div>

        <a href="{{ route('guru.grades.index') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            Lihat Semua Nilai
        </a>
    </div>

    @if($assignments->isEmpty())
        <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center shadow-sm">
            <h3 class="text-lg font-bold text-slate-800">Belum Ada Penugasan Mengajar</h3>
            <p class="mt-1 text-sm text-slate-500">Hubungi administrator sekolah untuk menetapkan mata pelajaran dan kelas ajar Anda.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach($assignments as $assignment)
                @php
                    $key = $assignment->class_room_id . '-' . $assignment->academic_year_id;
                    $studentCount = $studentCounts[$key]->total ?? 0;
                    $gradeCount = $gradeCounts[$assignment->id] ?? 0;
                @endphp
                <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="inline-flex rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-700">
                                    {{ $assignment->classRoom->name ?? '-' }}
                                </span>
                                <h2 class="mt-3 text-lg font-bold text-slate-800">
                                    {{ $assignment->subject->name ?? '-' }}
                                </h2>
                                <p class="text-xs text-slate-400">Kode: {{ $assignment->subject->code ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-3 rounded-xl bg-slate-50 p-3 text-xs">
                            <div>
                                <p class="text-slate-400">Tahun Ajaran</p>
                                <p class="mt-0.5 font-semibold text-slate-700">{{ $assignment->academicYear->name ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-slate-400">Semester</p>
                                <p class="mt-0.5 font-semibold text-slate-700">{{ $assignment->semester->name ?? 'Semua' }}</p>
                            </div>
                            <div>
                                <p class="text-slate-400">Jumlah Siswa</p>
                                <p class="mt-0.5 font-semibold text-slate-700">{{ $studentCount }} siswa</p>
                            </div>
                            <div>
                                <p class="text-slate-400">Nilai Tercatat</p>
                                <p class="mt-0.5 font-semibold text-slate-700">{{ $gradeCount }} nilai</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <a href="{{ route('guru.grades.create', ['teacher_subject_id' => $assignment->id]) }}"
                           class="flex-1 rounded-xl bg-blue-700 px-3 py-2.5 text-center text-xs font-semibold text-white hover:bg-blue-800">
                            Input Nilai
                        </a>
                        <a href="{{ route('guru.grades.index', ['teacher_subject_id' => $assignment->id]) }}"
                           class="rounded-xl border border-slate-300 px-3 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            Daftar
                        </a>
                        <a href="{{ route('guru.grades.recap', ['teacher_subject_id' => $assignment->id]) }}"
                           class="rounded-xl border border-slate-300 px-3 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            Rekap
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
