
@extends('admin.layouts.app')

@section('title', 'Edit Agenda Sekolah')

@section('content')
@include('admin.announcements.partials.styles')

<div class="info-page">
    <a href="{{ route('admin.school-events.index') }}" class="info-back">
        <i class="fas fa-arrow-left"></i> Kembali ke Agenda Sekolah
    </a>

    <div class="info-heading">
        <div>
            <h2>Edit Agenda Sekolah</h2>
            <p>Perbarui informasi kegiatan sekolah.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="info-alert info-error">
            <div><strong>Periksa kembali data:</strong>
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        </div>
    @endif

    <div class="info-form">
        <div class="info-form-head">
            <h3>Edit Informasi Kegiatan</h3>
            <p>Perbarui informasi agenda {{ $event->title }}.</p>
        </div>

        <form action="{{ route('admin.school-events.update', $event->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="info-field">
                <label>Nama Kegiatan *</label>
                <input type="text" name="title" class="info-input"
                       value="{{ old('title', $event->title) }}" required>
                @error('title')<span class="info-field-error">{{ $message }}</span>@enderror
            </div>

            <div class="info-field">
                <label>Deskripsi Kegiatan</label>
                <textarea name="description" rows="6" class="info-input">{{ old('description', $event->description) }}</textarea>
                @error('description')<span class="info-field-error">{{ $message }}</span>@enderror
            </div>

            <div class="info-grid">
                <div class="info-field">
                    <label>Waktu Mulai *</label>
                    <input type="datetime-local" name="start_at" class="info-input"
                           value="{{ old('start_at', \Carbon\Carbon::parse($event->start_at)->format('Y-m-d\TH:i')) }}" required>
                    @error('start_at')<span class="info-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="info-field">
                    <label>Waktu Selesai</label>
                    <input type="datetime-local" name="end_at" class="info-input"
                           value="{{ old('end_at', $event->end_at ? \Carbon\Carbon::parse($event->end_at)->format('Y-m-d\TH:i') : '') }}">
                    @error('end_at')<span class="info-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="info-field">
                    <label>Lokasi Kegiatan</label>
                    <input type="text" name="location" class="info-input"
                           value="{{ old('location', $event->location) }}">
                    @error('location')<span class="info-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="info-field">
                    <label>Sasaran Kegiatan *</label>
                    <select name="audience" class="info-input" required>
                        <option value="all" {{ old('audience', $event->audience) === 'all' ? 'selected' : '' }}>Semua pengguna</option>
                        <option value="siswa" {{ old('audience', $event->audience) === 'siswa' ? 'selected' : '' }}>Siswa</option>
                    </select>
                </div>
            </div>

            <div class="info-field">
                <label>Status Publikasi</label>
                <div class="info-check">
                    <input type="checkbox" name="is_published" value="1" id="is_published"
                           {{ old('is_published', $event->is_published) ? 'checked' : '' }}>
                    <div>
                        <strong>Terbitkan agenda</strong>
                        <small>Jika dicentang, agenda tampil di menu Agenda dan Kalender Akademik siswa.</small>
                    </div>
                </div>
            </div>

            <div class="info-footer">
                <a href="{{ route('admin.school-events.index') }}" class="info-btn info-light">Batal</a>
                <button type="submit" class="info-btn info-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
