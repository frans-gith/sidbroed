
@extends('admin.layouts.app')

@section('title', 'Data Mata Pelajaran')

@section('content')
<style>
    .subject-page {
        width: 100%;
        color: #24364b;
        font-family: inherit;
    }

    .subject-page * {
        box-sizing: border-box;
    }

    .subject-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
    }

    .subject-eyebrow {
        display: block;
        color: #71839a;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    .subject-title {
        font-size: 23px;
        font-weight: 800;
        color: #183253;
        margin: 0 0 5px;
    }

    .subject-subtitle {
        color: #8492a6;
        font-size: 12px;
        margin: 0;
    }

    .subject-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 15px;
        border: 0;
        border-radius: 7px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
        white-space: nowrap;
    }

    .subject-btn-primary {
        background: #142f50;
        color: #fff;
    }

    .subject-btn-primary:hover {
        background: #234b75;
        color: #fff;
        transform: translateY(-1px);
    }

    .subject-btn-light {
        background: #f0f3f7;
        color: #52647a;
    }

    .subject-btn-light:hover {
        background: #e3e9f0;
        color: #183253;
    }

    .subject-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }

    .subject-stat {
        position: relative;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e6ebf1;
        border-radius: 10px;
        padding: 17px 18px;
        min-height: 92px;
        box-shadow: 0 2px 8px rgba(20, 47, 80, .025);
    }

    .subject-stat-label {
        display: block;
        color: #8290a3;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .subject-stat-value {
        color: #183253;
        font-size: 24px;
        font-weight: 800;
        line-height: 1;
    }

    .subject-stat-icon {
        position: absolute;
        right: 18px;
        top: 22px;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #edf3fa;
        color: #315d89;
        font-size: 14px;
    }

    .subject-stat:nth-child(2) .subject-stat-icon {
        background: #eaf7f0;
        color: #26945c;
    }

    .subject-stat:nth-child(3) .subject-stat-icon {
        background: #fff6e7;
        color: #c28a2e;
    }

    .subject-card {
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 10px;
        margin-bottom: 18px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(20, 47, 80, .025);
    }

    .subject-filter {
        padding: 15px;
        display: grid;
        grid-template-columns: minmax(180px, 1fr) 190px auto auto;
        gap: 9px;
        align-items: center;
    }

    .subject-input,
    .subject-select {
        width: 100%;
        height: 38px;
        border: 1px solid #dce4ed;
        border-radius: 6px;
        padding: 0 11px;
        background: #fff;
        color: #34475e;
        font-size: 11px;
        outline: none;
    }

    .subject-input:focus,
    .subject-select:focus {
        border-color: #668bb5;
        box-shadow: 0 0 0 3px rgba(49, 93, 137, .08);
    }

    .subject-table-heading {
        padding: 15px 17px;
        border-bottom: 1px solid #e9edf2;
    }

    .subject-table-heading h3 {
        margin: 0 0 4px;
        color: #203a59;
        font-size: 13px;
        font-weight: 800;
    }

    .subject-table-heading p {
        margin: 0;
        color: #8996a8;
        font-size: 10px;
    }

    .subject-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .subject-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .subject-table thead th {
        background: #f7f9fc;
        color: #75859a;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .45px;
        padding: 12px 13px;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #e8edf3;
    }

    .subject-table tbody td {
        padding: 13px;
        border-bottom: 1px solid #edf0f4;
        vertical-align: middle;
        color: #53657a;
        font-size: 11px;
    }

    .subject-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .subject-table tbody tr:hover {
        background: #fbfcfe;
    }

    .subject-number {
        color: #8795a8;
        font-size: 10px;
        width: 45px;
    }

    .subject-code {
        display: inline-block;
        background: #f0f4f9;
        color: #365b83;
        border-radius: 5px;
        padding: 5px 7px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .subject-name {
        color: #233c5a;
        font-weight: 750;
        font-size: 11px;
        display: block;
        margin-bottom: 4px;
    }

    .subject-description {
        display: block;
        color: #98a3b2;
        font-size: 10px;
        max-width: 260px;
        line-height: 1.5;
    }

    .teacher-list {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 230px;
        max-width: 420px;
    }

    .teacher-entry {
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }

    .teacher-avatar {
        flex: 0 0 25px;
        width: 25px;
        height: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        background: #edf3fa;
        color: #42688e;
        font-size: 10px;
    }

    .teacher-info {
        min-width: 0;
    }

    .teacher-name {
        display: block;
        color: #344d6a;
        font-size: 10px;
        font-weight: 750;
        line-height: 1.4;
    }

    .teacher-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        margin-top: 4px;
    }

    .teacher-tag {
        display: inline-block;
        padding: 3px 6px;
        border-radius: 4px;
        background: #f1f5f9;
        color: #60758e;
        font-size: 9px;
        line-height: 1.3;
    }

    .teacher-year {
        color: #8c99a9;
        font-size: 9px;
        margin-top: 3px;
    }

    .teacher-more {
        border-top: 1px dashed #e1e7ee;
        padding-top: 7px;
        margin-top: 2px;
    }

    .teacher-more summary {
        color: #315d89;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
        list-style: none;
        width: fit-content;
    }

    .teacher-more summary::-webkit-details-marker {
        display: none;
    }

    .teacher-more summary:hover {
        color: #183253;
    }

    .teacher-more[open] summary {
        margin-bottom: 9px;
    }

    .teacher-empty {
        color: #a0aaba;
        font-size: 10px;
        font-style: italic;
    }

    .subject-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 750;
        white-space: nowrap;
    }

    .subject-status::before {
        content: '';
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: currentColor;
    }

    .subject-status-active {
        background: #eaf7ef;
        color: #278451;
    }

    .subject-status-inactive {
        background: #fff0ef;
        color: #c35b54;
    }

    .subject-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .subject-action {
        width: 29px;
        height: 29px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        text-decoration: none;
        font-size: 11px;
        transition: .2s;
    }

    .subject-action-view {
        background: #edf4fb;
        color: #356a9f;
    }

    .subject-action-edit {
        background: #f2effb;
        color: #7555a6;
    }

    .subject-action:hover {
        transform: translateY(-2px);
        filter: brightness(.96);
    }

    .subject-alert {
        padding: 11px 14px;
        border-radius: 7px;
        margin-bottom: 14px;
        font-size: 11px;
    }

    .subject-alert-success {
        background: #eaf7ef;
        border: 1px solid #ccebd8;
        color: #267747;
    }

    .subject-alert-danger {
        background: #fff0ef;
        border: 1px solid #f4d4d1;
        color: #b84c45;
    }

    .subject-empty {
        padding: 45px 15px !important;
        text-align: center;
    }

    .subject-empty i {
        display: block;
        color: #b9c5d2;
        font-size: 27px;
        margin-bottom: 12px;
    }

    .subject-empty strong {
        display: block;
        color: #53677f;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .subject-empty span {
        color: #9aa6b5;
        font-size: 10px;
    }

    .subject-pagination {
        padding: 13px 16px;
        border-top: 1px solid #edf0f4;
    }

    .subject-pagination nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    @media (max-width: 850px) {
        .subject-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .subject-filter {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 600px) {
        .subject-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .subject-stats {
            grid-template-columns: 1fr;
        }

        .subject-filter {
            grid-template-columns: 1fr;
        }

        .subject-title {
            font-size: 20px;
        }
    }
</style>

<div class="subject-page">

    {{-- HEADER --}}
    <div class="subject-header">
        <div>
            <span class="subject-eyebrow">MASTER DATA</span>
            <h1 class="subject-title">Data Mata Pelajaran</h1>
            <p class="subject-subtitle">
                Kelola mata pelajaran dan guru yang bertanggung jawab mengampunya.
            </p>
        </div>

        <a href="{{ route('admin.subjects.create') }}" class="subject-btn subject-btn-primary">
            <i class="fas fa-plus"></i>
            Tambah Mata Pelajaran
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="subject-alert subject-alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="subject-alert subject-alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="subject-stats">
        <div class="subject-stat">
            <span class="subject-stat-label">Total Mata Pelajaran</span>
            <strong class="subject-stat-value">{{ $totalSubjects }}</strong>
            <span class="subject-stat-icon">
                <i class="fas fa-book"></i>
            </span>
        </div>

        <div class="subject-stat">
            <span class="subject-stat-label">Mata Pelajaran Aktif</span>
            <strong class="subject-stat-value">{{ $activeSubjects }}</strong>
            <span class="subject-stat-icon">
                <i class="fas fa-check-circle"></i>
            </span>
        </div>

        <div class="subject-stat">
            <span class="subject-stat-label">Total Penugasan Guru</span>
            <strong class="subject-stat-value">{{ $totalAssignments }}</strong>
            <span class="subject-stat-icon">
                <i class="fas fa-chalkboard-teacher"></i>
            </span>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="subject-card">
        <form action="{{ route('admin.subjects.index') }}" method="GET" class="subject-filter">

            <input
                type="text"
                name="search"
                class="subject-input"
                value="{{ request('search') }}"
                placeholder="Cari kode atau nama mata pelajaran..."
            >

            <select name="status" class="subject-select">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>

            <button type="submit" class="subject-btn subject-btn-primary">
                <i class="fas fa-search"></i>
                Cari
            </button>

            <a href="{{ route('admin.subjects.index') }}" class="subject-btn subject-btn-light">
                Reset
            </a>
        </form>
    </div>

    {{-- TABEL --}}
    <div class="subject-card">

        <div class="subject-table-heading">
            <h3>Daftar Mata Pelajaran</h3>
            <p>{{ $subjects->total() }} data mata pelajaran ditemukan</p>
        </div>

        <div class="subject-table-wrap">
            <table class="subject-table">
                <thead>
                    <tr>
                        <th width="50">No.</th>
                        <th width="145">Kode</th>
                        <th width="230">Mata Pelajaran</th>
                        <th>Guru Pengampu</th>
                        <th width="105">Status</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($subjects as $index => $subject)

                        @php
                            /*
                             * Kelompokkan penugasan berdasarkan guru.
                             * Dengan demikian, nama guru tidak ditampilkan
                             * berulang kali untuk setiap kelas/semester.
                             */
                            $teacherGroups = $subject->teacherSubjects
                                ->groupBy('teacher_id')
                                ->map(function ($assignments) {
                                    $first = $assignments->first();

                                    return [
                                        'name' => $first->teacher->user->name
                                            ?? 'Guru tidak ditemukan',

                                        'classes' => $assignments
                                            ->map(fn ($item) => $item->classRoom->name ?? null)
                                            ->filter()
                                            ->unique()
                                            ->values(),

                                        'years' => $assignments
                                            ->map(fn ($item) => $item->academicYear->name ?? null)
                                            ->filter()
                                            ->unique()
                                            ->values(),

                                        'total' => $assignments->count(),
                                    ];
                                })
                                ->values();

                            $visibleTeachers = $teacherGroups->take(2);
                            $remainingTeachers = $teacherGroups->slice(2);
                        @endphp

                        <tr>
                            {{-- NOMOR --}}
                            <td class="subject-number">
                                {{ $subjects->firstItem() + $index }}
                            </td>

                            {{-- KODE --}}
                            <td>
                                <span class="subject-code">
                                    {{ $subject->code }}
                                </span>
                            </td>

                            {{-- NAMA MAPEL --}}
                            <td>
                                <span class="subject-name">
                                    {{ $subject->name }}
                                </span>

                                @if ($subject->description)
                                    <span class="subject-description">
                                        {{ $subject->description }}
                                    </span>
                                @endif
                            </td>

                            {{-- GURU PENGAMPU --}}
                            <td>
                                @if ($teacherGroups->isNotEmpty())

                                    <div class="teacher-list">

                                        @foreach ($visibleTeachers as $teacher)
                                            <div class="teacher-entry">
                                                <span class="teacher-avatar">
                                                    <i class="fas fa-user"></i>
                                                </span>

                                                <div class="teacher-info">
                                                    <span class="teacher-name">
                                                        {{ $teacher['name'] }}
                                                    </span>

                                                    <div class="teacher-meta">
                                                        @foreach ($teacher['classes']->take(5) as $className)
                                                            <span class="teacher-tag">
                                                                {{ $className }}
                                                            </span>
                                                        @endforeach

                                                        @if ($teacher['classes']->count() > 5)
                                                            <span class="teacher-tag">
                                                                +{{ $teacher['classes']->count() - 5 }} kelas
                                                            </span>
                                                        @endif
                                                    </div>

                                                    @if ($teacher['years']->isNotEmpty())
                                                        <div class="teacher-year">
                                                            Tahun akademik:
                                                            {{ $teacher['years']->implode(', ') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach

                                        @if ($remainingTeachers->isNotEmpty())
                                            <details class="teacher-more">
                                                <summary>
                                                    <i class="fas fa-chevron-down"></i>
                                                    Lihat {{ $remainingTeachers->count() }} guru lainnya
                                                </summary>

                                                @foreach ($remainingTeachers as $teacher)
                                                    <div class="teacher-entry" style="margin-bottom: 9px;">
                                                        <span class="teacher-avatar">
                                                            <i class="fas fa-user"></i>
                                                        </span>

                                                        <div class="teacher-info">
                                                            <span class="teacher-name">
                                                                {{ $teacher['name'] }}
                                                            </span>

                                                            <div class="teacher-meta">
                                                                @foreach ($teacher['classes']->take(5) as $className)
                                                                    <span class="teacher-tag">
                                                                        {{ $className }}
                                                                    </span>
                                                                @endforeach

                                                                @if ($teacher['classes']->count() > 5)
                                                                    <span class="teacher-tag">
                                                                        +{{ $teacher['classes']->count() - 5 }} kelas
                                                                    </span>
                                                                @endif
                                                            </div>

                                                            @if ($teacher['years']->isNotEmpty())
                                                                <div class="teacher-year">
                                                                    Tahun akademik:
                                                                    {{ $teacher['years']->implode(', ') }}
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </details>
                                        @endif

                                    </div>

                                @else
                                    <span class="teacher-empty">
                                        Belum ada guru pengampu
                                    </span>
                                @endif
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @if ($subject->is_active)
                                    <span class="subject-status subject-status-active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="subject-status subject-status-inactive">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="subject-actions">
                                    <a
                                        href="{{ route('admin.subjects.show', $subject) }}"
                                        class="subject-action subject-action-view"
                                        title="Lihat Detail"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a
                                        href="{{ route('admin.subjects.edit', $subject) }}"
                                        class="subject-action subject-action-edit"
                                        title="Edit Mata Pelajaran"
                                    >
                                        <i class="fas fa-pen"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="subject-empty">
                                <i class="fas fa-book-open"></i>
                                <strong>Belum ada mata pelajaran</strong>
                                <span>
                                    Data mata pelajaran yang kamu cari tidak ditemukan.
                                </span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($subjects->hasPages())
            <div class="subject-pagination">
            
            </div>
        @endif

    </div>
</div>
@endsection
