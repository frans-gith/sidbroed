
@extends('siswa.layouts.app')

@section('title', 'Profil Saya')
@section('page-heading', 'Profil Saya')

@section('content')

@php
    $photoUrl = $user->profile_photo_path
        ? \Illuminate\Support\Facades\Storage::url($user->profile_photo_path)
        : null;

    $initial = strtoupper(mb_substr($user->name ?? 'S', 0, 1));
@endphp

<style>
    .profile-page {
        color: #172033;
    }

    .profile-header {
        background: linear-gradient(120deg, #173e63, #176b87);
        padding: 28px;
        border-radius: 18px;
        color: white;
        margin-bottom: 22px;
    }

    .profile-header h2 {
        font-size: 23px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .profile-header p {
        color: rgba(255,255,255,.8);
        margin: 0;
        font-size: 14px;
    }

    .profile-card {
        background: white;
        border: 1px solid #e8edf3;
        border-radius: 17px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 4px 16px rgba(20,35,60,.035);
    }

    .profile-card-title {
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 20px;
        color: #26364b;
    }

    .profile-photo-section {
        display: flex;
        align-items: center;
        gap: 22px;
        flex-wrap: wrap;
    }

    .profile-photo {
        width: 112px;
        height: 112px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #edf3f8;
        background: #eaf2f8;
    }

    .profile-photo-placeholder {
        width: 112px;
        height: 112px;
        border-radius: 50%;
        background: #eaf2f8;
        color: #176b87;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 38px;
        font-weight: 800;
        border: 4px solid #edf3f8;
    }

    .photo-help {
        color: #7a8799;
        font-size: 12px;
        margin-top: 7px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .form-group {
        margin-bottom: 2px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        color: #46546a;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .form-control-custom {
        width: 100%;
        min-height: 44px;
        border: 1px solid #dce3ec;
        border-radius: 10px;
        padding: 10px 13px;
        font-size: 13px;
        color: #26364b;
        outline: none;
        background: white;
        transition: .2s;
    }

    .form-control-custom:focus {
        border-color: #176b87;
        box-shadow: 0 0 0 3px rgba(23,107,135,.1);
    }

    .form-control-custom:disabled {
        background: #f3f5f8;
        color: #8994a5;
        cursor: not-allowed;
    }

    textarea.form-control-custom {
        min-height: 100px;
        resize: vertical;
    }

    .field-hint {
        display: block;
        margin-top: 6px;
        color: #8994a5;
        font-size: 11px;
    }

    .field-error {
        color: #dc3545;
        font-size: 12px;
        margin-top: 6px;
    }

    .readonly-badge {
        display: inline-block;
        padding: 3px 8px;
        background: #eef1f5;
        color: #718096;
        border-radius: 5px;
        font-size: 10px;
        margin-left: 5px;
    }

    .profile-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 22px;
    }

    .btn-save {
        border: none;
        border-radius: 10px;
        padding: 12px 22px;
        background: #176b87;
        color: white;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .btn-save:hover {
        background: #12566e;
    }

    .btn-reset {
        border: 1px solid #dce3ec;
        border-radius: 10px;
        padding: 12px 18px;
        background: white;
        color: #526078;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .alert-success {
        padding: 13px 16px;
        border-radius: 10px;
        background: #e8f7ef;
        border: 1px solid #bce8ce;
        color: #167344;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .alert-error {
        padding: 13px 16px;
        border-radius: 10px;
        background: #fff0f0;
        border: 1px solid #f4caca;
        color: #b42318;
        font-size: 13px;
        margin-bottom: 18px;
    }

    @media(max-width: 650px) {
        .profile-header {
            padding: 22px;
        }

        .profile-card {
            padding: 18px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .form-group.full {
            grid-column: auto;
        }

        .profile-actions {
            flex-direction: column-reverse;
        }

        .profile-actions button,
        .profile-actions a {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="profile-page">

    <div class="profile-header">
        <h2>Profil Saya</h2>
        <p>
            Kelola informasi pribadi dan foto profil akun siswa Anda.
        </p>
    </div>

    @if(session('success'))
        <div class="alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul style="margin:8px 0 0;padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('siswa.profile.update') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        {{-- FOTO PROFIL --}}
        <div class="profile-card">

            <div class="profile-card-title">
                Foto Profil
            </div>

            <div class="profile-photo-section">

                <div>
                    @if($photoUrl)
                        <img
                            src="{{ $photoUrl }}"
                            alt="Foto profil"
                            class="profile-photo"
                            id="photoPreview"
                        >
                    @else
                        <div class="profile-photo-placeholder" id="photoInitial">
                            {{ $initial }}
                        </div>

                        <img
                            src=""
                            alt="Foto profil"
                            class="profile-photo"
                            id="photoPreview"
                            style="display:none;"
                        >
                    @endif
                </div>

                <div style="flex:1;min-width:200px;">

                    <label for="photo" style="font-size:13px;font-weight:800;">
                        Unggah foto baru
                    </label>

                    <input
                        type="file"
                        name="photo"
                        id="photo"
                        class="form-control-custom"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <div class="photo-help">
                        Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                    </div>

                    @error('photo')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>

            </div>
        </div>

        {{-- IDENTITAS AKUN --}}
        <div class="profile-card">

            <div class="profile-card-title">
                Informasi Akun
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control-custom"
                        value="{{ old('name', $user->name) }}"
                        required
                        maxlength="150"
                    >
                    @error('name')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control-custom"
                        value="{{ old('email', $user->email) }}"
                        maxlength="150"
                    >
                    @error('email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>
                        NIPD
                        <span class="readonly-badge">Tidak dapat diubah</span>
                    </label>
                    <input
                        type="text"
                        class="form-control-custom"
                        value="{{ $student->nipd }}"
                        disabled
                    >
                </div>




                <div class="form-group">
                    <label>
                        Kelas
                        <span class="readonly-badge">Tidak dapat diubah</span>
                    </label>
                    <input
                        type="text"
                        class="form-control-custom"
                        value="{{ $student->class_name ?? '-' }}"
                        disabled
                    >
                </div>

            </div>
        </div>

        {{-- DATA PRIBADI --}}
        <div class="profile-card">

            <div class="profile-card-title">
                Informasi Pribadi
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Tempat Lahir</label>
                    <input
                        type="text"
                        name="birth_place"
                        class="form-control-custom"
                        value="{{ old('birth_place', $student->birth_place) }}"
                        placeholder="Contoh: Purwokerto"
                        maxlength="100"
                    >
                </div>

                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input
                        type="date"
                        name="birth_date"
                        class="form-control-custom"
                        value="{{ old('birth_date', $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('Y-m-d') : '') }}"
                    >
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <input
                        type="text"
                        name="gender"
                        class="form-control-custom"
                        value="{{ old('gender', $student->gender) }}"
                        placeholder="Isi sesuai data Anda"
                        maxlength="30"
                    >
                    <span class="field-hint">
                        Contoh: Laki-laki atau Perempuan.
                    </span>
                </div>

                <div class="form-group">
                    <label>Nomor HP Siswa</label>
                    <input
                        type="text"
                        name="phone"
                        class="form-control-custom"
                        value="{{ old('phone', $student->phone) }}"
                        placeholder="Contoh: 08xxxxxxxxxx"
                        maxlength="25"
                    >
                </div>

                <div class="form-group full">
                    <label>Alamat Lengkap</label>
                    <textarea
                        name="address"
                        class="form-control-custom"
                        placeholder="Masukkan alamat lengkap"
                        maxlength="2000"
                    >{{ old('address', $student->address) }}</textarea>
                </div>

            </div>
        </div>

        {{-- DATA ORANG TUA --}}
        <div class="profile-card">

            <div class="profile-card-title">
                Informasi Orang Tua / Wali
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Orang Tua / Wali</label>
                    <input
                        type="text"
                        name="parent_name"
                        class="form-control-custom"
                        value="{{ old('parent_name', $student->parent_name) }}"
                        placeholder="Nama orang tua atau wali"
                        maxlength="150"
                    >
                </div>

                <div class="form-group">
                    <label>Nomor HP Orang Tua / Wali</label>
                    <input
                        type="text"
                        name="parent_phone"
                        class="form-control-custom"
                        value="{{ old('parent_phone', $student->parent_phone) }}"
                        placeholder="Contoh: 08xxxxxxxxxx"
                        maxlength="25"
                    >
                </div>

            </div>
        </div>

        <div class="profile-actions">
            <a
                href="{{ route('siswa.profile.index') }}"
                class="btn-reset"
            >
                Batal
            </a>

            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i>
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const photoInput = document.getElementById('photo');
        const photoPreview = document.getElementById('photoPreview');
        const photoInitial = document.getElementById('photoInitial');

        if (photoInput) {
            photoInput.addEventListener('change', function (event) {
                const file = event.target.files[0];

                if (!file) return;

                if (!file.type.startsWith('image/')) {
                    alert('Silakan pilih file gambar.');
                    photoInput.value = '';
                    return;
                }

                const imageUrl = URL.createObjectURL(file);

                photoPreview.src = imageUrl;
                photoPreview.style.display = 'block';

                if (photoInitial) {
                    photoInitial.style.display = 'none';
                }
            });
        }
    });
</script>

@endsection
