
@extends('siswa.layouts.app')

@section('title', 'Nilai Akademik')
@section('page-heading', 'Nilai Akademik')

@section('content')
@php
    $grades = $grades ?? collect();
    $totalGrades = $totalGrades ?? 0;
    $averageGrade = $averageGrade ?? 0;
    $highestGrade = $highestGrade ?? 0;
    $lowestGrade = $lowestGrade ?? 0;

    $gradeColor = function ($score) {
        if ($score >= 85) return 'excellent';
        if ($score >= 75) return 'good';
        if ($score >= 60) return 'average';
        return 'poor';
    };
@endphp

<style>
    .grade-page {
        color: #172033;
    }

    .grade-intro {
        margin-bottom: 24px;
    }

    .grade-intro h2 {
        font-size: 23px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .grade-intro p {
        color: #778196;
        font-size: 13px;
        margin: 0;
    }

    .grade-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .grade-stat {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 15px;
        padding: 20px;
        min-width: 0;
    }

    .grade-stat-label {
        color: #8490a3;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .grade-stat-value {
        font-size: 27px;
        font-weight: 750;
        color: #172033;
    }

    .grade-stat small {
        color: #8993a4;
        font-size: 11px;
    }

    .grade-panel {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 15px;
        overflow: hidden;
    }

    .grade-panel-header {
        padding: 20px 22px;
        border-bottom: 1px solid #edf0f5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    .grade-panel-header h3 {
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 5px;
    }

    .grade-panel-header p {
        color: #8a94a5;
        font-size: 12px;
        margin: 0;
    }

    .grade-filter {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
    }

    .grade-filter input,
    .grade-filter select {
        height: 39px;
        border: 1px solid #e1e6ee;
        border-radius: 9px;
        padding: 0 12px;
        font-size: 12px;
        outline: none;
        background: #fff;
        color: #334155;
    }

    .grade-filter input:focus,
    .grade-filter select:focus {
        border-color: #6478d3;
    }

    .grade-filter button {
        height: 39px;
        border: 0;
        border-radius: 9px;
        background: #3449a5;
        color: #fff;
        padding: 0 16px;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
    }

    .grade-table-wrap {
        overflow-x: auto;
    }

    .grade-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 720px;
    }

    .grade-table th {
        background: #f8f9fc;
        color: #8993a5;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 14px 20px;
        text-align: left;
        white-space: nowrap;
    }

    .grade-table td {
        padding: 16px 20px;
        border-top: 1px solid #f0f2f6;
        font-size: 12px;
        color: #4d596d;
        vertical-align: middle;
    }

    .grade-subject {
        color: #202b40;
        font-weight: 700;
        font-size: 13px;
    }

    .grade-subject-code {
        display: block;
        margin-top: 4px;
        color: #929bad;
        font-size: 10px;
    }

    .grade-score {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 54px;
        padding: 7px 11px;
        border-radius: 8px;
        font-weight: 750;
        font-size: 13px;
    }

    .grade-score.excellent {
        color: #087b55;
        background: #e6f7ef;
    }

    .grade-score.good {
        color: #2864b3;
        background: #eaf2ff;
    }

    .grade-score.average {
        color: #a66b09;
        background: #fff5dc;
    }

    .grade-score.poor {
        color: #bd4545;
        background: #fff0f0;
    }

    .grade-type {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 6px;
        background: #f0f2f7;
        color: #657087;
        font-size: 10px;
        font-weight: 700;
    }

    .grade-detail-link {
        color: #3449a5;
        text-decoration: none;
        font-weight: 700;
        white-space: nowrap;
    }

    .grade-detail-link:hover {
        text-decoration: underline;
    }

    .grade-empty {
        text-align: center;
        padding: 55px 20px;
        color: #929bad;
    }

    .grade-empty strong {
        display: block;
        color: #344054;
        font-size: 14px;
        margin-bottom: 7px;
    }

    @media(max-width: 900px) {
        .grade-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 560px) {
        .grade-stats {
            gap: 10px;
        }

        .grade-stat {
            padding: 15px;
        }

        .grade-stat-value {
            font-size: 23px;
        }

        .grade-panel-header {
            padding: 17px;
        }

        .grade-filter {
            width: 100%;
        }

        .grade-filter input {
            flex: 1;
            min-width: 120px;
        }

        .grade-filter select {
            flex: 1;
        }
    }
</style>

<div class="grade-page">

    <div class="grade-intro">
        <h2>Nilai Akademik</h2>
        <p>Pantau hasil belajar dan perkembangan akademik Anda.</p>
    </div>

    <div class="grade-stats">
        <div class="grade-stat">
            <div class="grade-stat-label">Total Nilai</div>
            <div class="grade-stat-value">{{ $totalGrades }}</div>
            <small>Penilaian tercatat</small>
        </div>

        <div class="grade-stat">
            <div class="grade-stat-label">Rata-rata</div>
            <div class="grade-stat-value">{{ number_format($averageGrade, 2, ',', '.') }}</div>
            <small>Seluruh nilai tercatat</small>
        </div>

        <div class="grade-stat">
            <div class="grade-stat-label">Nilai Tertinggi</div>
            <div class="grade-stat-value">{{ number_format($highestGrade, 2, ',', '.') }}</div>
            <small>Skor terbaik</small>
        </div>

        <div class="grade-stat">
            <div class="grade-stat-label">Nilai Terendah</div>
            <div class="grade-stat-value">{{ number_format($lowestGrade, 2, ',', '.') }}</div>
            <small>Skor terendah</small>
        </div>
    </div>

    <div class="grade-panel">
        <div class="grade-panel-header">
            <div>
                <h3>Riwayat Penilaian</h3>
                <p>Daftar nilai yang telah dimasukkan oleh guru.</p>
            </div>

            <form action="{{ route('siswa.grades.index') }}" method="GET" class="grade-filter">
                <input
                    type="text"
                    name="search"
                    placeholder="Cari mata pelajaran..."
                    value="{{ request('search') }}"
                >

                <select name="type">
                    <option value="">Semua jenis</option>
                    <option value="tugas" @selected(request('type') === 'tugas')>Tugas</option>
                    <option value="ulangan" @selected(request('type') === 'ulangan')>Ulangan</option>
                    <option value="uts" @selected(request('type') === 'uts')>UTS</option>
                    <option value="uas" @selected(request('type') === 'uas')>UAS</option>
                    <option value="praktik" @selected(request('type') === 'praktik')>Praktik</option>
                </select>

                <button type="submit">Filter</button>
            </form>
        </div>

        <div class="grade-table-wrap">
            <table class="grade-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Mata Pelajaran</th>
                        <th>Penilaian</th>
                        <th>Jenis</th>
                        <th>Guru</th>
                        <th>Nilai</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($grades as $index => $grade)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <span class="grade-subject">
                                    {{ $grade->subject_name }}
                                </span>
                                <span class="grade-subject-code">
                                    {{ $grade->subject_code }}
                                </span>
                            </td>

                            <td>{{ $grade->assessment_name }}</td>

                            <td>
                                <span class="grade-type">
                                    {{ strtoupper($grade->assessment_type) }}
                                </span>
                            </td>

                            <td>{{ $grade->teacher_name }}</td>

                            <td>
                                <span class="grade-score {{ $gradeColor($grade->score) }}">
                                    {{ number_format((float) $grade->score, 2, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('siswa.grades.show', $grade->id) }}"
                                    class="grade-detail-link"
                                >
                                    Lihat detail →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="grade-empty">
                                    <strong>Belum ada nilai</strong>
                                    Nilai dari guru akan ditampilkan di halaman ini setelah dimasukkan.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
