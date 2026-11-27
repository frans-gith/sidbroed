
@extends('guru.layouts.app')

@section('title', 'Absensi Siswa')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Absensi Siswa
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola dan catat kehadiran siswa berdasarkan jadwal pelajaran.
            </p>
        </div>

        <a href="{{ route('guru.attendance.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
            <span>+</span>
            Input Absensi Siswa
        </a>
    </div>

    <div class="rounded-2xl bg-gradient-to-r from-slate-900 to-blue-900 p-6 text-white shadow-sm">
        <p class="text-sm text-blue-100">Tanggal Hari Ini</p>

        <h2 class="mt-2 text-2xl font-bold">
            {{ \Carbon\Carbon::parse($today)->translatedFormat('l, d F Y') }}
        </h2>

        <p class="mt-2 text-sm text-blue-100">
            Catat kehadiran siswa pada setiap pertemuan mata pelajaran.
        </p>
    </div>

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">

        @php
            $stats = [
                ['label' => 'Total Absensi', 'value' => $todayStats->total ?? 0, 'color' => 'slate'],
                ['label' => 'Hadir', 'value' => $todayStats->hadir ?? 0, 'color' => 'green'],
                ['label' => 'Izin', 'value' => $todayStats->izin ?? 0, 'color' => 'blue'],
                ['label' => 'Sakit', 'value' => $todayStats->sakit ?? 0, 'color' => 'amber'],
                ['label' => 'Alpa', 'value' => $todayStats->alpa ?? 0, 'color' => 'red'],
            ];
        @endphp

        @foreach($stats as $stat)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500">
                    {{ $stat['label'] }}
                </p>

                <p class="mt-3 text-2xl font-bold text-slate-800">
                    {{ $stat['value'] }}
                </p>
            </div>
        @endforeach

    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        <a href="{{ route('guru.attendance.create') }}"
           class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-blue-300 hover:shadow-md">

            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-2xl">
                📝
            </div>

            <h3 class="mt-5 text-lg font-bold text-slate-800">
                Input Absensi Siswa
            </h3>

            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Pilih jadwal mengajar, tampilkan daftar siswa, lalu tentukan status kehadiran setiap siswa.
            </p>

            <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-blue-700">
                Mulai Input <span>→</span>
            </span>
        </a>

        <a href="{{ route('guru.attendance.history') }}"
           class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-blue-300 hover:shadow-md">

            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-2xl">
                📊
            </div>

            <h3 class="mt-5 text-lg font-bold text-slate-800">
                Riwayat Absensi
            </h3>

            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Lihat rekap kehadiran siswa berdasarkan tanggal, kelas, dan mata pelajaran.
            </p>

            <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-blue-700">
                Lihat Riwayat <span>→</span>
            </span>
        </a>

    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 p-5">
            <h2 class="font-bold text-slate-800">
                Jadwal Mengajar Hari Ini
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Jadwal aktif yang dapat digunakan untuk input absensi siswa.
            </p>
        </div>

        @if($schedules->isNotEmpty())
            <div class="divide-y divide-slate-100">

                @foreach($schedules as $schedule)
                    <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <h3 class="font-bold text-slate-800">
                                {{ $schedule->subject_name }}
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Kelas {{ $schedule->class_name }}
                                @if($schedule->room)
                                    · Ruang {{ $schedule->room }}
                                @endif
                            </p>

                            <p class="mt-2 text-xs font-medium text-blue-700">
                                {{ substr($schedule->start_time, 0, 5) }}
                                –
                                {{ substr($schedule->end_time, 0, 5) }}
                            </p>
                        </div>

                        <a href="{{ route('guru.attendance.create', [
                            'attendance_date' => $today,
                            'schedule_id' => $schedule->id
                        ]) }}"
                           class="inline-flex items-center justify-center rounded-xl bg-blue-50 px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-100">
                            Absen Siswa →
                        </a>

                    </div>
                @endforeach

            </div>
        @else
            <div class="p-10 text-center">
                <div class="mb-3 text-4xl">📅</div>

                <h3 class="font-bold text-slate-800">
                    Tidak Ada Jadwal Hari Ini
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Belum ada jadwal mengajar aktif untuk tanggal ini.
                    Anda tetap dapat membuka halaman input dan memilih tanggal lain.
                </p>

                <a href="{{ route('guru.attendance.create') }}"
                   class="mt-5 inline-flex rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">
                    Buka Input Absensi
                </a>
            </div>
        @endif

    </div>

</div>
@endsection
