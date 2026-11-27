
@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

@php
    $totalStudents = $totalStudents ?? 0;
    $totalTeachers = $totalTeachers ?? 0;
    $totalExams = $totalExams ?? 0;
    $ongoingExams = $ongoingExams ?? 0;
@endphp

<style>
    .admin-dashboard {
        --admin-primary: #173b70;
        --admin-primary-dark: #102b52;
        --admin-accent: #d6a84f;
        --admin-text: #172b4d;
        --admin-muted: #718096;
        color: var(--admin-text);
    }

    .admin-dashboard * {
        box-sizing: border-box;
    }

    .dashboard-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 28px;
        flex-wrap: wrap;
    }

    .dashboard-heading h1 {
        font-size: 26px;
        font-weight: 800;
        letter-spacing: -0.7px;
        margin: 0 0 7px;
        color: var(--admin-text);
    }

    .dashboard-heading p {
        color: var(--admin-muted);
        font-size: 13px;
        margin: 0;
    }

    .dashboard-date {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 12px;
        padding: 11px 15px;
        color: #52647c;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 3px 12px rgba(20, 45, 80, .035);
    }

    .welcome-panel {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        border-radius: 18px;
        background: linear-gradient(115deg, #102b52 0%, #1c477e 65%, #285b91 100%);
        color: white;
        margin-bottom: 27px;
        box-shadow: 0 12px 28px rgba(20, 52, 91, .13);
    }

    .welcome-panel::before {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        right: 7%;
        top: -130px;
    }

    .welcome-panel::after {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 50%;
        right: -25px;
        bottom: -125px;
    }

    .welcome-content {
        position: relative;
        z-index: 1;
        max-width: 650px;
    }

    .welcome-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #f2d38d;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.3px;
        margin-bottom: 12px;
    }

    .welcome-panel h2 {
        font-size: 23px;
        font-weight: 800;
        margin: 0 0 9px;
        color: #fff;
    }

    .welcome-panel p {
        font-size: 13px;
        line-height: 1.7;
        color: rgba(255,255,255,.78);
        margin: 0;
    }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin: 29px 0 15px;
    }

    .section-heading h3 {
        margin: 0;
        color: var(--admin-text);
        font-size: 15px;
        font-weight: 800;
    }

    .section-heading span {
        font-size: 11px;
        color: var(--admin-muted);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 15px;
        padding: 19px;
        min-width: 0;
        box-shadow: 0 4px 15px rgba(20, 45, 80, .035);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(20, 45, 80, .08);
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 19px;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 12px;
        font-size: 19px;
    }

    .icon-student {
        background: #eaf2ff;
        color: #3268b2;
    }

    .icon-teacher {
        background: #e9f8f1;
        color: #23966b;
    }

    .icon-exam {
        background: #fff4e5;
        color: #d28a24;
    }

    .icon-ongoing {
        background: #f0edff;
        color: #7760c7;
    }

    .stat-label {
        font-size: 12px;
        color: var(--admin-muted);
        font-weight: 600;
        margin-bottom: 7px;
    }

    .stat-value {
        font-size: 27px;
        line-height: 1.1;
        font-weight: 800;
        letter-spacing: -1px;
        color: var(--admin-text);
    }

    .stat-description {
        margin-top: 9px;
        color: #9aa7b7;
        font-size: 10px;
    }

    .quick-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .quick-card {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 14px;
        padding: 18px;
        text-decoration: none !important;
        color: inherit !important;
        transition: all .2s ease;
        min-width: 0;
    }

    .quick-card:hover {
        border-color: #bdcfe5;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(20, 45, 80, .07);
    }

    .quick-icon {
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        background: #edf3fa;
        color: var(--admin-primary);
    }

    .quick-card h4 {
        margin: 2px 0 6px;
        font-size: 12px;
        font-weight: 800;
        color: var(--admin-text);
    }

    .quick-card p {
        margin: 0;
        font-size: 10px;
        color: var(--admin-muted);
        line-height: 1.5;
    }

    .quick-arrow {
        margin-left: auto;
        color: #9aa9bb;
        font-size: 13px;
        flex-shrink: 0;
        padding-top: 3px;
    }

    .system-panel {
        margin-top: 25px;
        padding: 19px 21px;
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 14px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .system-status-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e8f7ef;
        color: #269b68;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 17px;
    }

    .system-panel h4 {
        margin: 0 0 5px;
        font-size: 12px;
        font-weight: 800;
        color: var(--admin-text);
    }

    .system-panel p {
        margin: 0;
        font-size: 11px;
        color: var(--admin-muted);
        line-height: 1.5;
    }

    @media (max-width: 1100px) {
        .stats-grid,
        .quick-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .dashboard-heading h1 {
            font-size: 22px;
        }

        .welcome-panel {
            padding: 23px 20px;
        }

        .welcome-panel h2 {
            font-size: 19px;
        }

        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .stat-card {
            padding: 14px;
        }

        .stat-value {
            font-size: 23px;
        }

        .stat-icon {
            width: 37px;
            height: 37px;
            font-size: 16px;
        }

        .quick-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .dashboard-date {
            font-size: 11px;
        }
    }
</style>

<div class="admin-dashboard">

    {{-- HEADER --}}
    <div class="dashboard-heading">
        <div>
            <h1>Dashboard Admin</h1>
            <p>Selamat datang di pusat pengelolaan sistem SI-BROED.</p>
        </div>

        <div class="dashboard-date">
            <i class="far fa-calendar-alt"></i>
            {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- WELCOME PANEL --}}
    <div class="welcome-panel">
        <div class="welcome-content">
            <div class="welcome-label">
                <i class="fas fa-shield-alt"></i>
                Administrator Panel
            </div>

            <h2>Selamat Datang, {{ auth()->user()->name ?? 'Administrator' }}!</h2>

            <p>
                Kelola data siswa, guru, kegiatan ujian, serta pantau aktivitas
                akademik sekolah melalui satu pusat kendali SI-BROED.
            </p>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="section-heading">
        <h3>Ringkasan Data</h3>
        <span>Informasi keseluruhan sistem</span>
    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-student">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>

            <div class="stat-label">Total Siswa</div>
            <div class="stat-value">
                {{ number_format($totalStudents, 0, ',', '.') }}
            </div>
            <div class="stat-description">Jumlah seluruh siswa terdaftar</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-teacher">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
            </div>

            <div class="stat-label">Total Guru</div>
            <div class="stat-value">
                {{ number_format($totalTeachers, 0, ',', '.') }}
            </div>
            <div class="stat-description">Jumlah seluruh guru terdaftar</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-exam">
                    <i class="fas fa-file-alt"></i>
                </div>
            </div>

            <div class="stat-label">Total Ujian</div>
            <div class="stat-value">
                {{ number_format($totalExams, 0, ',', '.') }}
            </div>
            <div class="stat-description">Jumlah seluruh ujian dalam sistem</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-ongoing">
                    <i class="fas fa-clock"></i>
                </div>
            </div>

            <div class="stat-label">Ujian Berlangsung</div>
            <div class="stat-value">
                {{ number_format($ongoingExams, 0, ',', '.') }}
            </div>
            <div class="stat-description">Ujian dengan status berlangsung</div>
        </div>

    </div>

    {{-- MENU CEPAT --}}
    <div class="section-heading">
        <h3>Menu Pengelolaan</h3>
        <span>Akses fitur administrasi</span>
    </div>

    <div class="quick-grid">

        <a href="{{ route('admin.students.index') }}" class="quick-card">
            <div class="quick-icon">
                <i class="fas fa-users"></i>
            </div>

            <div>
                <h4>Manajemen Siswa</h4>
                <p>Kelola data, akun, dan status siswa.</p>
            </div>

            <div class="quick-arrow">
                <i class="fas fa-chevron-right"></i>
            </div>
        </a>

        <a href="{{ Route::has('admin.teachers.index') ? route('admin.teachers.index') : '#' }}"
           class="quick-card">
            <div class="quick-icon">
                <i class="fas fa-user-tie"></i>
            </div>

            <div>
                <h4>Manajemen Guru</h4>
                <p>Kelola informasi dan akun guru.</p>
            </div>

            <div class="quick-arrow">
                <i class="fas fa-chevron-right"></i>
            </div>
        </a>

        <a href="{{ Route::has('admin.monitoring.index') ? route('admin.monitoring.index') : '#' }}"
           class="quick-card">
            <div class="quick-icon">
                <i class="fas fa-desktop"></i>
            </div>

            <div>
                <h4>Monitoring Ujian</h4>
                <p>Pantau aktivitas siswa saat ujian.</p>
            </div>

            <div class="quick-arrow">
                <i class="fas fa-chevron-right"></i>
            </div>
        </a>

        <a href="{{ Route::has('admin.exams.index') ? route('admin.exams.index') : '#' }}"
           class="quick-card">
            <div class="quick-icon">
                <i class="fas fa-book-open"></i>
            </div>

            <div>
                <h4>Data Ujian</h4>
                <p>Lihat dan kelola data ujian sekolah.</p>
            </div>

            <div class="quick-arrow">
                <i class="fas fa-chevron-right"></i>
            </div>
        </a>

    </div>

    {{-- STATUS SISTEM --}}
    <div class="system-panel">
        <div class="system-status-icon">
            <i class="fas fa-check"></i>
        </div>

        <div>
            <h4>Portal Administrasi SI-BROED</h4>
            <p>
                Anda masuk sebagai administrator.
                Gunakan menu pengelolaan untuk mengakses data dan fitur administrasi sekolah.
            </p>
        </div>
    </div>

</div>

@endsection
