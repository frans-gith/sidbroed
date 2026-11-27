
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Portal Siswa') | SI-BROED</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        $currentUser = auth()->user();

        if ($currentUser) {
            $currentUser->refresh();
        }

        $studentName = $currentUser->name ?? 'Siswa';
        $studentInitial = strtoupper(substr(trim($studentName), 0, 1));
        $schoolLogoExists = file_exists(public_path('images/bruderan.jpg'));

        // Ambil foto profil dari database.
        $studentPhotoPath = null;
        $studentPhotoUrl = null;

        if ($currentUser) {
            $studentPhotoPath = \Illuminate\Support\Facades\DB::table('users')
                ->where('id', $currentUser->id)
                ->value('profile_photo_path');
        }

        // Pastikan foto tersedia di public storage.
        if (!empty($studentPhotoPath)) {
            $studentPhotoPath = ltrim($studentPhotoPath, '/');

            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($studentPhotoPath)) {
                $studentPhotoUrl = url('/storage/' . $studentPhotoPath);
                $studentPhotoUrl .= '?v=' . (optional($currentUser->updated_at)->timestamp ?? time());
            }
        }

        $studentMenuGroups = [
            [
                'label' => 'Akademik',
                'description' => 'Kegiatan pembelajaran',
                'icon' => 'academic',
                'items' => [
                    [
                        'label' => 'Jadwal Pelajaran',
                        'description' => 'Jadwal kelas harian dan mingguan',
                        'route' => 'siswa.schedules.index',
                        'pattern' => 'siswa.schedules.*',
                        'icon' => 'schedule',
                    ],
                    [
                        'label' => 'Mata Pelajaran',
                        'description' => 'Daftar mata pelajaran siswa',
                        'route' => 'siswa.subjects.index',
                        'pattern' => 'siswa.subjects.*',
                        'icon' => 'book',
                    ],
                    [
                        'label' => 'Nilai Akademik',
                        'description' => 'Hasil dan rekap nilai',
                        'route' => 'siswa.grades.index',
                        'pattern' => 'siswa.grades.*',
                        'icon' => 'grades',
                    ],
                    [
                        'label' => 'Kehadiran',
                        'description' => 'Riwayat kehadiran siswa',
                        'route' => 'siswa.attendances.index',
                        'pattern' => 'siswa.attendances.*',
                        'icon' => 'attendance',
                    ],
                ],
            ],
            [
                'label' => 'Informasi Sekolah',
                'description' => 'Informasi dan kegiatan sekolah',
                'icon' => 'information',
                'items' => [
                    [
                        'label' => 'Pengumuman',
                        'description' => 'Pengumuman terbaru sekolah',
                        'route' => 'siswa.announcements.index',
                        'pattern' => 'siswa.announcements.*',
                        'icon' => 'announcement',
                    ],
                    [
                        'label' => 'Kalender Akademik',
                        'description' => 'Agenda tahun ajaran dan semester',
                        'route' => 'siswa.calendar.index',
                        'pattern' => 'siswa.calendar.*',
                        'icon' => 'calendar',
                    ],
                    [
                        'label' => 'Agenda Sekolah',
                        'description' => 'Kegiatan dan acara sekolah',
                        'route' => 'siswa.agenda.index',
                        'pattern' => 'siswa.agenda.*',
                        'icon' => 'event',
                    ],
                ],
            ],
            [
                'label' => 'Data Siswa',
                'description' => 'Informasi pribadi siswa',
                'icon' => 'student',
                'items' => [
                    [
                        'label' => 'Profil Saya',
                        'description' => 'Informasi akun dan identitas siswa',
                        'route' => 'siswa.profile.index',
                        'pattern' => 'siswa.profile.*',
                        'icon' => 'profile',
                    ],
                ],
            ],
        ];
    @endphp

    <style>
        :root {
            --navy: #14243B;
            --navy-medium: #203F63;
            --navy-light: #315C79;
            --gold: #D9BC7D;
            --gold-light: #E8D3A5;
            --page: #F5F6F8;
            --text: #253247;
            --muted: #8491A4;
            --sidebar-width: 270px;
        }

        * {
            box-sizing: border-box;
            font-family: 'DM Sans', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            color: var(--text);
            background: var(--page);
        }

        a {
            -webkit-tap-highlight-color: transparent;
        }

        /* SIDEBAR */

        .sb-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 50;
            display: flex;
            flex-direction: column;
            width: var(--sidebar-width);
            height: 100vh;
            overflow-x: hidden;
            overflow-y: auto;
            color: #fff;
            background:
                radial-gradient(circle at 100% 0%, rgba(255,255,255,.07), transparent 32%),
                linear-gradient(160deg, #14243B 0%, #203F63 55%, #315C79 100%);
            border-right: 1px solid rgba(255,255,255,.07);
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,.16) transparent;
        }

        .sb-sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sb-sidebar::-webkit-scrollbar-thumb {
            border-radius: 20px;
            background: rgba(255,255,255,.16);
        }

        .sb-brand {
            position: sticky;
            top: 0;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 11px;
            min-height: 70px;
            padding: 0 18px;
            background: rgba(20,36,59,.96);
            border-bottom: 1px solid rgba(255,255,255,.09);
        }

        .sb-brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 40px;
            width: 40px;
            height: 40px;
            overflow: hidden;
            border: 1px solid rgba(217,188,125,.65);
            border-radius: 11px;
            background: #fff;
        }

        .sb-brand-logo img {
            display: block;
            width: 100%;
            height: 100%;
            padding: 3px;
            object-fit: contain;
        }

        .sb-brand-fallback {
            color: var(--navy);
            font-size: 17px;
            font-weight: 800;
        }

        .sb-brand-name {
            margin: 0;
            color: #fff;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .sb-brand-subtitle {
            margin: 4px 0 0;
            color: #AFC1D4;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 1.1px;
            line-height: 1.5;
        }

        .sb-close-mobile {
            display: none;
            margin-left: auto;
            padding: 7px;
            color: #D0DCE9;
            cursor: pointer;
            border-radius: 8px;
        }

        .sb-close-mobile:hover {
            color: #fff;
            background: rgba(255,255,255,.1);
        }

        /* PROFILE SISWA */

        .sb-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
            margin: 13px 12px 12px;
            padding: 11px;
            overflow: visible;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 12px;
            background: rgba(255,255,255,.07);
            transition: .2s ease;
        }

        .sb-profile:hover {
            border-color: rgba(217,188,125,.35);
            background: rgba(255,255,255,.1);
        }

        /* Avatar tetap berbentuk lingkaran sempurna. */
        .sb-profile-avatar {
            position: relative;
            display: block;
            flex: 0 0 53px;
            width: 53px;
            min-width: 53px;
            max-width: 53px;
            height: 53px;
            min-height: 53px;
            max-height: 53px;
            aspect-ratio: 1 / 1;
            overflow: hidden;
            padding: 0;
            color: #17263B;
            font-size: 18px;
            font-weight: 800;
            line-height: 53px;
            text-align: center;
            border-radius: 50%;
            background: linear-gradient(145deg, #E8D3A5, #D9BC7D);
        }

        .sb-profile-avatar img {
            position: absolute;
            inset: 0;
            display: block;
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            object-fit: cover;
            object-position: center;
            border: 0;
            border-radius: 50%;
            z-index: 1;
        }

        .sb-profile-avatar .photo-fallback {
            display: none;
            position: absolute;
            inset: 0;
            z-index: 2;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            color: #17263B;
            font-size: 18px;
            font-weight: 800;
            line-height: normal;
            border-radius: 50%;
            background: linear-gradient(145deg, #E8D3A5, #D9BC7D);
        }

        .sb-profile-avatar.photo-error .photo-fallback {
            display: flex;
        }

        .sb-profile-avatar::after {
            position: absolute;
            right: 0;
            bottom: 0;
            z-index: 3;
            width: 9px;
            height: 9px;
            content: "";
            border: 2px solid #203F63;
            border-radius: 50%;
            background: #48C78E;
        }

        /* Area nama tidak lagi memotong teks. */
        .sb-profile-info {
            min-width: 0;
            flex: 1 1 auto;
            overflow: visible;
        }

        .sb-profile-name {
            margin: 0;
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            line-height: 1.4;
            white-space: normal;
            overflow: visible;
            overflow-wrap: anywhere;
            word-break: normal;
            text-overflow: clip;
        }

        .sb-profile-role {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 5px 0 0;
            color: #BFCFDF;
            font-size: 9px;
        }

        .sb-profile-role span {
            width: 6px;
            height: 6px;
            flex: 0 0 6px;
            border-radius: 50%;
            background: #48C78E;
        }

        /* NAVIGATION */

        .sb-navigation {
            flex: 1;
            padding: 3px 11px 15px;
        }

        .sb-section-label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 16px 8px 8px;
            color: #91A8C0;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.3px;
            text-transform: uppercase;
        }

        .sb-section-label::after {
            height: 1px;
            flex: 1;
            content: "";
            background: rgba(255,255,255,.09);
        }

        .sb-nav-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 11px;
            min-height: 41px;
            margin: 3px 0;
            padding: 0 11px;
            color: #D0DCE9;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            border-radius: 9px;
            transition: .2s ease;
        }

        .sb-nav-link svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            color: #AFC1D4;
            transition: .2s ease;
        }

        .sb-nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.09);
            transform: translateX(2px);
        }

        .sb-nav-link:hover svg {
            color: var(--gold);
        }

        .sb-nav-link.active {
            color: #F3DEAD;
            font-weight: 800;
            border-color: rgba(217,188,125,.25);
            background: linear-gradient(100deg, rgba(217,188,125,.22), rgba(217,188,125,.07));
            box-shadow: inset 3px 0 0 var(--gold);
        }

        .sb-nav-link.active svg {
            color: var(--gold);
        }

        .sb-nav-link.active::after {
            position: absolute;
            top: 50%;
            right: 11px;
            width: 5px;
            height: 5px;
            content: "";
            border-radius: 50%;
            background: var(--gold);
            transform: translateY(-50%);
        }

        /* DROPDOWN GROUP */

        .sb-menu-group {
            margin: 5px 0 9px;
            overflow: hidden;
            border: 1px solid transparent;
            border-radius: 15px;
            background: transparent;
            transition: background .25s ease, border-color .25s ease;
        }

        .sb-menu-group[open] {
            border-color: rgba(255,255,255,.10);
            background: rgba(14,35,59,.20);
            box-shadow: 0 5px 18px rgba(7,20,36,.08);
        }

        .sb-menu-summary {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 57px;
            padding: 8px 16px;
            color: #E5EDF6;
            font-size: 12px;
            font-weight: 800;
            list-style: none;
            cursor: pointer;
            border-radius: 13px;
            transition: .2s ease;
        }

        .sb-menu-summary::-webkit-details-marker {
            display: none;
        }

        .sb-menu-summary:hover {
            color: #fff;
            background: rgba(255,255,255,.045);
        }

        .sb-menu-summary > svg:first-child {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            color: #D9BC7D;
        }

        .sb-menu-title {
            min-width: 0;
            flex: 1;
        }

        .sb-menu-description {
            display: block;
            margin-top: 5px;
            color: #A6B8CB;
            font-size: 9px;
            font-weight: 500;
        }

        .sb-menu-chevron {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            color: #D9BC7D;
            transition: transform .25s ease;
        }

        .sb-menu-group[open] .sb-menu-chevron {
            transform: rotate(180deg);
        }

        /* SUBMENU */

        .sb-submenu {
            position: relative;
            margin: 0 12px 10px 25px;
            padding: 3px 0 3px 22px;
            border-left: 1px solid rgba(217,188,125,.32);
        }

        .sb-submenu-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 40px;
            margin: 5px 0;
            padding: 0 9px;
            color: #91A7BE;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 7px;
            transition: .2s ease;
        }

        .sb-submenu-link svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            color: #718BA5;
            transition: .2s ease;
        }

        .sb-submenu-link:hover {
            color: #F3DEAD;
            background: rgba(255,255,255,.055);
        }

        .sb-submenu-link:hover svg {
            color: #D9BC7D;
        }

        .sb-submenu-link.active {
            color: #F3DEAD;
            font-weight: 800;
            background: rgba(217,188,125,.12);
        }

        .sb-submenu-link.active svg {
            color: #D9BC7D;
        }

        .sb-submenu-link.active::after {
            position: absolute;
            top: 50%;
            right: 9px;
            width: 5px;
            height: 5px;
            content: "";
            border-radius: 50%;
            background: #D9BC7D;
            transform: translateY(-50%);
        }

        .sb-submenu-link.unavailable {
            color: #8198B0;
            cursor: not-allowed;
            opacity: .85;
        }

        .sb-submenu-link.unavailable:hover {
            color: #8198B0;
            background: transparent;
            transform: none;
        }

        .sb-submenu-link.unavailable svg {
            color: #718BA5;
        }

        .sb-menu-status {
            margin-left: auto;
            padding: 5px 9px;
            color: #D9BC7D;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .4px;
            border: 1px solid rgba(217,188,125,.22);
            border-radius: 6px;
            background: rgba(217,188,125,.08);
        }

        /* LOGOUT */

        .sb-logout-area {
            margin: 12px 4px 0;
            padding-top: 12px;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        .sb-logout {
            display: flex;
            align-items: center;
            gap: 11px;
            width: 100%;
            min-height: 41px;
            padding: 0 11px;
            color: #D0DCE9;
            font-size: 11px;
            font-weight: 600;
            text-align: left;
            border: 1px solid transparent;
            border-radius: 9px;
            background: transparent;
            cursor: pointer;
            transition: .2s ease;
        }

        .sb-logout svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .sb-logout:hover {
            color: #FFB4B4;
            border-color: rgba(239,68,68,.12);
            background: rgba(239,68,68,.1);
        }

        /* FOOTER */

        .sb-sidebar-footer {
            margin: 12px 13px 0;
            padding: 13px 5px 15px;
            color: #AFC1D4;
            font-size: 9px;
            line-height: 1.8;
            text-align: center;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        .sb-footer-brand {
            color: var(--gold);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.3px;
        }

        /* MAIN CONTENT */

        .sb-main {
            min-width: 0;
            min-height: 100vh;
            margin-left: var(--sidebar-width);
        }

        .sb-topbar {
            position: sticky;
            top: 0;
            z-index: 30;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 70px;
            padding: 0 30px;
            border-bottom: 1px solid #E9EDF3;
            background: rgba(255,255,255,.96);
            backdrop-filter: blur(14px);
        }

        .sb-topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sb-heading {
            margin: 0;
            color: #315C79;
            font-size: 15px;
            font-weight: 800;
        }

        .sb-heading-subtitle {
            margin: 4px 0 0;
            color: #9AA5B4;
            font-size: 10px;
        }

        .sb-topbar-right {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .sb-topbar-user {
            text-align: right;
        }

        .sb-topbar-user-name {
            margin: 0;
            color: #315C79;
            font-size: 11px;
            font-weight: 800;
        }

        .sb-topbar-user-role {
            margin: 3px 0 0;
            color: #9AA5B4;
            font-size: 9px;
        }

        /* TOPBAR AVATAR */

        .sb-topbar-avatar {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 37px;
            width: 37px;
            min-width: 37px;
            height: 37px;
            overflow: hidden;
            color: #315C79;
            font-size: 13px;
            font-weight: 800;
            border: 1px solid rgba(217,188,125,.5);
            border-radius: 50%;
            background: linear-gradient(145deg, #F9F3E5, #E8D3A5);
        }

        .sb-topbar-avatar img {
            position: absolute;
            inset: 0;
            z-index: 2;
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            border-radius: 50%;
        }

        .sb-topbar-fallback {
            position: absolute;
            inset: 0;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #315C79;
            font-size: 13px;
            font-weight: 800;
            border-radius: 50%;
            background: linear-gradient(145deg, #F9F3E5, #E8D3A5);
        }

        .sb-mobile-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            color: #536176;
            border: 1px solid #E5E9EF;
            border-radius: 9px;
            background: #fff;
            cursor: pointer;
        }

        .sb-page-content {
            padding: 26px 30px 40px;
        }

        /* ALERT */

        .sb-alert {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 17px;
            padding: 12px 15px;
            font-size: 12px;
            border-radius: 10px;
        }

        .sb-alert-success {
            color: #08784D;
            border: 1px solid #C7EADB;
            background: #EDFAF3;
        }

        .sb-alert-error {
            color: #B42332;
            border: 1px solid #F5D0D4;
            background: #FFF1F2;
        }

        .sb-alert svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        /* MOBILE */

        #sidebar-toggle {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%);
        }

        .sb-sidebar-overlay {
            display: none;
        }

        @media (max-width: 1023px) {
            .sb-sidebar {
                width: 280px;
                transform: translateX(-100%);
                transition: transform .28s ease;
            }

            #sidebar-toggle:checked ~ .sb-sidebar {
                transform: translateX(0);
            }

            #sidebar-toggle:checked ~ .sb-sidebar-overlay {
                display: block;
            }

            .sb-sidebar-overlay {
                position: fixed;
                inset: 0;
                z-index: 40;
                background: rgba(9,19,34,.58);
                backdrop-filter: blur(2px);
            }

            .sb-close-mobile {
                display: flex;
            }

            .sb-main {
                margin-left: 0;
            }

            .sb-mobile-toggle {
                display: flex;
            }

            .sb-topbar {
                padding: 0 21px;
            }

            .sb-page-content {
                padding: 23px 21px 35px;
            }
        }

        @media (max-width: 640px) {
            .sb-topbar {
                min-height: 64px;
                padding: 0 14px;
            }

            .sb-heading {
                font-size: 13px;
            }

            .sb-heading-subtitle {
                display: none;
            }

            .sb-topbar-user {
                display: none;
            }

            .sb-page-content {
                padding: 18px 14px 28px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
</head>

<body class="antialiased">

    <input type="checkbox" id="sidebar-toggle">

    {{-- SIDEBAR --}}
    <aside class="sb-sidebar">

        {{-- BRAND --}}
        <div class="sb-brand">
            <div class="sb-brand-logo">
                @if($schoolLogoExists)
                    <img
                        src="{{ asset('images/bruderan.jpg') }}"
                        alt="Logo SMA Bruderan Purwokerto"
                    >
                @else
                    <div class="sb-brand-fallback">SB</div>
                @endif
            </div>

            <div>
                <h1 class="sb-brand-name">SI-DBROED</h1>
                <p class="sb-brand-subtitle">
                    SISTEM INFORMASI<br>AKADEMIK
                </p>
            </div>

            <label for="sidebar-toggle" class="sb-close-mobile" aria-label="Tutup menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </label>
        </div>

        {{-- PROFILE SISWA --}}
        <div class="sb-profile">
            <div class="sb-profile-avatar">
                @if($studentPhotoUrl)
                    <img
                        src="{{ $studentPhotoUrl }}"
                        alt="Foto profil {{ $studentName }}"
                        onerror="
                            this.style.display='none';
                            this.parentElement.classList.add('photo-error');
                        "
                    >
                    <span class="photo-fallback">{{ $studentInitial }}</span>
                @else
                    {{ $studentInitial }}
                @endif
            </div>

            <div class="sb-profile-info">
                <p class="sb-profile-name" title="{{ $studentName }}">
                    {{ $studentName }}
                </p>

                <p class="sb-profile-role">
                    <span></span>
                    Siswa
                </p>
            </div>
        </div>

        {{-- NAVIGATION --}}
        <nav class="sb-navigation">

            <p class="sb-section-label">Menu Utama</p>

            <a
                href="{{ route('siswa.dashboard') }}"
                class="sb-nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-7H9v7H4a1 1 0 01-1-1v-9.5z"/>
                </svg>
                Dashboard
            </a>

            @foreach($studentMenuGroups as $group)

                @php
                    $groupIsActive = collect($group['items'])->contains(
                        fn ($item) => \Illuminate\Support\Facades\Route::has($item['route'])
                            && request()->routeIs($item['pattern'])
                    );
                @endphp

                <p class="sb-section-label">{{ $group['label'] }}</p>

                <details class="sb-menu-group" {{ ($groupIsActive || $group['label'] === 'Akademik') ? 'open' : '' }}>

                    <summary class="sb-menu-summary">

                        @if($group['icon'] === 'academic')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L2.5 8 12 13l9.5-5L12 3zM5 10v6c4.5 3.5 9.5 3.5 14 0v-6M21.5 8v7"/>
                            </svg>
                        @elseif($group['icon'] === 'information')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" d="M12 11v5m0-8h.01"/>
                            </svg>
                        @else
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="8" r="4"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 21a8 8 0 0116 0"/>
                            </svg>
                        @endif

                        <span class="sb-menu-title">
                            {{ $group['label'] }}
                            <span class="sb-menu-description">
                                {{ $group['description'] }}
                            </span>
                        </span>

                        <svg class="sb-menu-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
                        </svg>

                    </summary>

                    <div class="sb-submenu">

                        @foreach($group['items'] as $item)

                            @php
                                $routeExists = \Illuminate\Support\Facades\Route::has($item['route']);
                                $itemIsActive = $routeExists && request()->routeIs($item['pattern']);
                            @endphp

                            @if($routeExists)
                                <a
                                    href="{{ route($item['route']) }}"
                                    class="sb-submenu-link {{ $itemIsActive ? 'active' : '' }}"
                                    title="{{ $item['description'] }}"
                                >
                            @else
                                <span
                                    class="sb-submenu-link unavailable"
                                    aria-disabled="true"
                                    title="{{ $item['description'] }} - Fitur belum tersedia"
                                >
                            @endif

                                @switch($item['icon'])

                                    @case('schedule')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                                            <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                                        </svg>
                                        @break

                                    @case('book')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 016.5 3H20v17H6.5A2.5 2.5 0 014 17.5v-12zM4 17.5A2.5 2.5 0 016.5 15H20"/>
                                        </svg>
                                        @break

                                    @case('grades')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M7 15l4-4 3 2 5-6"/>
                                        </svg>
                                        @break

                                    @case('attendance')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        @break

                                    @case('announcement')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-5-5.9V4a1 1 0 00-2 0v1.1A6 6 0 006 11v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0"/>
                                        </svg>
                                        @break

                                    @case('calendar')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                                            <path stroke-linecap="round" d="M7 3v4m10-4v4M3 10h18M8 14h3m-3 3h6"/>
                                        </svg>
                                        @break

                                    @case('event')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l2.5 5.5L20 11l-5.5 2.5L12 19l-2.5-5.5L4 11l5.5-2.5L12 3z"/>
                                            <path stroke-linecap="round" d="M19 16l1 2 2 1-2 1-1 2-1-2-2-1 2-1 1-2z"/>
                                        </svg>
                                        @break

                                    @default
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <circle cx="12" cy="8" r="4"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 21a8 8 0 0116 0"/>
                                        </svg>

                                @endswitch

                                <span>{{ $item['label'] }}</span>

                                @unless($routeExists)
                                    <span class="sb-menu-status">SEGERA</span>
                                @endunless

                            @if($routeExists)
                                </a>
                            @else
                                </span>
                            @endif

                        @endforeach

                    </div>
                </details>

            @endforeach

            {{-- LOGOUT --}}
            <div class="sb-logout-area">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="sb-logout">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17l5-5-5-5m5 5H9m3 5v1a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2h5a2 2 0 012 2v1"/>
                        </svg>
                        Keluar dari akun
                    </button>
                </form>
            </div>

        </nav>

        {{-- FOOTER --}}
        <div class="sb-sidebar-footer">
            <div class="sb-footer-brand">SIDBROED</div>
            SMA Bruderan Purwokerto
            <br>
            © {{ date('Y') }} Sistem Informasi Akademik
        </div>

    </aside>

    {{-- MOBILE OVERLAY --}}
    <label for="sidebar-toggle" class="sb-sidebar-overlay"></label>

    {{-- MAIN CONTENT --}}
    <main class="sb-main">

        <header class="sb-topbar">

            <div class="sb-topbar-left">

                <label for="sidebar-toggle" class="sb-mobile-toggle" aria-label="Buka menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </label>

                <div>
                    <h2 class="sb-heading">
                        @yield('page-heading', 'Dashboard')
                    </h2>

                    <p class="sb-heading-subtitle">
                        Sistem Informasi Akademik SMA Bruderan Purwokerto
                    </p>
                </div>

            </div>

            <div class="sb-topbar-right">

                <div class="sb-topbar-user">
                    <p class="sb-topbar-user-name">{{ $studentName }}</p>
                    <p class="sb-topbar-user-role">Portal Siswa</p>
                </div>

                {{-- FOTO PROFIL TOPBAR --}}
                <div class="sb-topbar-avatar">

                    <span class="sb-topbar-fallback">
                        {{ $studentInitial }}
                    </span>

                    @if($studentPhotoUrl)
                        <img
                            src="{{ $studentPhotoUrl }}"
                            alt="Foto profil {{ $studentName }}"
                            onerror="this.style.display='none';"
                        >
                    @endif

                </div>

            </div>

        </header>

        {{-- CONTENT --}}
        <div class="sb-page-content">

            @if(session('success'))
                <div class="sb-alert sb-alert-success">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="sb-alert sb-alert-error">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L2.5 17.4a2 2 0 011.7 2.6h15.6a2 2 0 001.7-2.6L13.7 3.9a2 2 0 00-3.4 0z"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </div>

    </main>

</body>
</html>
