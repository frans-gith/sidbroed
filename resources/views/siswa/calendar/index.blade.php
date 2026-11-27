 @extends('siswa.layouts.app')

@section('title', 'Kalender Akademik')
@section('page-heading', 'Kalender Akademik')

@section('content')

@php
    use Carbon\Carbon;

    $monthNames = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    $firstDay = Carbon::create($year, $month, 1);
    $daysInMonth = $firstDay->daysInMonth;

    // Senin = 0, Minggu = 6
    $startOffset = $firstDay->dayOfWeekIso - 1;

    $today = now()->format('Y-m-d');

    $previous = Carbon::create($year, $month, 1)->subMonth();
    $next = Carbon::create($year, $month, 1)->addMonth();

    $eventCount = $events->count();
@endphp

<style>
    .calendar-page {
        color: #172033;
    }

    .calendar-hero {
        position: relative;
        overflow: hidden;
        padding: 28px 30px;
        border-radius: 19px;
        background: linear-gradient(120deg, #172554, #1d4ed8, #3b82f6);
        color: white;
        margin-bottom: 22px;
    }

    .calendar-hero::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border: 35px solid rgba(255,255,255,.09);
        border-radius: 50%;
        right: -55px;
        top: -110px;
    }

    .calendar-hero-content {
        position: relative;
        z-index: 1;
    }

    .calendar-hero h2 {
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .calendar-hero p {
        font-size: 13px;
        color: rgba(255,255,255,.8);
        margin: 0;
    }

    .calendar-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 22px;
    }

    .calendar-stat {
        padding: 18px;
        background: white;
        border: 1px solid #e9eef5;
        border-radius: 15px;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .calendar-stat-icon {
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 17px;
    }

    .calendar-stat small {
        color: #94a3b8;
        font-size: 11px;
        display: block;
        margin-bottom: 4px;
    }

    .calendar-stat strong {
        color: #172554;
        font-size: 16px;
        font-weight: 800;
    }

    .calendar-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(260px, .85fr);
        gap: 20px;
        align-items: start;
    }

    .calendar-panel {
        background: white;
        border: 1px solid #e9eef5;
        border-radius: 16px;
        overflow: hidden;
    }

    .calendar-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 20px 22px;
        border-bottom: 1px solid #eef2f7;
    }

    .calendar-panel-header h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        color: #172554;
    }

    .calendar-navigation {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .calendar-navigation a {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        color: #475569;
        text-decoration: none;
        transition: .2s;
    }

    .calendar-navigation a:hover {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #2563eb;
    }

    .calendar-month-title {
        font-size: 13px;
        font-weight: 750;
        color: #334155;
        min-width: 115px;
        text-align: center;
    }

    .calendar-grid {
        padding: 18px;
    }

    .calendar-weekdays,
    .calendar-days {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
    }

    .calendar-weekdays {
        margin-bottom: 8px;
    }

    .calendar-weekdays div {
        text-align: center;
        padding: 9px 0;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 750;
    }

    .calendar-day {
        position: relative;
        min-height: 78px;
        border: 1px solid #f1f5f9;
        padding: 9px 5px;
        text-align: center;
        color: #334155;
        font-size: 12px;
        transition: .15s;
    }

    .calendar-day.empty {
        background: #fafcff;
    }

    .calendar-day.today {
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    .calendar-day.today .day-number {
        background: #2563eb;
        color: white;
    }

    .day-number {
        display: inline-grid;
        place-items: center;
        width: 27px;
        height: 27px;
        border-radius: 8px;
        font-weight: 700;
    }

    .calendar-day.has-event {
        background: #f8fbff;
    }

    .calendar-event-dot {
        display: block;
        width: 6px;
        height: 6px;
        margin: 5px auto 0;
        border-radius: 50%;
        background: #2563eb;
    }

    .calendar-day.has-event .day-number {
        color: #1d4ed8;
        font-weight: 800;
    }

    .calendar-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 17px;
        padding: 0 22px 20px;
        color: #64748b;
        font-size: 11px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .legend-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #2563eb;
    }

    .legend-dot.today-dot {
        background: #16a34a;
    }

    .semester-list {
        padding: 18px;
    }

    .semester-item {
        padding: 15px;
        border: 1px solid #e9eef5;
        border-radius: 12px;
        margin-bottom: 12px;
    }

    .semester-item:last-child {
        margin-bottom: 0;
    }

    .semester-label {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 9px;
    }

    .semester-label strong {
        font-size: 13px;
        color: #172554;
    }

    .semester-badge {
        padding: 5px 8px;
        border-radius: 6px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 10px;
        font-weight: 750;
    }

    .semester-date {
        font-size: 11px;
        line-height: 1.7;
        color: #64748b;
    }

    .event-section {
        margin-top: 20px;
    }

    .event-list {
        padding: 18px 20px;
    }

    .event-item {
        display: flex;
        gap: 13px;
        padding: 13px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .event-item:first-child {
        padding-top: 0;
    }

    .event-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .event-date {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        border-radius: 11px;
        background: #eff6ff;
        color: #2563eb;
    }

    .event-date strong {
        font-size: 17px;
        line-height: 1.1;
    }

    .event-date span {
        font-size: 9px;
        font-weight: 700;
    }

    .event-info h4 {
        margin: 2px 0 5px;
        font-size: 13px;
        font-weight: 750;
        color: #172554;
    }

    .event-info p {
        margin: 0;
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.6;
    }

    .calendar-empty {
        text-align: center;
        color: #94a3b8;
        padding: 27px 15px;
        font-size: 12px;
    }

    .calendar-empty i {
        display: block;
        font-size: 23px;
        margin-bottom: 10px;
        color: #cbd5e1;
    }

    @media(max-width: 900px) {
        .calendar-layout {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 640px) {
        .calendar-hero {
            padding: 23px 20px;
        }

        .calendar-hero h2 {
            font-size: 20px;
        }

        .calendar-stats {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .calendar-stat {
            padding: 13px;
        }

        .calendar-grid {
            padding: 9px;
        }

        .calendar-day {
            min-height: 55px;
            padding: 6px 2px;
            font-size: 11px;
        }

        .day-number {
            width: 24px;
            height: 24px;
        }

        .calendar-panel-header {
            padding: 16px;
        }

        .calendar-panel-header h3 {
            font-size: 14px;
        }

        .calendar-month-title {
            min-width: 90px;
            font-size: 11px;
        }

        .calendar-weekdays div {
            font-size: 10px;
        }
    }
</style>

<div class="calendar-page">

    <section class="calendar-hero">
        <div class="calendar-hero-content">
            <h2>Kalender Akademik</h2>
            <p>
                Pantau jadwal akademik, periode semester, dan kegiatan
                sekolah dalam satu kalender.
            </p>
        </div>
    </section>

    <div class="calendar-stats">
        <div class="calendar-stat">
            <div class="calendar-stat-icon">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div>
                <small>Tahun Ajaran Aktif</small>
                <strong>{{ $academicYear->name ?? 'Belum tersedia' }}</strong>
            </div>
        </div>

        <div class="calendar-stat">
            <div class="calendar-stat-icon">
                <i class="fas fa-book-open"></i>
            </div>
            <div>
                <small>Total Semester</small>
                <strong>{{ $semesters->count() }} Semester</strong>
            </div>
        </div>

        <div class="calendar-stat">
            <div class="calendar-stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div>
                <small>Kegiatan Bulan Ini</small>
                <strong>{{ $eventCount }} Kegiatan</strong>
            </div>
        </div>
    </div>

    <div class="calendar-layout">

        <section class="calendar-panel">
            <div class="calendar-panel-header">
                <h3>
                    <i class="far fa-calendar-alt" style="color:#2563eb;margin-right:7px;"></i>
                    Kalender Bulanan
                </h3>

                <div class="calendar-navigation">
                    <a href="{{ route('siswa.calendar.index', ['month' => $previous->month, 'year' => $previous->year]) }}">
                        <i class="fas fa-chevron-left"></i>
                    </a>

                    <span class="calendar-month-title">
                        {{ $monthNames[$month] }} {{ $year }}
                    </span>

                    <a href="{{ route('siswa.calendar.index', ['month' => $next->month, 'year' => $next->year]) }}">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>

            <div class="calendar-grid">
                <div class="calendar-weekdays">
                    @foreach(['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $day)
                        <div>{{ $day }}</div>
                    @endforeach
                </div>

                <div class="calendar-days">

                    @for($i = 0; $i < $startOffset; $i++)
                        <div class="calendar-day empty"></div>
                    @endfor

                    @for($day = 1; $day <= $daysInMonth; $day++)
                        @php
                            $dateKey = Carbon::create($year, $month, $day)->format('Y-m-d');
                            $dayEvents = $calendarEvents->get($dateKey, collect());
                            $isToday = $dateKey === $today;
                        @endphp

                        <div class="calendar-day
                            {{ $isToday ? 'today' : '' }}
                            {{ $dayEvents->isNotEmpty() ? 'has-event' : '' }}">
                            <span class="day-number">{{ $day }}</span>

                            @if($dayEvents->isNotEmpty())
                                <span class="calendar-event-dot"></span>
                            @endif
                        </div>
                    @endfor

                </div>
            </div>

            <div class="calendar-legend">
                <div class="legend-item">
                    <span class="legend-dot today-dot"></span>
                    Hari ini
                </div>
                <div class="legend-item">
                    <span class="legend-dot"></span>
                    Ada kegiatan sekolah
                </div>
            </div>
        </section>

        <section class="calendar-panel">
            <div class="calendar-panel-header">
                <h3>
                    <i class="fas fa-book" style="color:#2563eb;margin-right:7px;"></i>
                    Periode Semester
                </h3>
            </div>

            <div class="semester-list">
                @forelse($semesters as $semester)
                    <div class="semester-item">
                        <div class="semester-label">
                            <strong>{{ $semester->name }}</strong>

                            @if($semester->is_active)
                                <span class="semester-badge">Aktif</span>
                            @endif
                        </div>

                        <div class="semester-date">
                            <i class="far fa-calendar"></i>
                            {{ Carbon::parse($semester->start_date)->translatedFormat('d F Y') }}
                            <br>
                            <i class="far fa-flag"></i>
                            {{ Carbon::parse($semester->end_date)->translatedFormat('d F Y') }}
                        </div>
                    </div>
                @empty
                    <div class="calendar-empty">
                        <i class="fas fa-book-open"></i>
                        Data semester belum tersedia.
                    </div>
                @endforelse
            </div>
        </section>

    </div>

    <section class="calendar-panel event-section">
        <div class="calendar-panel-header">
            <h3>
                <i class="fas fa-calendar-day" style="color:#2563eb;margin-right:7px;"></i>
                Kegiatan Sekolah
            </h3>
            <span style="font-size:11px;color:#94a3b8;">
                {{ $eventCount }} kegiatan bulan ini
            </span>
        </div>

        <div class="event-list">
            @forelse($events as $event)
                @php
                    $eventDate = Carbon::parse($event->start_at);
                @endphp

                <div class="event-item">
                    <div class="event-date">
                        <strong>{{ $eventDate->format('d') }}</strong>
                        <span>{{ strtoupper($eventDate->translatedFormat('M')) }}</span>
                    </div>

                    <div class="event-info">
                        <h4>{{ $event->title }}</h4>
                        <p>
                            <i class="far fa-clock"></i>
                            {{ $eventDate->format('H:i') }}

                            @if($event->end_at)
                                - {{ Carbon::parse($event->end_at)->format('H:i') }}
                            @endif

                            @if($event->location)
                                &nbsp; · &nbsp;
                                <i class="fas fa-map-marker-alt"></i>
                                {{ $event->location }}
                            @endif
                        </p>

                        @if($event->description)
                            <p style="margin-top:5px;">
                                {{ \Illuminate\Support\Str::limit(strip_tags($event->description), 130) }}
                            </p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="calendar-empty">
                    <i class="far fa-calendar"></i>
                    Belum ada kegiatan sekolah pada bulan ini.
                </div>
            @endforelse
        </div>
    </section>

</div>
@endsection