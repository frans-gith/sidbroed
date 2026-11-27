
@extends('siswa.layouts.app')

@section('title', 'Agenda Sekolah')
@section('page-heading', 'Agenda Sekolah')

@section('content')

@php
    use Carbon\Carbon;

    $currentStatus = request('status', 'all');

    $statusLabels = [
        'all' => 'Semua Agenda',
        'upcoming' => 'Akan Datang',
        'ongoing' => 'Sedang Berlangsung',
        'finished' => 'Selesai',
    ];
@endphp

<style>
    .agenda-wrapper {
        color: #172033;
    }

    .agenda-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 20px;
        background: linear-gradient(120deg, #123c69, #176b87);
        color: white;
        margin-bottom: 24px;
    }

    .agenda-hero h2 {
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 8px;
    }

    .agenda-hero p {
        color: rgba(255,255,255,.82);
        margin: 0;
        max-width: 600px;
    }

    .agenda-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 22px;
    }

    .agenda-filter a {
        text-decoration: none;
        padding: 10px 16px;
        border-radius: 10px;
        background: #fff;
        color: #526078;
        border: 1px solid #e5eaf1;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .agenda-filter a.active,
    .agenda-filter a:hover {
        background: #176b87;
        border-color: #176b87;
        color: white;
    }

    .agenda-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .agenda-card {
        background: white;
        border: 1px solid #e9edf3;
        border-radius: 16px;
        padding: 21px;
        display: flex;
        gap: 17px;
        box-shadow: 0 4px 15px rgba(20, 35, 60, .035);
        transition: .2s;
    }

    .agenda-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 9px 24px rgba(20, 35, 60, .08);
    }

    .agenda-date {
        min-width: 65px;
        height: 76px;
        border-radius: 13px;
        background: #edf6fa;
        color: #176b87;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .agenda-date strong {
        font-size: 25px;
        line-height: 1.1;
        font-weight: 800;
    }

    .agenda-date span {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        margin-top: 5px;
    }

    .agenda-info {
        min-width: 0;
        flex: 1;
    }

    .agenda-info h3 {
        font-size: 16px;
        font-weight: 800;
        color: #1d2939;
        margin: 0 0 9px;
    }

    .agenda-description {
        color: #68758a;
        font-size: 13px;
        line-height: 1.7;
        margin-bottom: 12px;
        overflow-wrap: anywhere;
    }

    .agenda-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 12px;
        color: #718096;
    }

    .agenda-meta span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .agenda-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .status-upcoming {
        background: #e9f3ff;
        color: #2365b1;
    }

    .status-ongoing {
        background: #e5f8ef;
        color: #13804b;
    }

    .status-finished {
        background: #f0f1f4;
        color: #697386;
    }

    .agenda-empty {
        background: white;
        border: 1px dashed #d7deea;
        border-radius: 16px;
        padding: 55px 20px;
        text-align: center;
        grid-column: 1 / -1;
    }

    .agenda-empty h3 {
        font-size: 17px;
        font-weight: 800;
        margin: 14px 0 7px;
    }

    .agenda-empty p {
        color: #8490a3;
        font-size: 13px;
        margin: 0;
    }

    .agenda-pagination {
        margin-top: 25px;
    }

    @media(max-width: 768px) {
        .agenda-list {
            grid-template-columns: 1fr;
        }

        .agenda-hero {
            padding: 23px;
        }

        .agenda-hero h2 {
            font-size: 21px;
        }
    }

    @media(max-width: 420px) {
        .agenda-card {
            padding: 15px;
            gap: 12px;
        }

        .agenda-date {
            min-width: 55px;
            height: 67px;
        }

        .agenda-date strong {
            font-size: 21px;
        }
    }
</style>

<div class="agenda-wrapper">

    <div class="agenda-hero">
        <h2>Agenda Sekolah</h2>
        <p>
            Informasi kegiatan, acara, dan aktivitas akademik
            SMA Bruderan yang dapat diikuti oleh seluruh siswa.
        </p>
    </div>

    <div class="agenda-filter">
        @foreach($statusLabels as $key => $label)
            <a
                href="{{ route('siswa.agenda.index', ['status' => $key]) }}"
                class="{{ $currentStatus === $key ? 'active' : '' }}"
            >
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="agenda-list">

        @forelse($events as $event)

            @php
                $start = $event->start_at
                    ? Carbon::parse($event->start_at)
                    : null;

                $end = $event->end_at
                    ? Carbon::parse($event->end_at)
                    : null;

                if ($end && $end->lt(now())) {
                    $statusClass = 'status-finished';
                    $statusText = 'Selesai';
                } elseif ($start && $start->lte(now())) {
                    $statusClass = 'status-ongoing';
                    $statusText = 'Berlangsung';
                } else {
                    $statusClass = 'status-upcoming';
                    $statusText = 'Akan Datang';
                }
            @endphp

            <article class="agenda-card">

                <div class="agenda-date">
                    @if($start)
                        <strong>{{ $start->format('d') }}</strong>
                        <span>{{ $start->translatedFormat('M') }}</span>
                    @else
                        <strong>--</strong>
                        <span>TBA</span>
                    @endif
                </div>

                <div class="agenda-info">

                    <span class="agenda-status {{ $statusClass }}">
                        {{ $statusText }}
                    </span>

                    <h3>{{ $event->title }}</h3>

                    @if($event->description)
                        <div class="agenda-description">
                            {{ $event->description }}
                        </div>
                    @endif

                    <div class="agenda-meta">

                        @if($start)
                            <span>
                                <i class="far fa-calendar"></i>
                                {{ $start->translatedFormat('l, d F Y') }}
                            </span>

                            <span>
                                <i class="far fa-clock"></i>
                                {{ $start->format('H:i') }}
                                @if($end)
                                    - {{ $end->format('H:i') }}
                                @endif
                            </span>
                        @endif

                        @if($event->location)
                            <span>
                                <i class="fas fa-map-marker-alt"></i>
                                {{ $event->location }}
                            </span>
                        @endif

                    </div>
                </div>

            </article>

        @empty

            <div class="agenda-empty">
                <div style="font-size: 38px; color: #a5b1c2;">
                    <i class="far fa-calendar-times"></i>
                </div>

                <h3>Belum Ada Agenda Sekolah</h3>

                <p>
                    Belum ada kegiatan sekolah yang tersedia
                    untuk kategori ini.
                </p>
            </div>

        @endforelse

    </div>

    @if(method_exists($events, 'links'))
        <div class="agenda-pagination">
            {{ $events->links() }}
        </div>
    @endif

</div>

@endsection
