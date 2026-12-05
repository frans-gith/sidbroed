
@extends('admin.layouts.app')

@section('title', 'Edit Tahun Akademik')

@section('content')
@include('admin.academic-years.partials.styles')

<div class="ay-page">

    <a href="{{ route('admin.academic-years.index') }}" class="ay-back">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Data Tahun Akademik
    </a>

    <div class="ay-heading">
        <div>
            <h2>Edit Tahun Akademik</h2>
            <p>Perbarui informasi periode tahun akademik.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="ay-alert ay-alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                Periksa kembali data yang kamu masukkan.
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="ay-form-card">

        <div class="ay-form-title">
            <h3>Edit Informasi Tahun Akademik</h3>
            <p>Ubah data tahun akademik {{ $academicYear->name }}.</p>
        </div>

        <form action="{{ route('admin.academic-years.update', $academicYear->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="ay-form-grid">

                <div class="ay-field full">
                    <label for="name">
                        Nama Tahun Akademik <span class="ay-required">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="ay-input @error('name') is-invalid @enderror"
                        value="{{ old('name', $academicYear->name) }}"
                        placeholder="Contoh: 2026/2027"
                        maxlength="20"
                        required
                    >

                    <small class="ay-hint">
                        Gunakan format tahun akademik, misalnya 2026/2027.
                    </small>

                    @error('name')
                        <span class="ay-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="ay-field">
                    <label for="start_date">
                        Tanggal Mulai <span class="ay-required">*</span>
                    </label>

                    <input
                        type="date"
                        name="start_date"
                        id="start_date"
                        class="ay-input @error('start_date') is-invalid @enderror"
                        value="{{ old('start_date', $academicYear->start_date?->format('Y-m-d')) }}"
                        required
                    >

                    @error('start_date')
                        <span class="ay-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="ay-field">
                    <label for="end_date">
                        Tanggal Selesai <span class="ay-required">*</span>
                    </label>

                    <input
                        type="date"
                        name="end_date"
                        id="end_date"
                        class="ay-input @error('end_date') is-invalid @enderror"
                        value="{{ old('end_date', $academicYear->end_date?->format('Y-m-d')) }}"
                        required
                    >

                    @error('end_date')
                        <span class="ay-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="ay-field full">
                    <label>Status Tahun Akademik</label>

                    <div class="ay-active-option">
                        <input
                            type="checkbox"
                            name="is_active"
                            id="is_active"
                            value="1"
                            {{ old('is_active', $academicYear->is_active) ? 'checked' : '' }}
                        >

                        <div>
                            <strong>Jadikan tahun akademik aktif</strong>
                            <small>
                                Jika dicentang, tahun akademik ini akan menjadi periode aktif
                                dan tahun akademik aktif sebelumnya akan dinonaktifkan.
                            </small>
                        </div>
                    </div>
                </div>

            </div>

            <div class="ay-form-footer">
                <a href="{{ route('admin.academic-years.index') }}" class="ay-btn ay-btn-light">
                    Batal
                </a>

                <button type="submit" class="ay-btn ay-btn-primary">
                    <i class="fas fa-save"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
