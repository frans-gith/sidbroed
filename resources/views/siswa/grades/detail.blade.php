
@extends('siswa.layouts.app')

@section('title', 'Detail Nilai')
@section('page-heading', 'Detail Nilai')

@section('content')
<style>
    .grade-detail {
        max-width: 850px;
    }

    .grade-detail-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 16px;
        padding: 25px;
    }

    .grade-detail-title {
        font-size: 21px;
        font-weight: 750;
        color: #172033;
        margin-bottom: 5px;
    }

    .grade-detail-subtitle {
        color: #8791a2;
        font-size: 13px;
        margin-bottom: 25px;
    }

    .grade-detail-score {
        background: #f5f7fc;
        border-radius: 13px;
        padding: 25px;
        text-align: center;
        margin-bottom: 25px;
    }

    .grade-detail-score small {
        display: block;
        color: #8791a2;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .grade-detail-score strong {
        font-size: 42px;
        font-weight: 800;
        color: #3449a5;
    }

    .grade-detail-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .grade-detail-item span {
        display: block;
        color: #8791a2;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .grade-detail-item strong {
        display: block;
        color: #283449;
        font-size: 13px;
        font-weight: 700;
    }

    .grade-notes {
        margin-top: 23px;
        padding: 17px;
        border-radius: 10px;
        background: #f8f9fc;
    }

    .grade-notes span {
        display: block;
        color: #8791a2;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .grade-notes p {
        color: #445066;
        font-size: 13px;
        margin: 0;
        line-height: 1.7;
    }

    .grade-back {
        display: inline-block;
        margin-bottom: 17px;
        color: #3449a5;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
    }

    @media(max-width: 560px) {
        .grade-detail-list {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .grade-detail-card {
            padding: 18px;
        }
    }
</style>

<div class="grade-detail">
    <a href="{{ route('siswa.grades.index') }}" class="grade-back">
        ← Kembali ke daftar nilai
    </a>

    <div class="grade-detail-card">
        <div class="grade-detail-title">Detail Hasil Penilaian</div>
        <div class="grade-detail-subtitle">
            Informasi hasil penilaian akademik siswa.
        </div>

        <div class="grade-detail-score">
            <small>Nilai yang diperoleh</small>
            <strong>{{ number_format((float) $grade->score, 2, ',', '.') }}</strong>
        </div>

        <div class="grade-detail-list">
            <div class="grade-detail-item">
                <span>Mata Pelajaran</span>
                <strong>{{ $grade->subject_name }}</strong>
            </div>

            <div class="grade-detail-item">
                <span>Kode Mata Pelajaran</span>
                <strong>{{ $grade->subject_code }}</strong>
            </div>

            <div class="grade-detail-item">
                <span>Nama Penilaian</span>
                <strong>{{ $grade->assessment_name }}</strong>
            </div>

            <div class="grade-detail-item">
                <span>Jenis Penilaian</span>
                <strong>{{ strtoupper($grade->assessment_type) }}</strong>
            </div>

            <div class="grade-detail-item">
                <span>Guru Pengampu</span>
                <strong>{{ $grade->teacher_name }}</strong>
            </div>

            <div class="grade-detail-item">
                <span>Tanggal Input</span>
                <strong>
                    {{ $grade->created_at ? $grade->created_at->format('d F Y, H:i') : '-' }}
                </strong>
            </div>
        </div>

        <div class="grade-notes">
            <span>Catatan Guru</span>
            <p>{{ $grade->notes ?: 'Tidak ada catatan dari guru.' }}</p>
        </div>
    </div>
</div>
@endsection
