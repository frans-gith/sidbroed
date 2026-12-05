
@extends('admin.layouts.app')

@section('title', 'Edit Data Guru')

@section('content')

@php
    $user = $teacher->user;

    $teacherName = old('name', $user?->name ?? '');
    $teacherEmail = old('email', $user?->email ?? '');
    $teacherUsername = old('username', $user?->username ?? '');
    $isActive = old('is_active', $user?->is_active ?? true);

    $profilePhoto = $user?->profile_photo_path
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($user->profile_photo_path)
        : null;
@endphp

<style>
    .teacher-edit-page {
        color: #263449;
    }

    .te-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .te-heading h2 {
        color: #14243a;
        font-size: 23px;
        font-weight: 750;
        margin: 0 0 5px;
    }

    .te-heading p {
        color: #8290a3;
        font-size: 13px;
        margin: 0;
    }

    .te-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border: 1px solid #e5eaf0;
        border-radius: 8px;
        background: #fff;
        color: #52647a;
        text-decoration: none;
        font-size: 12px;
        font-weight: 650;
    }

    .te-back:hover {
        background: #f8fafc;
        color: #14243a;
    }

    .te-card {
        background: #fff;
        border: 1px solid #e9edf2;
        border-radius: 13px;
        overflow: hidden;
        margin-bottom: 18px;
    }

    .te-card-header {
        padding: 17px 21px;
        border-bottom: 1px solid #edf0f4;
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .te-card-icon {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #edf2f8;
        color: #203f63;
        font-size: 14px;
    }

    .te-card-header h3 {
        color: #14243a;
        font-size: 14px;
        font-weight: 750;
        margin: 0 0 3px;
    }

    .te-card-header p {
        color: #8a97a7;
        font-size: 11px;
        margin: 0;
    }

    .te-card-body {
        padding: 21px;
    }

    .te-profile {
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #edf0f4;
        border-radius: 11px;
        margin-bottom: 22px;
    }

    .te-avatar {
        width: 72px;
        height: 72px;
        min-width: 72px;
        border-radius: 15px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #f1dca9, #d9bc7d);
        color: #14243a;
        font-size: 24px;
        font-weight: 800;
    }

    .te-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .te-profile-name {
        color: #14243a;
        font-size: 16px;
        font-weight: 750;
        margin-bottom: 4px;
    }

    .te-profile-info {
        color: #8290a3;
        font-size: 12px;
    }

    .te-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px 20px;
    }

    .te-field {
        min-width: 0;
    }

    .te-field.full {
        grid-column: 1 / -1;
    }

    .te-label {
        display: block;
        color: #46566c;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .te-required {
        color: #dc5555;
    }

    .te-input,
    .te-select,
    .te-textarea {
        width: 100%;
        border: 1px solid #dfe5ec;
        border-radius: 8px;
        padding: 11px 12px;
        color: #34465d;
        background: #fff;
        font-family: inherit;
        font-size: 12px;
        outline: none;
        transition: .2s ease;
    }

    .te-input:focus,
    .te-select:focus,
    .te-textarea:focus {
        border-color: #315c79;
        box-shadow: 0 0 0 3px rgba(49, 92, 121, .09);
    }

    .te-input::placeholder,
    .te-textarea::placeholder {
        color: #a6b0bd;
    }

    .te-input[readonly] {
        background: #f5f7fa;
        color: #8995a5;
        cursor: not-allowed;
    }

    .te-textarea {
        min-height: 95px;
        resize: vertical;
    }

    .te-hint {
        color: #98a3b1;
        font-size: 10px;
        margin-top: 6px;
    }

    .te-error {
        color: #dc5555;
        font-size: 11px;
        margin-top: 6px;
    }

    .te-input.is-invalid,
    .te-select.is-invalid,
    .te-textarea.is-invalid {
        border-color: #dc5555;
    }

    .te-status-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px;
        background: #f8fafc;
        border: 1px solid #edf0f4;
        border-radius: 9px;
    }

    .te-status-title {
        color: #34465d;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .te-status-desc {
        color: #8a97a7;
        font-size: 11px;
    }

    .te-switch {
        position: relative;
        width: 43px;
        height: 24px;
        flex-shrink: 0;
    }

    .te-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .te-slider {
        position: absolute;
        inset: 0;
        background: #cbd3dc;
        border-radius: 30px;
        cursor: pointer;
        transition: .2s;
    }

    .te-slider:before {
        content: "";
        position: absolute;
        width: 18px;
        height: 18px;
        left: 3px;
        top: 3px;
        background: #fff;
        border-radius: 50%;
        transition: .2s;
    }

    .te-switch input:checked + .te-slider {
        background: #21865f;
    }

    .te-switch input:checked + .te-slider:before {
        transform: translateX(19px);
    }

    .te-alert {
        padding: 13px 15px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 12px;
    }

    .te-alert-danger {
        background: #fff0f0;
        border: 1px solid #f4cccc;
        color: #b83e3e;
    }

    .te-alert-success {
        background: #eaf8f0;
        border: 1px solid #ccebd9;
        color: #18845b;
    }

    .te-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
        padding: 17px 21px;
        background: #fafbfd;
        border-top: 1px solid #edf0f4;
    }

    .te-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        transition: .2s;
    }

    .te-btn-cancel {
        background: #fff;
        border-color: #dfe5ec;
        color: #64748b;
    }

    .te-btn-cancel:hover {
        background: #f1f5f9;
        color: #334155;
    }

    .te-btn-save {
        background: #14243a;
        border-color: #14243a;
        color: #fff;
    }

    .te-btn-save:hover {
        background: #203f63;
        color: #fff;
    }

    @media(max-width: 700px) {
        .te-grid {
            grid-template-columns: 1fr;
        }

        .te-field.full {
            grid-column: auto;
        }

        .te-card-body {
            padding: 16px;
        }

        .te-heading h2 {
            font-size: 20px;
        }
    }

    @media(max-width: 420px) {
        .te-profile {
            align-items: flex-start;
            padding: 13px;
        }

        .te-avatar {
            width: 60px;
            height: 60px;
            min-width: 60px;
        }

        .te-footer {
            flex-direction: column-reverse;
        }

        .te-footer .te-btn {
            width: 100%;
        }
    }
</style>

<div class="teacher-edit-page">

    {{-- HEADER --}}
    <div class="te-heading">
        <div>
            <h2>Edit Data Guru</h2>
            <p>Perbarui informasi akun, identitas, dan data kepegawaian guru.</p>
        </div>

        <a href="{{ route('admin.teachers.show', $teacher) }}" class="te-back">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- PESAN ERROR --}}
    @if($errors->any())
        <div class="te-alert te-alert-danger">
            <strong><i class="fas fa-exclamation-circle me-1"></i> Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="te-alert te-alert-success">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    <form
        action="{{ route('admin.teachers.update', $teacher) }}"
        method="POST"
        id="teacherEditForm"
    >
        @csrf
        @method('PUT')

        {{-- INFORMASI PROFIL --}}
        <div class="te-card">
            <div class="te-card-header">
                <div class="te-card-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div>
                    <h3>Informasi Profil Guru</h3>
                    <p>Informasi utama akun guru yang terdaftar.</p>
                </div>
            </div>

            <div class="te-card-body">

                <div class="te-profile">
                    <div class="te-avatar">
                        @if($profilePhoto)
                            <img
                                src="{{ $profilePhoto }}"
                                alt="Foto Profil {{ $teacherName }}"
                            >
                        @else
                            {{ collect(explode(' ', trim($teacherName)))->filter()->take(2)->map(fn($word) => strtoupper(substr($word, 0, 1)))->implode('') ?: 'GU' }}
                        @endif
                    </div>

                    <div>
                        <div class="te-profile-name">{{ $teacherName ?: 'Nama Guru' }}</div>
                        <div class="te-profile-info">
                            NUPTK: {{ $teacher->nuptk ?: '-' }}
                        </div>
                        <div class="te-profile-info">
                            Foto profil yang tersimpan pada akun guru.
                        </div>
                    </div>
                </div>

                <div class="te-grid">

                    <div class="te-field">
                        <label class="te-label">
                            Nama Lengkap <span class="te-required">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            class="te-input @error('name') is-invalid @enderror"
                            value="{{ $teacherName }}"
                            placeholder="Masukkan nama lengkap guru"
                            required
                        >
                        @error('name')
                            <div class="te-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="te-field">
                        <label class="te-label">
                            Email <span class="te-required">*</span>
                        </label>
                        <input
                            type="email"
                            name="email"
                            class="te-input @error('email') is-invalid @enderror"
                            value="{{ $teacherEmail }}"
                            placeholder="nama@email.com"
                            required
                        >
                        @error('email')
                            <div class="te-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="te-field">
                        <label class="te-label">Username</label>
                        <input
                            type="text"
                            name="username"
                            class="te-input @error('username') is-invalid @enderror"
                            value="{{ $teacherUsername }}"
                            placeholder="Username akun guru"
                        >
                        @error('username')
                            <div class="te-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="te-field">
                        <label class="te-label">NUPTK</label>
                        <input
                            type="text"
                            class="te-input"
                            value="{{ $teacher->nuptk ?: '-' }}"
                            readonly
                        >
                        <div class="te-hint">Nomor NUPTK ditampilkan sebagai identitas guru.</div>
                    </div>

                    <div class="te-field full">
                        <div class="te-status-box">
                            <div>
                                <div class="te-status-title">Status Akun Guru</div>
                                <div class="te-status-desc">
                                    Aktifkan atau nonaktifkan akses login akun guru.
                                </div>
                            </div>

                            <label class="te-switch">
                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    {{ $isActive ? 'checked' : '' }}
                                >
                                <span class="te-slider"></span>
                            </label>
                        </div>
                        @error('is_active')
                            <div class="te-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- DATA KEPEGAWAIAN --}}
        <div class="te-card">
            <div class="te-card-header">
                <div class="te-card-icon">
                    <i class="fas fa-id-card"></i>
                </div>
                <div>
                    <h3>Data Kepegawaian</h3>
                    <p>Informasi nomor identitas dan status pekerjaan guru.</p>
                </div>
            </div>

            <div class="te-card-body">
                <div class="te-grid">

                    <div class="te-field">
                        <label class="te-label">NIP</label>
                        <input
                            type="text"
                            name="nip"
                            class="te-input @error('nip') is-invalid @enderror"
                            value="{{ old('nip', $teacher->nip) }}"
                            placeholder="Masukkan NIP"
                        >
                        @error('nip')
                            <div class="te-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="te-field">
                        <label class="te-label">Status Kepegawaian</label>
                        <input
                            type="text"
                            name="employment_status"
                            class="te-input @error('employment_status') is-invalid @enderror"
                            value="{{ old('employment_status', $teacher->employment_status) }}"
                            placeholder="Contoh: Tetap, Honorer, Kontrak"
                        >
                        @error('employment_status')
                            <div class="te-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- DATA PRIBADI --}}
        <div class="te-card">
            <div class="te-card-header">
                <div class="te-card-icon">
                    <i class="fas fa-address-book"></i>
                </div>
                <div>
                    <h3>Data Pribadi</h3>
                    <p>Informasi pribadi dan kontak guru.</p>
                </div>
            </div>

            <div class="te-card-body">
                <div class="te-grid">

                    <div class="te-field">
                        <label class="te-label">Jenis Kelamin</label>
                        <select
                            name="gender"
                            class="te-select @error('gender') is-invalid @enderror"
                        >
                            <option value="">Pilih jenis kelamin</option>
                            <option value="L" {{ old('gender', $teacher->gender) === 'L' ? 'selected' : '' }}>
                                Laki-laki
                            </option>
                            <option value="P" {{ old('gender', $teacher->gender) === 'P' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>
                        @error('gender')
                            <div class="te-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="te-field">
                        <label class="te-label">Tempat Lahir</label>
                        <input
                            type="text"
                            name="birth_place"
                            class="te-input @error('birth_place') is-invalid @enderror"
                            value="{{ old('birth_place', $teacher->birth_place) }}"
                            placeholder="Masukkan tempat lahir"
                        >
                        @error('birth_place')
                            <div class="te-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="te-field">
                        <label class="te-label">Tanggal Lahir</label>
                        <input
                            type="date"
                            name="birth_date"
                            class="te-input @error('birth_date') is-invalid @enderror"
                            value="{{ old('birth_date', $teacher->birth_date?->format('Y-m-d')) }}"
                        >
                        @error('birth_date')
                            <div class="te-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="te-field">
                        <label class="te-label">Nomor Telepon</label>
                        <input
                            type="text"
                            name="phone"
                            class="te-input @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $teacher->phone) }}"
                            placeholder="Masukkan nomor telepon"
                        >
                        @error('phone')
                            <div class="te-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="te-field full">
                        <label class="te-label">Alamat</label>
                        <textarea
                            name="address"
                            class="te-textarea @error('address') is-invalid @enderror"
                            placeholder="Masukkan alamat lengkap guru"
                        >{{ old('address', $teacher->address) }}</textarea>
                        @error('address')
                            <div class="te-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="te-footer">
                <a
                    href="{{ route('admin.teachers.show', $teacher) }}"
                    class="te-btn te-btn-cancel"
                >
                    <i class="fas fa-times"></i>
                    Batal
                </a>

                <button type="submit" class="te-btn te-btn-save">
                    <i class="fas fa-save"></i>
                    Simpan Perubahan
                </button>
            </div>
        </div>

    </form>

</div>

@endsection
