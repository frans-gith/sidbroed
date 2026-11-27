
@extends('guru.layouts.app')

@section('title', 'Riwayat Absensi')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Riwayat Absensi Siswa
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Pantau dan lihat rekap kehadiran siswa berdasarkan kelas dan tanggal.
            </p>
        </div>

        <a href="{{ route('guru.attendance.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
            <span>+</span>
            Input Absensi
        </a>
    </div>

    {{-- RINGKASAN --}}
    @php
        $totalPertemuan = $history->total();
        $totalSiswaTercatat = $history->getCollection()->sum('total_siswa');
        $totalHadir = $history->getCollection()->sum('total_hadir');
        $totalIzin = $history->getCollection()->sum('total_izin');
        $totalSakit = $history->getCollection()->sum('total_sakit');
        $totalAlpa = $history->getCollection()->sum('total_alpa');
        $totalTerlambat = $history->getCollection()->sum('total_terlambat');
    @endphp

    <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-6">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">Pertemuan</p>
            <p class="mt-2 text-2xl font-bold text-slate-800">
                {{ $totalPertemuan }}
            </p>
        </div>

        <div class="rounded-2xl border border-green-100 bg-green-50 p-5">
            <p class="text-xs font-semibold text-green-700">Hadir</p>
            <p class="mt-2 text-2xl font-bold text-green-800">
                {{ $totalHadir }}
            </p>
        </div>

        <div class="rounded-2xl border border-blue-100 bg-blue-50 p-5">
            <p class="text-xs font-semibold text-blue-700">Izin</p>
            <p class="mt-2 text-2xl font-bold text-blue-800">
                {{ $totalIzin }}
            </p>
        </div>

        <div class="rounded-2xl border border-amber-100 bg-amber-50 p-5">
            <p class="text-xs font-semibold text-amber-700">Sakit</p>
            <p class="mt-2 text-2xl font-bold text-amber-800">
                {{ $totalSakit }}
            </p>
        </div>

        <div class="rounded-2xl border border-red-100 bg-red-50 p-5">
            <p class="text-xs font-semibold text-red-700">Alpa</p>
            <p class="mt-2 text-2xl font-bold text-red-800">
                {{ $totalAlpa }}
            </p>
        </div>

        <div class="rounded-2xl border border-orange-100 bg-orange-50 p-5">
            <p class="text-xs font-semibold text-orange-700">Terlambat</p>
            <p class="mt-2 text-2xl font-bold text-orange-800">
                {{ $totalTerlambat }}
            </p>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="mb-4">
            <h2 class="font-bold text-slate-800">
                Filter Riwayat Absensi
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Pilih tanggal atau kelas untuk menemukan catatan absensi.
            </p>
        </div>

        <form method="GET"
              action="{{ route('guru.attendance.history') }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Tanggal
                </label>

                <input
                    type="date"
                    name="date"
                    value="{{ request('date') }}"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Kelas
                </label>

                <select
                    name="class_name"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none">

                    <option value="">Semua Kelas</option>

                    @foreach($classes as $class)
                        <option
                            value="{{ $class }}"
                            {{ request('class_name') == $class ? 'selected' : '' }}>
                            {{ $class }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="flex items-end gap-2">
                <button
                    type="submit"
                    class="flex-1 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">
                    Terapkan Filter
                </button>

                <a href="{{ route('guru.attendance.history') }}"
                   class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- TABEL RIWAYAT --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-slate-800">
                    Data Riwayat Absensi
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Rekap absensi berdasarkan jadwal dan pertemuan.
                </p>
            </div>

            <span class="w-fit rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                {{ $history->total() }} data ditemukan
            </span>
        </div>

        @if($history->isNotEmpty())

            <div class="overflow-x-auto">

                <table class="w-full min-w-[1050px] text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Tanggal</th>
                            <th class="px-5 py-4">Kelas</th>
                            <th class="px-5 py-4">Mata Pelajaran</th>
                            <th class="px-5 py-4">Waktu</th>
                            <th class="px-5 py-4 text-center">Hadir</th>
                            <th class="px-5 py-4 text-center">Izin</th>
                            <th class="px-5 py-4 text-center">Sakit</th>
                            <th class="px-5 py-4 text-center">Alpa</th>
                            <th class="px-5 py-4 text-center">Terlambat</th>
                            <th class="px-5 py-4 text-center">Total</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach($history as $index => $item)

                            <tr class="transition hover:bg-slate-50">

                                <td class="px-5 py-4 text-slate-500">
                                    {{ $history->firstItem() + $index }}
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap font-medium text-slate-700">
                                    {{ \Carbon\Carbon::parse($item->attendance_date)->translatedFormat('d M Y') }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">
                                        {{ $item->class_name }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 font-semibold text-slate-800">
                                    {{ $item->subject_name }}
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-600">
                                    {{ substr($item->start_time, 0, 5) }}
                                    -
                                    {{ substr($item->end_time, 0, 5) }}
                                </td>

                                <td class="px-5 py-4 text-center font-semibold text-green-700">
                                    {{ $item->total_hadir }}
                                </td>

                                <td class="px-5 py-4 text-center font-semibold text-blue-700">
                                    {{ $item->total_izin }}
                                </td>

                                <td class="px-5 py-4 text-center font-semibold text-amber-700">
                                    {{ $item->total_sakit }}
                                </td>

                                <td class="px-5 py-4 text-center font-semibold text-red-700">
                                    {{ $item->total_alpa }}
                                </td>

                                <td class="px-5 py-4 text-center font-semibold text-orange-700">
                                    {{ $item->total_terlambat }}
                                </td>

                                <td class="px-5 py-4 text-center font-bold text-slate-800">
                                    {{ $item->total_siswa }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="border-t border-slate-200 p-5">
                {{ $history->links() }}
            </div>

        @else

            <div class="p-12 text-center">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-3xl">
                    📋
                </div>

                <h3 class="mt-4 font-bold text-slate-800">
                    Belum Ada Riwayat Absensi
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
                    Belum ditemukan data absensi sesuai filter yang dipilih.
                    Silakan input absensi terlebih dahulu atau ubah filter pencarian.
                </p>

                <a href="{{ route('guru.attendance.create') }}"
                   class="mt-5 inline-flex rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">
                    Input Absensi Sekarang
                </a>

            </div>

        @endif

    </div>

</div>
@endsection
