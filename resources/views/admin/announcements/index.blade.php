
@extends('admin.layouts.app')

@section('title', 'Pengumuman')

@section('content')
@include('admin.announcements.partials.styles')

<div class="info-page">
    <div class="info-heading">
        <div>
            <h2>Pengumuman Sekolah</h2>
            <p>Kelola informasi dan pemberitahuan yang akan ditampilkan kepada siswa.</p>
        </div>
        <a href="{{ route('admin.announcements.create') }}" class="info-btn info-primary">
            <i class="fas fa-plus"></i> Buat Pengumuman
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
            <div class="info-stat-icon"><i class="fas fa-bullhorn"></i></div>
            <div><small>Total Pengumuman</small><strong>{{ $total }}</strong></div>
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
            <h3>Daftar Pengumuman</h3>
            <p>Pengumuman yang dibuat oleh administrator sekolah.</p>
        </div>

        <div class="info-table-wrap">
            <table class="info-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Pengumuman</th>
                        <th>Sasaran</th>
                        <th>Dibuat Oleh</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($announcements as $i => $item)
                        <tr>
                            <td>{{ $announcements->firstItem() + $i }}</td>
                            <td>
                                <div class="info-title">{{ $item->title }}</div>
                                <span class="info-muted">{{ $item->slug }}</span>
                            </td>
                            <td>{{ $item->audience === 'all' ? 'Semua' : 'Siswa' }}</td>
                            <td>{{ $item->creator_name ?? 'Administrator' }}</td>
                            <td>
                                @if($item->is_published)
                                    <span class="info-badge info-published">Terbit</span>
                                @else
                                    <span class="info-badge info-draft">Draft</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y') }}</td>
                            <td>
                                <div class="info-actions">
                                    <a href="{{ route('admin.announcements.edit', $item->id) }}"
                                       class="info-icon-btn" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('admin.announcements.toggle-publish', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="info-icon-btn green" type="submit" title="Ubah publikasi">
                                            <i class="fas fa-power-off"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.announcements.destroy', $item->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus pengumuman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="info-icon-btn red" type="submit" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7">
                            <div class="info-empty">
                                <i class="fas fa-bullhorn"></i>
                                <strong>Belum ada pengumuman</strong>
                                Silakan buat pengumuman pertama.
                            </div>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($announcements->hasPages())
            <div class="info-pagination">{{ $announcements->links() }}</div>
        @endif
    </div>
</div>
@endsection
