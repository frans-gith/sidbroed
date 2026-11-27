
@extends('guru.layouts.app')

@section('title', 'Input Absensi Siswa')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Input Absensi Siswa
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Catat kehadiran siswa berdasarkan kelas yang Anda ajar.
        </p>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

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

    @php
        /*
         * Ambil satu jadwal untuk setiap kelas.
         * Jadwal lain dengan kelas yang sama tidak ditampilkan
         * agar pilihan kelas tidak berulang.
         */
        $uniqueClassSchedules = $schedules
            ->unique(function ($schedule) {
                return strtoupper(str_replace(' ', '', trim($schedule->class_name)));
            })
            ->values();
    @endphp

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

        <h2 class="mb-4 font-bold text-slate-800">
            Pilih Kelas Absensi
        </h2>

        <form method="GET"
              action="{{ route('guru.attendance.create') }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Tanggal Absensi
                </label>

                <input
                    type="date"
                    name="attendance_date"
                    value="{{ $date }}"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Kelas
                </label>

                <select
                    name="schedule_id"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none">

                    <option value="">Pilih kelas</option>

                    @foreach($uniqueClassSchedules as $schedule)
                        <option
                            value="{{ $schedule->id }}"
                            {{ (string) request('schedule_id') === (string) $schedule->id ? 'selected' : '' }}>
                            {{ $schedule->class_name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="flex items-end">
                <button
                    type="submit"
                    class="w-full rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">
                    Tampilkan Siswa
                </button>
            </div>

        </form>

        @if($uniqueClassSchedules->isEmpty())
            <div class="mt-4 rounded-xl bg-amber-50 p-4 text-sm text-amber-700">
                Tidak ada kelas yang diajar pada tanggal tersebut.
            </div>
        @endif

    </div>

    @if($selectedSchedule)

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-slate-500">
                    Mata Pelajaran
                </p>

                <p class="mt-2 text-lg font-bold text-slate-800">
                    {{ $selectedSchedule->subject_name }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-slate-500">
                    Kelas
                </p>

                <p class="mt-2 text-lg font-bold text-slate-800">
                    {{ $selectedSchedule->class_name }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-slate-500">
                    Jumlah Siswa
                </p>

                <p class="mt-2 text-lg font-bold text-slate-800">
                    {{ $students->count() }} siswa
                </p>
            </div>

        </div>

        <form
            method="POST"
            action="{{ route('guru.attendance.store') }}"
            onsubmit="return confirm('Simpan absensi seluruh siswa pada kelas ini?')">

            @csrf

            <input
                type="hidden"
                name="schedule_id"
                value="{{ $selectedSchedule->id }}">

            <input
                type="hidden"
                name="attendance_date"
                value="{{ $date }}">

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-col gap-2 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h2 class="font-bold text-slate-800">
                            Daftar Kehadiran Siswa
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Tentukan status kehadiran setiap siswa.
                        </p>
                    </div>

                    <span class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                        {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
                    </span>

                </div>

                @if($students->isNotEmpty())

                    <div class="overflow-x-auto">

                        <table class="w-full min-w-[850px] text-left text-sm">

                            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                                <tr>
                                    <th class="px-5 py-4">No.</th>
                                    <th class="px-5 py-4">NIPD</th>
                                    <th class="px-5 py-4">Nama Siswa</th>
                                    <th class="px-5 py-4">Status Kehadiran</th>
                                    <th class="px-5 py-4">Keterangan</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">

                                @foreach($students as $index => $student)

                                    <tr class="hover:bg-slate-50">

                                        <td class="px-5 py-4 text-slate-500">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="px-5 py-4 font-medium text-slate-700">
                                            {{ $student->nipd }}
                                        </td>

                                        <td class="px-5 py-4 font-semibold text-slate-800">
                                            {{ $student->name }}
                                        </td>

                                        <td class="px-5 py-4">

                                            <select
                                                name="attendance[{{ $student->id }}][status]"
                                                required
                                                class="w-40 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">

                                                @foreach(['Hadir', 'Izin', 'Sakit', 'Alpa', 'Terlambat'] as $status)

                                                    <option
                                                        value="{{ $status }}"
                                                        {{ old("attendance.{$student->id}.status", $student->attendance_status) === $status ? 'selected' : '' }}>
                                                        {{ $status }}
                                                    </option>

                                                @endforeach

                                            </select>

                                        </td>

                                        <td class="px-5 py-4">

                                            <input
                                                type="text"
                                                name="attendance[{{ $student->id }}][notes]"
                                                value="{{ old("attendance.{$student->id}.notes", $student->attendance_notes) }}"
                                                placeholder="Keterangan (opsional)"
                                                class="w-52 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <div class="flex flex-col gap-3 border-t border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">

                        <p class="text-sm text-slate-500">
                            Total {{ $students->count() }} siswa dalam daftar.
                        </p>

                        <button
                            type="submit"
                            class="rounded-xl bg-blue-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">
                            Simpan Absensi Siswa
                        </button>

                    </div>

                @else

                    <div class="p-10 text-center">
                        <p class="font-semibold text-slate-700">
                            Belum ada siswa di kelas ini.
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Periksa penempatan kelas dan tahun ajaran siswa.
                        </p>
                    </div>

                @endif

            </div>

        </form>

    @endif

</div>
@endsection
