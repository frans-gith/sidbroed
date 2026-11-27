
@extends('siswa.layouts.app')

@section('title', 'Beranda Siswa')
@section('page-heading', 'Beranda')

@section('content')

@php
    $user = auth()->user();

    $student = $student ?? null;
    $academicYear = $academicYear ?? null;
    $semester = $semester ?? null;

    $todaySchedules = $todaySchedules ?? $schedulesToday ?? collect();
    $recentGrades = $recentGrades ?? $grades ?? collect();
    $announcements = $announcements ?? collect();

    $studentName = data_get($student, 'name')
        ?? data_get($user, 'name')
        ?? 'Siswa';

    $studentNumber = data_get($student, 'nipd')
        ?? data_get($user, 'username')
        ?? '-';

    /*
    |--------------------------------------------------------------------------
    | KELAS SISWA
    |--------------------------------------------------------------------------
    | Prioritas mengambil nama kelas melalui class_room_id.
    */

    $studentClass = data_get($student, 'classRoom.name')
        ?? data_get($student, 'classroom.name')
        ?? data_get($student, 'class_name');

    if (!$studentClass && $student && data_get($student, 'class_room_id')) {
        $studentClass = \Illuminate\Support\Facades\DB::table('class_rooms')
            ->where('id', data_get($student, 'class_room_id'))
            ->value('name');
    }

    if (!$studentClass && $user) {
        $studentClass = \Illuminate\Support\Facades\DB::table('students')
            ->join('class_rooms', 'class_rooms.id', '=', 'students.class_room_id')
            ->where('students.user_id', $user->id)
            ->value('class_rooms.name');
    }

    $studentClass = $studentClass ?: 'Kelas belum ditentukan';

    $yearName = data_get($academicYear, 'name')
        ?? data_get($academicYear, 'year')
        ?? 'Tahun ajaran berjalan';

    $semesterName = data_get($semester, 'name')
        ?? 'Semester berjalan';

    $today = now()->locale('id');

    $attendanceValue = min(100, max(0, (float) ($attendancePercentage ?? 0)));

    $averageValue = $averageGrade ?? null;

    $scheduleCount = is_countable($todaySchedules)
        ? count($todaySchedules)
        : 0;

    $formatTime = function ($value) {
        if (!$value) return '--:--';

        try {
            return \Carbon\Carbon::parse($value)->format('H:i');
        } catch (\Throwable $e) {
            return $value;
        }
    };

    $formatDate = function ($value) {
        if (!$value) return '-';

        try {
            return \Carbon\Carbon::parse($value)
                ->locale('id')
                ->translatedFormat('d F Y');
        } catch (\Throwable $e) {
            return $value;
        }
    };

    $attendanceClass = $attendanceValue >= 90
        ? 'is-high'
        : ($attendanceValue >= 75 ? 'is-medium' : 'is-low');

    $attendanceDash = number_format(
        $attendanceValue * 2.7646,
        2,
        '.',
        ''
    );
@endphp

<style>
    .sb-dashboard {
        --ink: #17233f;
        --muted: #8290a8;
        --blue: #4263eb;
        color: var(--ink);
        font-family: 'DM Sans', sans-serif;
        padding-bottom: 35px;
    }

    .sb-dashboard * {
        box-sizing: border-box;
    }

    .sb-dashboard a {
        text-decoration: none;
    }

    /* HEADER SEKOLAH */
    .sb-school-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
        padding: 15px 20px;
        background: #fff;
        border: 1px solid #edf0f7;
        border-radius: 19px;
        box-shadow: 0 5px 20px rgba(31,48,87,.035);
    }

    .sb-school-identity {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .sb-school-logo {
        width: 55px;
        height: 55px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-radius: 15px;
        background: #f0f3ff;
    }

    .sb-school-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 5px;
    }

    .sb-school-logo-fallback {
        font-size: 19px;
        font-weight: 900;
        color: #4263eb;
        letter-spacing: -1px;
    }

    .sb-school-name {
        font-size: 14px;
        font-weight: 900;
        letter-spacing: .2px;
        line-height: 1.4;
    }

    .sb-school-subtitle {
        margin-top: 3px;
        font-size: 11px;
        color: var(--muted);
    }

    .sb-header-date {
        text-align: right;
        flex-shrink: 0;
    }

    .sb-header-date strong {
        display: block;
        font-size: 13px;
        font-weight: 800;
    }

    .sb-header-date span {
        display: block;
        color: var(--muted);
        font-size: 11px;
        margin-top: 3px;
    }

    /* HERO */
    .sb-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        min-height: 235px;
        padding: 35px 38px;
        margin-bottom: 24px;
        border-radius: 25px;
        color: #fff;
        background:
            radial-gradient(circle at 85% 20%, rgba(255,255,255,.19), transparent 23%),
            radial-gradient(circle at 70% 110%, rgba(125,145,255,.45), transparent 34%),
            linear-gradient(115deg, #233b86 0%, #4263eb 52%, #7656df 100%);
        box-shadow: 0 14px 35px rgba(66,99,235,.20);
        animation: sbEnter .65s ease both;
    }

    .sb-hero::before,
    .sb-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
        pointer-events: none;
    }

    .sb-hero::before {
        width: 280px;
        height: 280px;
        right: 5%;
        top: -155px;
    }

    .sb-hero::after {
        width: 220px;
        height: 220px;
        right: 15%;
        bottom: -155px;
    }

    .sb-hero-content {
        position: relative;
        z-index: 2;
        max-width: 570px;
    }

    .sb-hero-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 30px;
        background: rgba(255,255,255,.12);
        color: #e9edff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .5px;
        margin-bottom: 17px;
    }

    .sb-hero h1 {
        margin: 0;
        font-size: clamp(25px, 3vw, 35px);
        font-weight: 900;
        letter-spacing: -1.3px;
        line-height: 1.2;
        color: #fff;
    }

    .sb-hero h1 span {
        color: #ffe29a;
    }

    .sb-hero-description {
        max-width: 430px;
        margin-top: 12px;
        color: rgba(255,255,255,.78);
        font-size: 13px;
        line-height: 1.8;
    }

    .sb-hero-info {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 22px;
    }

    .sb-hero-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 9px;
        background: rgba(255,255,255,.13);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        backdrop-filter: blur(5px);
    }

    .sb-hero-art {
        position: relative;
        z-index: 1;
        width: 190px;
        height: 165px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sb-hero-art-circle {
        width: 145px;
        height: 145px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 45% 55% 58% 42%;
        background: rgba(255,255,255,.13);
        border: 1px solid rgba(255,255,255,.2);
        transform: rotate(-8deg);
        animation: sbFloat 5s ease-in-out infinite;
    }

    .sb-hero-art-inner {
        font-size: 76px;
        transform: rotate(8deg);
        filter: drop-shadow(0 10px 12px rgba(0,0,0,.15));
    }

    .sb-hero-star {
        position: absolute;
        color: #ffe29a;
        font-size: 24px;
        animation: sbFloat 3s ease-in-out infinite;
    }

    .sb-hero-star.one {
        top: 0;
        right: 10px;
    }

    .sb-hero-star.two {
        left: 0;
        bottom: 12px;
        font-size: 17px;
        animation-delay: 1s;
    }

    /* JUDUL SECTION */
    .sb-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 27px 0 14px;
    }

    .sb-section-title {
        font-size: 16px;
        font-weight: 900;
        letter-spacing: -.3px;
        margin: 0;
    }

    .sb-section-caption {
        margin-top: 4px;
        font-size: 11px;
        color: var(--muted);
    }

    .sb-section-link {
        color: var(--blue);
        font-size: 11px;
        font-weight: 800;
    }

    /* KARTU STATISTIK */
    .sb-stat-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .sb-stat-card {
        position: relative;
        overflow: hidden;
        min-height: 137px;
        padding: 19px;
        background: #fff;
        border: 1px solid #edf0f7;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(31,48,87,.035);
        transition: transform .25s ease, box-shadow .25s ease;
        animation: sbEnter .6s ease both;
    }

    .sb-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 13px 28px rgba(31,48,87,.09);
    }

    .sb-stat-icon {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 18px;
    }

    .sb-stat-decoration {
        position: absolute;
        right: -17px;
        bottom: -28px;
        width: 85px;
        height: 85px;
        border-radius: 50%;
        opacity: .55;
    }

    .sb-stat-number {
        position: relative;
        z-index: 1;
        margin-top: 14px;
        font-size: 27px;
        font-weight: 900;
        letter-spacing: -1px;
        line-height: 1;
    }

    .sb-stat-label {
        position: relative;
        z-index: 1;
        margin-top: 7px;
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
    }

    .sb-stat-blue .sb-stat-icon {
        background: #edf1ff;
        color: #4263eb;
    }

    .sb-stat-blue .sb-stat-decoration {
        background: #edf1ff;
    }

    .sb-stat-purple .sb-stat-icon {
        background: #f1edff;
        color: #7957df;
    }

    .sb-stat-purple .sb-stat-decoration {
        background: #f1edff;
    }

    .sb-stat-green .sb-stat-icon {
        background: #e8f8f0;
        color: #16a36a;
    }

    .sb-stat-green .sb-stat-decoration {
        background: #e8f8f0;
    }

    .sb-stat-orange .sb-stat-icon {
        background: #fff4e6;
        color: #e99a31;
    }

    .sb-stat-orange .sb-stat-decoration {
        background: #fff4e6;
    }

    /* GRID UTAMA */
    .sb-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(270px, .85fr);
        gap: 17px;
        align-items: start;
    }

    .sb-panel {
        background: #fff;
        border: 1px solid #edf0f7;
        border-radius: 19px;
        padding: 21px;
        box-shadow: 0 5px 20px rgba(31,48,87,.035);
        min-width: 0;
    }

    /* JADWAL */
    .sb-schedule-item {
        display: flex;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #f0f2f7;
    }

    .sb-schedule-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .sb-schedule-time {
        width: 68px;
        flex-shrink: 0;
        text-align: center;
        padding: 9px 5px;
        border-radius: 11px;
        background: #f0f3ff;
        color: #4263eb;
        font-size: 11px;
        font-weight: 900;
        line-height: 1.6;
    }

    .sb-schedule-detail {
        min-width: 0;
        flex: 1;
    }

    .sb-schedule-subject {
        font-size: 13px;
        font-weight: 850;
        color: #253352;
    }

    .sb-schedule-meta {
        margin-top: 6px;
        color: var(--muted);
        font-size: 11px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    /* KEHADIRAN */
    .sb-attendance {
        display: flex;
        align-items: center;
        gap: 17px;
        margin-top: 20px;
        padding: 17px;
        border-radius: 15px;
        background: #f8f9fd;
    }

    .sb-attendance-ring {
        position: relative;
        width: 88px;
        height: 88px;
        flex-shrink: 0;
    }

    .sb-attendance-ring svg {
        width: 100%;
        height: 100%;
        transform: rotate(-90deg);
    }

    .sb-attendance-ring circle {
        fill: none;
        stroke-width: 8;
    }

    .sb-attendance-ring .track {
        stroke: #e8ecf5;
    }

    .sb-attendance-ring .progress {
        stroke-linecap: round;
        transition: stroke-dasharray .6s ease;
    }

    .sb-attendance-ring .progress.is-high {
        stroke: #16a36a;
    }

    .sb-attendance-ring .progress.is-medium {
        stroke: #e6a23c;
    }

    .sb-attendance-ring .progress.is-low {
        stroke: #e05b68;
    }

    .sb-attendance-number {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        font-weight: 900;
    }

    .sb-attendance-info strong {
        display: block;
        font-size: 13px;
        font-weight: 850;
    }

    .sb-attendance-info span {
        display: block;
        margin-top: 5px;
        font-size: 11px;
        color: var(--muted);
        line-height: 1.6;
    }

    /* MENU CEPAT */
    .sb-quick-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-top: 16px;
    }

    .sb-quick-link {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
        padding: 12px;
        border: 1px solid #edf0f7;
        border-radius: 13px;
        color: var(--ink);
        background: #fff;
        transition: all .2s ease;
    }

    .sb-quick-link:hover {
        background: #f7f8ff;
        border-color: #cdd7ff;
        transform: translateY(-2px);
    }

    .sb-quick-icon {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #edf1ff;
        color: #4263eb;
        font-size: 15px;
    }

    .sb-quick-link strong {
        display: block;
        font-size: 11px;
        font-weight: 800;
    }

    .sb-quick-link span {
        display: block;
        margin-top: 3px;
        font-size: 9px;
        color: var(--muted);
    }

    /* NILAI */
    .sb-grade-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid #f0f2f7;
    }

    .sb-grade-item:last-child {
        border-bottom: 0;
    }

    .sb-grade-name {
        font-size: 12px;
        font-weight: 800;
    }

    .sb-grade-date {
        margin-top: 4px;
        color: var(--muted);
        font-size: 10px;
    }

    .sb-grade-score {
        min-width: 45px;
        text-align: center;
        padding: 7px 9px;
        border-radius: 9px;
        background: #e9f8f0;
        color: #15965f;
        font-size: 12px;
        font-weight: 900;
    }

    /* PENGUMUMAN */
    .sb-announcement {
        display: flex;
        gap: 11px;
        padding: 13px 0;
        border-bottom: 1px solid #f0f2f7;
    }

    .sb-announcement:last-child {
        border-bottom: 0;
    }

    .sb-announcement-icon {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #fff4e6;
        color: #e99a31;
    }

    .sb-announcement-title {
        font-size: 11px;
        font-weight: 850;
        line-height: 1.5;
    }

    .sb-announcement-date {
        margin-top: 5px;
        font-size: 10px;
        color: var(--muted);
    }

    /* EMPTY STATE */
    .sb-empty {
        padding: 27px 15px;
        text-align: center;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.8;
    }

    .sb-empty-icon {
        font-size: 29px;
        margin-bottom: 8px;
    }

    /* ANIMASI */
    @keyframes sbEnter {
        from {
            opacity: 0;
            transform: translateY(13px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes sbFloat {
        0%, 100% {
            transform: translateY(0) rotate(-8deg);
        }

        50% {
            transform: translateY(-9px) rotate(-4deg);
        }
    }

    .sb-stat-card:nth-child(2) {
        animation-delay: .08s;
    }

    .sb-stat-card:nth-child(3) {
        animation-delay: .16s;
    }

    .sb-stat-card:nth-child(4) {
        animation-delay: .24s;
    }

    /* RESPONSIVE */
    @media (max-width: 1050px) {
        .sb-stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px) {
        .sb-hero {
            min-height: 210px;
            padding: 27px 23px;
        }

        .sb-hero-art {
            width: 125px;
        }

        .sb-hero-art-circle {
            width: 110px;
            height: 110px;
        }

        .sb-hero-art-inner {
            font-size: 55px;
        }

        .sb-main-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 520px) {
        .sb-school-header {
            padding: 12px;
        }

        .sb-school-logo {
            width: 44px;
            height: 44px;
        }

        .sb-school-name {
            font-size: 11px;
        }

        .sb-school-subtitle {
            font-size: 9px;
        }

        .sb-header-date {
            display: none;
        }

        .sb-hero {
            padding: 24px 19px;
            min-height: 190px;
            border-radius: 19px;
        }

        .sb-hero h1 {
            font-size: 25px;
        }

        .sb-hero-description {
            font-size: 11px;
        }

        .sb-hero-art {
            width: 80px;
            height: 115px;
        }

        .sb-hero-art-circle {
            width: 78px;
            height: 78px;
        }

        .sb-hero-art-inner {
            font-size: 39px;
        }

        .sb-hero-star {
            font-size: 16px;
        }

        .sb-hero-info {
            gap: 6px;
        }

        .sb-hero-chip {
            font-size: 9px;
            padding: 7px 9px;
        }

        .sb-stat-grid {
            gap: 9px;
        }

        .sb-stat-card {
            min-height: 120px;
            padding: 14px;
            border-radius: 14px;
        }

        .sb-stat-number {
            font-size: 23px;
        }

        .sb-stat-label {
            font-size: 10px;
        }

        .sb-stat-icon {
            width: 33px;
            height: 33px;
            font-size: 15px;
        }

        .sb-panel {
            padding: 16px;
            border-radius: 15px;
        }

        .sb-section-title {
            font-size: 14px;
        }

        .sb-quick-grid {
            gap: 8px;
        }

        .sb-quick-link {
            padding: 10px 8px;
            gap: 7px;
        }

        .sb-quick-link strong {
            font-size: 10px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sb-dashboard *,
        .sb-dashboard *::before,
        .sb-dashboard *::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<div class="sb-dashboard">

    {{-- IDENTITAS SEKOLAH --}}
    <div class="sb-school-header">
        <div class="sb-school-identity">
            <div class="sb-school-logo">
                @if(file_exists(public_path('images/logo-sekolah.png')))
                    <img
                        src="{{ asset('images/bruderan.jpg') }}"
                        alt="Logo SMA Bruderan Purwokerto"
                    >
                @else
                    <div class="sb-school-logo-fallback">SB</div>
                @endif
            </div>

            <div>
                <div class="sb-school-name">SMA BRUDERAN PURWOKERTO</div>
                <div class="sb-school-subtitle">
                    Sistem Informasi Akademik Sekolah
                </div>
            </div>
        </div>

        <div class="sb-header-date">
            <strong>{{ $today->translatedFormat('l, d F Y') }}</strong>
            <span>{{ $semesterName }} · {{ $yearName }}</span>
        </div>
    </div>

    {{-- HERO --}}
    <section class="sb-hero">
        <div class="sb-hero-content">
            <div class="sb-hero-label">
                <span>✦</span>
                STUDENT ACADEMIC PORTAL
            </div>

            <h1>
                Halo, {{ $studentName }}! <span>👋</span>
            </h1>

            <div class="sb-hero-description">
                Selamat datang kembali di ruang akademikmu.
                Terus semangat belajar, kembangkan potensimu,
                dan raih prestasi terbaik setiap harinya!
            </div>

            <div class="sb-hero-info">
                <div class="sb-hero-chip">🎓 {{ $studentClass }}</div>
                <div class="sb-hero-chip">🪪 NIPD: {{ $studentNumber }}</div>
                <div class="sb-hero-chip">📚 {{ $yearName }}</div>
            </div>
        </div>

        <div class="sb-hero-art">
            <span class="sb-hero-star one">✦</span>
            <span class="sb-hero-star two">✧</span>

            <div class="sb-hero-art-circle">
                <div class="sb-hero-art-inner">📚</div>
            </div>
        </div>
    </section>

    {{-- RINGKASAN AKADEMIK --}}
    <div class="sb-section-heading">
        <div>
            <h2 class="sb-section-title">Ringkasan Akademik</h2>
            <div class="sb-section-caption">
                Informasi singkat aktivitas akademikmu
            </div>
        </div>
    </div>

    <div class="sb-stat-grid">

        <div class="sb-stat-card sb-stat-blue">
            <div class="sb-stat-icon">📖</div>
            <div class="sb-stat-number">{{ $totalSubjects ?? 0 }}</div>
            <div class="sb-stat-label">Mata Pelajaran</div>
            <div class="sb-stat-decoration"></div>
        </div>

        <div class="sb-stat-card sb-stat-purple">
            <div class="sb-stat-icon">⭐</div>
            <div class="sb-stat-number">
                {{ $averageValue !== null ? number_format((float) $averageValue, 1) : '-' }}
            </div>
            <div class="sb-stat-label">Rata-rata Nilai</div>
            <div class="sb-stat-decoration"></div>
        </div>

        <div class="sb-stat-card sb-stat-green">
            <div class="sb-stat-icon">✓</div>
            <div class="sb-stat-number">
                {{ number_format($attendanceValue, 0) }}%
            </div>
            <div class="sb-stat-label">Kehadiran</div>
            <div class="sb-stat-decoration"></div>
        </div>

        <div class="sb-stat-card sb-stat-orange">
            <div class="sb-stat-icon">🗓️</div>
            <div class="sb-stat-number">{{ $scheduleCount }}</div>
            <div class="sb-stat-label">Jadwal Hari Ini</div>
            <div class="sb-stat-decoration"></div>
        </div>

    </div>

    {{-- AKTIVITAS HARI INI --}}
    <div class="sb-section-heading">
        <div>
            <h2 class="sb-section-title">Aktivitas Hari Ini</h2>
            <div class="sb-section-caption">
                Pantau kegiatan pembelajaranmu
            </div>
        </div>
    </div>

    <div class="sb-main-grid">

        {{-- JADWAL PELAJARAN --}}
        <div class="sb-panel">
            <div class="sb-section-heading" style="margin:0 0 8px">
                <div>
                    <h3 class="sb-section-title">📅 Jadwal Pelajaran</h3>
                    <div class="sb-section-caption">
                        {{ $today->translatedFormat('l, d F Y') }}
                    </div>
                </div>

                @if(Route::has('siswa.schedules.index'))
                    <a
                        class="sb-section-link"
                        href="{{ route('siswa.schedules.index') }}"
                    >
                        Lihat semua →
                    </a>
                @endif
            </div>

            @forelse($todaySchedules as $schedule)
                @php
                    $subjectName = data_get($schedule, 'subject.name')
                        ?? data_get($schedule, 'subject_name')
                        ?? data_get($schedule, 'name')
                        ?? 'Mata Pelajaran';

                    $teacherName = data_get($schedule, 'teacher.name')
                        ?? data_get($schedule, 'teacher_name')
                        ?? 'Guru pengampu';

                    $startTime = data_get($schedule, 'start_time')
                        ?? data_get($schedule, 'time_start');

                    $endTime = data_get($schedule, 'end_time')
                        ?? data_get($schedule, 'time_end');

                    $roomName = data_get($schedule, 'room')
                        ?? data_get($schedule, 'classroom.name')
                        ?? data_get($schedule, 'room_name');
                @endphp

                <div class="sb-schedule-item">
                    <div class="sb-schedule-time">
                        {{ $formatTime($startTime) }}
                        <br>
                        <span style="opacity:.65">—</span>
                        <br>
                        {{ $formatTime($endTime) }}
                    </div>

                    <div class="sb-schedule-detail">
                        <div class="sb-schedule-subject">
                            {{ $subjectName }}
                        </div>

                        <div class="sb-schedule-meta">
                            <span>👨‍🏫 {{ $teacherName }}</span>

                            @if($roomName)
                                <span>📍 {{ $roomName }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="sb-empty">
                    <div class="sb-empty-icon">☀️</div>
                    <strong>Belum ada jadwal hari ini</strong>
                    <div>
                        Nikmati waktumu dan tetap semangat belajar!
                    </div>
                </div>
            @endforelse

            {{-- STATISTIK KEHADIRAN --}}
            <div class="sb-attendance">
                <div class="sb-attendance-ring">
                    <svg viewBox="0 0 100 100">
                        <circle
                            class="track"
                            cx="50"
                            cy="50"
                            r="44"
                        ></circle>

                        <circle
                            class="progress {{ $attendanceClass }}"
                            cx="50"
                            cy="50"
                            r="44"
                            stroke-dasharray="{{ $attendanceDash }} 276.46"
                        ></circle>
                    </svg>

                    <div class="sb-attendance-number">
                        {{ number_format($attendanceValue, 0) }}%
                    </div>
                </div>

                <div class="sb-attendance-info">
                    <strong>Statistik Kehadiranmu</strong>

                    <span>
                        @if($attendanceValue >= 90)
                            Hebat! Pertahankan kedisiplinan dan kehadiranmu.
                        @elseif($attendanceValue >= 75)
                            Terus tingkatkan kehadiran agar semakin baik.
                        @else
                            Yuk, tingkatkan kehadiran dan semangat belajarmu!
                        @endif
                    </span>

                    @if(Route::has('siswa.attendances.index'))
                        <a
                            href="{{ route('siswa.attendances.index') }}"
                            class="sb-section-link"
                            style="display:inline-block;margin-top:7px"
                        >
                            Lihat detail kehadiran →
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- AKSES CEPAT --}}
        <div class="sb-panel">
            <h3 class="sb-section-title">⚡ Akses Cepat</h3>
            <div class="sb-section-caption">
                Temukan fitur yang kamu butuhkan
            </div>

            <div class="sb-quick-grid">

                @if(Route::has('siswa.schedules.index'))
                    <a
                        href="{{ route('siswa.schedules.index') }}"
                        class="sb-quick-link"
                    >
                        <div class="sb-quick-icon">📅</div>
                        <div>
                            <strong>Jadwal</strong>
                            <span>Jadwal pelajaran</span>
                        </div>
                    </a>
                @endif

                @if(Route::has('siswa.attendances.index'))
                    <a
                        href="{{ route('siswa.attendances.index') }}"
                        class="sb-quick-link"
                    >
                        <div class="sb-quick-icon">✓</div>
                        <div>
                            <strong>Presensi</strong>
                            <span>Data kehadiran</span>
                        </div>
                    </a>
                @endif

                @if(Route::has('siswa.grades.index'))
                    <a
                        href="{{ route('siswa.grades.index') }}"
                        class="sb-quick-link"
                    >
                        <div class="sb-quick-icon">⭐</div>
                        <div>
                            <strong>Nilai</strong>
                            <span>Hasil akademik</span>
                        </div>
                    </a>
                @endif

                @if(Route::has('siswa.announcements.index'))
                    <a
                        href="{{ route('siswa.announcements.index') }}"
                        class="sb-quick-link"
                    >
                        <div class="sb-quick-icon">📢</div>
                        <div>
                            <strong>Pengumuman</strong>
                            <span>Info sekolah</span>
                        </div>
                    </a>
                @endif

                @if(Route::has('siswa.profile.index'))
                    <a
                        href="{{ route('siswa.profile.index') }}"
                        class="sb-quick-link"
                    >
                        <div class="sb-quick-icon">👤</div>
                        <div>
                            <strong>Profil</strong>
                            <span>Data dirimu</span>
                        </div>
                    </a>
                @endif

            </div>
        </div>

    </div>

    {{-- INFORMASI TERBARU --}}
    <div class="sb-section-heading">
        <div>
            <h2 class="sb-section-title">Informasi Terbaru</h2>
            <div class="sb-section-caption">
                Perkembangan akademik dan informasi sekolah
            </div>
        </div>
    </div>

    <div class="sb-main-grid">

        {{-- NILAI TERBARU --}}
        <div class="sb-panel">
            <div class="sb-section-heading" style="margin:0 0 8px">
                <div>
                    <h3 class="sb-section-title">🏆 Nilai Terbaru</h3>
                    <div class="sb-section-caption">
                        Hasil penilaian akademikmu
                    </div>
                </div>

                @if(Route::has('siswa.grades.index'))
                    <a
                        href="{{ route('siswa.grades.index') }}"
                        class="sb-section-link"
                    >
                        Semua nilai →
                    </a>
                @endif
            </div>

            @forelse($recentGrades as $grade)
                @php
                    $gradeSubject = data_get($grade, 'subject.name')
                        ?? data_get($grade, 'subject_name')
                        ?? data_get($grade, 'name')
                        ?? 'Mata Pelajaran';

                    $gradeValue = data_get($grade, 'final_score')
                        ?? data_get($grade, 'score')
                        ?? data_get($grade, 'grade')
                        ?? data_get($grade, 'nilai');

                    $gradeDate = data_get($grade, 'created_at')
                        ?? data_get($grade, 'date');
                @endphp

                <div class="sb-grade-item">
                    <div>
                        <div class="sb-grade-name">
                            {{ $gradeSubject }}
                        </div>

                        <div class="sb-grade-date">
                            {{ $formatDate($gradeDate) }}
                        </div>
                    </div>

                    <div class="sb-grade-score">
                        {{ $gradeValue !== null ? number_format((float) $gradeValue, 0) : '-' }}
                    </div>
                </div>
            @empty
                <div class="sb-empty">
                    <div class="sb-empty-icon">📝</div>
                    <strong>Belum ada nilai</strong>
                    <div>
                        Nilai akademikmu akan ditampilkan di sini.
                    </div>
                </div>
            @endforelse
        </div>

        {{-- PENGUMUMAN --}}
        <div class="sb-panel">
            <div class="sb-section-heading" style="margin:0 0 8px">
                <div>
                    <h3 class="sb-section-title">📢 Pengumuman</h3>
                    <div class="sb-section-caption">
                        Informasi terbaru dari sekolah
                    </div>
                </div>

                @if(Route::has('siswa.announcements.index'))
                    <a
                        href="{{ route('siswa.announcements.index') }}"
                        class="sb-section-link"
                    >
                        Lihat semua →
                    </a>
                @endif
            </div>

            @forelse($announcements as $announcement)
                @php
                    $announcementTitle = data_get($announcement, 'title')
                        ?? data_get($announcement, 'judul')
                        ?? 'Pengumuman sekolah';

                    $announcementDate = data_get($announcement, 'published_at')
                        ?? data_get($announcement, 'created_at')
                        ?? data_get($announcement, 'date');
                @endphp

                <div class="sb-announcement">
                    <div class="sb-announcement-icon">📣</div>

                    <div>
                        <div class="sb-announcement-title">
                            {{ $announcementTitle }}
                        </div>

                        <div class="sb-announcement-date">
                            {{ $formatDate($announcementDate) }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="sb-empty">
                    <div class="sb-empty-icon">✨</div>
                    <strong>Belum ada pengumuman</strong>
                    <div>
                        Informasi terbaru akan muncul di sini.
                    </div>
                </div>
            @endforelse
        </div>

    </div>

    {{-- FOOTER --}}
    <div class="sb-dashboard-footer">
        <strong>SI-DBROED</strong>
        · Sistem Informasi Akademik SMA Bruderan Purwokerto
        <br>
        Belajar hari ini, berprestasi esok hari. ✨
    </div>

</div>

<style>
    .sb-dashboard-footer {
        text-align: center;
        padding: 25px 10px 5px;
        color: #9aa5b8;
        font-size: 10px;
    }

    .sb-dashboard-footer strong {
        color: #64748b;
    }
</style>

@endsection
