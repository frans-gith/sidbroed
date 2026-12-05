
@extends('admin.layouts.app')

@section('title', 'Tambah Mata Pelajaran')

@section('content')
@include('admin.subjects.partials.styles')

<div class="sb-page">
    <a href="{{ route('admin.subjects.index') }}" class="sb-back">
        <i class="fas fa-arrow-left"></i> Kembali ke Data Mata Pelajaran
    </a>

    <div class="sb-head">
        <div>
            <span class="sb-eyebrow">MASTER DATA</span>
            <h1>Tambah Mata Pelajaran</h1>
            <p>Tambahkan mata pelajaran sekaligus tentukan guru pengampunya.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="sb-alert sb-alert-danger">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.subjects.store') }}" method="POST">
        @csrf

        <div class="sb-card">
            <div class="sb-card-head">
                <div class="sb-icon"><i class="fas fa-book"></i></div>
                <div>
                    <h3>Informasi Mata Pelajaran</h3>
                    <p>Masukkan identitas mata pelajaran.</p>
                </div>
            </div>

            <div class="sb-card-body">
                <div class="sb-grid">
                    <div class="sb-field">
                        <label>Kode Mata Pelajaran <span class="sb-required">*</span></label>
                        <input
                            type="text"
                            name="code"
                            class="sb-input"
                            value="{{ old('code') }}"
                            placeholder="Contoh: MAT"
                            required
                        >
                        @error('code') <small class="sb-invalid">{{ $message }}</small> @enderror
                    </div>

                    <div class="sb-field">
                        <label>Nama Mata Pelajaran <span class="sb-required">*</span></label>
                        <input
                            type="text"
                            name="name"
                            class="sb-input"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Matematika"
                            required
                        >
                        @error('name') <small class="sb-invalid">{{ $message }}</small> @enderror
                    </div>

                    <div class="sb-field sb-full">
                        <label>Deskripsi</label>
                        <textarea
                            name="description"
                            class="sb-textarea"
                            rows="4"
                            placeholder="Deskripsi mata pelajaran (opsional)"
                        >{{ old('description') }}</textarea>
                    </div>

                    <div class="sb-field sb-full">
                        <label class="sb-check">
                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                {{ old('is_active', '1') ? 'checked' : '' }}
                            >
                            <span>Aktifkan mata pelajaran</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="sb-card">
            <div class="sb-card-head">
                <div class="sb-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                <div>
                    <h3>Guru Pengampu</h3>
                    <p>Bagian ini opsional. Kamu juga bisa menambahkan pengampu setelah mata pelajaran dibuat.</p>
                </div>
            </div>

            <div class="sb-card-body">
                <div class="sb-grid">
                    <div class="sb-field">
                        <label>Guru Pengampu</label>
                        <select name="teacher_id" class="sb-select">
                            <option value="">Pilih guru</option>
                            @foreach ($teachers as $teacher)
                                <option
                                    value="{{ $teacher->id }}"
                                    {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}
                                >
                                    {{ $teacher->user->name ?? 'Guru #' . $teacher->id }}
                                </option>
                            @endforeach
                        </select>
                        @error('teacher_id') <small class="sb-invalid">{{ $message }}</small> @enderror
                    </div>

                    <div class="sb-field">
                        <label>Kelas</label>
                        <select name="class_room_id" class="sb-select">
                            <option value="">Pilih kelas</option>
                            @foreach ($classes as $class)
                                <option
                                    value="{{ $class->id }}"
                                    {{ old('class_room_id') == $class->id ? 'selected' : '' }}
                                >
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('class_room_id') <small class="sb-invalid">{{ $message }}</small> @enderror
                    </div>

                    <div class="sb-field">
                        <label>Tahun Akademik</label>
                        <select name="academic_year_id" class="sb-select">
                            <option value="">Pilih tahun akademik</option>
                            @foreach ($academicYears as $year)
                                <option
                                    value="{{ $year->id }}"
                                    {{ old('academic_year_id') == $year->id ? 'selected' : '' }}
                                >
                                    {{ $year->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('academic_year_id') <small class="sb-invalid">{{ $message }}</small> @enderror
                    </div>

                    <div class="sb-field">
                        <label>Semester</label>
                        <select name="semester_id" class="sb-select">
                            <option value="">Pilih semester (opsional)</option>
                            @foreach ($semesters as $semester)
                                <option
                                    value="{{ $semester->id }}"
                                    {{ old('semester_id') == $semester->id ? 'selected' : '' }}
                                >
                                    {{ $semester->name ?? ('Semester ' . $semester->semester_number) }}
                                    @if ($semester->academicYear)
                                        - {{ $semester->academicYear->name }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('semester_id') <small class="sb-invalid">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="sb-help">
                    <i class="fas fa-info-circle"></i>
                    Jika guru pengampu dipilih, kelas dan tahun akademik juga wajib dipilih.
                </div>
            </div>
        </div>

        <div class="sb-form-footer">
            <a href="{{ route('admin.subjects.index') }}" class="sb-btn sb-btn-light">Batal</a>
            <button type="submit" class="sb-btn sb-btn-primary">
                <i class="fas fa-save"></i> Simpan Mata Pelajaran
            </button>
        </div>
    </form>
</div>
@endsection
