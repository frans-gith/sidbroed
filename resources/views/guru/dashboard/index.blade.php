
@extends('guru.layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
@php
    $user = auth()->user();

    $teacher = $teacher ?? null;
    $totalSchedules = $totalSchedules ?? 0;
    $totalStudents = $totalStudents ?? 0;
    $totalSubjects = $totalSubjects ?? 0;
    $totalClasses = $totalClasses ?? 0;

    $todaySchedules = $todaySchedules ?? collect();
    $upcomingSchedules = $upcomingSchedules ?? collect();

    $dayNames = [
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu',
        'Sunday' => 'Minggu',
    ];

    $today = $dayNames[now()->format('l')] ?? now()->format('l');

    $teacherName = $teacher->name
        ?? $user->name
        ?? 'Guru';

    $firstName = explode(' ', trim($teacherName))[0];
@endphp

<div class="space-y-7">

    {{-- HEADER --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-medium text-slate-500">
                Portal Guru / Dashboard
            </p>

            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-800">
                Dashboard Guru
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Selamat datang kembali di portal akademik SI-BROED.
            </p>
        </div>

        <div class="inline-flex items-center gap-2 self-start rounded-xl border border-slate-200 bg-white px-4 py-2.5 shadow-sm">
            <svg class="h-5 w-5 text-amber-500" fill="none"
                 stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="1.8"
                      d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
            </svg>

            <span class="text-sm font-semibold text-slate-700">
                {{ now()->translatedFormat('d F Y') }}
            </span>
        </div>
    </div>

    {{-- WELCOME BANNER --}}
    <div class="relative overflow-hidden rounded-2xl bg-[#10243c] p-6 text-white shadow-lg sm:p-8">
        <div class="absolute -right-12 -top-20 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
        <div class="absolute -bottom-24 right-36 h-52 w-52 rounded-full bg-amber-400/10 blur-2xl"></div>

        <div class="relative z-10 flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
            <div>
                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold text-amber-300">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    PORTAL GURU SI-BROED
                </div>

                <h2 class="text-2xl font-bold sm:text-3xl">
                    Selamat pagi, {{ $firstName }}!
                </h2>

                <p class="mt-2 max-w-xl text-sm leading-6 text-slate-300">
                    Selamat beraktivitas. Pantau jadwal mengajar,
                    kelola absensi, dan pantau perkembangan hasil belajar
                    siswa melalui dashboard ini.
                </p>
            </div>

            <div class="hidden h-24 w-24 items-center justify-center rounded-2xl border border-white/10 bg-white/10 sm:flex">
                <svg class="h-14 w-14 text-amber-300" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="1.4"
                          d="M12 14l9-5-9-5-9 5 9 5zm0 0v7m-7-10v5c0 1.5 3.1 3 7 3s7-1.5 7-3v-5"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- STATISTICS --}}
    <div>
        <div class="mb-4">
            <h3 class="text-lg font-bold text-slate-800">
                Ringkasan Aktivitas
            </h3>
            <p class="mt-1 text-sm text-slate-500">
                Informasi aktivitas mengajar Anda.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Jadwal --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="rounded-xl bg-blue-50 p-3 text-blue-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                        </svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-400">JADWAL</span>
                </div>

                <p class="mt-5 text-3xl font-bold text-slate-800">
                    {{ number_format($totalSchedules) }}
                </p>
                <p class="mt-1 text-sm text-slate-500">Total jadwal mengajar</p>
            </div>

            {{-- Siswa --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="rounded-xl bg-emerald-50 p-3 text-emerald-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M17 20h5v-2a4 4 0 00-5.5-3.7M9 20H2v-2a4 4 0 017-2.6M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-400">SISWA</span>
                </div>

                <p class="mt-5 text-3xl font-bold text-slate-800">
                    {{ number_format($totalStudents) }}
                </p>
                <p class="mt-1 text-sm text-slate-500">Total siswa yang diajar</p>
            </div>

            {{-- Mapel --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="rounded-xl bg-amber-50 p-3 text-amber-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M12 6.5c-2.5-2-5.5-2-8-1v13c2.5-1 5.5-1 8 1m0-13c2.5-2 5.5-2 8-1v13c-2.5-1-5.5-1-8 1m0-13v13"/>
                        </svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-400">MAPEL</span>
                </div>

                <p class="mt-5 text-3xl font-bold text-slate-800">
                    {{ number_format($totalSubjects) }}
                </p>
                <p class="mt-1 text-sm text-slate-500">Mata pelajaran diampu</p>
            </div>

            {{-- Kelas --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="rounded-xl bg-violet-50 p-3 text-violet-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M3 21h18M5 21V7l8-4v18m0-13h6v13M8 9h2m-2 4h2m-2 4h2m7-3h1m-1 3h1"/>
                        </svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-400">KELAS</span>
                </div>

                <p class="mt-5 text-3xl font-bold text-slate-800">
                    {{ number_format($totalClasses) }}
                </p>
                <p class="mt-1 text-sm text-slate-500">Kelas yang diajar</p>
            </div>

        </div>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- TODAY SCHEDULE --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5">
                <div>
                    <h3 class="font-bold text-slate-800">Jadwal Hari Ini</h3>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ $today }}, {{ now()->translatedFormat('d F Y') }}
                    </p>
                </div>

                <span class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">
                    {{ $todaySchedules->count() }} Jadwal
                </span>
            </div>

            <div class="p-5">
                @forelse($todaySchedules as $schedule)
                    <div class="mb-3 flex flex-col gap-3 rounded-xl border border-slate-100 bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#10243c] text-white">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="1.8"
                                          d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>

                            <div>
                                <h4 class="font-bold text-slate-800">
                                    {{ $schedule->subject_name ?? $schedule->subject->name ?? 'Mata Pelajaran' }}
                                </h4>

                                <p class="mt-1 text-sm text-slate-500">
                                    Kelas {{ $schedule->class_name ?? $schedule->classRoom->name ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <div class="sm:text-right">
                            <p class="text-sm font-bold text-slate-700">
                                {{ $schedule->start_time ?? '-' }}
                                -
                                {{ $schedule->end_time ?? '-' }}
                            </p>
                            <p class="mt-1 text-xs text-slate-400">
                                {{ $schedule->room ?? $schedule->room_name ?? 'Ruang belum ditentukan' }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-12 text-center">
                        <div class="mb-3 rounded-full bg-slate-100 p-4">
                            <svg class="h-8 w-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.6"
                                      d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <h4 class="font-semibold text-slate-700">
                            Belum Ada Jadwal Hari Ini
                        </h4>
                        <p class="mt-1 text-sm text-slate-400">
                            Jadwal mengajar hari ini akan ditampilkan di sini.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- QUICK MENU --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="font-bold text-slate-800">Menu Guru</h3>
            <p class="mt-1 text-xs text-slate-500">
                Akses fitur akademik dengan cepat.
            </p>

            <div class="mt-5 space-y-3">

                <a href="{{ route('guru.schedules.index') }}"
                   class="flex items-center gap-3 rounded-xl border border-slate-100 p-3 transition hover:border-blue-200 hover:bg-blue-50/40">
                    <div class="rounded-lg bg-blue-50 p-2.5 text-blue-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M8 7V3m8 4V3M4 11h16"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-700">Jadwal Mengajar</p>
                        <p class="text-xs text-slate-400">Lihat jadwal pembelajaran</p>
                    </div>
                </a>

                <a href="{{ route('guru.students.index') }}"
                   class="flex items-center gap-3 rounded-xl border border-slate-100 p-3 transition hover:border-emerald-200 hover:bg-emerald-50/40">
                    <div class="rounded-lg bg-emerald-50 p-2.5 text-emerald-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M17 20h5v-2a4 4 0 00-5.5-3.7M9 20H2v-2a4 4 0 017-2.6"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-700">Data Siswa</p>
                        <p class="text-xs text-slate-400">Lihat siswa yang diajar</p>
                    </div>
                </a>

                <a href="{{ route('guru.attendance.create') }}"
                   class="flex items-center gap-3 rounded-xl border border-slate-100 p-3 transition hover:border-amber-200 hover:bg-amber-50/40">
                    <div class="rounded-lg bg-amber-50 p-2.5 text-amber-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M9 12l2 2 4-4m5-2v8a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2h12a2 2 0 012 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-700">Absensi Siswa</p>
                        <p class="text-xs text-slate-400">Kelola kehadiran siswa</p>
                    </div>
                </a>

                <a href="{{ route('guru.grades.index') }}"
                   class="flex items-center gap-3 rounded-xl border border-slate-100 p-3 transition hover:border-violet-200 hover:bg-violet-50/40">
                    <div class="rounded-lg bg-violet-50 p-2.5 text-violet-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M9 17v-2a3 3 0 013-3h3m-6 5h6m-9 4h12a2 2 0 002-2V5a2 2 0 00-2-2H6a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-700">Kelola Nilai</p>
                        <p class="text-xs text-slate-400">Input dan rekap nilai siswa</p>
                    </div>
                </a>

                <a href="{{ route('guru.profile.show') }}"
                   class="flex items-center gap-3 rounded-xl border border-slate-100 p-3 transition hover:border-rose-200 hover:bg-rose-50/40">
                    <div class="rounded-lg bg-rose-50 p-2.5 text-rose-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M12 3v18m9-9H3"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-700">Profil Guru</p>
                        <p class="text-xs text-slate-400">Informasi akun dan identitas</p>
                    </div>
                </a>

            </div>
        </div>
    </div>

    {{-- UPCOMING SCHEDULE --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-5">
            <h3 class="font-bold text-slate-800">Informasi Jadwal Mengajar</h3>
            <p class="mt-1 text-sm text-slate-500">
                Jadwal pembelajaran berikutnya.
            </p>
        </div>

        <div class="p-5">
            @forelse($upcomingSchedules as $schedule)
                <div class="flex flex-col gap-2 border-b border-slate-100 py-3 last:border-0 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-semibold text-slate-700">
                            {{ $schedule->subject_name ?? $schedule->subject->name ?? 'Mata Pelajaran' }}
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            Kelas {{ $schedule->class_name ?? $schedule->classRoom->name ?? '-' }}
                        </p>
                    </div>

                    <div class="sm:text-right">
                        <p class="text-sm font-semibold text-slate-700">
                            {{ $schedule->day_name ?? $schedule->day ?? '-' }}
                        </p>
                        <p class="text-xs text-slate-400">
                            {{ $schedule->start_time ?? '-' }} - {{ $schedule->end_time ?? '-' }}
                        </p>
                    </div>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-slate-400">
                    Belum ada informasi jadwal berikutnya.
                </p>
            @endforelse
        </div>
    </div>

    {{-- FOOTER NOTE --}}
    <div class="rounded-xl border border-amber-100 bg-amber-50/70 px-5 py-4">
        <div class="flex items-start gap-3">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" fill="none"
                 stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="1.8"
                      d="M12 9v3m0 4h.01M10.3 3.9L1.8 18.6A1.6 1.6 0 003.2 21h17.6a1.6 1.6 0 001.4-2.4L13.7 3.9a1.9 1.9 0 00-3.4 0z"/>
            </svg>

            <div>
                <p class="text-sm font-semibold text-amber-900">
                    Informasi Akademik
                </p>
                <p class="mt-1 text-xs leading-5 text-amber-800">
                    Pastikan jadwal mengajar, absensi, dan nilai siswa
                    diperbarui secara berkala agar data akademik tetap akurat.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection
