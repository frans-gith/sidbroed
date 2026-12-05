
@extends('admin.layouts.app')

@section('title', 'Edit Kelas')

@section('content')
@include('admin.classes.partials.styles')

<div class="cl-page">
    <a href="{{ route('admin.classes.show', $classRoom) }}" class="cl-back"><i class="fas fa-arrow-left"></i> Kembali ke Detail Kelas</a>

    <div class="cl-head">
        <div>
            <h2>Edit Kelas {{ $classRoom->name }}</h2>
            <p>Perbarui informasi kelas, tingkat, wali kelas, dan kapasitas.</p>
        </div>
        <span class="cl-pill">ID Kelas: {{ $classRoom->id }}</span>
    </div>

    @if($errors->any())
        <div class="cl-alert cl-error">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul style="margin:7px 0 0;padding-left:18px">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.classes.update', $classRoom) }}">
        @csrf
        @method('PUT')

        <div class="cl-card">
            <div class="cl-card-head">
                <div><h3>Informasi Kelas</h3><p>Ubah informasi kelas yang sudah terdaftar.</p></div>
                <span class="cl-pill">Edit Data</span>
            </div>

            <div class="cl-card-body">
                <div class="cl-grid">
                    <div class="cl-field">
                        <label>Nama Kelas <span class="required">*</span></label>
                        <input class="cl-input" type="text" name="name" value="{{ old('name', $classRoom->name) }}" required maxlength="50">
                        @error('name')<div class="cl-invalid">{{ $message }}</div>@enderror
                    </div>

                    <div class="cl-field">
                        <label>Tingkat Kelas <span class="required">*</span></label>
                        <select class="cl-select" name="grade_level" required>
                            <option value="">Pilih tingkat kelas</option>
                            @foreach($gradeLevels as $level => $label)
                                <option value="{{ $level }}" @selected(old('grade_level', $classRoom->grade_level) == $level)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('grade_level')<div class="cl-invalid">{{ $message }}</div>@enderror
                    </div>

                    <div class="cl-field">
                        <label>Wali Kelas</label>
                        <select class="cl-select" name="homeroom_teacher_id">
                            <option value="">Belum ditentukan</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" @selected(old('homeroom_teacher_id', $classRoom->homeroom_teacher_id) == $teacher->id)>
                                    {{ $teacher->user->name ?? 'Guru #' . $teacher->id }}
                                </option>
                            @endforeach
                        </select>
                        @error('homeroom_teacher_id')<div class="cl-invalid">{{ $message }}</div>@enderror
                    </div>

                    <div class="cl-field">
                        <label>Kapasitas Siswa</label>
                        <input class="cl-input" type="number" name="capacity" min="1" max="100" value="{{ old('capacity', $classRoom->capacity) }}" placeholder="Contoh: 36">
                        <div class="cl-help">Kosongkan jika kapasitas tidak dibatasi.</div>
                        @error('capacity')<div class="cl-invalid">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="cl-field" style="margin-top:5px">
                    <label>Status Kelas</label>
                    <input type="hidden" name="is_active" value="0">
                    <label class="cl-check">
                        <input type="checkbox" name="is_active" value="1" @checked((string)old('is_active', (int)$classRoom->is_active) === '1')>
                        Kelas aktif dan dapat digunakan
                    </label>
                </div>

                <div class="cl-form-footer">
                    <a href="{{ route('admin.classes.show', $classRoom) }}" class="cl-btn cl-btn-light">Batal</a>
                    <button type="submit" class="cl-btn cl-btn-gold"><i class="fas fa-save"></i> Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
