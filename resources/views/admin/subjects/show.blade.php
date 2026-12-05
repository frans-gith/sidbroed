
@extends('admin.layouts.app')

@section('title', 'Detail Mata Pelajaran')

@section('content')
@include('admin.subjects.partials.styles')

<div class="sb-page">

    {{-- NAVIGASI --}}
    <a href="{{ route('admin.subjects.index') }}" class="sb-back">
        <i class="fas fa-arrow-left"></i> Kembali ke Data Mata Pelajaran
    </a>

    {{-- HEADER --}}
    <div class="sb-head">
        <div>
            <h2>{{ $subject->name }}</h2>
            <p>Detail mata pelajaran dan pengelolaan guru pengampu.</p>
        </div>

        <div class="sb-actions">
            <a href="{{ route('admin.subjects.edit', $subject) }}" class="sb-btn sb-btn-gold">
                <i class="fas fa-pen"></i> Edit Mata Pelajaran
            </a>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="sb-alert sb-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="sb-alert sb-error">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="sb-alert sb-error">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul style="margin:7px 0 0;padding-left:18px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="sb-stat-grid">

        <div class="sb-stat">
            <div class="sb-stat-icon">
                <i class="fas fa-book"></i>
            </div>
            <div>
                <div class="sb-stat-label">Mata Pelajaran</div>
                <div class="sb-stat-value" style="font-size:17px">
                    {{ $subject->name }}
                </div>
            </div>
        </div>

        <div class="sb-stat">
            <div class="sb-stat-icon green">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div>
                <div class="sb-stat-label">Jumlah Penugasan</div>
                <div class="sb-stat-value">
                    {{ $subject->teacherSubjects->count() }}
                </div>
            </div>
        </div>

        <div class="sb-stat">
            <div class="sb-stat-icon gold">
                <i class="fas fa-barcode"></i>
            </div>
            <div>
                <div class="sb-stat-label">Kode Mata Pelajaran</div>
                <div class="sb-stat-value">
                    {{ $subject->code }}
                </div>
            </div>
        </div>

    </div>

    {{-- INFORMASI MATA PELAJARAN --}}
    <div class="sb-card">

        <div class="sb-card-head">
            <div>
                <h3>Informasi Mata Pelajaran</h3>
                <p>Identitas dan status mata pelajaran.</p>
            </div>

            @if($subject->is_active)
                <span class="sb-pill sb-pill-green">Aktif</span>
            @else
                <span class="sb-pill sb-pill-red">Nonaktif</span>
            @endif
        </div>

        <div class="sb-card-body">

            <div class="sb-info-grid">

                <div class="sb-info">
                    <div class="sb-info-label">Kode Mata Pelajaran</div>
                    <div class="sb-info-value">
                        {{ $subject->code }}
                    </div>
                </div>

                <div class="sb-info">
                    <div class="sb-info-label">Nama Mata Pelajaran</div>
                    <div class="sb-info-value">
                        {{ $subject->name }}
                    </div>
                </div>

                <div class="sb-info">
                    <div class="sb-info-label">Status</div>
                    <div class="sb-info-value">
                        {{ $subject->is_active ? 'Aktif' : 'Nonaktif' }}
                    </div>
                </div>

                <div class="sb-info">
                    <div class="sb-info-label">Jumlah Penugasan Guru</div>
                    <div class="sb-info-value">
                        {{ $subject->teacherSubjects->count() }} penugasan
                    </div>
                </div>

            </div>

            <div class="sb-info" style="margin-top:13px">
                <div class="sb-info-label">Deskripsi / Keterangan</div>
                <div class="sb-info-value" style="font-weight:500;line-height:1.7">
                    {{ $subject->description ?: 'Belum ada deskripsi mata pelajaran.' }}
                </div>
            </div>

            {{-- AKTIFKAN / NONAKTIFKAN MATA PELAJARAN --}}
            <div style="display:flex;justify-content:flex-end;margin-top:17px">

                <form
                    action="{{ route('admin.subjects.toggle-status', ['subject' => $subject->id]) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin mengubah status mata pelajaran ini?')"
                >
                    @csrf
                    @method('PATCH')

                    <button
                        type="submit"
                        class="sb-btn {{ $subject->is_active ? 'sb-btn-danger' : 'sb-btn-gold' }}"
                    >
                        <i class="fas fa-power-off"></i>

                        {{ $subject->is_active
                            ? 'Nonaktifkan Mata Pelajaran'
                            : 'Aktifkan Mata Pelajaran' }}
                    </button>

                </form>

            </div>

        </div>
    </div>

    {{-- FORM TAMBAH GURU PENGAMPU --}}
    <div class="sb-card">

        <div class="sb-card-head">
            <div>
                <h3>
                    <i class="fas fa-user-plus" style="color:#d6aa59;margin-right:6px"></i>
                    Tetapkan Guru Pengampu
                </h3>
                <p>
                    Tentukan guru, kelas, tahun akademik, dan semester
                    untuk mata pelajaran ini.
                </p>
            </div>
        </div>

        <div class="sb-card-body">

            @if(!$subject->is_active)

                <div class="sb-alert sb-error">
                    Mata pelajaran sedang nonaktif. Aktifkan terlebih dahulu
                    sebelum menetapkan pengampu.
                </div>

            @else

                <form
                    method="POST"
                    action="{{ route('admin.subjects.assign-teacher', $subject) }}"
                >
                    @csrf

                    <div class="sb-grid">

                        {{-- GURU --}}
                        <div class="sb-field">
                            <label for="teacher_id">
                                Guru Pengampu <span class="sb-required">*</span>
                            </label>

                            <select
                                name="teacher_id"
                                id="teacher_id"
                                class="sb-select"
                                required
                            >
                                <option value="">Pilih guru</option>

                                @foreach($teachers as $teacher)
                                    <option
                                        value="{{ $teacher->id }}"
                                        @selected(old('teacher_id') == $teacher->id)
                                    >
                                        {{ $teacher->user->name ?? 'Guru #' . $teacher->id }}
                                    </option>
                                @endforeach

                            </select>

                            @error('teacher_id')
                                <div class="sb-invalid">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- KELAS --}}
                        <div class="sb-field">
                            <label for="class_room_id">
                                Kelas <span class="sb-required">*</span>
                            </label>

                            <select
                                name="class_room_id"
                                id="class_room_id"
                                class="sb-select"
                                required
                            >
                                <option value="">Pilih kelas</option>

                                @foreach($classes as $class)
                                    <option
                                        value="{{ $class->id }}"
                                        @selected(old('class_room_id') == $class->id)
                                    >
                                        {{ $class->name }} — Tingkat {{ $class->grade_level }}
                                    </option>
                                @endforeach

                            </select>

                            @error('class_room_id')
                                <div class="sb-invalid">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- TAHUN AKADEMIK --}}
                        <div class="sb-field">
                            <label for="academic_year_id">
                                Tahun Akademik <span class="sb-required">*</span>
                            </label>

                            <select
                                name="academic_year_id"
                                id="academic_year_id"
                                class="sb-select"
                                required
                            >
                                <option value="">Pilih tahun akademik</option>

                                @foreach($academicYears as $year)
                                    <option
                                        value="{{ $year->id }}"
                                        @selected(old('academic_year_id') == $year->id)
                                    >
                                        {{ $year->name }}{{ $year->is_active ? ' (Aktif)' : '' }}
                                    </option>
                                @endforeach

                            </select>

                            @error('academic_year_id')
                                <div class="sb-invalid">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- SEMESTER --}}
                        <div class="sb-field">
                            <label for="semester_id">Semester</label>

                            <select
                                name="semester_id"
                                id="semester_id"
                                class="sb-select"
                            >
                                <option value="">Tanpa semester khusus</option>

                                @foreach($semesters as $semester)
                                    <option
                                        value="{{ $semester->id }}"
                                        @selected(old('semester_id') == $semester->id)
                                    >
                                        {{ $semester->name ?? ('Semester ' . $semester->semester_number) }}

                                        @if($semester->academicYear)
                                            — {{ $semester->academicYear->name }}
                                        @endif
                                    </option>
                                @endforeach

                            </select>

                            <div class="sb-help">
                                Semester bersifat opsional.
                            </div>

                            @error('semester_id')
                                <div class="sb-invalid">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="sb-form-footer">
                        <button type="submit" class="sb-btn sb-btn-gold">
                            <i class="fas fa-user-plus"></i>
                            Simpan Guru Pengampu
                        </button>
                    </div>

                </form>

            @endif

        </div>
    </div>

    {{-- DAFTAR GURU PENGAMPU --}}
    <div class="sb-card">

        <div class="sb-card-head">
            <div>
                <h3>Daftar Guru Pengampu</h3>
                <p>
                    Guru yang telah ditetapkan untuk mengajar
                    mata pelajaran ini.
                </p>
            </div>

            <span class="sb-pill">
                {{ $subject->teacherSubjects->count() }} Penugasan
            </span>
        </div>

        <div class="sb-table-wrap">

            <table class="sb-table">

                <thead>
                    <tr>
                        <th style="padding-left:20px">No.</th>
                        <th>Nama Guru</th>
                        <th>Kelas</th>
                        <th>Tahun Akademik</th>
                        <th>Semester</th>
                        <th style="text-align:right;padding-right:20px">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($subject->teacherSubjects as $assignment)

                        <tr>

                            <td style="padding-left:20px">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <span class="sb-name">
                                    {{ $assignment->teacher?->user?->name ?? 'Guru tidak ditemukan' }}
                                </span>

                                <span class="sb-muted">
                                    ID Guru: {{ $assignment->teacher_id }}
                                </span>
                            </td>

                            <td>
                                <span class="sb-pill">
                                    {{ $assignment->classRoom?->name ?? 'Kelas tidak ditemukan' }}
                                </span>
                            </td>

                            <td>
                                {{ $assignment->academicYear?->name ?? '—' }}
                            </td>

                            <td>
                                @if($assignment->semester)
                                    {{ $assignment->semester->name ?? ('Semester ' . $assignment->semester->semester_number) }}
                                @else
                                    <span class="sb-muted">
                                        Tidak ditentukan
                                    </span>
                                @endif
                            </td>

                            <td style="padding-right:20px;text-align:right">

                                <form
                                    method="POST"
                                    action="{{ route('admin.subjects.remove-teacher', [$subject, $assignment]) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus penugasan guru pengampu ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="sb-btn sb-btn-danger">
                                        <i class="fas fa-trash"></i>
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="sb-empty">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <strong>Belum ada guru pengampu</strong>
                                <span>
                                    Gunakan formulir di atas untuk menetapkan
                                    guru pengampu.
                                </span>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    {{-- TOMBOL BAGIAN BAWAH --}}
    <div class="sb-form-footer">

        <a href="{{ route('admin.subjects.index') }}" class="sb-btn sb-btn-light">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <a href="{{ route('admin.subjects.edit', $subject) }}" class="sb-btn sb-btn-gold">
            <i class="fas fa-pen"></i>
            Edit Mata Pelajaran
        </a>

    </div>

</div>
@endsection
