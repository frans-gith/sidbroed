
@extends('admin.layouts.app')

@section('title', 'Tahun Akademik')

@section('content')
@include('admin.academic-years.partials.styles')

<div class="ay-page">

    <div class="ay-heading">
        <div>
            <h2>Data Tahun Akademik</h2>
            <p>Kelola periode tahun akademik yang digunakan dalam sistem SI-BROED.</p>
        </div>

        <a href="{{ route('admin.academic-years.create') }}" class="ay-btn ay-btn-primary">
            <i class="fas fa-plus"></i>
            Tambah Tahun Akademik
        </a>
    </div>

    @if(session('success'))
        <div class="ay-alert ay-alert-success">
            <i class="fas fa-check-circle"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="ay-alert ay-alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="ay-alert ay-alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                Terdapat kesalahan pada data.
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="ay-stats">
        <div class="ay-stat">
            <div class="ay-stat-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div>
                <small>Total Tahun Akademik</small>
                <strong>{{ $totalAcademicYears }}</strong>
            </div>
        </div>

        <div class="ay-stat">
            <div class="ay-stat-icon green">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <small>Tahun Akademik Aktif</small>
                <strong>{{ $activeAcademicYear ? '1' : '0' }}</strong>
            </div>
        </div>

        <div class="ay-stat">
            <div class="ay-stat-icon gold">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div>
                <small>Periode Berjalan</small>
                <strong style="font-size:17px;">
                    {{ $activeAcademicYear?->name ?? 'Belum diatur' }}
                </strong>
            </div>
        </div>
    </div>

    <div class="ay-card">
        <div class="ay-card-header">
            <div>
                <h3>Daftar Tahun Akademik</h3>
                <p>Informasi periode dan status tahun akademik sekolah.</p>
            </div>
        </div>

        <div class="ay-table-wrap">
            <table class="ay-table">
                <thead>
                    <tr>
                        <th width="60">No.</th>
                        <th>Tahun Akademik</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Semester</th>
                        <th>Status</th>
                        <th width="170">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($academicYears as $index => $academicYear)
                        <tr>
                            <td>{{ $academicYears->firstItem() + $index }}</td>

                            <td>
                                <div class="ay-year-name">
                                    {{ $academicYear->name }}
                                </div>
                            </td>

                            <td>
                                <span class="ay-date">
                                    {{ $academicYear->start_date->translatedFormat('d M Y') }}
                                </span>
                            </td>

                            <td>
                                <span class="ay-date">
                                    {{ $academicYear->end_date->translatedFormat('d M Y') }}
                                </span>
                            </td>

                            <td>
                                {{ $academicYear->semesters_count }} Semester
                            </td>

                            <td>
                                @if($academicYear->is_active)
                                    <span class="ay-badge ay-badge-active">
                                        <i class="fas fa-check-circle"></i>
                                        Aktif
                                    </span>
                                @else
                                    <span class="ay-badge ay-badge-inactive">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="ay-actions">
                                    <a href="{{ route('admin.academic-years.edit', $academicYear->id) }}"
                                       class="ay-icon-btn"
                                       title="Edit tahun akademik">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    @if(!$academicYear->is_active)
                                        <form action="{{ route('admin.academic-years.activate', $academicYear->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Aktifkan tahun akademik {{ $academicYear->name }}?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="ay-icon-btn activate"
                                                    title="Aktifkan tahun akademik">
                                                <i class="fas fa-power-off"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.academic-years.destroy', $academicYear->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus tahun akademik {{ $academicYear->name }}?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="ay-icon-btn delete"
                                                    title="Hapus tahun akademik">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="ay-empty">
                                    <i class="fas fa-calendar-times"></i>
                                    <strong>Belum Ada Tahun Akademik</strong>
                                    <span>Silakan tambahkan data tahun akademik terlebih dahulu.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($academicYears->hasPages())
            <div class="ay-pagination">
                {{ $academicYears->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
