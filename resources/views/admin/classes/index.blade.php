
@extends('admin.layouts.app')

@section('title', 'Data Kelas')

@section('content')
@include('admin.classes.partials.styles')

<div class="cl-page">
    <div class="cl-head">
        <div>
            <h2>Data Kelas</h2>
            <p>Kelola data kelas, tingkat, wali kelas, dan anggota kelas.</p>
        </div>
        <a href="{{ route('admin.classes.create') }}" class="cl-btn cl-btn-gold">
            <i class="fas fa-plus"></i> Tambah Kelas
        </a>
    </div>

    @if(session('success'))
        <div class="cl-alert cl-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="cl-alert cl-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif

    <div class="cl-stat-grid">
        <div class="cl-stat">
            <div class="cl-stat-icon"><i class="fas fa-school"></i></div>
            <div><div class="cl-stat-label">Total Kelas</div><div class="cl-stat-value">{{ $classes->total() }}</div></div>
        </div>
        <div class="cl-stat">
            <div class="cl-stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div><div class="cl-stat-label">Kelas Aktif</div><div class="cl-stat-value">{{ \App\Models\ClassRoom::where('is_active', true)->count() }}</div></div>
        </div>
        <div class="cl-stat">
            <div class="cl-stat-icon gold"><i class="fas fa-users"></i></div>
            <div><div class="cl-stat-label">Siswa Terdaftar di Kelas</div><div class="cl-stat-value">{{ \App\Models\Student::whereNotNull('class_room_id')->count() }}</div></div>
        </div>
    </div>

    <div class="cl-card">
        <div class="cl-card-body">
            <form method="GET" action="{{ route('admin.classes.index') }}">
                <div class="cl-grid" style="grid-template-columns:2fr 1fr 1fr auto;align-items:end">
                    <div class="cl-field" style="margin:0">
                        <label for="search">Cari Nama Kelas</label>
                        <input class="cl-input" type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Contoh: X A, XI B, XII C">
                    </div>
                    <div class="cl-field" style="margin:0">
                        <label for="grade_level">Tingkat</label>
                        <select class="cl-select" name="grade_level" id="grade_level">
                            <option value="">Semua Tingkat</option>
                            @foreach($gradeLevels as $level => $label)
                                <option value="{{ $level }}" @selected((string)request('grade_level') === (string)$level)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cl-field" style="margin:0">
                        <label for="status">Status</label>
                        <select class="cl-select" name="status" id="status">
                            <option value="">Semua Status</option>
                            <option value="active" @selected(request('status') === 'active')>Aktif</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                        </select>
                    </div>
                    <div style="display:flex;gap:7px">
                        <button class="cl-btn" type="submit"><i class="fas fa-search"></i> Cari</button>
                        <a class="cl-btn cl-btn-light" href="{{ route('admin.classes.index') }}" title="Reset"><i class="fas fa-rotate-left"></i></a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="cl-card">
        <div class="cl-card-head">
            <div><h3>Daftar Kelas</h3><p>Data seluruh kelas yang terdaftar dalam sistem.</p></div>
            <span class="cl-pill">{{ $classes->total() }} Kelas</span>
        </div>

        <div class="cl-table-wrap">
            <table class="cl-table">
                <thead>
                    <tr>
                        <th style="padding-left:20px">No.</th>
                        <th>Nama Kelas</th>
                        <th>Tingkat</th>
                        <th>Wali Kelas</th>
                        <th>Jumlah Siswa</th>
                        <th>Status</th>
                        <th style="text-align:right;padding-right:20px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classes as $class)
                        <tr>
                            <td style="padding-left:20px">{{ $classes->firstItem() + $loop->index }}</td>
                            <td>
                                <span class="cl-name">{{ $class->name }}</span>
                                <span class="cl-muted">ID: {{ $class->id }}</span>
                            </td>
                            <td><span class="cl-pill">Kelas {{ $class->grade_level }}</span></td>
                            <td>{{ $class->homeroomTeacher?->user?->name ?? 'Belum ditentukan' }}</td>
                            <td><strong style="color:#142f55">{{ $class->students_count }}</strong> siswa @if($class->capacity)<span class="cl-muted">/ {{ $class->capacity }}</span>@endif</td>
                            <td>
                                @if($class->is_active)
                                    <span class="cl-pill cl-pill-green">Aktif</span>
                                @else
                                    <span class="cl-pill cl-pill-red">Nonaktif</span>
                                @endif
                            </td>
                            <td style="padding-right:20px">
                                <div class="cl-actions" style="justify-content:flex-end">
                                    <a class="cl-icon-btn" href="{{ route('admin.classes.show', $class) }}" title="Detail"><i class="fas fa-eye"></i></a>
                                    <a class="cl-icon-btn" href="{{ route('admin.classes.edit', $class) }}" title="Edit"><i class="fas fa-pen"></i></a>
                                    <a class="cl-icon-btn" href="{{ route('admin.classes.members', $class) }}" title="Anggota"><i class="fas fa-users"></i></a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="cl-empty">
                            <i class="fas fa-school"></i>
                            <strong>Data kelas tidak ditemukan</strong>
                            <span>Silakan sesuaikan filter atau tambahkan kelas baru.</span>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($classes->hasPages())
            <div class="cl-pagination">
                <span class="cl-muted">Menampilkan {{ $classes->firstItem() }}–{{ $classes->lastItem() }} dari {{ $classes->total() }} kelas</span>
                {{ $classes->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
