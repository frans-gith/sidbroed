
@extends('siswa.layouts.app')

@section('title', 'Detail Profil')
@section('page-heading', 'Profil Saya')

@section('content')
@php
    $user = $user ?? auth()->user();
    $student = $student ?? null;
    $photo = $user->profile_photo_path
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($user->profile_photo_path)
        : null;
@endphp

<style>
    .profile-page { max-width: 1000px; margin: auto; }
    .profile-heading { margin-bottom: 22px; }
    .profile-heading h3 { margin: 0; color: #203F63; font-size: 20px; font-weight: 800; }
    .profile-heading p { margin: 6px 0 0; color: #8491A4; font-size: 12px; }
    .profile-hero {
        display: flex; align-items: center; gap: 20px; padding: 25px;
        margin-bottom: 20px; color: #fff; border-radius: 16px;
        background: linear-gradient(120deg, #14243B, #315C79);
        box-shadow: 0 8px 22px rgba(20,36,59,.12);
    }
    .profile-photo {
        width: 94px; height: 94px; flex-shrink: 0; object-fit: cover;
        border: 4px solid rgba(232,211,165,.8); border-radius: 50%;
        background: #E8D3A5;
    }
    .profile-photo-fallback {
        width: 94px; height: 94px; flex-shrink: 0; display: flex;
        align-items: center; justify-content: center; color: #203F63;
        font-size: 32px; font-weight: 800; border: 4px solid #E8D3A5;
        border-radius: 50%; background: #E8D3A5;
    }
    .profile-hero h3 { margin: 0; color: #fff; font-size: 18px; font-weight: 800; }
    .profile-hero p { margin: 6px 0 0; color: #C5D3E1; font-size: 11px; }
    .profile-tag {
        display: inline-block; margin-top: 10px; padding: 5px 10px;
        color: #F3DEAD; font-size: 9px; font-weight: 800;
        border: 1px solid rgba(217,188,125,.4); border-radius: 20px;
        background: rgba(217,188,125,.12);
    }
    .profile-card {
        overflow: hidden; margin-bottom: 20px; background: #fff;
        border: 1px solid #E8EDF3; border-radius: 15px;
        box-shadow: 0 5px 20px rgba(20,36,59,.04);
    }
    .profile-card-header {
        padding: 17px 22px; border-bottom: 1px solid #EDF0F4;
    }
    .profile-card-header h4 { margin: 0; color: #203F63; font-size: 13px; font-weight: 800; }
    .profile-card-body { padding: 8px 22px; }
    .detail-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); column-gap: 30px; }
    .detail-item { padding: 15px 0; border-bottom: 1px solid #F0F2F5; min-width: 0; }
    .detail-item.full { grid-column: 1 / -1; }
    .detail-label { display: block; margin-bottom: 6px; color: #8491A4; font-size: 10px; font-weight: 700; }
    .detail-value { display: block; color: #253247; font-size: 12px; font-weight: 700; overflow-wrap: anywhere; }
    .profile-actions { display: flex; justify-content: flex-end; gap: 10px; }
    .btn {
        display: inline-flex; align-items: center; justify-content: center;
        min-height: 41px; padding: 0 18px; color: #fff; font-size: 11px;
        font-weight: 800; text-decoration: none; border: 0;
        border-radius: 9px; background: #203F63; transition: .2s;
    }
    .btn:hover { background: #315C79; }
    @media(max-width:640px) {
        .profile-hero { padding: 18px; gap: 14px; }
        .profile-photo, .profile-photo-fallback { width: 75px; height: 75px; }
        .profile-hero h3 { font-size: 15px; }
        .detail-grid { grid-template-columns: 1fr; }
        .detail-item.full { grid-column: auto; }
        .profile-card-body { padding: 6px 16px; }
        .profile-card-header { padding: 15px 16px; }
        .profile-actions .btn { width: 100%; }
    }
</style>

<div class="profile-page">
    <div class="profile-heading">
        <h3>Informasi Profil Siswa</h3>
        <p>Berikut adalah informasi akun dan identitas akademik kamu.</p>
    </div>

    <div class="profile-hero">
        @if($photo)
            <img src="{{ $photo }}" class="profile-photo" alt="Foto {{ $user->name }}">
        @else
            <div class="profile-photo-fallback">
                {{ strtoupper(substr(trim($user->name ?? 'S'), 0, 1)) }}
            </div>
        @endif

        <div>
            <h3>{{ $user->name }}</h3>
            <p>{{ $user->email ?: 'Email belum diisi' }}</p>
            <span class="profile-tag">SISWA</span>
        </div>
    </div>

    <div class="profile-card">
        <div class="profile-card-header">
            <h4>Identitas Akademik</h4>
        </div>
        <div class="profile-card-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <span class="detail-label">NIPD</span>
                    <span class="detail-value">{{ $student->nipd ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">NIS</span>
                    <span class="detail-value">{{ $student->nis ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">NISN</span>
                    <span class="detail-value">{{ $student->nisn ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Kelas</span>
                    <span class="detail-value">{{ $student->class_name ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-card">
        <div class="profile-card-header">
            <h4>Data Pribadi</h4>
        </div>
        <div class="profile-card-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <span class="detail-label">Nama Lengkap</span>
                    <span class="detail-value">{{ $user->name ?: '-' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Email</span>
                    <span class="detail-value">{{ $user->email ?: '-' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Tempat Lahir</span>
                    <span class="detail-value">{{ $student->birth_place ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Tanggal Lahir</span>
                    <span class="detail-value">
                        {{ $student && $student->birth_date ? \Illuminate\Support\Carbon::parse($student->birth_date)->translatedFormat('d F Y') : '-' }}
                    </span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Jenis Kelamin</span>
                    <span class="detail-value">
                        @switch($student->gender ?? '')
                            @case('L') Laki-laki @break
                            @case('P') Perempuan @break
                            @default -
                        @endswitch
                    </span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Nomor Telepon</span>
                    <span class="detail-value">{{ $student->phone ?? '-' }}</span>
                </div>
                <div class="detail-item full">
                    <span class="detail-label">Alamat</span>
                    <span class="detail-value">{{ $student->address ?: '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-card">
        <div class="profile-card-header">
            <h4>Data Orang Tua / Wali</h4>
        </div>
        <div class="profile-card-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <span class="detail-label">Nama Orang Tua / Wali</span>
                    <span class="detail-value">{{ $student->parent_name ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Nomor Telepon Orang Tua / Wali</span>
                    <span class="detail-value">{{ $student->parent_phone ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-actions">
        <a href="{{ route('siswa.profile.index') }}" class="btn">Edit Profil</a>
    </div>
</div>
@endsection
