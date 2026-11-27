
@extends('siswa.layouts.app')

@section('title', 'Edit Profil')
@section('page-heading', 'Edit Profil Saya')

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
    .profile-card {
        overflow: hidden; background: #fff; border: 1px solid #E8EDF3;
        border-radius: 16px; box-shadow: 0 5px 20px rgba(20,36,59,.04);
        margin-bottom: 20px;
    }
    .profile-card-header {
        padding: 17px 22px; border-bottom: 1px solid #EDF0F4;
        display: flex; align-items: center; gap: 10px;
    }
    .profile-card-header h4 { margin: 0; color: #203F63; font-size: 13px; font-weight: 800; }
    .profile-card-body { padding: 22px; }
    .profile-photo-area { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
    .profile-photo {
        width: 100px; height: 100px; border-radius: 50%; object-fit: cover;
        border: 4px solid #F2E8D1; background: #E8D3A5;
    }
    .profile-photo-fallback {
        width: 100px; height: 100px; border-radius: 50%; display: flex;
        align-items: center; justify-content: center; background: #E8D3A5;
        color: #203F63; font-size: 34px; font-weight: 800;
        border: 4px solid #F2E8D1;
    }
    .photo-help { color: #8491A4; font-size: 11px; margin-top: 7px; }
    .form-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 18px; }
    .form-group { min-width: 0; }
    .form-group.full { grid-column: 1 / -1; }
    .form-label { display: block; margin-bottom: 7px; color: #34445B; font-size: 11px; font-weight: 800; }
    .form-control {
        display: block; width: 100%; min-height: 43px; padding: 10px 12px;
        color: #253247; font-size: 12px; border: 1px solid #DDE4EC;
        border-radius: 9px; background: #fff; outline: none; transition: .2s;
    }
    .form-control:focus { border-color: #315C79; box-shadow: 0 0 0 3px rgba(49,92,121,.09); }
    textarea.form-control { min-height: 90px; resize: vertical; }
    .form-control[readonly] { background: #F5F7FA; color: #8491A4; cursor: not-allowed; }
    .field-error { color: #C03945; font-size: 10px; margin-top: 5px; }
    .form-actions { display: flex; justify-content: flex-end; gap: 10px; flex-wrap: wrap; }
    .btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        min-height: 41px; padding: 0 17px; border-radius: 9px;
        font-size: 11px; font-weight: 800; text-decoration: none; cursor: pointer;
        border: 1px solid transparent;
    }
    .btn-primary { color: #fff; background: #203F63; }
    .btn-primary:hover { background: #315C79; }
    .btn-secondary { color: #526176; background: #fff; border-color: #DDE4EC; }
    .btn-secondary:hover { background: #F5F7FA; }
    .readonly-note {
        padding: 12px 14px; margin-bottom: 18px; color: #526176;
        background: #F5F8FC; border: 1px solid #E2EAF2;
        border-radius: 9px; font-size: 11px; line-height: 1.6;
    }
    @media(max-width:640px) {
        .form-grid { grid-template-columns: 1fr; gap: 14px; }
        .profile-card-body { padding: 16px; }
        .profile-card-header { padding: 15px 16px; }
        .form-group.full { grid-column: auto; }
        .form-actions .btn { flex: 1; }
    }
</style>

<div class="profile-page">
    <div class="profile-heading">
        <h3>Perbarui Informasi Pribadi</h3>
        <p>Pastikan informasi profil kamu selalu benar dan terbaru.</p>
    </div>

    @if ($errors->any())
        <div class="sb-alert sb-alert-error">
            <strong>Periksa kembali data yang kamu masukkan.</strong>
        </div>
    @endif

    <form action="{{ route('siswa.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="profile-card">
            <div class="profile-card-header">
                <h4>Foto Profil</h4>
            </div>
            <div class="profile-card-body">
                <div class="profile-photo-area">
                    <div>
                        @if($photo)
                            <img src="{{ $photo }}" id="photoPreview" class="profile-photo" alt="Foto profil">
                        @else
                            <div class="profile-photo-fallback" id="photoFallback">
                                {{ strtoupper(substr($user->name ?? 'S', 0, 1)) }}
                            </div>
                            <img src="" id="photoPreview" class="profile-photo" alt="Pratinjau foto" style="display:none">
                        @endif
                    </div>

                    <div>
                        <label class="form-label" for="photo">Unggah Foto Baru</label>
                        <input type="file" name="photo" id="photo" class="form-control"
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <div class="photo-help">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                        @error('photo')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="profile-card">
            <div class="profile-card-header">
                <h4>Informasi Akun</h4>
            </div>
            <div class="profile-card-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $user->email) }}">
                        @error('email') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">NIPD</label>
                        <input type="text" class="form-control"
                               value="{{ $student->nipd ?? '-' }}" readonly>
                    </div>

                    <div class="form-group">
                        <label class="form-label">NIS</label>
                        <input type="text" class="form-control"
                               value="{{ $student->nis ?? '-' }}" readonly>
                    </div>

                    <div class="form-group">
                        <label class="form-label">NISN</label>
                        <input type="text" class="form-control"
                               value="{{ $student->nisn ?? '-' }}" readonly>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Kelas</label>
                        <input type="text" class="form-control"
                               value="{{ $student->class_name ?? '-' }}" readonly>
                    </div>
                </div>
            </div>
        </div>

        <div class="profile-card">
            <div class="profile-card-header">
                <h4>Data Pribadi</h4>
            </div>
            <div class="profile-card-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="birth_place" class="form-control"
                               value="{{ old('birth_place', $student->birth_place ?? '') }}">
                        @error('birth_place') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="birth_date" class="form-control"
                               value="{{ old('birth_date', isset($student->birth_date) ? \Illuminate\Support\Carbon::parse($student->birth_date)->format('Y-m-d') : '') }}">
                        @error('birth_date') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="gender" class="form-control">
                            <option value="">Pilih jenis kelamin</option>
                            <option value="L" @selected(old('gender', $student->gender ?? '') === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('gender', $student->gender ?? '') === 'P')>Perempuan</option>
                        </select>
                        @error('gender') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone', $student->phone ?? '') }}">
                        @error('phone') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group full">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" class="form-control">{{ old('address', $student->address ?? '') }}</textarea>
                        @error('address') <div class="field-error">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="profile-card">
            <div class="profile-card-header">
                <h4>Data Orang Tua / Wali</h4>
            </div>
            <div class="profile-card-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Nama Orang Tua / Wali</label>
                        <input type="text" name="parent_name" class="form-control"
                               value="{{ old('parent_name', $student->parent_name ?? '') }}">
                        @error('parent_name') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nomor Telepon Orang Tua / Wali</label>
                        <input type="text" name="parent_phone" class="form-control"
                               value="{{ old('parent_phone', $student->parent_phone ?? '') }}">
                        @error('parent_phone') <div class="field-error">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="readonly-note">
            NIPD, NIS, NISN, dan kelas merupakan data akademik yang dikelola sekolah.
            Jika terdapat kesalahan, silakan hubungi bagian administrasi sekolah.
        </div>

        <div class="form-actions">
            <a href="{{ route('siswa.profile.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('photo');
    const preview = document.getElementById('photoPreview');
    const fallback = document.getElementById('photoFallback');

    if (!input || !preview) return;

    input.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('Silakan pilih file gambar.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';

        if (fallback) fallback.style.display = 'none';
    });
});
</script>
@endsection
