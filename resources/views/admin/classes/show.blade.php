
@extends('admin.layouts.app')

@section('title', 'Detail Kelas')

@section('content')
@include('admin.classes.partials.styles')

<div class="cl-page">
    <a href="{{ route('admin.classes.index') }}" class="cl-back"><i class="fas fa-arrow-left"></i> Kembali ke Data Kelas</a>

    <div class="cl-head">
        <div>
            <h2>Detail Kelas {{ $classRoom->name }}</h2>
            <p>Informasi lengkap kelas dan data akademik anggotanya.</p>
        </div>
        <div class="cl-actions">
            <a href="{{ route('admin.classes.edit', $classRoom) }}" class="cl-btn cl-btn-gold"><i class="fas fa-pen"></i> Edit Kelas</a>
            <a href="{{ route('admin.classes.members', $classRoom) }}" class="cl-btn"><i class="fas fa-users"></i> Kelola Anggota</a>
        </div>
    </div>

    @if(session('success'))
        <div class="cl-alert cl-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif

    <div class="cl-stat-grid">
        <div class="cl-stat">
            <div class="cl-stat-icon"><i class="fas fa-school"></i></div>
            <div><div class="cl-stat-label">Nama Kelas</div><div class="cl-stat-value">{{ $classRoom->name }}</div></div>
        </div>
        <div class="cl-stat">
            <div class="cl-stat-icon green"><i class="fas fa-users"></i></div>
            <div><div class="cl-stat-label">Jumlah Siswa</div><div class="cl-stat-value">{{ $classRoom->students->count() }}</div></div>
        </div>
        <div class="cl-stat">
            <div class="cl-stat-icon gold"><i class="fas fa-chair"></i></div>
            <div><div class="cl-stat-label">Kapasitas</div><div class="cl-stat-value">{{ $classRoom->capacity ?? '—' }}</div></div>
        </div>
    </div>

    <div class="cl-card">
        <div class="cl-card-head">
            <div><h3>Informasi Kelas</h3><p>Identitas dan pengaturan kelas.</p></div>
            @if($classRoom->is_active)
                <span class="cl-pill cl-pill-green">Aktif</span>
            @else
                <span class="cl-pill cl-pill-red">Nonaktif</span>
            @endif
        </div>

        <div class="cl-card-body">
            <div class="cl-info-grid">
                <div class="cl-info">
                    <div class="cl-info-label">Nama Kelas</div>
                    <div class="cl-info-value">{{ $classRoom->name }}</div>
                </div>
                <div class="cl-info">
                    <div class="cl-info-label">Tingkat Kelas</div>
                    <div class="cl-info-value">Kelas {{ $classRoom->grade_level }}</div>
                </div>
                <div class="cl-info">
                    <div class="cl-info-label">Wali Kelas</div>
                    <div class="cl-info-value">{{ $classRoom->homeroomTeacher?->user?->name ?? 'Belum ditentukan' }}</div>
                </div>
                <div class="cl-info">
                    <div class="cl-info-label">Kapasitas</div>
                    <div class="cl-info-value">{{ $classRoom->capacity ? $classRoom->capacity . ' siswa' : 'Tidak dibatasi' }}</div>
                </div>
                <div class="cl-info">
                    <div class="cl-info-label">Jumlah Anggota</div>
                    <div class="cl-info-value">{{ $classRoom->students->count() }} siswa</div>
                </div>
                <div class="cl-info">
                    <div class="cl-info-label">Status Kelas</div>
                    <div class="cl-info-value">{{ $classRoom->is_active ? 'Aktif' : 'Nonaktif' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="cl-card">
        <div class="cl-card-head">
            <div><h3>Anggota Kelas</h3><p>Daftar siswa yang terdaftar di kelas ini.</p></div>
            <a href="{{ route('admin.classes.members', $classRoom) }}" class="cl-btn cl-btn-gold"><i class="fas fa-user-plus"></i> Kelola Siswa</a>
        </div>

        <div class="cl-table-wrap">
            <table class="cl-table">
                <thead>
                    <tr><th style="padding-left:20px">No.</th><th>Nama Siswa</th><th>NIPD</th><th>NISN</th><th>Tahun Akademik</th></tr>
                </thead>
                <tbody>
                    @forelse($classRoom->students as $student)
                        <tr>
                            <td style="padding-left:20px">{{ $loop->iteration }}</td>
                            <td><span class="cl-name">{{ $student->user->name ?? '—' }}</span></td>
                            <td>{{ $student->nipd ?? '—' }}</td>
                            <td>{{ $student->nisn ?? '—' }}</td>
                            <td>{{ $student->academicYear->name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="cl-empty">
                            <i class="fas fa-users"></i>
                            <strong>Belum ada siswa</strong>
                            <span>Tambahkan siswa melalui tombol Kelola Siswa.</span>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="cl-card">
        <div class="cl-card-head">
            <div><h3>Pengampu Mata Pelajaran</h3><p>Guru dan mata pelajaran yang ditugaskan pada kelas ini.</p></div>
            <span class="cl-pill">{{ $classRoom->teacherAssignments->count() }} Penugasan</span>
        </div>

        <div class="cl-table-wrap">
            <table class="cl-table">
                <thead>
                    <tr><th style="padding-left:20px">No.</th><th>Nama Guru</th><th>Mata Pelajaran</th></tr>
                </thead>
                <tbody>
                    @forelse($classRoom->teacherAssignments as $assignment)
                        <tr>
                            <td style="padding-left:20px">{{ $loop->iteration }}</td>
                            <td><span class="cl-name">{{ $assignment->teacher?->user?->name ?? '—' }}</span></td>
                            <td>{{ $assignment->subject?->name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="cl-empty">
                            <i class="fas fa-book-open"></i>
                            <strong>Belum ada pengampu mata pelajaran</strong>
                            <span>Belum terdapat penugasan guru untuk kelas ini.</span>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="cl-form-footer">
        <a href="{{ route('admin.classes.index') }}" class="cl-btn cl-btn-light"><i class="fas fa-arrow-left"></i> Kembali</a>
        <a href="{{ route('admin.classes.edit', $classRoom) }}" class="cl-btn cl-btn-gold"><i class="fas fa-pen"></i> Edit Kelas</a>
    </div>
</div>
@endsection
