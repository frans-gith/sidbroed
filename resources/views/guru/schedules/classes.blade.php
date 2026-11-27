@extends('guru.layouts.app')

@section('title', 'Informasi Kelas dan Ruang')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Informasi Kelas dan Ruang</h1>
            <p class="mt-1 text-sm text-slate-500">Daftar kelas binaan ajar beserta wali kelas, jumlah siswa, dan ruangan belajar.</p>
        </div>
        <a href="{{ route('guru.schedules.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">
            Lihat Jadwal Mengajar
        </a>
    </div>

    @if($classes->isNotEmpty())
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach($classes as $cls)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-slate-800">Kelas {{ $cls->name }}</h2>
                        <span class="rounded-lg bg-violet-50 px-2.5 py-1 text-xs font-bold text-violet-700">Tingkat {{ $cls->grade_level }}</span>
                    </div>
                    <dl class="mt-4 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-slate-400">Wali Kelas</dt>
                            <dd class="font-semibold text-slate-700">{{ $cls->homeroom_teacher_name ?: 'Belum ditentukan' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-400">Jumlah Siswa</dt>
                            <dd class="font-semibold text-slate-700">{{ $cls->student_count }} {{ $cls->capacity ? '/ '.$cls->capacity : '' }} siswa</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-400">Mapel Diampu</dt>
                            <dd class="font-semibold text-slate-700">{{ $cls->subject_count }} mapel</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-400">Ruang Jadwal</dt>
                            <dd class="font-semibold text-slate-700">{{ $cls->rooms ?: '-' }}</dd>
                        </div>
                    </dl>
                </div>
            @endforeach
        </div>
    @else
        <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center text-sm text-slate-500">
            Belum ada kelas yang diajar.
        </div>
    @endif
</div>
@endsection
