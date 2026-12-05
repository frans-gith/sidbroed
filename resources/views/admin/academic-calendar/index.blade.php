
@extends('admin.layouts.app')

@section('title', 'Kalender Akademik')

@section('content')

@php
    $calendarEvents = $events ?? collect();

    $totalCount = $totalEvents
        ?? (method_exists($calendarEvents, 'total')
            ? $calendarEvents->total()
            : $calendarEvents->count());

    $publishedCount = $publishedEvents ?? 0;
    $draftCount = $draftEvents ?? 0;
@endphp

<style>
    .calendar-page { color:#263449; }

    .calendar-heading {
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:15px;
        margin-bottom:22px;
    }

    .calendar-heading h2 {
        color:#14243a;
        font-size:23px;
        font-weight:750;
        margin:0 0 5px;
    }

    .calendar-heading p {
        color:#8290a3;
        font-size:13px;
        margin:0;
    }

    .calendar-btn {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        padding:10px 15px;
        border-radius:8px;
        font-size:12px;
        font-weight:700;
        text-decoration:none;
        border:1px solid transparent;
        cursor:pointer;
        transition:.2s;
    }

    .calendar-btn-primary {
        color:#fff;
        background:#14243a;
        border-color:#14243a;
    }

    .calendar-btn-primary:hover {
        color:#fff;
        background:#203f63;
    }

    .calendar-btn-light {
        color:#52647a;
        background:#fff;
        border-color:#e5eaf0;
    }

    .calendar-btn-light:hover {
        color:#14243a;
        background:#f8fafc;
    }

    .calendar-stats {
        display:grid;
        grid-template-columns:repeat(3,minmax(0,1fr));
        gap:15px;
        margin-bottom:20px;
    }

    .calendar-stat {
        display:flex;
        align-items:center;
        gap:14px;
        padding:18px;
        background:#fff;
        border:1px solid #e9edf2;
        border-radius:12px;
    }

    .calendar-stat-icon {
        width:43px;
        height:43px;
        flex-shrink:0;
        border-radius:11px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:17px;
    }

    .calendar-stat-icon.total {
        color:#315c79;
        background:#edf3f8;
    }

    .calendar-stat-icon.published {
        color:#18845b;
        background:#e8f7ef;
    }

    .calendar-stat-icon.draft {
        color:#a56c27;
        background:#fff3df;
    }

    .calendar-stat-label {
        color:#8793a3;
        font-size:11px;
        margin-bottom:4px;
    }

    .calendar-stat-value {
        color:#14243a;
        font-size:22px;
        font-weight:800;
    }

    .calendar-panel {
        background:#fff;
        border:1px solid #e9edf2;
        border-radius:13px;
        overflow:hidden;
    }

    .calendar-panel-header {
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:12px;
        padding:17px 20px;
        border-bottom:1px solid #edf0f4;
    }

    .calendar-panel-header h3 {
        color:#14243a;
        font-size:14px;
        font-weight:750;
        margin:0;
    }

    .calendar-filter {
        display:flex;
        flex-wrap:wrap;
        align-items:center;
        gap:8px;
    }

    .calendar-search,
    .calendar-select {
        height:36px;
        border:1px solid #dfe5ec;
        border-radius:7px;
        padding:0 11px;
        color:#34465d;
        background:#fff;
        font-size:11px;
        outline:none;
    }

    .calendar-search { min-width:210px; }

    .calendar-search:focus,
    .calendar-select:focus {
        border-color:#315c79;
        box-shadow:0 0 0 3px rgba(49,92,121,.08);
    }

    .calendar-table-wrap { overflow-x:auto; }

    .calendar-table {
        width:100%;
        border-collapse:collapse;
        min-width:850px;
    }

    .calendar-table th {
        padding:13px 15px;
        text-align:left;
        background:#f8fafc;
        color:#8491a2;
        font-size:10px;
        font-weight:750;
        text-transform:uppercase;
        letter-spacing:.5px;
        white-space:nowrap;
    }

    .calendar-table td {
        padding:14px 15px;
        border-bottom:1px solid #f0f2f5;
        color:#40536b;
        font-size:12px;
        vertical-align:middle;
    }

    .calendar-table tbody tr:last-child td { border-bottom:0; }
    .calendar-table tbody tr:hover { background:#fbfcfe; }

    .event-title {
        color:#20334c;
        font-weight:750;
        margin-bottom:4px;
    }

    .event-description {
        color:#8a97a7;
        font-size:11px;
        max-width:280px;
        overflow:hidden;
        text-overflow:ellipsis;
        display:-webkit-box;
        -webkit-line-clamp:2;
        -webkit-box-orient:vertical;
    }

    .event-date {
        color:#34465d;
        font-weight:650;
        white-space:nowrap;
    }

    .event-time {
        color:#98a3b1;
        font-size:10px;
        margin-top:4px;
    }

    .calendar-badge {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        padding:5px 9px;
        border-radius:20px;
        font-size:10px;
        font-weight:750;
        white-space:nowrap;
    }

    .badge-published { color:#18845b; background:#e8f7ef; }
    .badge-draft { color:#a56c27; background:#fff3df; }
    .badge-all { color:#315c79; background:#edf3f8; }
    .badge-student { color:#7253a1; background:#f1edfa; }

    .event-actions {
        display:flex;
        align-items:center;
        gap:6px;
    }

    .event-action {
        width:31px;
        height:31px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        border-radius:7px;
        border:1px solid #e5eaf0;
        background:#fff;
        color:#64748b;
        text-decoration:none;
        cursor:pointer;
        font-size:11px;
    }

    .event-action:hover {
        background:#f1f5f9;
        color:#203f63;
    }

    .event-action.delete:hover {
        color:#dc5555;
        background:#fff0f0;
    }

    .empty-calendar {
        padding:45px 20px !important;
        text-align:center;
    }

    .empty-calendar i {
        display:block;
        color:#c3ccd7;
        font-size:30px;
        margin-bottom:12px;
    }

    .empty-calendar strong {
        display:block;
        color:#52647a;
        font-size:13px;
        margin-bottom:5px;
    }

    .empty-calendar span {
        color:#98a3b1;
        font-size:11px;
    }

    .calendar-pagination {
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:12px;
        flex-wrap:wrap;
        padding:15px 20px;
        border-top:1px solid #edf0f4;
    }

    .calendar-pagination-info {
        color:#8a97a7;
        font-size:11px;
    }

    .calendar-pagination nav { font-size:11px; }

    .calendar-alert {
        padding:12px 15px;
        border-radius:8px;
        margin-bottom:17px;
        font-size:12px;
    }

    .calendar-alert.success {
        color:#18845b;
        background:#e8f7ef;
        border:1px solid #ccebd9;
    }

    .calendar-alert.error {
        color:#b83e3e;
        background:#fff0f0;
        border:1px solid #f4cccc;
    }

    @media(max-width:700px) {
        .calendar-stats {
            grid-template-columns:1fr;
            gap:10px;
        }

        .calendar-heading h2 { font-size:20px; }
        .calendar-panel-header { align-items:flex-start; }
        .calendar-filter { width:100%; }
        .calendar-search { flex:1; min-width:0; }
    }
</style>

<div class="calendar-page">

    {{-- HEADER --}}
    <div class="calendar-heading">
        <div>
            <h2>Kalender Akademik</h2>
            <p>Kelola jadwal dan informasi kegiatan akademik sekolah.</p>
        </div>

        <a href="{{ route('admin.academic-calendar.create') }}"
           class="calendar-btn calendar-btn-primary">
            <i class="fas fa-plus"></i>
            Tambah Kegiatan
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="calendar-alert success">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="calendar-alert error">
            <i class="fas fa-exclamation-circle me-1"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="calendar-stats">

        <div class="calendar-stat">
            <div class="calendar-stat-icon total">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div>
                <div class="calendar-stat-label">Total Kegiatan</div>
                <div class="calendar-stat-value">{{ $totalCount }}</div>
            </div>
        </div>

        <div class="calendar-stat">
            <div class="calendar-stat-icon published">
                <i class="fas fa-globe"></i>
            </div>
            <div>
                <div class="calendar-stat-label">Sudah Dipublikasikan</div>
                <div class="calendar-stat-value">{{ $publishedCount }}</div>
            </div>
        </div>

        <div class="calendar-stat">
            <div class="calendar-stat-icon draft">
                <i class="fas fa-file-alt"></i>
            </div>
            <div>
                <div class="calendar-stat-label">Draft</div>
                <div class="calendar-stat-value">{{ $draftCount }}</div>
            </div>
        </div>

    </div>

    {{-- DAFTAR KEGIATAN --}}
    <div class="calendar-panel">

        <div class="calendar-panel-header">

            <h3>
                <i class="fas fa-list-ul me-2"></i>
                Daftar Kegiatan Akademik
            </h3>

            <form action="{{ route('admin.academic-calendar.index') }}"
                  method="GET"
                  class="calendar-filter">

                <input
                    type="text"
                    name="search"
                    class="calendar-search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama kegiatan..."
                >

                <select name="status" class="calendar-select">
                    <option value="">Semua Status</option>
                    <option value="published"
                        {{ request('status') === 'published' ? 'selected' : '' }}>
                        Dipublikasikan
                    </option>
                    <option value="draft"
                        {{ request('status') === 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>
                </select>

                <button type="submit" class="calendar-btn calendar-btn-primary">
                    <i class="fas fa-search"></i>
                    Cari
                </button>

                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.academic-calendar.index') }}"
                       class="calendar-btn calendar-btn-light">
                        Reset
                    </a>
                @endif

            </form>
        </div>

        <div class="calendar-table-wrap">

            <table class="calendar-table">

                <thead>
                    <tr>
                        <th width="45">No.</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal Kegiatan</th>
                        <th>Audiens</th>
                        <th>Status</th>
                        <th width="145">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($calendarEvents as $index => $event)

                        <tr>

                            <td>
                                {{ method_exists($calendarEvents, 'firstItem')
                                    ? $calendarEvents->firstItem() + $index
                                    : $index + 1 }}
                            </td>

                            <td>
                                <div class="event-title">
                                    {{ $event->title }}
                                </div>

                                <div class="event-description">
                                    {{ $event->description ?: 'Tidak ada deskripsi kegiatan.' }}
                                </div>
                            </td>

                            <td>
                                <div class="event-date">
                                    {{ $event->start_at
                                        ? \Illuminate\Support\Carbon::parse($event->start_at)->translatedFormat('d M Y')
                                        : '-' }}
                                </div>

                                @if($event->end_at)
                                    <div class="event-time">
                                        Sampai
                                        {{ \Illuminate\Support\Carbon::parse($event->end_at)->translatedFormat('d M Y H:i') }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                @if($event->audience === 'siswa')
                                    <span class="calendar-badge badge-student">
                                        Siswa
                                    </span>
                                @else
                                    <span class="calendar-badge badge-all">
                                        Semua
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($event->is_published)
                                    <span class="calendar-badge badge-published">
                                        Dipublikasikan
                                    </span>
                                @else
                                    <span class="calendar-badge badge-draft">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="event-actions">

                                    {{-- EDIT: KIRIM ID, BUKAN OBJEK --}}
                                    <a
                                        href="{{ route('admin.academic-calendar.edit', $event->id) }}"
                                        class="event-action"
                                        title="Edit kegiatan"
                                    >
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    {{-- TOGGLE PUBLIKASI: KIRIM ID --}}
                                    <form
                                        action="{{ route('admin.academic-calendar.toggle-publish', $event->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin mengubah status publikasi kegiatan ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="event-action"
                                            title="{{ $event->is_published ? 'Jadikan draft' : 'Publikasikan' }}"
                                        >
                                            <i class="fas {{ $event->is_published ? 'fa-eye-slash' : 'fa-globe' }}"></i>
                                        </button>
                                    </form>

                                    {{-- HAPUS: KIRIM ID --}}
                                    <form
                                        action="{{ route('admin.academic-calendar.destroy', $event->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kegiatan ini? Data yang dihapus tidak dapat dikembalikan.')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="event-action delete"
                                            title="Hapus kegiatan"
                                        >
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-calendar">
                                <i class="far fa-calendar-times"></i>
                                <strong>Belum Ada Kegiatan Akademik</strong>
                                <span>
                                    Tambahkan kegiatan akademik untuk mulai mengisi kalender sekolah.
                                </span>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        {{-- PAGINATION --}}
        @if(method_exists($calendarEvents, 'links'))

            <div class="calendar-pagination">

                <div class="calendar-pagination-info">
                    Menampilkan {{ $calendarEvents->firstItem() ?? 0 }}
                    - {{ $calendarEvents->lastItem() ?? 0 }}
                    dari {{ $calendarEvents->total() }} kegiatan
                </div>

                <div>
                    {{ $calendarEvents->withQueryString()->links() }}
                </div>

            </div>

        @endif

    </div>
</div>

@endsection
