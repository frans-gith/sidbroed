 @extends('siswa.layouts.app')

@section('title', 'Pengumuman')
@section('page-heading', 'Pengumuman')

@section('content')
@php
    $announcements = $announcements ?? collect();
@endphp

<style>
    .announcement-page {
        --ann-primary: #2563eb;
        --ann-dark: #172554;
        --ann-muted: #64748b;
        color: #172033;
    }

    .announcement-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 20px;
        color: white;
        background: linear-gradient(120deg, #172554 0%, #1d4ed8 65%, #3b82f6 100%);
        margin-bottom: 24px;
    }

    .announcement-hero::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        right: -55px;
        top: -100px;
        border: 35px solid rgba(255,255,255,.09);
        border-radius: 50%;
    }

    .announcement-hero-content {
        position: relative;
        z-index: 1;
        max-width: 650px;
    }

    .announcement-hero h2 {
        font-size: 25px;
        font-weight: 750;
        letter-spacing: -.6px;
        margin: 0 0 9px;
    }

    .announcement-hero p {
        color: rgba(255,255,255,.8);
        margin: 0;
        font-size: 14px;
        line-height: 1.7;
    }

    .announcement-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .announcement-search {
        position: relative;
        flex: 1;
        min-width: 220px;
        max-width: 390px;
    }

    .announcement-search input {
        width: 100%;
        height: 45px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0 15px 0 42px;
        background: white;
        outline: none;
        font-size: 13px;
        transition: .2s;
    }

    .announcement-search input:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(37,99,235,.09);
    }

    .announcement-search i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .announcement-count {
        color: #64748b;
        font-size: 13px;
    }

    .announcement-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .announcement-card {
        background: white;
        border: 1px solid #e9eef5;
        border-radius: 16px;
        padding: 22px;
        transition: transform .2s, box-shadow .2s, border-color .2s;
        display: flex;
        flex-direction: column;
        min-height: 220px;
    }

    .announcement-card:hover {
        transform: translateY(-3px);
        border-color: #bfdbfe;
        box-shadow: 0 12px 28px rgba(15,23,42,.06);
    }

    .announcement-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 15px;
    }

    .announcement-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        background: #eff6ff;
        color: #1d4ed8;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
    }

    .announcement-date {
        color: #94a3b8;
        font-size: 11px;
        white-space: nowrap;
    }

    .announcement-card h3 {
        font-size: 17px;
        line-height: 1.5;
        font-weight: 750;
        color: #172554;
        margin: 0 0 9px;
    }

    .announcement-excerpt {
        color: #64748b;
        font-size: 13px;
        line-height: 1.75;
        margin-bottom: 20px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .announcement-footer {
        margin-top: auto;
        padding-top: 14px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .announcement-author {
        color: #94a3b8;
        font-size: 11px;
    }

    .announcement-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .announcement-link:hover {
        color: #1d4ed8;
    }

    .announcement-empty {
        grid-column: 1 / -1;
        text-align: center;
        background: white;
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
        padding: 55px 20px;
    }

    .announcement-empty-icon {
        width: 60px;
        height: 60px;
        display: grid;
        place-items: center;
        border-radius: 18px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 25px;
        margin: 0 auto 17px;
    }

    .announcement-empty h3 {
        font-size: 16px;
        font-weight: 750;
        margin-bottom: 7px;
    }

    .announcement-empty p {
        color: #94a3b8;
        font-size: 13px;
        margin: 0;
    }

    .announcement-pagination {
        margin-top: 24px;
    }

    @media(max-width: 768px) {
        .announcement-list {
            grid-template-columns: 1fr;
        }

        .announcement-hero {
            padding: 24px 20px;
        }

        .announcement-hero h2 {
            font-size: 21px;
        }

        .announcement-card {
            padding: 18px;
        }

        .announcement-toolbar {
            align-items: stretch;
        }

        .announcement-search {
            max-width: none;
        }
    }
</style>

<div class="announcement-page">

    <section class="announcement-hero">
        <div class="announcement-hero-content">
            <h2>Informasi & Pengumuman Sekolah</h2>
            <p>
                Temukan informasi terbaru, pemberitahuan penting, dan berbagai
                informasi resmi dari sekolah. Pastikan kamu tidak melewatkan
                informasi penting.
            </p>
        </div>
    </section>

    <div class="announcement-toolbar">
        <div>
            <div style="font-size:17px;font-weight:750;color:#172554;">
                Semua Pengumuman
            </div>
            <div class="announcement-count">
                Informasi terbaru dari sekolah
            </div>
        </div>

        <form action="{{ route('siswa.announcements.index') }}" method="GET"
              class="announcement-search">
            <i class="fas fa-search"></i>
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari pengumuman..."
            >
        </form>
    </div>

    <div class="announcement-list">
        @forelse($announcements as $announcement)
            <article class="announcement-card">
                <div class="announcement-meta">
                    <span class="announcement-label">
                        <i class="fas fa-bullhorn"></i>
                        Pengumuman
                    </span>

                    <span class="announcement-date">
                        <i class="far fa-calendar-alt"></i>
                        {{ optional($announcement->published_at ?? $announcement->created_at)->translatedFormat('d F Y') }}
                    </span>
                </div>

                <h3>{{ $announcement->title }}</h3>

                <div class="announcement-excerpt">
                    {{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 180) }}
                </div>

                <div class="announcement-footer">
                    <span class="announcement-author">
                        <i class="far fa-user"></i>
                        {{ $announcement->creator->name ?? 'Admin Sekolah' }}
                    </span>

                    <a href="{{ route('siswa.announcements.show', $announcement->slug) }}"
                       class="announcement-link">
                        Baca selengkapnya
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
        @empty
            <div class="announcement-empty">
                <div class="announcement-empty-icon">
                    <i class="far fa-bell-slash"></i>
                </div>
                <h3>Belum Ada Pengumuman</h3>
                <p>
                    @if(request('search'))
                        Tidak ditemukan pengumuman dengan kata kunci tersebut.
                    @else
                        Saat ini belum ada informasi atau pengumuman terbaru dari sekolah.
                    @endif
                </p>
            </div>
        @endforelse
    </div>

    @if(method_exists($announcements, 'links'))
        <div class="announcement-pagination">
            {{ $announcements->withQueryString()->links() }}
        </div>
    @endif

</div>
@endsection