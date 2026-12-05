
@extends('admin.layouts.app')

@section('title', 'Tambah Kelas')

@section('content')
@include('admin.classes.partials.styles')

<div class="cl-page">
    <a href="{{ route('admin.classes.index') }}" class="cl-back"><i class="fas fa-arrow-left"></i> Kembali ke Data Kelas</a>

    <div class="cl-head">
        <div>
            <h2>Tambah Kelas</h2>
            <p>Tambahkan data kelas baru ke dalam sistem akademik.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="cl-alert cl-error">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul style="margin:7px 0 0;padding-left:18px">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.classes.store') }}">
        @csrf

        <div class="cl-card">
            <div class="cl-card-head">
                <div><h3>Informasi Kelas</h3><p>Lengkapi informasi dasar kelas.</p></div>
                <span class="cl-pill">Data Baru</span>
            </div>

            <div class="cl-card-body">
                <div class="cl-grid">
                    <div class="cl-field">
                        <label>Nama Kelas <span class="required">*</span></label>
                        <input class="cl-input" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: X A" required maxlength="50">
                        @error('name')<div class="cl-invalid">{{ $message }}</div>@enderror
                    </div>

                    <div class="cl-field">
                        <label>Tingkat Kelas <span class="required">*</span></label>
                        <select class="cl-select" name="grade_level" required>
                            <option value="">Pilih tingkat kelas</option>
                            @foreach($gradeLevels as $level => $label)
                                <option value="{{ $level }}" @selected(old('grade_level') == $level)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('grade_level')<div class="cl-invalid">{{ $message }}</div>@enderror
                    </div>

                    <div class="cl-field">
                        <label>Wali Kelas</label>
                        <select class="cl-select" name="homeroom_teacher_id">
                            <option value="">Belum ditentukan</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" @selected(old('homeroom_teacher_id') == $teacher->id)>
                                    {{ $teacher->user->name ?? 'Guru #' . $teacher->id }}
                                </option>
                            @endforeach
                        </select>
                        @error('homeroom_teacher_id')<div class="cl-invalid">{{ $message }}</div>@enderror
                    </div>

                    <div class="cl-field">
                        <label>Kapasitas Siswa</label>
                        <input class="cl-input" type="number" name="capacity" min="1" max="100" value="{{ old('capacity') }}" placeholder="Contoh: 36">
                        <div class="cl-help">Kosongkan jika kapasitas kelas tidak dibatasi.</div>
                        @error('capacity')<div class="cl-invalid">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="cl-field" style="margin-top:5px">
                    <label>Status Kelas</label>
                    <input type="hidden" name="is_active" value="0">
                    <label class="cl-check">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', '1') == '1')>
                        Aktifkan kelas setelah disimpan
                    </label>
                </div>

                <div class="cl-form-footer">
                    <a href="{{ route('admin.classes.index') }}" class="cl-btn cl-btn-light">Batal</a>
                    <button type="submit" class="cl-btn cl-btn-gold"><i class="fas fa-save"></i> Simpan Kelas</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
