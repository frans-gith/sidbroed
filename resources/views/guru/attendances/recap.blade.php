
@extends('guru.layouts.app')

@section('title', 'Rekapitulasi Absensi')

@section('content')

@php
    $totalHadir = $recap->sum('total_hadir');
    $totalIzin = $recap->sum('total_izin');
    $totalSakit = $recap->sum('total_sakit');
    $totalAlpa = $recap->sum('total_alpa');
    $totalTerlambat = $recap->sum('total_terlambat');
    $totalPertemuan = $recap->sum('total_pertemuan');

    $persentaseKehadiran = $totalPertemuan > 0
        ? round((($totalHadir + $totalTerlambat) / $totalPertemuan) * 100, 1)
        : 0;
@endphp

<style>
    .recap-page {
        font-family: 'DM Sans', sans-serif;
        color: #172033;
    }

    .recap-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .recap-header h1 {
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 7px;
        color: #172033;
    }

    .recap-header p {
        color: #7b8496;
        font-size: 13px;
        margin: 0;
    }

    .recap-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
        border: none;
        cursor: pointer;
    }

    .recap-btn-primary {
        background: #173b70;
        color: white;
    }

    .recap-btn-primary:hover {
        background: #102d57;
        color: white;
    }

    .recap-btn-light {
        background: #f1f4f9;
        color: #475569;
    }

    .recap-btn-light:hover {
        background: #e4eaf3;
        color: #173b70;
    }

    .recap-stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 23px;
    }

    .recap-stat {
        background: white;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 17px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
        min-width: 0;
    }

    .recap-stat-label {
        font-size: 12px;
        font-weight: 600;
        color: #8490a3;
        margin-bottom: 10px;
    }

    .recap-stat-value {
        font-size: 25px;
        font-weight: 800;
        line-height: 1.2;
    }

    .stat-hadir { color: #15966b; }
    .stat-izin { color: #d69a22; }
    .stat-sakit { color: #3983d8; }
    .stat-alpa { color: #df5656; }
    .stat-terlambat { color: #8b5cf6; }

    .recap-panel {
        background: white;
        border: 1px solid #e9edf3;
        border-radius: 15px;
        padding: 21px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
    }

    .recap-panel-title {
        font-size: 15px;
        font-weight: 800;
        color: #172033;
        margin-bottom: 17px;
    }

    .recap-filters {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        align-items: end;
    }

    .recap-field label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        margin-bottom: 7px;
    }

    .recap-field input,
    .recap-field select {
        width: 100%;
        height: 43px;
        border: 1px solid #dfe5ed;
        border-radius: 9px;
        padding: 0 11px;
        outline: none;
        background: #fff;
        color: #334155;
        font-size: 13px;
    }

    .recap-field input:focus,
    .recap-field select:focus {
        border-color: #315f9e;
        box-shadow: 0 0 0 3px rgba(49, 95, 158, .09);
    }

    .recap-filter-actions {
        display: flex;
        gap: 8px;
    }

    .recap-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 17px;
    }

    .recap-summary h3 {
        font-size: 15px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .recap-summary p {
        font-size: 12px;
        color: #8490a3;
        margin: 0;
    }

    .recap-attendance-rate {
        background: #eef7f3;
        border: 1px solid #d8eee4;
        border-radius: 11px;
        padding: 10px 15px;
    }

    .recap-attendance-rate span {
        display: block;
        color: #54816c;
        font-size: 11px;
        font-weight: 600;
    }

    .recap-attendance-rate strong {
        color: #16845b;
        font-size: 21px;
        font-weight: 800;
    }

    .recap-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #edf0f4;
        border-radius: 11px;
    }

    .recap-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
        font-size: 12px;
    }

    .recap-table thead {
        background: #f5f7fb;
    }

    .recap-table th {
        padding: 13px 11px;
        color: #64748b;
        font-weight: 800;
        text-align: center;
        white-space: nowrap;
        border-bottom: 1px solid #e8edf4;
    }

    .recap-table td {
        padding: 13px 11px;
        border-bottom: 1px solid #f0f2f6;
        color: #475569;
        text-align: center;
        white-space: nowrap;
    }

    .recap-table tbody tr:hover {
        background: #fafbfd;
    }

    .recap-table tbody tr:last-child td {
        border-bottom: none;
    }

    .recap-table .student-name {
        text-align: left;
        font-weight: 700;
        color: #25334a;
        white-space: normal;
        min-width: 180px;
    }

    .recap-table .nipd {
        font-weight: 600;
        color: #64748b;
    }

    .number-hadir { color: #15966b !important; font-weight: 800; }
    .number-izin { color: #d69a22 !important; font-weight: 700; }
    .number-sakit { color: #3983d8 !important; font-weight: 700; }
    .number-alpa { color: #df5656 !important; font-weight: 800; }
    .number-terlambat { color: #8b5cf6 !important; font-weight: 700; }

    .recap-total {
        font-weight: 800;
        color: #263b5b !important;
    }

    .recap-progress {
        display: block;
        width: 75px;
        height: 7px;
        margin: 6px auto 0;
        appearance: none;
        -webkit-appearance: none;
        border: none;
        border-radius: 20px;
        overflow: hidden;
        background: #e9edf3;
    }

    .recap-progress::-webkit-progress-bar {
        background: #e9edf3;
        border-radius: 20px;
    }

    .recap-progress::-webkit-progress-value {
        background: #15966b;
        border-radius: 20px;
    }

    .recap-progress::-moz-progress-bar {
        background: #15966b;
        border-radius: 20px;
    }

    .recap-percentage {
        font-weight: 800;
        color: #16845b;
    }

    .recap-empty {
        text-align: center;
        padding: 55px 20px;
        color: #94a3b8;
    }

    .recap-empty i {
        font-size: 35px;
        margin-bottom: 12px;
    }

    .recap-empty h4 {
        color: #475569;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .recap-empty p {
        font-size: 12px;
        margin: 0;
    }

    .recap-pagination {
        margin-top: 18px;
    }

    .recap-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    @media (max-width: 1100px) {
        .recap-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .recap-filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .recap-header h1 {
            font-size: 21px;
        }

        .recap-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .recap-stat {
            padding: 13px;
        }

        .recap-stat-value {
            font-size: 21px;
        }

        .recap-panel {
            padding: 15px;
        }

        .recap-filters {
            grid-template-columns: 1fr;
        }

        .recap-filter-actions {
            width: 100%;
        }

        .recap-filter-actions .recap-btn {
            flex: 1;
        }
    }
</style>

<div class="recap-page">

    {{-- Header --}}
    <div class="recap-header">
        <div>
            <h1>Rekapitulasi Absensi</h1>
            <p>Pantau dan evaluasi tingkat kehadiran siswa berdasarkan mata pelajaran.</p>
        </div>

        <a href="{{ route('guru.attendance.create') }}"
           class="recap-btn recap-btn-primary">
            <i class="fas fa-plus"></i>
            Input Absensi
        </a>
    </div>

    {{-- Statistik --}}
    <div class="recap-stats">

        <div class="recap-stat">
            <div class="recap-stat-label">Total Hadir</div>
            <div class="recap-stat-value stat-hadir">
                {{ number_format($totalHadir) }}
            </div>
        </div>

        <div class="recap-stat">
            <div class="recap-stat-label">Total Izin</div>
            <div class="recap-stat-value stat-izin">
                {{ number_format($totalIzin) }}
            </div>
        </div>

        <div class="recap-stat">
            <div class="recap-stat-label">Total Sakit</div>
            <div class="recap-stat-value stat-sakit">
                {{ number_format($totalSakit) }}
            </div>
        </div>

        <div class="recap-stat">
            <div class="recap-stat-label">Total Alpa</div>
            <div class="recap-stat-value stat-alpa">
                {{ number_format($totalAlpa) }}
            </div>
        </div>

        <div class="recap-stat">
            <div class="recap-stat-label">Total Terlambat</div>
            <div class="recap-stat-value stat-terlambat">
                {{ number_format($totalTerlambat) }}
            </div>
        </div>

    </div>

    {{-- Filter --}}
    <div class="recap-panel">

        <div class="recap-panel-title">
            <i class="fas fa-filter" style="color:#315f9e;margin-right:7px;"></i>
            Filter Rekapitulasi
        </div>

        <form action="{{ route('guru.attendance.recap') }}" method="GET">

            <div class="recap-filters">

                <div class="recap-field">
                    <label for="date_from">Dari Tanggal</label>
                    <input type="date"
                           id="date_from"
                           name="date_from"
                           value="{{ request('date_from') }}">
                </div>

                <div class="recap-field">
                    <label for="date_to">Sampai Tanggal</label>
                    <input type="date"
                           id="date_to"
                           name="date_to"
                           value="{{ request('date_to') }}">
                </div>

                <div class="recap-field">
                    <label for="class_name">Kelas</label>
                    <select name="class_name" id="class_name">
                        <option value="">Semua Kelas</option>

                        @foreach($classes as $class)
                            <option value="{{ $class }}"
                                {{ request('class_name') == $class ? 'selected' : '' }}>
                                {{ $class }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="recap-field">
                    <label for="subject_id">Mata Pelajaran</label>
                    <select name="subject_id" id="subject_id">
                        <option value="">Semua Mata Pelajaran</option>

                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}"
                                {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="recap-filter-actions">
                    <button type="submit" class="recap-btn recap-btn-primary">
                        <i class="fas fa-search"></i>
                        Terapkan
                    </button>

                    <a href="{{ route('guru.attendance.recap') }}"
                       class="recap-btn recap-btn-light">
                        <i class="fas fa-undo"></i>
                        Reset
                    </a>
                </div>

            </div>

        </form>
    </div>

    {{-- Tabel Rekap --}}
    <div class="recap-panel">

        <div class="recap-summary">
            <div>
                <h3>Data Kehadiran Siswa</h3>
                <p>Rekap dihitung berdasarkan catatan absensi yang sudah tersimpan.</p>
            </div>

            <div class="recap-attendance-rate">
                <span>Persentase Kehadiran Halaman Ini</span>
                <strong>{{ $persentaseKehadiran }}%</strong>
            </div>
        </div>

        @if($recap->count() > 0)

            <div class="recap-table-wrap">
                <table class="recap-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NIPD</th>
                            <th style="text-align:left;">Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Hadir</th>
                            <th>Izin</th>
                            <th>Sakit</th>
                            <th>Alpa</th>
                            <th>Terlambat</th>
                            <th>Total</th>
                            <th>Kehadiran</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($recap as $index => $item)

                            @php
                                $total = (int) $item->total_pertemuan;
                                $hadir = (int) $item->total_hadir;
                                $terlambat = (int) $item->total_terlambat;

                                $percentage = $total > 0
                                    ? round((($hadir + $terlambat) / $total) * 100, 1)
                                    : 0;

                                $progressValue = min(100, max(0, $percentage));
                            @endphp

                            <tr>
                                <td>{{ $recap->firstItem() + $index }}</td>

                                <td class="nipd">{{ $item->nipd }}</td>

                                <td class="student-name">
                                    {{ $item->student_name }}
                                </td>

                                <td>{{ $item->class_name }}</td>

                                <td>{{ $item->subject_name }}</td>

                                <td class="number-hadir">
                                    {{ $item->total_hadir }}
                                </td>

                                <td class="number-izin">
                                    {{ $item->total_izin }}
                                </td>

                                <td class="number-sakit">
                                    {{ $item->total_sakit }}
                                </td>

                                <td class="number-alpa">
                                    {{ $item->total_alpa }}
                                </td>

                                <td class="number-terlambat">
                                    {{ $item->total_terlambat }}
                                </td>

                                <td class="recap-total">
                                    {{ $item->total_pertemuan }}
                                </td>

                                <td>
                                    <div class="recap-percentage">
                                        {{ $percentage }}%
                                    </div>

                                    <progress class="recap-progress"
                                              max="100"
                                              value="{{ $progressValue }}">
                                        {{ $progressValue }}%
                                    </progress>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="recap-pagination">
                {{ $recap->links() }}
            </div>

        @else

            <div class="recap-empty">
                <i class="fas fa-clipboard-list"></i>

                <h4>Belum Ada Data Rekapitulasi</h4>

                <p>
                    Belum ditemukan data absensi berdasarkan filter yang dipilih.
                    Silakan ubah filter atau lakukan input absensi terlebih dahulu.
                </p>
            </div>

        @endif

    </div>

</div>

@endsection
