
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Portal Guru') | SI-BROED</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --navy: #14263e;
            --navy-deep: #102239;
            --navy-card: #203e5e;
            --navy-hover: #294966;
            --gold: #e6b94f;
            --sidebar-width: 290px;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background: #f4f6fa;
            color: #263449;
        }

        /* SIDEBAR */
        .guru-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 100;
            width: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            color: #e8eef7;
            background: linear-gradient(180deg, #14263e 0%, #193653 100%);
            border-right: 1px solid rgba(255,255,255,.08);
            transition: transform .25s ease;
        }

        .guru-brand {
            min-height: 100px;
            padding: 17px 22px;
            display: flex;
            align-items: center;
            gap: 14px;
            border-bottom: 1px solid rgba(255,255,255,.10);
        }

        .guru-brand-logo {
            width: 54px;
            height: 54px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #fff;
            border: 2px solid var(--gold);
            border-radius: 15px;
        }

        .guru-brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .guru-brand-fallback {
            color: var(--navy);
            font-size: 20px;
            font-weight: 800;
        }

        .guru-brand-name {
            color: #fff;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 1px;
            line-height: 1.2;
        }

        .guru-brand-subtitle {
            margin-top: 5px;
            color: #a9bbd0;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
        }

        .guru-sidebar-scroll {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 24px 16px;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,.2) transparent;
        }

        .guru-section { margin-bottom: 27px; }

        .guru-section-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 10px 13px;
        }

        .guru-section-heading span {
            color: #91a8c0;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.6px;
            white-space: nowrap;
        }

        .guru-section-heading i {
            height: 1px;
            flex: 1;
            background: rgba(255,255,255,.13);
        }

        /* DASHBOARD LINK */
        .guru-dashboard-link {
            min-height: 54px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 0 15px;
            color: #d9e4ef;
            text-decoration: none;
            border: 1px solid transparent;
            border-radius: 13px;
            font-size: 14px;
            font-weight: 700;
            transition: .2s ease;
        }

        .guru-dashboard-link svg {
            width: 21px;
            height: 21px;
            flex-shrink: 0;
        }

        .guru-dashboard-link:hover,
        .guru-dashboard-link.active {
            color: #f5d17b;
            background: rgba(255,255,255,.10);
            border-color: rgba(255,255,255,.14);
            box-shadow: inset 3px 0 var(--gold);
        }

        .guru-active-dot {
            width: 7px;
            height: 7px;
            margin-left: auto;
            border-radius: 50%;
            background: var(--gold);
        }

        /* DROPDOWN */
        .guru-dropdown {
            margin-bottom: 12px;
            overflow: hidden;
            border: 1px solid transparent;
            border-radius: 15px;
            background: rgba(8,24,42,.23);
            transition: background .2s ease, border-color .2s ease;
        }

        .guru-dropdown[open] {
            background: rgba(8,24,42,.34);
            border-color: rgba(255,255,255,.07);
        }

        .guru-dropdown summary {
            min-height: 68px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 10px 14px;
            cursor: pointer;
            list-style: none;
            transition: .2s ease;
        }

        .guru-dropdown summary::-webkit-details-marker { display: none; }

        .guru-dropdown summary:hover,
        .guru-dropdown[open] summary {
            background: rgba(255,255,255,.07);
        }

        .guru-menu-icon {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--gold);
        }

        .guru-menu-icon svg {
            width: 23px;
            height: 23px;
            stroke-width: 1.8;
        }

        .guru-menu-text {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .guru-menu-text strong {
            color: #eaf0f7;
            font-size: 13px;
            font-weight: 800;
        }

        .guru-menu-text small {
            color: #9eb2c8;
            font-size: 10px;
            font-weight: 500;
        }

        .guru-chevron {
            width: 17px;
            height: 17px;
            margin-left: auto;
            flex-shrink: 0;
            color: var(--gold);
            transition: transform .2s ease;
        }

        .guru-dropdown[open] .guru-chevron {
            transform: rotate(180deg);
        }

        .guru-submenu { padding: 0 10px 11px 48px; }

        .guru-submenu-link {
            min-height: 42px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 9px;
            color: #aebfd0;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s ease;
        }

        .guru-submenu-link:hover,
        .guru-submenu-link.active {
            color: #f5d17b;
            background: rgba(255,255,255,.08);
        }

        /* USER AREA */
        .guru-sidebar-bottom {
            flex-shrink: 0;
            padding: 17px 17px 19px;
            border-top: 1px solid rgba(255,255,255,.12);
            background: rgba(8,20,35,.13);
        }

        .guru-user-card {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            padding: 0 5px;
        }

        .guru-user-avatar {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 50%;
            background: #e5c274;
            color: var(--navy);
            font-size: 19px;
            font-weight: 800;
        }

        .guru-user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .guru-user-info { min-width: 0; }

        .guru-user-info strong {
            display: block;
            overflow: hidden;
            color: #fff;
            font-size: 12px;
            font-weight: 800;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .guru-user-info small {
            display: block;
            margin-top: 4px;
            color: #a9bbd0;
            font-size: 10px;
        }

        .guru-logout {
            width: 100%;
            min-height: 51px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 14px;
            border: 1px solid rgba(255,255,255,.17);
            border-radius: 12px;
            background: transparent;
            color: #e0e9f3;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            text-align: left;
            cursor: pointer;
            transition: .2s ease;
        }

        .guru-logout:hover {
            color: #f5d17b;
            border-color: rgba(230,185,79,.5);
            background: rgba(255,255,255,.08);
        }

        .guru-logout svg { width: 20px; height: 20px; }

        /* MAIN CONTENT */
        .guru-main {
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
        }

        .guru-topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            min-height: 66px;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 0 28px;
            background: #fff;
            border-bottom: 1px solid #e8edf3;
        }

        .guru-topbar-title {
            color: #526176;
            font-size: 13px;
            font-weight: 700;
        }

        .guru-mobile-toggle {
            display: none;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #fff;
            color: var(--navy);
            font-size: 22px;
            cursor: pointer;
        }

        .guru-content {
            width: 100%;
            max-width: 1700px;
            padding: 28px;
            margin: 0 auto;
        }

        .guru-overlay { display: none; }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .guru-sidebar {
                width: min(310px, 88vw);
                transform: translateX(-105%);
            }

            .guru-sidebar.show { transform: translateX(0); }

            .guru-overlay.show {
                position: fixed;
                inset: 0;
                z-index: 90;
                display: block;
                background: rgba(8,18,32,.58);
            }

            .guru-main { margin-left: 0; }
            .guru-mobile-toggle { display: flex; }
            .guru-topbar { padding: 0 16px; }
            .guru-content { padding: 20px 16px; }
        }

        @media (max-height: 720px) {
            .guru-sidebar-scroll {
                padding-top: 16px;
                padding-bottom: 12px;
            }

            .guru-section { margin-bottom: 19px; }
            .guru-brand { min-height: 82px; }

            .guru-sidebar-bottom {
                padding-top: 12px;
                padding-bottom: 12px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $guruUser = auth()->user();
    $guruName = $guruUser->name ?? 'Guru';
    $guruInitial = strtoupper(substr(trim($guruName), 0, 1));

    $currentRoute = request()->route()
        ? request()->route()->getName()
        : '';

    $isAttendanceMenu = str_contains($currentRoute, 'attendance')
        || str_contains($currentRoute, 'students');

    $isGradeMenu = str_contains($currentRoute, 'grade');
    $isScheduleMenu = str_contains($currentRoute, 'schedule');
    $isProfileMenu = str_contains($currentRoute, 'profile');

    $guruPhoto = $guruUser->profile_photo_path
        ?? $guruUser->photo
        ?? $guruUser->profile_photo
        ?? null;
@endphp

{{-- OVERLAY MOBILE --}}
<div class="guru-overlay" id="guruOverlay" onclick="closeGuruSidebar()"></div>

{{-- SIDEBAR --}}
<aside class="guru-sidebar" id="guruSidebar">

    {{-- BRAND --}}
    <div class="guru-brand">
        <div class="guru-brand-logo">
            <img
                src="{{ asset('images/bruder.png') }}"
                alt="Logo SMA Bruderan"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
            >
            <span class="guru-brand-fallback" style="display:none;">SB</span>
        </div>

        <div>
            <div class="guru-brand-name">SI-BROED</div>
            <div class="guru-brand-subtitle">PORTAL AKADEMIK</div>
        </div>

        <button type="button"
                class="ml-auto text-2xl text-white lg:hidden"
                onclick="closeGuruSidebar()"
                aria-label="Tutup menu">
            &times;
        </button>
    </div>

    {{-- SIDEBAR MENU --}}
    <div class="guru-sidebar-scroll">

        {{-- MENU UTAMA --}}
        <section class="guru-section">
            <div class="guru-section-heading">
                <span>MENU UTAMA</span>
                <i></i>
            </div>

            <a href="{{ route('guru.dashboard') }}"
               class="guru-dashboard-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="1.8"
                          d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10z"/>
                </svg>

                <span>Dashboard</span>

                @if(request()->routeIs('guru.dashboard'))
                    <span class="guru-active-dot"></span>
                @endif
            </a>
        </section>

        {{-- AKADEMIK --}}
        <section class="guru-section">
            <div class="guru-section-heading">
                <span>AKADEMIK</span>
                <i></i>
            </div>

            {{-- PENGELOLAAN ABSENSI --}}
            <details class="guru-dropdown" {{ $isAttendanceMenu ? 'open' : '' }}>
                <summary>
                    <span class="guru-menu-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8 2v4m8-4v4M3 10h18m-13 5 2 2 4-4"/>
                        </svg>
                    </span>

                    <span class="guru-menu-text">
                        <strong>Pengelolaan Absensi</strong>
                        <small>Presensi dan kehadiran siswa</small>
                    </span>

                    <svg class="guru-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="m6 9 6 6 6-6"/>
                    </svg>
                </summary>

                <div class="guru-submenu">
                    <a href="{{ route('guru.students.index') }}"
                       class="guru-submenu-link {{ request()->routeIs('guru.students.*') ? 'active' : '' }}">
                        <span>Daftar Siswa</span>
                    </a>

                    {{-- ROUTE INPUT ABSENSI --}}
                    <a href="{{ route('guru.attendance.create') }}"
                       class="guru-submenu-link {{ request()->routeIs('guru.attendance.create') ? 'active' : '' }}">
                        <span>Input Absensi</span>
                    </a>

                    {{-- ROUTE RIWAYAT ABSENSI --}}
                    <a href="{{ route('guru.attendance.history') }}"
                       class="guru-submenu-link {{ request()->routeIs('guru.attendance.history') ? 'active' : '' }}">
                        <span>Riwayat Absensi</span>
                    </a>

                    {{-- ROUTE REKAPITULASI ABSENSI --}}
                    <a href="{{ route('guru.attendance.recap') }}"
                       class="guru-submenu-link {{ request()->routeIs('guru.attendance.recap') ? 'active' : '' }}">
                        <span>Rekapitulasi Absensi</span>
                    </a>
                </div>
            </details>

            {{-- PENGELOLAAN NILAI --}}
            <details class="guru-dropdown" {{ $isGradeMenu ? 'open' : '' }}>
                <summary>
                    <span class="guru-menu-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="4" y="3" width="16" height="18" rx="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8 8h8M8 12h8M8 16h5"/>
                        </svg>
                    </span>

                    <span class="guru-menu-text">
                        <strong>Pengelolaan Nilai</strong>
                        <small>Penilaian hasil belajar siswa</small>
                    </span>

                    <svg class="guru-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="m6 9 6 6 6-6"/>
                    </svg>
                </summary>

                <div class="guru-submenu">
                    <a href="{{ route('guru.grades.select') }}"
                       class="guru-submenu-link {{ request()->routeIs('guru.grades.select') ? 'active' : '' }}">
                        <span>Pilih Kelas dan Mapel</span>
                    </a>

                    <a href="{{ route('guru.grades.create') }}"
                       class="guru-submenu-link {{ request()->routeIs('guru.grades.create') ? 'active' : '' }}">
                        <span>Input Nilai</span>
                    </a>

                    <a href="{{ route('guru.grades.index') }}"
                       class="guru-submenu-link {{ request()->routeIs('guru.grades.index', 'guru.grades.show', 'guru.grades.edit') ? 'active' : '' }}">
                        <span>Daftar Nilai</span>
                    </a>

                    <a href="{{ route('guru.grades.analysis') }}"
                       class="guru-submenu-link {{ request()->routeIs('guru.grades.analysis') ? 'active' : '' }}">
                        <span>Analisis Butir Soal</span>
                    </a>

                    <a href="{{ route('guru.grades.recap') }}"
                       class="guru-submenu-link {{ request()->routeIs('guru.grades.recap') ? 'active' : '' }}">
                        <span>Rekap Nilai Siswa</span>
                    </a>
                </div>
            </details>

            {{-- PENGELOLAAN JADWAL --}}
            <details class="guru-dropdown" {{ $isScheduleMenu ? 'open' : '' }}>
                <summary>
                    <span class="guru-menu-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8 2v4m8-4v4M3 10h18M8 14h3m-3 3h7"/>
                        </svg>
                    </span>

                    <span class="guru-menu-text">
                        <strong>Pengelolaan Jadwal</strong>
                        <small>Informasi jadwal pembelajaran</small>
                    </span>

                    <svg class="guru-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="m6 9 6 6 6-6"/>
                    </svg>
                </summary>

                <div class="guru-submenu">
                    <a href="{{ route('guru.schedules.index') }}"
                       class="guru-submenu-link {{ request()->routeIs('guru.schedules.index') ? 'active' : '' }}">
                        <span>Jadwal Mengajar</span>
                    </a>

                    <a href="{{ route('guru.schedules.subjects') }}"
                       class="guru-submenu-link {{ request()->routeIs('guru.schedules.subjects') ? 'active' : '' }}">
                        <span>Informasi Mata Pelajaran</span>
                    </a>

                    <a href="{{ route('guru.schedules.classes') }}"
                       class="guru-submenu-link {{ request()->routeIs('guru.schedules.classes') ? 'active' : '' }}">
                        <span>Informasi Kelas dan Ruang</span>
                    </a>
                </div>
            </details>
        </section>

        {{-- AKUN --}}
        <section class="guru-section">
            <div class="guru-section-heading">
                <span>AKUN</span>
                <i></i>
            </div>

            <details class="guru-dropdown" {{ $isProfileMenu ? 'open' : '' }}>
                <summary>
                    <span class="guru-menu-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M5 21v-2a7 7 0 0 1 14 0v2M9 16h6"/>
                        </svg>
                    </span>

                    <span class="guru-menu-text">
                        <strong>Profil Guru</strong>
                        <small>Informasi akun dan identitas</small>
                    </span>

                    <svg class="guru-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="m6 9 6 6 6-6"/>
                    </svg>
                </summary>

                <div class="guru-submenu">
                    <a href="{{ route('guru.profile.show') }}"
                       class="guru-submenu-link {{ request()->routeIs('guru.profile.*') ? 'active' : '' }}">
                        <span>Profil Saya</span>
                    </a>
                </div>
            </details>
        </section>

    </div>

    {{-- USER PROFILE DAN LOGOUT --}}
    <div class="guru-sidebar-bottom">

        <div class="guru-user-card">
            <div class="guru-user-avatar">
                @if($guruPhoto)
                    <img src="{{ asset('storage/' . $guruPhoto) }}"
                         alt="Foto {{ $guruName }}"
                         onerror="this.style.display='none'; this.parentElement.textContent='{{ $guruInitial }}';">
                @else
                    {{ $guruInitial }}
                @endif
            </div>

            <div class="guru-user-info">
                <strong>{{ $guruName }}</strong>
                <small>Tenaga Pendidik</small>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="guru-logout">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                </svg>

                <span>Keluar dari akun</span>
            </button>
        </form>
    </div>

</aside>

{{-- MAIN --}}
<main class="guru-main">

    <header class="guru-topbar">
        <button type="button"
                class="guru-mobile-toggle"
                onclick="openGuruSidebar()"
                aria-label="Buka menu">
            ☰
        </button>

        <span class="guru-topbar-title">
            Portal Guru / @yield('title', 'Dashboard')
        </span>
    </header>

    <div class="guru-content">
        @yield('content')
    </div>

</main>

<script>
    function openGuruSidebar() {
        document.getElementById('guruSidebar')?.classList.add('show');
        document.getElementById('guruOverlay')?.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeGuruSidebar() {
        document.getElementById('guruSidebar')?.classList.remove('show');
        document.getElementById('guruOverlay')?.classList.remove('show');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeGuruSidebar();
        }
    });

    // Hanya satu dropdown terbuka dalam satu waktu.
    document.querySelectorAll('.guru-dropdown').forEach(function(dropdown) {
        dropdown.addEventListener('toggle', function() {
            if (dropdown.open) {
                document.querySelectorAll('.guru-dropdown').forEach(function(other) {
                    if (other !== dropdown) {
                        other.removeAttribute('open');
                    }
                });
            }
        });
    });
</script>

@stack('scripts')

</body>
</html>
