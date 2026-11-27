
@extends('siswa.layouts.app')

@section('title', 'Jadwal Pelajaran')
@section('page-heading', 'Jadwal Pelajaran')

@section('content')

@php
    $dayNames = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    $todayDayNumber = $todayDayNumber ?? now('Asia/Jakarta')->dayOfWeekIso;
    $todayName = $todayName ?? ($dayNames[$todayDayNumber] ?? 'Hari ini');

    $studentClass = $student->class_name ?? 'Kelas belum ditentukan';

    // Filter hari dari URL
    $selectedDay = request('hari', 'semua');

    // Validasi pilihan hari
    if (
        $selectedDay !== 'semua' &&
        !array_key_exists((int) $selectedDay, $dayNames)
    ) {
        $selectedDay = 'semua';
    }

    // Filter jadwal berdasarkan hari yang dipilih
    $filteredSchedules = $selectedDay === 'semua'
        ? $schedules
        : $schedules->filter(function ($schedule) use ($selectedDay) {
            return (int) $schedule->day_of_week === (int) $selectedDay;
        });

    // Label filter aktif
    $filterDayName = $selectedDay === 'semua'
        ? 'Semua Hari'
        : ($dayNames[(int) $selectedDay] ?? 'Semua Hari');
@endphp

<style>
    .schedule-page {
        max-width: 1250px;
        margin: 0 auto;
    }

    .schedule-hero {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        color: white;
        border-radius: 17px;
        background: linear-gradient(115deg, #14243B, #315C79);
        box-shadow: 0 10px 28px rgba(20,36,59,.12);
    }

    .schedule-hero::after {
        position: absolute;
        top: -85px;
        right: -35px;
        width: 230px;
        height: 230px;
        content: "";
        border: 1px solid rgba(217,188,125,.25);
        border-radius: 50%;
        box-shadow: 0 0 0 25px rgba(217,188,125,.05),
                    0 0 0 55px rgba(217,188,125,.04);
        pointer-events: none;
    }

    .schedule-eyebrow {
        position: relative;
        z-index: 1;
        color: #E8D3A5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.8px;
        text-transform: uppercase;
    }

    .schedule-hero h2 {
        position: relative;
        z-index: 1;
        margin: 9px 0 6px;
        font-size: 25px;
        font-weight: 800;
    }

    .schedule-hero p {
        position: relative;
        z-index: 1;
        margin: 0;
        color: #C5D3E1;
        font-size: 12px;
    }

    .schedule-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: 13px;
        margin: 19px 0;
    }

    .schedule-stat {
        padding: 17px;
        border: 1px solid #E9EDF2;
        border-radius: 13px;
        background: white;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .schedule-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 20px rgba(20,36,59,.06);
    }

    .schedule-stat-label {
        color: #8995A5;
        font-size: 10px;
        font-weight: 700;
    }

    .schedule-stat-value {
        margin-top: 7px;
        color: #203F63;
        font-size: 22px;
        font-weight: 800;
    }

    .schedule-panel {
        overflow: hidden;
        border: 1px solid #E9EDF2;
        border-radius: 15px;
        background: white;
    }

    .schedule-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 19px 21px;
        border-bottom: 1px solid #EDF0F4;
    }

    .schedule-panel-header h3 {
        margin: 0;
        color: #203F63;
        font-size: 14px;
        font-weight: 800;
    }

    .schedule-panel-header p {
        margin: 5px 0 0;
        color: #98A2B0;
        font-size: 10px;
    }

    /* FILTER HARI */
    .schedule-filter {
        display: flex;
        align-items: end;
        flex-wrap: wrap;
        gap: 12px;
        padding: 17px 21px;
        border-bottom: 1px solid #EDF0F4;
        background: #FCFDFE;
    }

    .schedule-filter-group {
        flex: 1;
        min-width: 190px;
        max-width: 320px;
    }

    .schedule-filter-label {
        display: block;
        margin-bottom: 7px;
        color: #64748B;
        font-size: 10px;
        font-weight: 800;
    }

    .schedule-filter-select {
        width: 100%;
        height: 40px;
        padding: 0 12px;
        color: #203F63;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        background: white;
        outline: none;
        cursor: pointer;
        transition: border-color .2s, box-shadow .2s;
    }

    .schedule-filter-select:focus {
        border-color: #315C79;
        box-shadow: 0 0 0 3px rgba(49,92,121,.09);
    }

    .schedule-filter-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .schedule-filter-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 40px;
        padding: 0 18px;
        color: white;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        border: 0;
        border-radius: 8px;
        background: #315C79;
        cursor: pointer;
        transition: background .2s, transform .2s;
    }

    .schedule-filter-button:hover {
        background: #203F63;
        transform: translateY(-1px);
    }

    .schedule-reset-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 40px;
        padding: 0 15px;
        color: #64748B;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        background: white;
    }

    .schedule-reset-button:hover {
        color: #315C79;
        background: #F1F5F9;
    }

    .schedule-filter-result {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 21px;
        color: #64748B;
        font-size: 10px;
        border-bottom: 1px solid #EDF0F4;
    }

    .schedule-filter-result strong {
        color: #315C79;
    }

    .schedule-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .schedule-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .schedule-table th {
        padding: 13px 18px;
        color: #8995A5;
        font-size: 9px;
        font-weight: 800;
        text-align: left;
        letter-spacing: .7px;
        text-transform: uppercase;
        background: #FAFBFC;
        white-space: nowrap;
    }

    .schedule-table td {
        padding: 15px 18px;
        color: #526176;
        font-size: 11px;
        border-top: 1px solid #F0F2F5;
        vertical-align: middle;
    }

    .schedule-table tr:hover td {
        background: #FCFCFA;
    }

    .schedule-day {
        display: inline-block;
        min-width: 75px;
        padding: 6px 9px;
        color: #315C79;
        font-size: 10px;
        font-weight: 800;
        text-align: center;
        border-radius: 7px;
        background: #EDF3F8;
    }

    .schedule-time {
        color: #203F63 !important;
        font-weight: 800;
        white-space: nowrap;
    }

    .schedule-subject {
        color: #253247;
        font-weight: 800;
    }

    .schedule-code {
        display: block;
        margin-top: 4px;
        color: #98A2B0;
        font-size: 9px;
    }

    .schedule-teacher {
        color: #526176;
        font-weight: 600;
        min-width: 150px;
    }

    .schedule-room {
        color: #526176;
        font-weight: 700;
        white-space: nowrap;
    }

    .schedule-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .schedule-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 55px;
        height: 55px;
        margin: 0 auto 14px;
        color: #315C79;
        border-radius: 15px;
        background: #EDF3F8;
    }

    .schedule-empty h4 {
        margin: 0 0 7px;
        color: #253247;
        font-size: 14px;
        font-weight: 800;
    }

    .schedule-empty p {
        margin: 0;
        color: #98A2B0;
        font-size: 11px;
    }

    .schedule-note {
        margin-top: 15px;
        padding: 13px 15px;
        color: #64748B;
        font-size: 10px;
        line-height: 1.7;
        border: 1px solid #E7EDF3;
        border-radius: 10px;
        background: #F9FBFD;
    }

    .schedule-today {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        color: #315C79;
        font-size: 10px;
        font-weight: 800;
        border-radius: 7px;
        background: #EDF3F8;
        white-space: nowrap;
    }

    @media(max-width:640px) {
        .schedule-hero {
            padding: 23px 19px;
        }

        .schedule-hero h2 {
            font-size: 21px;
        }

        .schedule-summary {
            gap: 8px;
        }

        .schedule-stat {
            padding: 12px 10px;
        }

        .schedule-stat-value {
            font-size: 19px;
        }

        .schedule-stat-label {
            font-size: 9px;
        }

        .schedule-panel-header {
            padding: 16px;
        }

        .schedule-filter {
            padding: 15px;
        }

        .schedule-filter-group {
            max-width: none;
        }

        .schedule-filter-actions {
            width: 100%;
        }

        .schedule-filter-button,
        .schedule-reset-button {
            flex: 1;
        }

        .schedule-filter-result {
            padding: 11px 15px;
        }

        .schedule-note {
            font-size: 10px;
        }
    }

    @media(max-width:380px) {
        .schedule-summary {
            grid-template-columns: 1fr;
        }

        .schedule-stat {
            padding: 13px 15px;
        }
    }
</style>

<div class="schedule-page">

    {{-- HEADER --}}
    <section class="schedule-hero">
        <div class="schedule-eyebrow">Akademik · SIDBROED</div>

        <h2>Jadwal Pelajaran</h2>

        <p>
            Informasi jadwal pembelajaran kelas
            {{ $studentClass }}.
            Atur kegiatan belajar dengan lebih terencana.
        </p>
    </section>

    {{-- RINGKASAN --}}
    <section class="schedule-summary">

        <div class="schedule-stat">
            <div class="schedule-stat-label">Total Jadwal</div>

            <div class="schedule-stat-value">
                {{ $schedules->count() }}
            </div>
        </div>

        <div class="schedule-stat">
            <div class="schedule-stat-label">
                Jadwal Hari Ini · {{ $todayName }}
            </div>

            <div class="schedule-stat-value">
                {{ $schedules->where('day_of_week', $todayDayNumber)->count() }}
            </div>
        </div>

        <div class="schedule-stat">
            <div class="schedule-stat-label">Mata Pelajaran</div>

            <div class="schedule-stat-value">
                {{ $schedules->pluck('subject_name')->unique()->count() }}
            </div>
        </div>

    </section>

    {{-- DAFTAR JADWAL --}}
    <section class="schedule-panel">

        <div class="schedule-panel-header">
            <div>
                <h3>Daftar Jadwal Pembelajaran</h3>

                <p>
                    Jadwal berdasarkan kelas dan tahun ajaran siswa
                </p>
            </div>

            <span class="schedule-today">
                {{ $todayName }}
            </span>
        </div>

        {{-- FILTER HARI --}}
        <form
            method="GET"
            action="{{ url()->current() }}"
            class="schedule-filter"
        >
            <div class="schedule-filter-group">
                <label for="filterHari" class="schedule-filter-label">
                    FILTER BERDASARKAN HARI
                </label>

                <select
                    name="hari"
                    id="filterHari"
                    class="schedule-filter-select"
                >
                    <option value="semua"
                        {{ $selectedDay === 'semua' ? 'selected' : '' }}>
                        Semua Hari
                    </option>

                    @foreach($dayNames as $number => $name)
                        <option
                            value="{{ $number }}"
                            {{ (string) $selectedDay === (string) $number ? 'selected' : '' }}
                        >
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="schedule-filter-actions">
                <button type="submit" class="schedule-filter-button">
                    Tampilkan
                </button>

                <a
                    href="{{ url()->current() }}"
                    class="schedule-reset-button"
                >
                    Reset
                </a>
            </div>
        </form>

        {{-- INFORMASI HASIL FILTER --}}
        <div class="schedule-filter-result">
            <span>
                Menampilkan jadwal:
                <strong>{{ $filterDayName }}</strong>
            </span>

            <span>
                <strong>{{ $filteredSchedules->count() }}</strong>
                jadwal ditemukan
            </span>
        </div>

        @if($filteredSchedules->isNotEmpty())

            <div class="schedule-table-wrap">

                <table class="schedule-table">

                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Waktu</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru Pengampu</th>
                            
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($filteredSchedules as $schedule)

                            @php
                                $dayNumber = (int) $schedule->day_of_week;
                                $dayName = $dayNames[$dayNumber] ?? 'Tidak diketahui';
                            @endphp

                            <tr>

                                {{-- HARI --}}
                                <td>
                                    <span class="schedule-day">
                                        {{ $dayName }}
                                    </span>
                                </td>

                                {{-- WAKTU --}}
                                <td class="schedule-time">
                                    {{ substr($schedule->start_time, 0, 5) }}
                                    –
                                    {{ substr($schedule->end_time, 0, 5) }}
                                </td>

                                {{-- MATA PELAJARAN --}}
                                <td>
                                    <div class="schedule-subject">
                                        {{ $schedule->subject_name }}
                                    </div>

                                    <span class="schedule-code">
                                        {{ $schedule->subject_code ?: 'Mata Pelajaran' }}
                                    </span>
                                </td>

                                {{-- GURU --}}
                                <td class="schedule-teacher">
                                    {{ $schedule->teacher_name ?? 'Belum ditentukan' }}
                                </td>

                         

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            {{-- JADWAL KOSONG --}}
            <div class="schedule-empty">

                <div class="schedule-empty-icon">
                    <svg width="25" height="25" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.7">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path stroke-linecap="round"
                              d="M16 3v4M8 3v4M3 10h18"/>
                    </svg>
                </div>

                <h4>
                    @if($selectedDay === 'semua')
                        Jadwal Belum Tersedia
                    @else
                        Tidak Ada Jadwal Hari {{ $filterDayName }}
                    @endif
                </h4>

                <p>
                    @if($selectedDay === 'semua')
                        Jadwal pelajaran untuk kelas Anda belum
                        ditambahkan oleh sekolah.
                    @else
                        Tidak ditemukan jadwal pelajaran untuk hari
                        {{ $filterDayName }} pada kelas Anda.
                        Silakan pilih hari lainnya.
                    @endif
                </p>

            </div>

        @endif

    </section>

    {{-- INFORMASI --}}
    <div class="schedule-note">
        <strong>Informasi:</strong>
        Jadwal yang ditampilkan mengikuti penugasan mata pelajaran
        kelas Anda pada tahun ajaran yang sedang berlaku.
        Gunakan filter hari untuk melihat jadwal pada hari tertentu.
        Jika terdapat ketidaksesuaian jadwal, silakan hubungi pihak sekolah.
    </div>

</div>

@endsection