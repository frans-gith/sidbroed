
@extends('admin.layouts.app')

@section('title', 'Data Siswa')

@section('content')

<style>
    .student-page {
        --navy: #14243a;
        --navy-light: #203955;
        --gold: #c9a45c;
        --text: #263449;
        --muted: #8290a3;
        --border: #e9edf2;
        color: var(--text);
    }

    .student-page * {
        box-sizing: border-box;
    }

    .student-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .student-heading h2 {
        font-size: 24px;
        font-weight: 750;
        color: var(--navy);
        margin: 0 0 6px;
        letter-spacing: -.5px;
    }

    .student-heading p {
        color: var(--muted);
        margin: 0;
        font-size: 13px;
    }

    .btn-add-student {
        background: var(--navy);
        color: white;
        padding: 11px 17px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 650;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        transition: .2s;
        border: 1px solid var(--navy);
    }

    .btn-add-student:hover {
        background: var(--navy-light);
        color: white;
        transform: translateY(-1px);
    }

    .student-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 23px;
    }

    .student-stat {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 19px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 3px 12px rgba(20, 36, 58, .025);
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .stat-icon.total {
        color: #244c78;
        background: #eaf2fb;
    }

    .stat-icon.active {
        color: #18845b;
        background: #e7f6ef;
    }

    .stat-icon.inactive {
        color: #bd8534;
        background: #fff4e2;
    }

    .stat-label {
        font-size: 12px;
        color: var(--muted);
        margin-bottom: 5px;
    }

    .stat-value {
        font-size: 23px;
        line-height: 1.1;
        font-weight: 750;
        color: var(--navy);
    }

    .student-panel {
        background: white;
        border: 1px solid var(--border);
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(20, 36, 58, .035);
    }

    .panel-top {
        padding: 19px 21px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .panel-title {
        font-size: 15px;
        font-weight: 750;
        color: var(--navy);
        margin: 0;
    }

    .panel-subtitle {
        color: var(--muted);
        font-size: 12px;
        margin-top: 4px;
    }

    .filter-area {
        padding: 17px 21px;
        display: grid;
        grid-template-columns: minmax(200px, 1.5fr) minmax(150px, .8fr) minmax(140px, .7fr) auto;
        gap: 11px;
        border-bottom: 1px solid var(--border);
    }

    .filter-control {
        position: relative;
    }

    .filter-control i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #9aa6b5;
        font-size: 13px;
        pointer-events: none;
    }

    .filter-control input,
    .filter-control select {
        width: 100%;
        height: 41px;
        border: 1px solid #e4e9ef;
        border-radius: 8px;
        padding: 0 12px 0 35px;
        color: var(--text);
        background: #fff;
        outline: none;
        font-size: 12px;
        transition: .2s;
    }

    .filter-control select {
        padding-left: 12px;
    }

    .filter-control input:focus,
    .filter-control select:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(201, 164, 92, .10);
    }

    .btn-filter {
        height: 41px;
        padding: 0 17px;
        border: 0;
        border-radius: 8px;
        background: var(--navy);
        color: white;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 41px;
        padding: 0 13px;
        border: 1px solid #e4e9ef;
        border-radius: 8px;
        color: #68778a;
        text-decoration: none;
        font-size: 12px;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .student-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 790px;
    }

    .student-table thead th {
        background: #f8fafc;
        color: #8491a2;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: .65px;
        text-transform: uppercase;
        padding: 13px 17px;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid var(--border);
    }

    .student-table tbody td {
        padding: 14px 17px;
        border-bottom: 1px solid #f0f2f5;
        vertical-align: middle;
        font-size: 12px;
    }

    .student-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .student-table tbody tr:hover {
        background: #fbfcfe;
    }

    .student-number {
        color: #a1adba;
        font-weight: 650;
    }

    .student-profile {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 190px;
    }

    /* FOTO PROFIL SISWA */
    .student-avatar {
        width: 37px;
        height: 37px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: #edf2f8;
        color: var(--navy);
        font-size: 13px;
        font-weight: 750;
        flex-shrink: 0;
    }

    .student-avatar img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
    }

    .student-avatar span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }

    .student-name {
        font-size: 12px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 4px;
    }

    .student-email {
        color: #9aa5b2;
        font-size: 10px;
    }

    .student-code {
        font-weight: 650;
        color: #40536b;
        white-space: nowrap;
    }

    .class-label {
        display: inline-block;
        background: #f0f3f8;
        color: #415875;
        border-radius: 6px;
        padding: 5px 9px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 20px;
        padding: 5px 9px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-label.active {
        color: #18845b;
        background: #e8f7ef;
    }

    .status-label.inactive {
        color: #a56c27;
        background: #fff3df;
    }

    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .action-btn {
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        border: 1px solid #e8edf2;
        color: #687a90;
        background: white;
        text-decoration: none;
        cursor: pointer;
        font-size: 11px;
        transition: .2s;
    }

    .action-btn:hover {
        color: var(--navy);
        background: #f1f5f9;
        border-color: #d7e0e9;
    }

    .action-btn.delete:hover {
        color: #d14d4d;
        background: #fff1f1;
        border-color: #f4d2d2;
    }

    .action-btn.activate:hover {
        color: #18845b;
        background: #e8f7ef;
    }

    .empty-state {
        padding: 55px 20px !important;
        text-align: center;
        color: var(--muted);
    }

    .empty-state i {
        font-size: 32px;
        color: #c6d0dc;
        margin-bottom: 12px;
    }

    .empty-state h4 {
        font-size: 14px;
        color: var(--navy);
        margin: 0 0 5px;
    }

    .empty-state p {
        font-size: 12px;
        margin: 0;
    }

    /* FOOTER */
    .panel-footer {
        padding: 16px 21px;
        border-top: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .pagination-info {
        font-size: 11px;
        color: var(--muted);
    }

    /* PAGINATION */
    .student-pagination {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 5px;
        flex-wrap: wrap;
    }

    .student-pagination a,
    .student-pagination span {
        min-width: 32px;
        height: 32px;
        padding: 0 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e7ebf0;
        border-radius: 7px;
        background: #fff;
        color: #53647a;
        text-decoration: none;
        font-size: 11px;
        font-weight: 650;
        transition: all .18s ease;
    }

    .student-pagination a:hover {
        color: var(--navy);
        border-color: var(--gold);
        background: #fffdf8;
    }

    .student-pagination .current {
        color: #fff;
        background: var(--navy);
        border-color: var(--navy);
        box-shadow: 0 2px 5px rgba(20, 36, 58, .12);
    }

    .student-pagination .disabled {
        color: #c2cad4;
        background: #f8fafc;
        border-color: #edf0f4;
        cursor: not-allowed;
    }

    .student-pagination .dots {
        min-width: 24px;
        padding: 0 3px;
        border: none;
        background: transparent;
        color: #9aa5b2;
        cursor: default;
    }

    .student-pagination .arrow {
        font-size: 10px;
    }

    @media(max-width: 850px) {
        .filter-area {
            grid-template-columns: 1fr 1fr;
        }

        .student-stats {
            gap: 10px;
        }
    }

    @media(max-width: 600px) {
        .student-heading {
            align-items: flex-start;
        }

        .student-heading h2 {
            font-size: 21px;
        }

        .btn-add-student {
            width: 100%;
            justify-content: center;
        }

        .student-stats {
            grid-template-columns: 1fr;
        }

        .student-stat {
            padding: 14px;
        }

        .filter-area {
            grid-template-columns: 1fr;
            padding: 14px;
        }

        .panel-top {
            padding: 16px;
        }

        .panel-footer {
            padding: 14px;
            align-items: flex-start;
        }

        .student-pagination {
            width: 100%;
            justify-content: flex-start;
        }
    }
</style>

<div class="student-page">

    {{-- HEADER --}}
    <div class="student-heading">
        <div>
            <h2>Data Siswa</h2>
            <p>Kelola informasi, akun, dan penempatan kelas seluruh siswa.</p>
        </div>

        <a href="{{ route('admin.students.create') }}" class="btn-add-student">
            <i class="fas fa-plus"></i>
            Tambah Siswa
        </a>
    </div>

    {{-- STATISTIK --}}
    @php
        $totalStudents = $students->total();

        $activeStudents = \App\Models\Student::whereHas('user', function ($query) {
            $query->where('is_active', true);
        })->count();

        $inactiveStudents = \App\Models\Student::whereHas('user', function ($query) {
            $query->where('is_active', false);
        })->count();
    @endphp

    <div class="student-stats">

        <div class="student-stat">
            <div class="stat-icon total">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div>
                <div class="stat-label">Total Siswa</div>
                <div class="stat-value">{{ number_format($totalStudents) }}</div>
            </div>
        </div>

        <div class="student-stat">
            <div class="stat-icon active">
                <i class="fas fa-user-check"></i>
            </div>
            <div>
                <div class="stat-label">Siswa Aktif</div>
                <div class="stat-value">{{ number_format($activeStudents) }}</div>
            </div>
        </div>

        <div class="student-stat">
            <div class="stat-icon inactive">
                <i class="fas fa-user-clock"></i>
            </div>
            <div>
                <div class="stat-label">Siswa Nonaktif</div>
                <div class="stat-value">{{ number_format($inactiveStudents) }}</div>
            </div>
        </div>

    </div>

    {{-- TABEL SISWA --}}
    <div class="student-panel">

        <div class="panel-top">
            <div>
                <h3 class="panel-title">Daftar Siswa</h3>
                <div class="panel-subtitle">
                    Informasi identitas dan status akun siswa SI-BROED.
                </div>
            </div>
        </div>

        {{-- FILTER --}}
        <form action="{{ route('admin.students.index') }}" method="GET" class="filter-area">

            <div class="filter-control">
                <i class="fas fa-search"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, NIPD, NIS, atau NISN..."
                >
            </div>

            <div class="filter-control">
                <select name="class_room_id">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $class)
                        <option
                            value="{{ $class->id }}"
                            {{ request('class_room_id') == $class->id ? 'selected' : '' }}
                        >
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-control">
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>
            </div>

            <div style="display:flex;gap:7px;">
                <button type="submit" class="btn-filter">
                    <i class="fas fa-filter"></i> Filter
                </button>

                <a href="{{ route('admin.students.index') }}" class="btn-reset" title="Reset filter">
                    <i class="fas fa-undo"></i>
                </a>
            </div>

        </form>

        {{-- DATA TABLE --}}
        <div class="table-responsive">
            <table class="student-table">
                <thead>
                    <tr>
                        <th width="45">No.</th>
                        <th>Identitas Siswa</th>
                        <th>NIPD</th>
                        <th>Kelas</th>
                        <th>Tahun Akademik</th>
                        <th>Status</th>
                        <th width="125">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($students as $index => $student)

                        @php
                            $user = $student->user;

                            $isActive = (bool) ($user?->is_active ?? false);
                            $studentName = $user?->name ?? 'Tanpa Nama';

                            // Mengambil foto profil dari tabel users
                            $profilePhoto = $user?->profile_photo_path
                                ? \Illuminate\Support\Facades\Storage::disk('public')->url($user->profile_photo_path)
                                : null;

                            // Membuat inisial jika foto tidak tersedia
                            $initials = collect(explode(' ', trim($studentName)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($word) => strtoupper(substr($word, 0, 1)))
                                ->implode('');
                        @endphp

                        <tr>
                            <td class="student-number">
                                {{ $students->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="student-profile">

                                    {{-- FOTO PROFIL --}}
                                    <div class="student-avatar">
                                        @if($profilePhoto)
                                            <img
                                                src="{{ $profilePhoto }}"
                                                alt="Foto {{ $studentName }}"
                                                loading="lazy"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                            >

                                            <span style="display:none;">
                                                {{ $initials ?: 'SW' }}
                                            </span>
                                        @else
                                            <span>
                                                {{ $initials ?: 'SW' }}
                                            </span>
                                        @endif
                                    </div>

                                    <div>
                                        <div class="student-name">
                                            {{ $studentName }}
                                        </div>
                                        <div class="student-email">
                                            {{ $user?->email ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="student-code">{{ $student->nipd }}</span>
                            </td>

                            <td>
                                <span class="class-label">
                                    {{ optional($student->classRoom)->name ?? 'Belum ada kelas' }}
                                </span>
                            </td>

                            <td>
                                {{ optional($student->academicYear)->name ?? '-' }}
                            </td>

                            <td>
                                @if($isActive)
                                    <span class="status-label active">
                                        <span class="status-dot"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="status-label inactive">
                                        <span class="status-dot"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="action-group">

                                    <a
                                        href="{{ route('admin.students.show', $student) }}"
                                        class="action-btn"
                                        title="Detail siswa"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a
                                        href="{{ route('admin.students.edit', $student) }}"
                                        class="action-btn"
                                        title="Edit siswa"
                                    >
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.students.toggle-status', $student) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin mengubah status akun siswa ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="action-btn {{ $isActive ? 'delete' : 'activate' }}"
                                            title="{{ $isActive ? 'Nonaktifkan' : 'Aktifkan' }}"
                                        >
                                            <i class="fas {{ $isActive ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="fas fa-user-graduate"></i>
                                <h4>Data siswa tidak ditemukan</h4>
                                <p>Belum ada data yang sesuai dengan pencarian atau filter.</p>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- FOOTER / PAGINATION --}}
        <div class="panel-footer">

            <div class="pagination-info">
                @if($students->total() > 0)
                    Menampilkan {{ $students->firstItem() }}–{{ $students->lastItem() }}
                    dari {{ $students->total() }} siswa
                @else
                    Belum ada data siswa
                @endif
            </div>

            @if($students->hasPages())
                @php
                    $currentPage = $students->currentPage();
                    $lastPage = $students->lastPage();

                    $startPage = max(1, $currentPage - 1);
                    $endPage = min($lastPage, $currentPage + 1);
                @endphp

                <nav class="student-pagination" aria-label="Navigasi halaman">

                    {{-- SEBELUMNYA --}}
                    @if($students->onFirstPage())
                        <span class="disabled arrow" aria-disabled="true">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                    @else
                        <a
                            href="{{ $students->previousPageUrl() }}"
                            class="arrow"
                            aria-label="Halaman sebelumnya"
                        >
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    @endif

                    {{-- HALAMAN PERTAMA --}}
                    @if($startPage > 1)
                        <a href="{{ $students->url(1) }}">1</a>
                    @endif

                    {{-- TITIK-TITIK AWAL --}}
                    @if($startPage > 2)
                        <span class="dots">...</span>
                    @endif

                    {{-- HALAMAN DI SEKITAR HALAMAN AKTIF --}}
                    @for($page = $startPage; $page <= $endPage; $page++)
                        @if($page == $currentPage)
                            <span class="current" aria-current="page">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $students->url($page) }}">
                                {{ $page }}
                            </a>
                        @endif
                    @endfor

                    {{-- TITIK-TITIK AKHIR --}}
                    @if($endPage < $lastPage - 1)
                        <span class="dots">...</span>
                    @endif

                    {{-- HALAMAN TERAKHIR --}}
                    @if($endPage < $lastPage)
                        <a href="{{ $students->url($lastPage) }}">
                            {{ $lastPage }}
                        </a>
                    @endif

                    {{-- BERIKUTNYA --}}
                    @if($students->hasMorePages())
                        <a
                            href="{{ $students->nextPageUrl() }}"
                            class="arrow"
                            aria-label="Halaman berikutnya"
                        >
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    @else
                        <span class="disabled arrow" aria-disabled="true">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                    @endif

                </nav>
            @endif

        </div>

    </div>
</div>

@endsection
