
@extends('admin.layouts.app')

@section('title', 'Agenda Sekolah')

@section('content')
@include('admin.announcements.partials.styles')

<div class="info-page">
    <div class="info-heading">
        <div>
            <h2>Agenda Sekolah</h2>
            <p>Kelola kegiatan dan acara sekolah yang akan ditampilkan kepada siswa.</p>
        </div>
        <a href="{{ route('admin.school-events.create') }}" class="info-btn info-primary">
            <i class="fas fa-plus"></i> Tambah Agenda
        </a>
    </div>

    @if(session('success'))
        <div class="info-alert info-success"><i class="fas fa-check-circle"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="info-alert info-error"><i class="fas fa-exclamation-circle"></i>{{ session('error') }}</div>
    @endif

    <div class="info-stats">
        <div class="info-stat">
            <div class="info-stat-icon"><i class="fas fa-calendar-alt"></i></div>
            <div><small>Total Agenda</small><strong>{{ $total }}</strong></div>
        </div>
        <div class="info-stat">
            <div class="info-stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div><small>Sudah Terbit</small><strong>{{ $published }}</strong></div>
        </div>
        <div class="info-stat">
            <div class="info-stat-icon gold"><i class="fas fa-file-alt"></i></div>
            <div><small>Draft</small><strong>{{ $draft }}</strong></div>
        </div>
    </div>

    <div class="info-card">
        <div class="info-card-head">
            <h3>Daftar Agenda Sekolah</h3>
            <p>Jadwal kegiatan sekolah yang dikelola administrator.</p>
        </div>

        <div class="info-table-wrap">
            <table class="info-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kegiatan</th>
                        <th>Waktu Pelaksanaan</th>
                        <th>Lokasi</th>
                        <th>Sasaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $i => $event)
                        <tr>
                            <td>{{ $events->firstItem() + $i }}</td>
                            <td>
                                <div class="info-title">{{ $event->title }}</div>
                                <span class="info-muted">{{ $event->slug }}</span>
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($event->start_at)->translatedFormat('d M Y, H:i') }}
                                @if($event->end_at)
                                    <span class="info-muted">s.d. {{ \Carbon\Carbon::parse($event->end_at)->translatedFormat('d M Y, H:i') }}</span>
                                @endif
                            </td>
                            <td>{{ $event->location ?: '-' }}</td>
                            <td>{{ $event->audience === 'all' ? 'Semua' : 'Siswa' }}</td>
                            <td>
                                @if($event->is_published)
                                    <span class="info-badge info-published">Terbit</span>
                                @else
                                    <span class="info-badge info-draft">Draft</span>
                                @endif
                            </td>
                            <td>
                                <div class="info-actions">
                                    <a href="{{ route('admin.school-events.edit', $event->id) }}"
                                       class="info-icon-btn" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('admin.school-events.toggle-publish', $event->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="info-icon-btn green" title="Ubah publikasi">
                                            <i class="fas fa-power-off"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.school-events.destroy', $event->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus agenda sekolah ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="info-icon-btn red" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7">
                            <div class="info-empty">
                                <i class="fas fa-calendar-times"></i>
                                <strong>Belum ada agenda sekolah</strong>
                                Silakan tambahkan agenda kegiatan sekolah.
                            </div>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($events->hasPages())
            <div class="info-pagination">{{ $events->links() }}</div>
        @endif
    </div>
</div>
@endsection
