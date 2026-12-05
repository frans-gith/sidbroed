
@extends('admin.layouts.app')

@section('title', 'Edit Kalender Akademik')

@section('content')

@php
    $startAt = old(
        'start_at',
        $event->start_at
            ? \Illuminate\Support\Carbon::parse($event->start_at)->format('Y-m-d\TH:i')
            : ''
    );

    $endAt = old(
        'end_at',
        $event->end_at
            ? \Illuminate\Support\Carbon::parse($event->end_at)->format('Y-m-d\TH:i')
            : ''
    );

    $audience = old('audience', $event->audience ?? 'all');
    $isPublished = (bool) old('is_published', $event->is_published ?? false);
@endphp

<style>
    .academic-edit-page { color:#263449; }

    .ae-heading {
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:15px;
        margin-bottom:22px;
    }

    .ae-heading h2 {
        color:#14243a;
        font-size:23px;
        font-weight:750;
        margin:0 0 5px;
    }

    .ae-heading p {
        color:#8290a3;
        font-size:13px;
        margin:0;
    }

    .ae-back {
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:10px 14px;
        border:1px solid #e5eaf0;
        border-radius:8px;
        background:#fff;
        color:#52647a;
        text-decoration:none;
        font-size:12px;
        font-weight:650;
    }

    .ae-back:hover {
        background:#f8fafc;
        color:#14243a;
    }

    .ae-card {
        background:#fff;
        border:1px solid #e9edf2;
        border-radius:13px;
        overflow:hidden;
        margin-bottom:18px;
    }

    .ae-card-header {
        display:flex;
        align-items:center;
        gap:11px;
        padding:17px 21px;
        border-bottom:1px solid #edf0f4;
    }

    .ae-card-icon {
        width:36px;
        height:36px;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:9px;
        background:#edf3f8;
        color:#203f63;
        font-size:14px;
    }

    .ae-card-header h3 {
        color:#14243a;
        font-size:14px;
        font-weight:750;
        margin:0 0 3px;
    }

    .ae-card-header p {
        color:#8a97a7;
        font-size:11px;
        margin:0;
    }

    .ae-card-body { padding:21px; }

    .ae-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:18px 20px;
    }

    .ae-field { min-width:0; }
    .ae-field.full { grid-column:1/-1; }

    .ae-label {
        display:block;
        color:#46566c;
        font-size:12px;
        font-weight:700;
        margin-bottom:7px;
    }

    .ae-required { color:#dc5555; }

    .ae-input,
    .ae-select,
    .ae-textarea {
        width:100%;
        border:1px solid #dfe5ec;
        border-radius:8px;
        padding:11px 12px;
        color:#34465d;
        background:#fff;
        font-family:inherit;
        font-size:12px;
        outline:none;
        transition:.2s;
    }

    .ae-input:focus,
    .ae-select:focus,
    .ae-textarea:focus {
        border-color:#315c79;
        box-shadow:0 0 0 3px rgba(49,92,121,.09);
    }

    .ae-input::placeholder,
    .ae-textarea::placeholder {
        color:#a6b0bd;
    }

    .ae-textarea {
        min-height:125px;
        resize:vertical;
        line-height:1.6;
    }

    .ae-hint {
        color:#98a3b1;
        font-size:10px;
        margin-top:6px;
        line-height:1.5;
    }

    .ae-error {
        color:#dc5555;
        font-size:11px;
        margin-top:6px;
    }

    .ae-input.is-invalid,
    .ae-select.is-invalid,
    .ae-textarea.is-invalid {
        border-color:#dc5555;
    }

    .ae-status-box {
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:15px;
        padding:16px;
        border:1px solid #edf0f4;
        border-radius:9px;
        background:#f8fafc;
    }

    .ae-status-title {
        color:#34465d;
        font-size:12px;
        font-weight:750;
        margin-bottom:4px;
    }

    .ae-status-desc {
        color:#8a97a7;
        font-size:11px;
        line-height:1.5;
    }

    .ae-switch {
        position:relative;
        display:inline-block;
        width:43px;
        height:24px;
        flex-shrink:0;
    }

    .ae-switch input {
        opacity:0;
        width:0;
        height:0;
    }

    .ae-slider {
        position:absolute;
        inset:0;
        border-radius:30px;
        background:#cbd3dc;
        cursor:pointer;
        transition:.2s;
    }

    .ae-slider:before {
        content:"";
        position:absolute;
        width:18px;
        height:18px;
        left:3px;
        top:3px;
        border-radius:50%;
        background:#fff;
        transition:.2s;
    }

    .ae-switch input:checked + .ae-slider {
        background:#21865f;
    }

    .ae-switch input:checked + .ae-slider:before {
        transform:translateX(19px);
    }

    .ae-alert {
        padding:13px 15px;
        border-radius:9px;
        margin-bottom:18px;
        font-size:12px;
    }

    .ae-alert-danger {
        color:#b83e3e;
        background:#fff0f0;
        border:1px solid #f4cccc;
    }

    .ae-alert-success {
        color:#18845b;
        background:#eaf8f0;
        border:1px solid #ccebd9;
    }

    .ae-footer {
        display:flex;
        justify-content:flex-end;
        align-items:center;
        gap:9px;
        flex-wrap:wrap;
        padding:17px 21px;
        background:#fafbfd;
        border-top:1px solid #edf0f4;
    }

    .ae-btn {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        padding:11px 17px;
        border-radius:8px;
        font-size:12px;
        font-weight:700;
        text-decoration:none;
        border:1px solid transparent;
        cursor:pointer;
        transition:.2s;
    }

    .ae-btn-cancel {
        color:#64748b;
        background:#fff;
        border-color:#dfe5ec;
    }

    .ae-btn-cancel:hover {
        color:#334155;
        background:#f1f5f9;
    }

    .ae-btn-save {
        color:#fff;
        background:#14243a;
        border-color:#14243a;
    }

    .ae-btn-save:hover {
        color:#fff;
        background:#203f63;
    }

    @media(max-width:700px) {
        .ae-grid { grid-template-columns:1fr; }
        .ae-field.full { grid-column:auto; }
        .ae-card-body { padding:16px; }
        .ae-heading h2 { font-size:20px; }
    }

    @media(max-width:420px) {
        .ae-footer { flex-direction:column-reverse; }
        .ae-footer .ae-btn { width:100%; }
    }
</style>

<div class="academic-edit-page">

    {{-- HEADER --}}
    <div class="ae-heading">
        <div>
            <h2>Edit Kalender Akademik</h2>
            <p>Perbarui informasi dan pengaturan kegiatan akademik sekolah.</p>
        </div>

        <a href="{{ route('admin.academic-calendar.index') }}" class="ae-back">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- PESAN VALIDASI --}}
    @if($errors->any())
        <div class="ae-alert ae-alert-danger">
            <strong>
                <i class="fas fa-exclamation-circle me-1"></i>
                Periksa kembali data yang dimasukkan:
            </strong>

            <ul class="mb-0 mt-2 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="ae-alert ae-alert-success">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    <form
        action="{{ route('admin.academic-calendar.update', $event) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        {{-- INFORMASI KEGIATAN --}}
        <div class="ae-card">
            <div class="ae-card-header">
                <div class="ae-card-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>

                <div>
                    <h3>Informasi Kegiatan</h3>
                    <p>Atur nama, slug, dan deskripsi kegiatan akademik.</p>
                </div>
            </div>

            <div class="ae-card-body">
                <div class="ae-grid">

                    <div class="ae-field full">
                        <label class="ae-label">
                            Nama Kegiatan <span class="ae-required">*</span>
                        </label>

                        <input
                            type="text"
                            name="title"
                            class="ae-input @error('title') is-invalid @enderror"
                            value="{{ old('title', $event->title) }}"
                            placeholder="Contoh: Ujian Tengah Semester Ganjil"
                            required
                        >

                        @error('title')
                            <div class="ae-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="ae-field full">
                        <label class="ae-label">Slug</label>

                        <input
                            type="text"
                            name="slug"
                            class="ae-input @error('slug') is-invalid @enderror"
                            value="{{ old('slug', $event->slug) }}"
                            placeholder="contoh-ujian-tengah-semester"
                        >

                        <div class="ae-hint">
                            Digunakan sebagai identitas URL kegiatan. Jika controller membuat slug otomatis,
                            penanganan slug tetap dilakukan di controller.
                        </div>

                        @error('slug')
                            <div class="ae-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="ae-field full">
                        <label class="ae-label">Deskripsi Kegiatan</label>

                        <textarea
                            name="description"
                            class="ae-textarea @error('description') is-invalid @enderror"
                            placeholder="Tuliskan keterangan atau informasi lengkap kegiatan akademik..."
                        >{{ old('description', $event->description) }}</textarea>

                        @error('description')
                            <div class="ae-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- WAKTU KEGIATAN --}}
        <div class="ae-card">
            <div class="ae-card-header">
                <div class="ae-card-icon">
                    <i class="fas fa-clock"></i>
                </div>

                <div>
                    <h3>Jadwal Kegiatan</h3>
                    <p>Tentukan waktu mulai dan waktu selesai kegiatan.</p>
                </div>
            </div>

            <div class="ae-card-body">
                <div class="ae-grid">

                    <div class="ae-field">
                        <label class="ae-label">
                            Waktu Mulai <span class="ae-required">*</span>
                        </label>

                        <input
                            type="datetime-local"
                            name="start_at"
                            class="ae-input @error('start_at') is-invalid @enderror"
                            value="{{ $startAt }}"
                            required
                        >

                        @error('start_at')
                            <div class="ae-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="ae-field">
                        <label class="ae-label">Waktu Selesai</label>

                        <input
                            type="datetime-local"
                            name="end_at"
                            class="ae-input @error('end_at') is-invalid @enderror"
                            value="{{ $endAt }}"
                        >

                        <div class="ae-hint">
                            Kosongkan jika kegiatan tidak memiliki waktu selesai.
                        </div>

                        @error('end_at')
                            <div class="ae-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- PUBLIKASI --}}
        <div class="ae-card">
            <div class="ae-card-header">
                <div class="ae-card-icon">
                    <i class="fas fa-globe"></i>
                </div>

                <div>
                    <h3>Pengaturan Publikasi</h3>
                    <p>Atur siapa yang dapat melihat kegiatan dan status publikasinya.</p>
                </div>
            </div>

            <div class="ae-card-body">
                <div class="ae-grid">

                    <div class="ae-field full">
                        <label class="ae-label">
                            Audiens <span class="ae-required">*</span>
                        </label>

                        <select
                            name="audience"
                            class="ae-select @error('audience') is-invalid @enderror"
                            required
                        >
                            <option value="all" {{ $audience === 'all' ? 'selected' : '' }}>
                                Semua Pengguna
                            </option>

                            <option value="siswa" {{ $audience === 'siswa' ? 'selected' : '' }}>
                                Siswa
                            </option>
                        </select>

                        <div class="ae-hint">
                            Pilih Semua Pengguna jika informasi ditujukan untuk seluruh pengguna portal.
                        </div>

                        @error('audience')
                            <div class="ae-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="ae-field full">
                        <div class="ae-status-box">
                            <div>
                                <div class="ae-status-title">Publikasikan Kegiatan</div>
                                <div class="ae-status-desc">
                                    Aktifkan agar kegiatan dapat ditampilkan pada kalender sesuai audiens yang dipilih.
                                    Nonaktifkan untuk menyimpan sebagai draft.
                                </div>
                            </div>

                            <label class="ae-switch">
                                <input
                                    type="checkbox"
                                    name="is_published"
                                    value="1"
                                    {{ $isPublished ? 'checked' : '' }}
                                >
                                <span class="ae-slider"></span>
                            </label>
                        </div>

                        @error('is_published')
                            <div class="ae-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- FOOTER --}}
            <div class="ae-footer">
                <a
                    href="{{ route('admin.academic-calendar.index') }}"
                    class="ae-btn ae-btn-cancel"
                >
                    <i class="fas fa-times"></i>
                    Batal
                </a>

                <button type="submit" class="ae-btn ae-btn-save">
                    <i class="fas fa-save"></i>
                    Simpan Perubahan
                </button>
            </div>
        </div>

    </form>

</div>

@endsection
