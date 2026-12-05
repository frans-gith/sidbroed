
@extends('admin.layouts.app')

@section('title', 'Detail Siswa')

@section('content')

<style>
    .student-detail-page { color:#263449; }

    .detail-heading {
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:15px;
        flex-wrap:wrap;
        margin-bottom:22px;
    }

    .detail-heading h2 {
        color:#14243a;
        font-size:23px;
        font-weight:750;
        margin:0 0 5px;
    }

    .detail-heading p {
        color:#8290a3;
        font-size:13px;
        margin:0;
    }

    .detail-actions {
        display:flex;
        gap:8px;
        flex-wrap:wrap;
    }

    .btn-detail {
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:10px 14px;
        border-radius:8px;
        text-decoration:none;
        font-size:12px;
        font-weight:650;
    }

    .btn-back {
        color:#52647a;
        background:#fff;
        border:1px solid #e5eaf0;
    }

    .btn-edit {
        color:#fff;
        background:#14243a;
        border:1px solid #14243a;
    }

    .btn-edit:hover {
        color:#fff;
        background:#203955;
    }

    .detail-hero {
        display:flex;
        align-items:center;
        gap:17px;
        padding:22px;
        background:#fff;
        border:1px solid #e9edf2;
        border-radius:13px;
        margin-bottom:18px;
    }

    .detail-avatar {
        width:80px;
        height:80px;
        min-width:80px;
        flex-shrink:0;
        display:flex;
        align-items:center;
        justify-content:center;
        overflow:hidden;
        border-radius:16px;
        background:#edf2f8;
        color:#14243a;
        font-size:24px;
        font-weight:800;
    }

    .detail-avatar img {
        width:100%;
        height:100%;
        display:block;
        object-fit:cover;
    }

    .detail-name {
        color:#14243a;
        font-size:19px;
        font-weight:750;
        margin-bottom:5px;
    }

    .detail-subtitle {
        color:#8290a3;
        font-size:12px;
    }

    .status-label {
        display:inline-flex;
        align-items:center;
        gap:6px;
        border-radius:20px;
        padding:6px 10px;
        font-size:10px;
        font-weight:700;
        margin-top:9px;
    }

    .status-label.active {
        color:#18845b;
        background:#e8f7ef;
    }

    .status-label.inactive {
        color:#a56c27;
        background:#fff3df;
    }

    .status-dot {
        width:6px;
        height:6px;
        border-radius:50%;
        background:currentColor;
    }

    .detail-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:17px;
    }

    .detail-card {
        background:#fff;
        border:1px solid #e9edf2;
        border-radius:13px;
        overflow:hidden;
    }

    .detail-card-header {
        padding:16px 19px;
        border-bottom:1px solid #edf0f4;
    }

    .detail-card-header h3 {
        margin:0;
        color:#14243a;
        font-size:13px;
        font-weight:750;
    }

    .detail-card-body {
        padding:8px 19px 15px;
    }

    .detail-row {
        display:flex;
        justify-content:space-between;
        gap:15px;
        padding:12px 0;
        border-bottom:1px solid #f0f2f5;
        font-size:12px;
    }

    .detail-row:last-child {
        border-bottom:0;
    }

    .detail-label {
        color:#8a97a7;
        flex:0 0 42%;
    }

    .detail-value {
        color:#34465d;
        font-weight:650;
        text-align:right;
        overflow-wrap:anywhere;
    }

    .detail-full {
        grid-column:1/-1;
    }

    .history-table {
        width:100%;
        border-collapse:collapse;
        min-width:550px;
    }

    .history-table th {
        text-align:left;
        padding:12px 14px;
        background:#f8fafc;
        color:#8491a2;
        font-size:10px;
        text-transform:uppercase;
        letter-spacing:.5px;
    }

    .history-table td {
        padding:13px 14px;
        border-bottom:1px solid #f0f2f5;
        color:#40536b;
        font-size:12px;
    }

    .history-table tr:last-child td {
        border-bottom:0;
    }

    .empty-history {
        text-align:center;
        color:#97a2b0;
        padding:25px !important;
    }

    @media(max-width:700px) {
        .detail-grid {
            grid-template-columns:1fr;
        }

        .detail-full {
            grid-column:auto;
        }

        .detail-hero {
            align-items:flex-start;
            padding:16px;
        }

        .detail-name {
            font-size:16px;
        }

        .detail-heading h2 {
            font-size:20px;
        }
    }

    @media(max-width:420px) {
        .detail-row {
            flex-direction:column;
            gap:5px;
        }

        .detail-value {
            text-align:left;
        }

        .detail-label {
            flex-basis:auto;
        }
    }
</style>

@php
    $user = $student->user;

    $studentName = $user?->name ?? 'Tanpa Nama';
    $isActive = (bool) ($user?->is_active ?? false);

    // Mengambil foto profil dari tabel users
    $profilePhoto = $user?->profile_photo_path
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($user->profile_photo_path)
        : null;

    // Membuat inisial jika siswa belum memasang foto profil
    $initials = collect(explode(' ', trim($studentName)))
        ->filter()
        ->take(2)
        ->map(fn($word) => strtoupper(substr($word, 0, 1)))
        ->implode('');
@endphp

<div class="student-detail-page">

    <div class="detail-heading">
        <div>
            <h2>Detail Siswa</h2>
            <p>Informasi lengkap identitas dan data akademik siswa.</p>
        </div>

        <div class="detail-actions">
            <a href="{{ route('admin.students.index') }}" class="btn-detail btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>

            <a href="{{ route('admin.students.edit', $student) }}" class="btn-detail btn-edit">
                <i class="fas fa-pen"></i> Edit Siswa
            </a>
        </div>
    </div>

    {{-- PROFIL UTAMA --}}
    <div class="detail-hero">

        <div class="detail-avatar">
            @if($profilePhoto)
                <img
                    src="{{ $profilePhoto }}"
                    alt="Foto Profil {{ $studentName }}"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                >
                <span style="display:none; width:100%; height:100%; align-items:center; justify-content:center;">
                    {{ $initials ?: 'SW' }}
                </span>
            @else
                {{ $initials ?: 'SW' }}
            @endif
        </div>

        <div>
            <div class="detail-name">{{ $studentName }}</div>

            <div class="detail-subtitle">
                NIPD: {{ $student->nipd }} &nbsp; | &nbsp;
                {{ optional($student->classRoom)->name ?? 'Belum ada kelas' }}
            </div>

            @if($isActive)
                <span class="status-label active">
                    <span class="status-dot"></span> Akun Aktif
                </span>
            @else
                <span class="status-label inactive">
                    <span class="status-dot"></span> Akun Nonaktif
                </span>
            @endif
        </div>
    </div>

    <div class="detail-grid">

        {{-- IDENTITAS --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <h3><i class="fas fa-user-graduate me-2"></i> Identitas Siswa</h3>
            </div>

            <div class="detail-card-body">
                <div class="detail-row">
                    <span class="detail-label">Nama Lengkap</span>
                    <span class="detail-value">{{ $studentName }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">NIPD</span>
                    <span class="detail-value">{{ $student->nipd ?: '-' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">NIS</span>
                    <span class="detail-value">{{ $student->nis ?: '-' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">NISN</span>
                    <span class="detail-value">{{ $student->nisn ?: '-' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Jenis Kelamin</span>
                    <span class="detail-value">
                        @if($student->gender === 'L')
                            Laki-laki
                        @elseif($student->gender === 'P')
                            Perempuan
                        @else
                            -
                        @endif
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Email</span>
                    <span class="detail-value">{{ $user?->email ?: '-' }}</span>
                </div>
            </div>
        </div>

        {{-- DATA KELAHIRAN --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <h3><i class="fas fa-calendar-alt me-2"></i> Data Pribadi</h3>
            </div>

            <div class="detail-card-body">
                <div class="detail-row">
                    <span class="detail-label">Tempat Lahir</span>
                    <span class="detail-value">{{ $student->birth_place ?: '-' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Tanggal Lahir</span>
                    <span class="detail-value">
                        {{ $student->birth_date ? \Illuminate\Support\Carbon::parse($student->birth_date)->translatedFormat('d F Y') : '-' }}
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Nomor Telepon</span>
                    <span class="detail-value">{{ $student->phone ?: '-' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Alamat</span>
                    <span class="detail-value">{{ $student->address ?: '-' }}</span>
                </div>
            </div>
        </div>

        {{-- AKADEMIK --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <h3><i class="fas fa-school me-2"></i> Data Akademik</h3>
            </div>

            <div class="detail-card-body">
                <div class="detail-row">
                    <span class="detail-label">Kelas Saat Ini</span>
                    <span class="detail-value">{{ optional($student->classRoom)->name ?? '-' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Tahun Akademik</span>
                    <span class="detail-value">{{ optional($student->academicYear)->name ?? '-' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Status Akun</span>
                    <span class="detail-value">{{ $isActive ? 'Aktif' : 'Nonaktif' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Terdaftar Sejak</span>
                    <span class="detail-value">
                        {{ $student->created_at ? $student->created_at->translatedFormat('d F Y') : '-' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- ORANG TUA --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <h3><i class="fas fa-users me-2"></i> Data Orang Tua / Wali</h3>
            </div>

            <div class="detail-card-body">
                <div class="detail-row">
                    <span class="detail-label">Nama Orang Tua / Wali</span>
                    <span class="detail-value">{{ $student->parent_name ?: '-' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Nomor Telepon</span>
                    <span class="detail-value">{{ $student->parent_phone ?: '-' }}</span>
                </div>
            </div>
        </div>

        {{-- RIWAYAT KELAS --}}
        <div class="detail-card detail-full">
            <div class="detail-card-header">
                <h3><i class="fas fa-history me-2"></i> Riwayat Kelas Siswa</h3>
            </div>

            <div class="table-responsive">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kelas</th>
                            <th>Tahun Akademik</th>
                            <th>Semester</th>
                            <th>Tanggal Dibuat</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($student->classHistories ?? [] as $index => $history)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ optional($history->classRoom)->name ?? '-' }}</td>
                                <td>{{ optional($history->academicYear)->name ?? '-' }}</td>
                                <td>{{ optional($history->semester)->name ?? '-' }}</td>
                                <td>
                                    {{ $history->created_at ? $history->created_at->translatedFormat('d F Y') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-history">
                                    Belum ada riwayat perpindahan atau penempatan kelas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@endsection
