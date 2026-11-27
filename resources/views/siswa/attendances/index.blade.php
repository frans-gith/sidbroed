
@extends('siswa.layouts.app')

@section('title', 'Kehadiran Saya')
@section('page-heading', 'Kehadiran Saya')

@section('content')

@php
    $dateColumn = collect(['attendance_date', 'date', 'created_at'])
        ->first(fn($column) => $attendances->first() &&
            isset($attendances->first()->{$column}));

    $statusField = $statusColumn ?? null;

    $statusLabel = function ($status) {
        $status = strtolower(trim((string) $status));

        return match ($status) {
            'hadir', 'present', 'h' => 'Hadir',
            'izin', 'permission', 'i' => 'Izin',
            'sakit', 'sick', 's' => 'Sakit',
            'alpa', 'alpha', 'absent', 'a' => 'Alpa',
            default => ucfirst($status ?: 'Belum diketahui'),
        };
    };

    $statusColor = function ($status) {
        $status = strtolower(trim((string) $status));

        return match ($status) {
            'hadir', 'present', 'h' => 'success',
            'izin', 'permission', 'i' => 'info',
            'sakit', 'sick', 's' => 'warning',
            'alpa', 'alpha', 'absent', 'a' => 'danger',
            default => 'secondary',
        };
    };
@endphp

<style>
    .attendance-page {
        max-width: 1250px;
        margin: auto;
    }

    .attendance-hero {
        padding: 27px 30px;
        color: white;
        border-radius: 16px;
        background: linear-gradient(115deg, #14243B, #315C79);
        box-shadow: 0 10px 28px rgba(20,36,59,.12);
    }

    .attendance-eyebrow {
        color: #E8D3A5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.7px;
        text-transform: uppercase;
    }

    .attendance-hero h2 {
        margin: 9px 0 6px;
        font-size: 24px;
        font-weight: 800;
    }

    .attendance-hero p {
        margin: 0;
        color: #C5D3E1;
        font-size: 12px;
    }

    .attendance-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin: 19px 0;
    }

    .attendance-stat {
        padding: 17px;
        border: 1px solid #E9EDF2;
        border-radius: 13px;
        background: white;
    }

    .attendance-stat-label {
        color: #8995A5;
        font-size: 10px;
        font-weight: 700;
    }

    .attendance-stat-value {
        margin-top: 7px;
        color: #203F63;
        font-size: 23px;
        font-weight: 800;
    }

    .attendance-panel {
        overflow: hidden;
        border: 1px solid #E9EDF2;
        border-radius: 15px;
        background: white;
    }

    .attendance-panel-header {
        padding: 19px 21px;
        border-bottom: 1px solid #EDF0F4;
    }

    .attendance-panel-header h3 {
        margin: 0;
        color: #203F63;
        font-size: 14px;
        font-weight: 800;
    }

    .attendance-panel-header p {
        margin: 5px 0 0;
        color: #98A2B0;
        font-size: 10px;
    }

    .attendance-table-wrap {
        overflow-x: auto;
    }

    .attendance-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .attendance-table th {
        padding: 13px 18px;
        color: #8995A5;
        font-size: 9px;
        font-weight: 800;
        text-align: left;
        letter-spacing: .7px;
        text-transform: uppercase;
        background: #FAFBFC;
    }

    .attendance-table td {
        padding: 15px 18px;
        color: #526176;
        font-size: 11px;
        border-top: 1px solid #F0F2F5;
        vertical-align: middle;
    }

    .attendance-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 800;
    }

    .status-success {
        color: #15803D;
        background: #DCFCE7;
    }

    .status-info {
        color: #0369A1;
        background: #E0F2FE;
    }

    .status-warning {
        color: #A16207;
        background: #FEF3C7;
    }

    .status-danger {
        color: #B91C1C;
        background: #FEE2E2;
    }

    .status-secondary {
        color: #64748B;
        background: #F1F5F9;
    }

    .attendance-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .attendance-empty-icon {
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

    .attendance-empty h4 {
        margin: 0 0 7px;
        color: #253247;
        font-size: 14px;
        font-weight: 800;
    }

    .attendance-empty p {
        margin: 0;
        color: #98A2B0;
        font-size: 11px;
    }

    .attendance-note {
        margin-top: 15px;
        padding: 13px 15px;
        color: #64748B;
        font-size: 10px;
        line-height: 1.7;
        border: 1px solid #E7EDF3;
        border-radius: 10px;
        background: #F9FBFD;
    }

    @media(max-width:640px) {
        .attendance-hero {
            padding: 23px 19px;
        }

        .attendance-hero h2 {
            font-size: 21px;
        }

        .attendance-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .attendance-stat {
            padding: 13px;
        }

        .attendance-stat-value {
            font-size: 20px;
        }

        .attendance-panel-header {
            padding: 16px;
        }
    }
</style>

<div class="attendance-page">

    <section class="attendance-hero">
        <div class="attendance-eyebrow">Akademik · SIDBROED</div>

        <h2>Rekap Kehadiran</h2>

        <p>
            Pantau catatan kehadiran Anda selama kegiatan pembelajaran.
        </p>
    </section>

    <section class="attendance-summary">

        <div class="attendance-stat">
            <div class="attendance-stat-label">Total Catatan</div>
            <div class="attendance-stat-value">
                {{ $totalAttendance }}
            </div>
        </div>

        <div class="attendance-stat">
            <div class="attendance-stat-label">Hadir</div>
            <div class="attendance-stat-value">
                {{ $summary['hadir'] }}
            </div>
        </div>

        <div class="attendance-stat">
            <div class="attendance-stat-label">Izin / Sakit</div>
            <div class="attendance-stat-value">
                {{ $summary['izin'] + $summary['sakit'] }}
            </div>
        </div>

        <div class="attendance-stat">
            <div class="attendance-stat-label">Alpa</div>
            <div class="attendance-stat-value">
                {{ $summary['alpa'] }}
            </div>
        </div>

    </section>

    <section class="attendance-panel">

        <div class="attendance-panel-header">
            <h3>Riwayat Kehadiran</h3>
            <p>Catatan kehadiran berdasarkan akun siswa yang sedang login</p>
        </div>

        @if(!$tableExists)

            <div class="attendance-empty">
                <h4>Tabel Kehadiran Belum Tersedia</h4>
                <p>Tabel attendances belum ditemukan di database.</p>
            </div>

        @elseif($attendances->isNotEmpty())

            <div class="attendance-table-wrap">
                <table class="attendance-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($attendances as $index => $attendance)
                            @php
                                $status = $statusField
                                    ? $attendance->{$statusField}
                                    : null;

                                $date = $dateColumn
                                    ? $attendance->{$dateColumn}
                                    : null;

                                $notes = $attendance->notes
                                    ?? $attendance->description
                                    ?? $attendance->remarks
                                    ?? '—';
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    @if($date)
                                        {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>
                                    <span class="attendance-status status-{{ $statusColor($status) }}">
                                        {{ $statusLabel($status) }}
                                    </span>
                                </td>

                                <td>{{ $notes }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else

            <div class="attendance-empty">
                <div class="attendance-empty-icon">
                    <svg width="25" height="25" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.7">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                    </svg>
                </div>

                <h4>Belum Ada Catatan Kehadiran</h4>

                <p>
                    Catatan kehadiran Anda belum tersedia.
                    Silakan hubungi pihak sekolah jika diperlukan.
                </p>
            </div>

        @endif

    </section>

    <div class="attendance-note">
        <strong>Informasi:</strong>
        Data kehadiran yang ditampilkan hanya milik akun siswa
        yang sedang login. Jika terdapat ketidaksesuaian,
        silakan hubungi wali kelas atau pihak sekolah.
    </div>

</div>

@endsection
