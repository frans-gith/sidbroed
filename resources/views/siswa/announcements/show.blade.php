 @extends('siswa.layouts.app')

@section('title', 'Detail Pengumuman')
@section('page-heading', 'Detail Pengumuman')

@section('content')
<style>
    .announcement-detail {
        max-width: 1000px;
        margin: 0 auto;
        color: #172033;
    }

    .detail-back {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        margin-bottom: 20px;
        transition: .2s;
    }

    .detail-back:hover {
        color: #2563eb;
        transform: translateX(-3px);
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(15, 23, 42, .035);
    }

    .detail-cover {
        background: linear-gradient(120deg, #172554, #1d4ed8, #3b82f6);
        min-height: 190px;
        padding: 35px;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: flex-end;
    }

    .detail-cover::before,
    .detail-cover::after {
        content: "";
        position: absolute;
        border: 30px solid rgba(255,255,255,.08);
        border-radius: 50%;
    }

    .detail-cover::before {
        width: 220px;
        height: 220px;
        right: -40px;
        top: -120px;
    }

    .detail-cover::after {
        width: 140px;
        height: 140px;
        right: 150px;
        bottom: -110px;
    }

    .detail-cover-content {
        position: relative;
        z-index: 1;
        color: white;
    }

    .detail-cover-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 13px;
    }

    .detail-cover h2 {
        margin: 0;
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -.5px;
        line-height: 1.4;
    }

    .detail-body {
        padding: 30px 35px 35px;
    }

    .detail-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 20px;
        padding-bottom: 22px;
        border-bottom: 1px solid #eef2f7;
        margin-bottom: 25px;
    }

    .detail-meta-item {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #64748b;
        font-size: 12px;
    }

    .detail-meta-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        display: grid;
        place-items: center;
    }

    .detail-meta-item strong {
        display: block;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 2px;
    }

    .detail-content {
        color: #475569;
        font-size: 14px;
        line-height: 1.95;
        overflow-wrap: anywhere;
    }

    .detail-content p {
        margin-bottom: 16px;
    }

    .detail-content img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        margin: 15px 0;
    }

    .detail-content ul,
    .detail-content ol {
        padding-left: 24px;
        margin-bottom: 18px;
    }

    .detail-content h1,
    .detail-content h2,
    .detail-content h3,
    .detail-content h4 {
        color: #172554;
        font-weight: 750;
        margin: 22px 0 12px;
    }

    .detail-content a {
        color: #2563eb;
        text-decoration: underline;
    }

    .detail-divider {
        border: 0;
        border-top: 1px solid #eef2f7;
        margin: 28px 0 20px;
    }

    .detail-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .detail-official {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #64748b;
        font-size: 12px;
    }

    .detail-official-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        color: #1d4ed8;
        background: #eff6ff;
    }

    .detail-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 10px;
        background: #2563eb;
        color: white;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
    }

    .detail-button:hover {
        color: white;
        background: #1d4ed8;
        box-shadow: 0 5px 15px rgba(37,99,235,.2);
    }

    @media(max-width: 640px) {
        .detail-cover {
            min-height: 160px;
            padding: 24px 20px;
        }

        .detail-cover h2 {
            font-size: 19px;
        }

        .detail-body {
            padding: 23px 20px;
        }

        .detail-meta {
            gap: 14px;
        }

        .detail-bottom {
            align-items: stretch;
            flex-direction: column;
        }

        .detail-button {
            width: 100%;
        }
    }
</style>

@php
    $publishedDate = $announcement->published_at ?? $announcement->created_at;
    $creatorName = $announcement->creator_name ?? 'Admin Sekolah';
@endphp

<div class="announcement-detail">

    <a href="{{ route('siswa.announcements.index') }}" class="detail-back">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Pengumuman
    </a>

    <article class="detail-card">

        <header class="detail-cover">
            <div class="detail-cover-content">
                <div class="detail-cover-label">
                    <i class="fas fa-bullhorn"></i>
                    INFORMASI RESMI SEKOLAH
                </div>

                <h2>{{ $announcement->title }}</h2>
            </div>
        </header>

        <div class="detail-body">

            <div class="detail-meta">

                <div class="detail-meta-item">
                    <div class="detail-meta-icon">
                        <i class="far fa-calendar-alt"></i>
                    </div>
                    <div>
                        <strong>Tanggal Publikasi</strong>
                        {{ $publishedDate
                            ? \Carbon\Carbon::parse($publishedDate)->translatedFormat('d F Y')
                            : '-' }}
                    </div>
                </div>

                <div class="detail-meta-item">
                    <div class="detail-meta-icon">
                        <i class="far fa-user"></i>
                    </div>
                    <div>
                        <strong>Diterbitkan oleh</strong>
                        {{ $creatorName }}
                    </div>
                </div>

                <div class="detail-meta-item">
                    <div class="detail-meta-icon">
                        <i class="fas fa-tag"></i>
                    </div>
                    <div>
                        <strong>Kategori</strong>
                        Pengumuman Sekolah
                    </div>
                </div>

            </div>

            <div class="detail-content">
                {!! nl2br(e($announcement->content)) !!}
            </div>

            <hr class="detail-divider">

            <div class="detail-bottom">
                <div class="detail-official">
                    <div class="detail-official-icon">
                        <i class="fas fa-school"></i>
                    </div>
                    <div>
                        <strong style="display:block;color:#334155;">
                            SIDBROED
                        </strong>
                        <span>Informasi Resmi Sekolah</span>
                    </div>
                </div>

                <a href="{{ route('siswa.announcements.index') }}"
                   class="detail-button">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Daftar
                </a>
            </div>

        </div>
    </article>

</div>
@endsection