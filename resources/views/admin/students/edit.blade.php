
@extends('admin.layouts.app')

@section('title', 'Edit Siswa')

@section('content')

<style>
    .student-form-page { color:#263449; }
    .form-heading { display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; margin-bottom:22px; }
    .form-heading h2 { color:#14243a; font-size:23px; font-weight:750; margin:0 0 5px; }
    .form-heading p { color:#8290a3; font-size:13px; margin:0; }
    .back-link { display:inline-flex; align-items:center; gap:8px; padding:10px 14px; border:1px solid #e5eaf0; border-radius:8px; color:#52647a; text-decoration:none; font-size:12px; font-weight:650; background:#fff; }
    .back-link:hover { background:#f7f9fc; color:#14243a; }
    .form-card { background:#fff; border:1px solid #e9edf2; border-radius:13px; overflow:hidden; margin-bottom:18px; }
    .form-card-header { padding:17px 21px; border-bottom:1px solid #edf0f4; }
    .form-card-header h3 { color:#14243a; font-size:14px; font-weight:750; margin:0 0 4px; }
    .form-card-header p { color:#8a97a7; font-size:11px; margin:0; }
    .form-card-body { padding:21px; }
    .form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:17px; }
    .form-group { min-width:0; }
    .form-group.full { grid-column:1/-1; }
    .form-group label { display:block; color:#40536b; font-size:12px; font-weight:700; margin-bottom:7px; }
    .form-group label .required { color:#d34d4d; }
    .form-control { width:100%; min-height:42px; border:1px solid #e2e8ef; border-radius:8px; padding:10px 12px; color:#263449; background:#fff; font-size:12px; outline:none; transition:.2s; }
    textarea.form-control { min-height:90px; resize:vertical; }
    .form-control:focus { border-color:#c9a45c; box-shadow:0 0 0 3px rgba(201,164,92,.10); }
    .form-hint { display:block; color:#97a2b0; font-size:10px; margin-top:6px; }
    .field-error { color:#d34d4d; font-size:11px; margin-top:5px; }
    .form-actions { display:flex; justify-content:flex-end; gap:9px; flex-wrap:wrap; padding:17px 21px; border-top:1px solid #edf0f4; }
    .btn-submit { border:0; background:#14243a; color:#fff; border-radius:8px; padding:11px 18px; font-size:12px; font-weight:700; cursor:pointer; }
    .btn-submit:hover { background:#203955; }
    .btn-cancel { background:#fff; border:1px solid #e2e8ef; color:#64748b; border-radius:8px; padding:10px 16px; text-decoration:none; font-size:12px; font-weight:650; }
    .info-note { background:#f4f7fb; border:1px solid #e6edf5; border-radius:8px; padding:12px 14px; color:#65758a; font-size:11px; line-height:1.6; margin-bottom:18px; }
    .status-option { display:flex; align-items:center; gap:9px; font-size:12px; font-weight:700; color:#40536b; }
    .status-option input { width:16px; height:16px; accent-color:#14243a; }
    .alert-validation { background:#fff1f1; border:1px solid #ffd1d1; color:#b42323; border-radius:9px; padding:14px 18px; margin-bottom:18px; font-size:12px; }
    .alert-validation ul { padding-left:20px; margin:8px 0 0; }
    .alert-validation li { margin-bottom:4px; }

    @media(max-width:650px) {
        .form-grid { grid-template-columns:1fr; }
        .form-group.full { grid-column:auto; }
        .form-card-body { padding:16px; }
        .form-heading h2 { font-size:20px; }
    }
</style>

<div class="student-form-page">

    <div class="form-heading">
        <div>
            <h2>Edit Data Siswa</h2>
            <p>Perbarui identitas, informasi akademik, dan akun siswa.</p>
        </div>

        <a href="{{ route('admin.students.show', $student) }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Detail
        </a>
    </div>

    <div class="info-note">
        <i class="fas fa-info-circle"></i>
        Username login siswa mengikuti NIPD. Jika password tidak ingin diubah, biarkan kolom password kosong.
    </div>

    {{-- PESAN VALIDASI --}}
    @if($errors->any())
        <div class="alert-validation">
            <strong>
                <i class="fas fa-exclamation-circle me-1"></i>
                Periksa kembali data yang dimasukkan:
            </strong>

            <ul>
                @foreach($errors->messages() as $field => $messages)
                    @foreach($messages as $message)
                        <li>
                            <strong>{{ ucfirst(str_replace('_', ' ', $field)) }}:</strong>
                            {{ $message }}
                        </li>
                    @endforeach
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- IDENTITAS SISWA --}}
        <div class="form-card">
            <div class="form-card-header">
                <h3><i class="fas fa-user-graduate me-2"></i> Identitas Siswa</h3>
                <p>Informasi utama siswa.</p>
            </div>

            <div class="form-card-body">
                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Lengkap <span class="required">*</span></label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', optional($student->user)->name) }}"
                            required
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
                            class="form-control"
                            value="{{ old('email', optional($student->user)->email) }}"
                        >
                        @error('email')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>NIPD <span class="required">*</span></label>
                        <input
                            type="text"
                            id="nipd"
                            name="nipd"
                            class="form-control"
                            value="{{ old('nipd', $student->nipd) }}"
                            required
                        >
                        <span class="form-hint">NIPD digunakan sebagai username login.</span>
                        @error('nipd')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- USERNAME WAJIB DIKIRIM KE CONTROLLER --}}
                    <input
                        type="hidden"
                        id="username"
                        name="username"
                        value="{{ old('username', old('nipd', $student->nipd)) }}"
                    >

                   

                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="gender" class="form-control">
                            <option value="">Pilih jenis kelamin</option>
                            <option value="L" {{ old('gender', $student->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('gender', $student->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('gender')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input
                            type="text"
                            name="birth_place"
                            class="form-control"
                            value="{{ old('birth_place', $student->birth_place) }}"
                        >
                        @error('birth_place')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input
                            type="date"
                            name="birth_date"
                            class="form-control"
                            value="{{ old('birth_date', $student->birth_date ? \Illuminate\Support\Carbon::parse($student->birth_date)->format('Y-m-d') : '') }}"
                        >
                        @error('birth_date')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nomor Telepon Siswa</label>
                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="{{ old('phone', $student->phone) }}"
                        >
                        @error('phone')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group full">
                        <label>Alamat</label>
                        <textarea name="address" class="form-control" rows="3">{{ old('address', $student->address) }}</textarea>
                        @error('address')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- DATA AKADEMIK --}}
        <div class="form-card">
            <div class="form-card-header">
                <h3><i class="fas fa-school me-2"></i> Data Akademik</h3>
                <p>Perbarui penempatan kelas dan tahun akademik.</p>
            </div>

            <div class="form-card-body">
                <div class="form-grid">

                    <div class="form-group">
                        <label>Kelas <span class="required">*</span></label>
                        <select name="class_room_id" class="form-control" required>
                            <option value="">Pilih kelas</option>

                            @foreach($classes as $class)
                                <option
                                    value="{{ $class->id }}"
                                    {{ old('class_room_id', $student->class_room_id) == $class->id ? 'selected' : '' }}
                                >
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('class_room_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Tahun Akademik <span class="required">*</span></label>
                        <select name="academic_year_id" class="form-control" required>
                            <option value="">Pilih tahun akademik</option>

                            @foreach($academicYears as $year)
                                <option
                                    value="{{ $year->id }}"
                                    {{ old('academic_year_id', $student->academic_year_id) == $year->id ? 'selected' : '' }}
                                >
                                    {{ $year->name }}
                                    {{ !empty($year->is_active) ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('academic_year_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- DATA ORANG TUA / WALI --}}
        <div class="form-card">
            <div class="form-card-header">
                <h3><i class="fas fa-users me-2"></i> Data Orang Tua / Wali</h3>
                <p>Informasi kontak orang tua atau wali siswa.</p>
            </div>

            <div class="form-card-body">
                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Orang Tua / Wali</label>
                        <input
                            type="text"
                            name="parent_name"
                            class="form-control"
                            value="{{ old('parent_name', $student->parent_name) }}"
                        >
                        @error('parent_name')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nomor Telepon Orang Tua / Wali</label>
                        <input
                            type="text"
                            name="parent_phone"
                            class="form-control"
                            value="{{ old('parent_phone', $student->parent_phone) }}"
                        >
                        @error('parent_phone')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- PENGATURAN AKUN --}}
        <div class="form-card">
            <div class="form-card-header">
                <h3><i class="fas fa-lock me-2"></i> Pengaturan Akun</h3>
                <p>Ubah password atau status akun siswa.</p>
            </div>

            <div class="form-card-body">
                <div class="form-grid">

                    <div class="form-group">
                        <label>Password Baru</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            autocomplete="new-password"
                        >
                        <span class="form-hint">Kosongkan jika tidak ingin mengganti password.</span>
                        @error('password')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            autocomplete="new-password"
                        >
                    </div>

                    <div class="form-group full">
                        <label class="status-option">

                            <input
                                type="hidden"
                                name="is_active"
                                value="0"
                            >

                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                {{ (string) old('is_active', optional($student->user)->is_active ?? 0) === '1' ? 'checked' : '' }}
                            >

                            Akun siswa aktif
                        </label>

                        <span class="form-hint">
                            Hilangkan centang untuk menonaktifkan akun siswa.
                        </span>

                        @error('is_active')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.students.show', $student) }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </div>

    </form>
</div>

{{-- SINKRONISASI NIPD DENGAN USERNAME --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const nipdInput = document.getElementById('nipd');
    const usernameInput = document.getElementById('username');

    if (nipdInput && usernameInput) {
        nipdInput.addEventListener('input', function () {
            usernameInput.value = this.value;
        });
    }
});
</script>

@endsection
