
@extends('admin.layouts.app')

@section('title', 'Detail Guru')

@section('content')
@php
    $user = $teacher->user;

    $teacherName = $user?->name ?? 'Nama Guru';
    $email = $user?->email ?? '-';
    $username = $user?->username ?? $teacher->nuptk ?? '-';

    $status = $user?->is_active ?? true;

    $initials = collect(explode(' ', trim($teacherName)))
        ->filter()
        ->take(2)
        ->map(fn($word) => strtoupper(substr($word, 0, 1)))
        ->implode('');

    $gender = match(strtoupper($teacher->gender ?? '')) {
        'L' => 'Laki-laki',
        'P' => 'Perempuan',
        default => $teacher->gender ?? '-',
    };

    $profilePhoto = $user?->profile_photo_path
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($user->profile_photo_path)
        : null;
@endphp

<div class="teacher-detail-page">

    {{-- PAGE HEADER --}}
    <div class="page-heading">
        <div class="heading-left">
            <div class="breadcrumb">
                <a href="{{ route('admin.teachers.index') }}">Data Guru</a>
                <i class="fas fa-chevron-right"></i>
                <span>Detail Guru</span>
            </div>

            <h1>Detail Guru</h1>
            <p>Informasi lengkap data guru SMA Bruderan Purwokerto.</p>
        </div>

        <a href="{{ route('admin.teachers.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>


    {{-- PROFILE CARD --}}
    <div class="teacher-profile-card">

        <div class="profile-cover">
            <div class="cover-circle circle-one"></div>
            <div class="cover-circle circle-two"></div>

            <div class="cover-label">
                <i class="fas fa-graduation-cap"></i>
                <span>SI-BROED ACADEMIC PORTAL</span>
            </div>
        </div>

        <div class="profile-body">

            {{-- PROFILE PHOTO --}}
            <div class="profile-avatar">
                @if($profilePhoto)
                    <img
                        src="{{ $profilePhoto }}"
                        alt="Foto Profil {{ $teacherName }}"
                        class="profile-photo"
                    >
                @else
                    <span>{{ $initials ?: 'GR' }}</span>
                @endif
            </div>

            {{-- PROFILE INFORMATION --}}
            <div class="profile-main">

                <div class="profile-top">
                    <div class="profile-identity">
                        <h2>{{ $teacherName }}</h2>

                        <p class="teacher-position">
                            <i class="fas fa-chalkboard-teacher"></i>
                            Guru SMA Bruderan Purwokerto
                        </p>
                    </div>

                    <div class="profile-status {{ $status ? 'active' : 'inactive' }}">
                        <span class="status-dot"></span>
                        {{ $status ? 'Aktif' : 'Tidak Aktif' }}
                    </div>
                </div>

                <div class="profile-contact">

                    <div class="contact-item">
                        <i class="fas fa-id-card"></i>
                        <div>
                            <span>NUPTK</span>
                            <strong>{{ $teacher->nuptk ?? '-' }}</strong>
                        </div>
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <span>Email</span>
                            <strong>{{ $email }}</strong>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>


    {{-- INFORMATION GRID --}}
    <div class="information-grid">

        {{-- PERSONAL INFORMATION --}}
        <div class="information-card">

            <div class="card-header">
                <div class="card-icon personal">
                    <i class="fas fa-user"></i>
                </div>

                <div>
                    <h3>Informasi Pribadi</h3>
                    <p>Identitas dan data pribadi guru</p>
                </div>
            </div>

            <div class="information-list">

                <div class="information-row">
                    <span>Nama Lengkap</span>
                    <strong>{{ $teacherName }}</strong>
                </div>

                <div class="information-row">
                    <span>NUPTK</span>
                    <strong>{{ $teacher->nuptk ?? '-' }}</strong>
                </div>

                <div class="information-row">
                    <span>NIP</span>
                    <strong>{{ $teacher->nip ?? '-' }}</strong>
                </div>

                <div class="information-row">
                    <span>Jenis Kelamin</span>
                    <strong>{{ $gender }}</strong>
                </div>

                <div class="information-row">
                    <span>Tempat Lahir</span>
                    <strong>{{ $teacher->birth_place ?? '-' }}</strong>
                </div>

                <div class="information-row">
                    <span>Tanggal Lahir</span>
                    <strong>
                        {{ $teacher->birth_date
                            ? \Carbon\Carbon::parse($teacher->birth_date)->translatedFormat('d F Y')
                            : '-' }}
                    </strong>
                </div>

                <div class="information-row">
                    <span>Alamat</span>
                    <strong>{{ $teacher->address ?? '-' }}</strong>
                </div>

                <div class="information-row">
                    <span>Nomor Telepon</span>
                    <strong>{{ $teacher->phone ?? '-' }}</strong>
                </div>

            </div>
        </div>


        {{-- ACCOUNT INFORMATION --}}
        <div class="information-card">

            <div class="card-header">
                <div class="card-icon account">
                    <i class="fas fa-user-shield"></i>
                </div>

                <div>
                    <h3>Informasi Akun</h3>
                    <p>Informasi akun akses portal guru</p>
                </div>
            </div>

            <div class="information-list">

                <div class="information-row">
                    <span>Nama Pengguna</span>
                    <strong>{{ $username }}</strong>
                </div>

                <div class="information-row">
                    <span>Email Akun</span>
                    <strong>{{ $email }}</strong>
                </div>

                <div class="information-row">
                    <span>Role</span>
                    <strong>
                        <span class="role-badge">GURU</span>
                    </strong>
                </div>

                <div class="information-row">
                    <span>Status Akun</span>
                    <strong class="{{ $status ? 'text-active' : 'text-inactive' }}">
                        {{ $status ? 'Aktif' : 'Tidak Aktif' }}
                    </strong>
                </div>

                <div class="information-row">
                    <span>Terdaftar Sejak</span>
                    <strong>
                        {{ $teacher->created_at
                            ? $teacher->created_at->translatedFormat('d F Y')
                            : '-' }}
                    </strong>
                </div>

                <div class="information-row">
                    <span>Terakhir Diperbarui</span>
                    <strong>
                        {{ $teacher->updated_at
                            ? $teacher->updated_at->translatedFormat('d F Y')
                            : '-' }}
                    </strong>
                </div>

                <div class="information-row">
                    <span>Login Terakhir</span>
                    <strong>
                        {{ $user?->last_login_at
                            ? \Carbon\Carbon::parse($user->last_login_at)->translatedFormat('d F Y, H:i')
                            : 'Belum tersedia' }}
                    </strong>
                </div>

            </div>
        </div>

    </div>


    {{-- BOTTOM ACTION --}}
    <div class="bottom-action">

        <div class="action-information">
            <div class="action-icon">
                <i class="fas fa-cog"></i>
            </div>

            <div>
                <h3>Pengelolaan Data Guru</h3>
                <p>Kelola dan perbarui informasi data guru.</p>
            </div>
        </div>

        <div class="action-buttons">

            <a href="{{ route('admin.teachers.index') }}" class="btn-secondary">
                <i class="fas fa-list"></i>
                Daftar Guru
            </a>

            <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn-edit">
                <i class="fas fa-edit"></i>
                Edit Data Guru
            </a>

        </div>
    </div>

</div>


<style>

/* ========================================
   BASE
======================================== */

.teacher-detail-page {
    width: 100%;
    font-family: 'DM Sans', sans-serif;
    color: #26374B;
    padding-bottom: 30px;
    box-sizing: border-box;
}

.teacher-detail-page * {
    box-sizing: border-box;
}


/* ========================================
   PAGE HEADER
======================================== */

.page-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 27px;
}

.breadcrumb {
    display: flex;
    align-items: center;
    gap: 11px;
    font-size: 12px;
    margin-bottom: 10px;
    color: #8B98A6;
}

.breadcrumb a {
    color: #315C79;
    text-decoration: none;
    font-weight: 600;
}

.breadcrumb i {
    font-size: 9px;
    color: #AEB8C2;
}

.heading-left h1 {
    font-size: 25px;
    font-weight: 800;
    color: #14243B;
    margin: 0 0 7px;
}

.heading-left p {
    margin: 0;
    color: #8B98A6;
    font-size: 13px;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 12px 19px;
    background: #fff;
    color: #315C79;
    border: 1px solid #E5EAF0;
    border-radius: 10px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: .2s;
    white-space: nowrap;
}

.btn-back:hover {
    background: #F1F5F8;
    color: #14243B;
}


/* ========================================
   PROFILE CARD
======================================== */

.teacher-profile-card {
    background: #fff;
    border: 1px solid #E8EDF2;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 25px;
    box-shadow: 0 4px 18px rgba(20, 36, 59, .035);
}

.profile-cover {
    height: 112px;
    background: linear-gradient(110deg, #14243B 0%, #203F63 55%, #315C79 100%);
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    padding: 0 30px;
}

.cover-label {
    display: flex;
    align-items: center;
    gap: 10px;
    color: rgba(255,255,255,.75);
    font-size: 10px;
    letter-spacing: 2px;
    font-weight: 700;
    position: relative;
    z-index: 2;
}

.cover-label i {
    color: #E8D3A5;
    font-size: 16px;
}

.cover-circle {
    position: absolute;
    border: 1px solid rgba(232,211,165,.16);
    border-radius: 50%;
}

.circle-one {
    width: 240px;
    height: 240px;
    right: 10%;
    top: -105px;
}

.circle-two {
    width: 160px;
    height: 160px;
    right: 4%;
    top: 35px;
}


/* ========================================
   PROFILE BODY
======================================== */

.profile-body {
    display: flex;
    align-items: center;
    gap: 24px;
    padding: 25px 30px;
    min-height: 155px;
    background: #fff;
}

.profile-avatar {
    width: 100px;
    height: 100px;
    min-width: 100px;
    flex-shrink: 0;
    border-radius: 19px;
    border: 5px solid #fff;
    background: linear-gradient(145deg, #F1DCA9, #D9BC7D);
    box-shadow: 0 4px 15px rgba(20,36,59,.10);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.profile-avatar span {
    font-size: 29px;
    font-weight: 800;
    color: #14243B;
    letter-spacing: 1px;
}

.profile-photo {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    border-radius: 14px;
}

.profile-main {
    flex: 1;
    min-width: 0;
}

.profile-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 19px;
}

.profile-identity h2 {
    font-size: 20px;
    line-height: 1.4;
    color: #14243B;
    font-weight: 800;
    margin: 0 0 5px;
    overflow-wrap: anywhere;
}

.teacher-position {
    color: #8995A4;
    font-size: 12px;
    margin: 0;
}

.teacher-position i {
    color: #B99A5C;
    margin-right: 6px;
}

.profile-status {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 14px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.profile-status.active {
    color: #278653;
    background: #EAF7EF;
}

.profile-status.inactive {
    color: #C34D53;
    background: #FCEDEE;
}

.status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}


/* ========================================
   CONTACT INFORMATION
======================================== */

.profile-contact {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px 35px;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
}

.contact-item > i {
    color: #B79A5E;
    font-size: 14px;
}

.contact-item div {
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 0;
}

.contact-item span {
    color: #929EAA;
    font-size: 10px;
}

.contact-item strong {
    font-size: 12px;
    color: #315C79;
    font-weight: 700;
    overflow-wrap: anywhere;
}


/* ========================================
   INFORMATION GRID
======================================== */

.information-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
    align-items: stretch;
}

.information-card {
    background: #fff;
    border: 1px solid #E8EDF2;
    border-radius: 15px;
    padding: 25px 27px;
    box-shadow: 0 4px 18px rgba(20,36,59,.035);
    min-width: 0;
}


/* ========================================
   CARD HEADER
======================================== */

.card-header {
    display: flex;
    align-items: center;
    gap: 14px;
    padding-bottom: 21px;
    margin-bottom: 3px;
    border-bottom: 1px solid #EDF0F3;
}

.card-icon {
    width: 47px;
    height: 47px;
    min-width: 47px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
}

.card-icon.personal {
    background: #EAF0F5;
    color: #315C79;
}

.card-icon.account {
    background: #F8F2E6;
    color: #B3975C;
}

.card-header h3 {
    font-size: 15px;
    color: #203F63;
    font-weight: 800;
    margin: 0 0 5px;
}

.card-header p {
    font-size: 11px;
    color: #929EAA;
    margin: 0;
}


/* ========================================
   INFORMATION ROWS
======================================== */

.information-list {
    width: 100%;
}

.information-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    padding: 16px 0;
    border-bottom: 1px solid #F0F2F5;
    min-height: 48px;
}

.information-row:last-child {
    border-bottom: none;
}

.information-row > span {
    font-size: 12px;
    color: #8B98A6;
    flex-shrink: 0;
}

.information-row > strong {
    font-size: 12px;
    color: #26374B;
    font-weight: 700;
    text-align: right;
    overflow-wrap: anywhere;
    max-width: 65%;
    line-height: 1.5;
}

.role-badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 6px;
    background: #EDF3F8;
    color: #315C79;
    font-size: 10px;
    font-weight: 800;
}

.text-active {
    color: #278653 !important;
}

.text-inactive {
    color: #C34D53 !important;
}


/* ========================================
   BOTTOM ACTION
======================================== */

.bottom-action {
    margin-top: 23px;
    padding: 21px 25px;
    background: #fff;
    border: 1px solid #E8EDF2;
    border-radius: 14px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    box-shadow: 0 4px 18px rgba(20,36,59,.035);
}

.action-information {
    display: flex;
    align-items: center;
    gap: 13px;
}

.action-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    background: #F8F2E6;
    color: #AD8D4F;
    display: flex;
    align-items: center;
    justify-content: center;
}

.action-information h3 {
    font-size: 13px;
    font-weight: 800;
    color: #203F63;
    margin: 0 0 5px;
}

.action-information p {
    font-size: 11px;
    color: #929EAA;
    margin: 0;
}

.action-buttons {
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn-secondary,
.btn-edit {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    padding: 11px 16px;
    border-radius: 9px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    transition: .2s;
    white-space: nowrap;
}

.btn-secondary {
    background: #F1F4F7;
    color: #315C79;
}

.btn-secondary:hover {
    background: #E5EBF1;
    color: #14243B;
}

.btn-edit {
    background: #203F63;
    color: #fff;
}

.btn-edit:hover {
    background: #315C79;
    color: #fff;
    transform: translateY(-1px);
}


/* ========================================
   RESPONSIVE TABLET
======================================== */

@media(max-width: 1050px) {
    .information-grid {
        grid-template-columns: 1fr;
    }
}


/* ========================================
   RESPONSIVE MOBILE
======================================== */

@media(max-width: 650px) {

    .page-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 15px;
    }

    .heading-left h1 {
        font-size: 22px;
    }

    .btn-back {
        padding: 10px 15px;
    }

    .profile-cover {
        height: 85px;
        padding: 0 18px;
    }

    .cover-label {
        font-size: 9px;
    }

    .profile-body {
        padding: 20px 18px;
        align-items: flex-start;
        flex-direction: column;
        gap: 16px;
    }

    .profile-avatar {
        width: 76px;
        height: 76px;
        min-width: 76px;
        border-radius: 15px;
    }

    .profile-avatar span {
        font-size: 24px;
    }

    .profile-main {
        width: 100%;
    }

    .profile-top {
        align-items: flex-start;
        flex-direction: column;
        gap: 12px;
    }

    .profile-identity h2 {
        font-size: 17px;
    }

    .profile-contact {
        flex-direction: column;
        align-items: flex-start;
        gap: 13px;
    }

    .information-card {
        padding: 20px 17px;
    }

    .card-header {
        gap: 11px;
    }

    .information-row {
        gap: 10px;
        padding: 14px 0;
    }

    .information-row > span {
        font-size: 11px;
    }

    .information-row > strong {
        font-size: 11px;
        max-width: 58%;
    }

    .bottom-action {
        padding: 19px;
        align-items: stretch;
        flex-direction: column;
    }

    .action-buttons {
        flex-direction: column;
        align-items: stretch;
    }

    .btn-secondary,
    .btn-edit {
        width: 100%;
        padding: 12px;
    }
}

</style>
@endsection
