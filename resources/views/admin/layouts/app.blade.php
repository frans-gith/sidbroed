
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Admin') | SI-BROED</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --navy: #142f55;
            --navy-dark: #102543;
            --navy-light: #1d4778;
            --gold: #d6aa59;
            --background: #f5f7fb;
            --white: #ffffff;
            --text: #24354d;
            --muted: #8290a3;
            --border: #e8edf4;
            --sidebar-width: 265px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            font-size: 13px;
        }

        a {
            text-decoration: none;
        }

        button {
            font-family: inherit;
        }

        /* SIDEBAR */

        .admin-sidebar {
            position: fixed;
            z-index: 1000;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--navy-dark);
            color: white;
            display: flex;
            flex-direction: column;
            transition: transform .3s ease;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,.18) transparent;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 25px 23px;
            border-bottom: 1px solid rgba(255,255,255,.09);
            min-height: 88px;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(145deg, #e9c779, #bd8d3d);
            border-radius: 12px;
            color: var(--navy-dark);
            font-size: 19px;
            font-weight: 800;
        }

        .brand-info h2 {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: .7px;
            color: #fff;
        }

        .brand-info span {
            display: block;
            margin-top: 4px;
            color: #aebbd0;
            font-size: 9px;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            font-weight: 700;
        }

        .sidebar-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 20px 15px 12px;
            padding: 13px;
            border-radius: 12px;
            background: rgba(255,255,255,.055);
            border: 1px solid rgba(255,255,255,.07);
        }

        .profile-avatar {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(214,170,89,.18);
            color: #edcb83;
            font-size: 15px;
        }

        .profile-info {
            min-width: 0;
        }

        .profile-info strong {
            display: block;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .profile-info span {
            display: block;
            color: #aebbd0;
            font-size: 10px;
            margin-top: 4px;
        }

        .sidebar-menu {
            padding: 10px 14px 25px;
            flex: 1;
        }

        .menu-label {
            padding: 16px 10px 9px;
            color: #8194af;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 43px;
            padding: 11px 13px;
            margin-bottom: 4px;
            border-radius: 9px;
            color: #c1cede;
            font-size: 12px;
            font-weight: 600;
            transition: all .2s ease;
            width: 100%;
        }

        .menu-link i {
            width: 19px;
            text-align: center;
            font-size: 14px;
        }

        .menu-link:hover {
            background: rgba(255,255,255,.08);
            color: #fff;
        }

        .menu-link.active {
            color: #fff;
            background: linear-gradient(100deg, #244d7e, #1d416d);
            box-shadow: inset 3px 0 var(--gold);
        }

        .menu-link.active i {
            color: #edcb83;
        }

        .sidebar-footer {
            padding: 15px;
            border-top: 1px solid rgba(255,255,255,.09);
        }

        .sidebar-footer .logout-link {
            color: #f1a7a7;
            border: 0;
            background: transparent;
            cursor: pointer;
            text-align: left;
        }

        .sidebar-footer .logout-link:hover {
            background: rgba(220,80,80,.12);
            color: #ffb7b7;
        }

        /* MAIN */

        .admin-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin .3s ease;
        }

        /* TOPBAR */

        .admin-topbar {
            height: 76px;
            background: #fff;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 500;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .sidebar-toggle {
            width: 37px;
            height: 37px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: white;
            color: var(--navy);
            cursor: pointer;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-toggle:hover {
            background: #f2f5fa;
        }

        .topbar-heading strong {
            display: block;
            font-size: 13px;
            font-weight: 800;
            color: var(--text);
        }

        .topbar-heading span {
            display: block;
            font-size: 10px;
            color: var(--muted);
            margin-top: 3px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar-date {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
        }

        .topbar-date i {
            color: var(--gold);
        }

        .topbar-divider {
            width: 1px;
            height: 30px;
            background: var(--border);
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-avatar {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #edf2f8;
            color: var(--navy);
            font-size: 14px;
        }

        .topbar-user-info strong {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: var(--text);
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .topbar-user-info span {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        /* CONTENT */

        .admin-content {
            padding: 29px 30px 35px;
            min-height: calc(100vh - 76px);
        }

        .admin-footer {
            padding: 16px 30px;
            border-top: 1px solid var(--border);
            color: #96a1b0;
            font-size: 10px;
            background: #fff;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* ALERT */

        .alert {
            padding: 13px 16px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #eaf8f0;
            color: #218653;
            border: 1px solid #c9ecd8;
        }

        .alert-danger {
            background: #fff0f0;
            color: #c34444;
            border: 1px solid #f3d2d2;
        }

        .alert-warning {
            background: #fff8e9;
            color: #a77a25;
            border: 1px solid #f1e2bd;
        }

        /* MOBILE OVERLAY */

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 900;
            background: rgba(10,24,43,.55);
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.open {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
            }

            .sidebar-overlay.show {
                display: block;
            }
        }

        @media (max-width: 600px) {
            .admin-topbar {
                height: 65px;
                padding: 0 15px;
            }

            .topbar-date,
            .topbar-user-info,
            .topbar-divider {
                display: none;
            }

            .admin-content {
                padding: 20px 15px 25px;
            }

            .admin-footer {
                padding: 14px 15px;
            }

            .topbar-heading strong {
                font-size: 12px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- SIDEBAR OVERLAY --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- SIDEBAR --}}
    <aside class="admin-sidebar" id="adminSidebar">

        <div class="sidebar-brand">
            <div class="brand-logo">
                <i class="fas fa-graduation-cap"></i>
            </div>

            <div class="brand-info">
                <h2>SI-BROED</h2>
                <span>School Information System</span>
            </div>
        </div>

        <div class="sidebar-profile">
            <div class="profile-avatar">
                <i class="fas fa-user-shield"></i>
            </div>

            <div class="profile-info">
                <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                <span>Administrator</span>
            </div>
        </div>

        <nav class="sidebar-menu">

            {{-- MENU UTAMA --}}
            <div class="menu-label">Menu Utama</div>

            <a href="{{ route('admin.dashboard') }}"
               class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>

            {{-- PENGELOLAAN DATA --}}
            <div class="menu-label">Pengelolaan Data</div>

            @if(Route::has('admin.students.index'))
                <a href="{{ route('admin.students.index') }}"
                   class="menu-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                    <i class="fas fa-user-graduate"></i>
                    <span>Data Siswa</span>
                </a>
            @endif

            @if(Route::has('admin.teachers.index'))
                <a href="{{ route('admin.teachers.index') }}"
                   class="menu-link {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <span>Data Guru</span>
                </a>
            @endif

            @if(Route::has('admin.classes.index'))
                <a href="{{ route('admin.classes.index') }}"
                   class="menu-link {{ request()->routeIs('admin.classes.*') ? 'active' : '' }}">
                    <i class="fas fa-school"></i>
                    <span>Data Kelas</span>
                </a>
            @endif

            @if(Route::has('admin.subjects.index'))
                <a href="{{ route('admin.subjects.index') }}"
                   class="menu-link {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}">
                    <i class="fas fa-book-open"></i>
                    <span>Mata Pelajaran</span>
                </a>
            @endif

            @if(Route::has('admin.academic-years.index'))
                <a href="{{ route('admin.academic-years.index') }}"
                   class="menu-link {{ request()->routeIs('admin.academic-years.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Tahun Akademik</span>
                </a>
            @endif

            {{-- INFORMASI SEKOLAH --}}
            <div class="menu-label">Informasi Sekolah</div>

            @if(Route::has('admin.school-events.index'))
                <a href="{{ route('admin.school-events.index') }}"
                   class="menu-link {{ request()->routeIs('admin.school-events.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Agenda Sekolah</span>
                </a>
            @endif

            @if(Route::has('admin.announcements.index'))
                <a href="{{ route('admin.announcements.index') }}"
                   class="menu-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
                    <i class="fas fa-bullhorn"></i>
                    <span>Pengumuman</span>
                </a>
            @endif

            @if(Route::has('admin.academic-calendar.index'))
    <a href="{{ route('admin.academic-calendar.index') }}"
       class="menu-link {{ request()->routeIs('admin.academic-calendar.*') ? 'active' : '' }}">
        <i class="fas fa-calendar-check"></i>
        <span>Kalender Akademik</span>
    </a>
@endif

            {{-- PENGAWASAN --}}
            <div class="menu-label">Pengawasan Sistem</div>

            @if(Route::has('admin.monitoring.index'))
                <a href="{{ route('admin.monitoring.index') }}"
                   class="menu-link {{ request()->routeIs('admin.monitoring.*') ? 'active' : '' }}">
                    <i class="fas fa-desktop"></i>
                    <span>Monitoring Ujian</span>
                </a>
            @endif

        </nav>

        {{-- LOGOUT --}}
        <div class="sidebar-footer">
            @if(Route::has('logout'))
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="menu-link logout-link">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Keluar dari Sistem</span>
                    </button>
                </form>
            @endif
        </div>

    </aside>

    {{-- MAIN AREA --}}
    <main class="admin-main">

        {{-- TOPBAR --}}
        <header class="admin-topbar">

            <div class="topbar-left">

                <button type="button"
                        class="sidebar-toggle"
                        id="sidebarToggle"
                        aria-label="Buka atau tutup sidebar">
                    <i class="fas fa-bars"></i>
                </button>

                <div class="topbar-heading">
                    <strong>@yield('title', 'Dashboard Admin')</strong>
                    <span>Panel Administrasi SI-BROED</span>
                </div>

            </div>

            <div class="topbar-right">

                <div class="topbar-date">
                    <i class="far fa-calendar-alt"></i>
                    {{ now()->locale('id')->translatedFormat('d F Y') }}
                </div>

                <div class="topbar-divider"></div>

                <div class="topbar-user">
                    <div class="topbar-avatar">
                        <i class="fas fa-user-shield"></i>
                    </div>

                    <div class="topbar-user-info">
                        <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                        <span>Administrator</span>
                    </div>
                </div>

            </div>

        </header>

        {{-- PAGE CONTENT --}}
        <section class="admin-content">

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    {{ session('warning') }}
                </div>
            @endif

            @yield('content')

        </section>

        {{-- FOOTER --}}
        <footer class="admin-footer">
            <span>&copy; {{ date('Y') }} SI-BROED. All rights reserved.</span>
            <span>Administrator Panel</span>
        </footer>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('adminSidebar');
            const toggle = document.getElementById('sidebarToggle');
            const overlay = document.getElementById('sidebarOverlay');

            function openSidebar() {
                sidebar.classList.add('open');
                overlay.classList.add('show');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
            }

            toggle.addEventListener('click', function () {
                if (sidebar.classList.contains('open')) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            });

            overlay.addEventListener('click', closeSidebar);

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeSidebar();
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 1000) {
                    closeSidebar();
                }
            });
        });
    </script>

    @stack('scripts')

</body>
</html>
