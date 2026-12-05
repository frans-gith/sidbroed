
@extends('admin.layouts.app')

@section('title', 'Buat Pengumuman')

@section('content')
@include('admin.announcements.partials.styles')

<div class="info-page">
    <a href="{{ route('admin.announcements.index') }}" class="info-back">
        <i class="fas fa-arrow-left"></i> Kembali ke Pengumuman
    </a>

    <div class="info-heading">
        <div>
            <h2>Buat Pengumuman</h2>
            <p>Tulis informasi yang akan disampaikan kepada siswa.</p>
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
            <h3>Informasi Pengumuman</h3>
            <p>Kolom bertanda * wajib diisi.</p>
        </div>

        <form action="{{ route('admin.announcements.store') }}" method="POST">
            @csrf

            <div class="info-field">
                <label>Judul Pengumuman *</label>
                <input type="text" name="title" class="info-input @error('title') is-invalid @enderror"
                       value="{{ old('title') }}" maxlength="200" placeholder="Masukkan judul pengumuman" required>
                @error('title')<span class="info-field-error">{{ $message }}</span>@enderror
            </div>

            <div class="info-field">
                <label>Isi Pengumuman *</label>
                <textarea name="content" rows="9" class="info-input @error('content') is-invalid @enderror"
                          placeholder="Tuliskan isi pengumuman secara lengkap..." required>{{ old('content') }}</textarea>
                @error('content')<span class="info-field-error">{{ $message }}</span>@enderror
            </div>

            <div class="info-grid">
                <div class="info-field">
                    <label>Sasaran Pengumuman *</label>
                    <select name="audience" class="info-input" required>
                        <option value="all" {{ old('audience', 'all') === 'all' ? 'selected' : '' }}>Semua pengguna</option>
                        <option value="siswa" {{ old('audience') === 'siswa' ? 'selected' : '' }}>Siswa</option>
                    </select>
                </div>
                <div class="info-field">
                    <label>Status Publikasi</label>
                    <div class="info-check">
                        <input type="checkbox" name="is_published" value="1" id="is_published"
                               {{ old('is_published') ? 'checked' : '' }}>
                        <div>
                            <strong>Terbitkan pengumuman</strong>
                            <small>Jika dicentang, pengumuman langsung tampil di portal siswa.</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="info-footer">
                <a href="{{ route('admin.announcements.index') }}" class="info-btn info-light">Batal</a>
                <button type="submit" class="info-btn info-primary"><i class="fas fa-save"></i> Simpan Pengumuman</button>
            </div>
        </form>
    </div>
</div>
@endsection
