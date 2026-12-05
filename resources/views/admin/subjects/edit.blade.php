
@extends('admin.layouts.app')

@section('title', 'Edit Mata Pelajaran')

@section('content')
<style>
    .sb-edit-page {
        max-width: 100%;
        color: #26384d;
        padding-bottom: 25px;
    }

    .sb-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .sb-heading small {
        display: block;
        color: #8797aa;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.1px;
        margin-bottom: 5px;
    }

    .sb-heading h2 {
        color: #183253;
        font-size: 22px;
        font-weight: 800;
        margin: 0 0 4px;
    }

    .sb-heading p {
        color: #8795a7;
        font-size: 11px;
        margin: 0;
    }

    .sb-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #647991;
        background: #f0f4f8;
        padding: 9px 13px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 10px;
        font-weight: 700;
    }

    .sb-back:hover {
        background: #e4ebf2;
        color: #183253;
    }

    .sb-card {
        max-width: 100%;
        background: #fff;
        border: 1px solid #e3eaf2;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(24, 50, 83, .035);
    }

    .sb-card-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 19px;
        border-bottom: 1px solid #edf1f5;
    }

    .sb-card-head h3 {
        color: #203a59;
        font-size: 13px;
        font-weight: 800;
        margin: 0 0 4px;
    }

    .sb-card-head p {
        color: #8b99aa;
        font-size: 10px;
        margin: 0;
    }

    .sb-edit-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: #edf4fc;
        color: #315e8c;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sb-card-body {
        padding: 18px 19px;
    }

    .sb-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .sb-field {
        margin-bottom: 13px;
        min-width: 0;
    }

    .sb-field label.sb-label {
        display: block;
        color: #52667e;
        font-size: 10px;
        font-weight: 750;
        margin-bottom: 6px;
    }

    .sb-required {
        color: #d45b55;
    }

    .sb-input,
    .sb-textarea {
        width: 100%;
        border: 1px solid #dce4ed;
        border-radius: 6px;
        padding: 9px 11px;
        background: #fff;
        color: #34475e;
        font-size: 10px;
        outline: none;
        transition: .2s;
    }

    .sb-input {
        height: 36px;
    }

    .sb-textarea {
        min-height: 65px;
        resize: vertical;
    }

    .sb-input:focus,
    .sb-textarea:focus {
        border-color: #668bb5;
        box-shadow: 0 0 0 3px rgba(49, 93, 137, .08);
    }

    .sb-input::placeholder,
    .sb-textarea::placeholder {
        color: #a7b2bf;
    }

    .sb-invalid {
        display: block;
        color: #c34e48;
        font-size: 9px;
        margin-top: 5px;
    }

    .sb-teacher-section {
        margin-top: 2px;
        border: 1px solid #e4eaf1;
        border-radius: 8px;
        padding: 13px;
    }

    .sb-teacher-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 11px;
    }

    .sb-teacher-title {
        color: #294663;
        font-size: 11px;
        font-weight: 800;
        margin: 0 0 3px;
    }

    .sb-teacher-desc {
        color: #93a0b0;
        font-size: 9px;
        margin: 0;
    }

    .sb-active-year {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border-radius: 5px;
        background: #edf5ff;
        color: #315e8c;
        font-size: 9px;
        font-weight: 750;
        white-space: nowrap;
    }

    .sb-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }

    .sb-toolbar-left {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .sb-count {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        border-radius: 5px;
        background: #edf4fc;
        color: #315e8c;
        font-size: 9px;
        font-weight: 800;
    }

    .sb-count i {
        font-size: 10px;
    }

    .sb-toolbar-actions {
        display: flex;
        gap: 10px;
    }

    .sb-link-btn {
        border: 0;
        background: transparent;
        padding: 4px 0;
        color: #35699b;
        font-size: 9px;
        font-weight: 750;
        cursor: pointer;
    }

    .sb-link-btn:hover {
        color: #183253;
        text-decoration: underline;
    }

    .sb-search {
        position: relative;
        margin-bottom: 10px;
    }

    .sb-search i {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #9aa8b8;
        font-size: 10px;
    }

    .sb-search input {
        width: 100%;
        height: 34px;
        border: 1px solid #e0e7ef;
        border-radius: 6px;
        padding: 8px 10px 8px 30px;
        outline: none;
        color: #34475e;
        font-size: 10px;
    }

    .sb-search input:focus {
        border-color: #668bb5;
    }

    .sb-teacher-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 7px;
        max-height: 480px;
        overflow-y: auto;
        padding: 2px 3px 2px 1px;
    }

    .sb-teacher-option {
        display: flex !important;
        align-items: center;
        gap: 8px;
        min-width: 0;
        min-height: 43px;
        padding: 6px 8px;
        margin: 0 !important;
        border: 1px solid #e1e8f0;
        border-radius: 6px;
        background: #fff;
        cursor: pointer;
        transition: .18s;
    }

    .sb-teacher-option:hover {
        border-color: #9ab4d0;
        background: #f8fbff;
    }

    .sb-teacher-option.is-selected {
        border-color: #668fbd;
        background: #f2f7ff;
    }

    .sb-teacher-option input {
        width: 13px;
        height: 13px;
        flex: 0 0 auto;
        margin: 0;
        accent-color: #285d9d;
        cursor: pointer;
    }

    .sb-teacher-initial {
        width: 23px;
        height: 23px;
        flex: 0 0 23px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        background: #edf3fc;
        color: #315e94;
        font-size: 9px;
        font-weight: 850;
        text-transform: uppercase;
    }

    .sb-teacher-info {
        min-width: 0;
        flex: 1;
    }

    .sb-teacher-name {
        display: block;
        color: #344c68;
        font-size: 8.5px;
        font-weight: 800;
        line-height: 1.4;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .sb-teacher-nuptk {
        display: block;
        color: #9aa7b6;
        font-size: 7px;
        margin-top: 2px;
        line-height: 1.3;
    }

    .sb-no-teacher {
        grid-column: 1 / -1;
        text-align: center;
        padding: 25px 10px;
        color: #9aa6b5;
        font-size: 10px;
        border: 1px dashed #dce4ed;
        border-radius: 7px;
    }

    .sb-info {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 10px;
        margin-top: 11px;
        border: 1px solid #d8e7ff;
        border-radius: 6px;
        background: #f3f7ff;
        color: #617b9d;
        font-size: 9px;
        line-height: 1.6;
    }

    .sb-info i {
        margin-top: 2px;
        color: #4778b2;
    }

    .sb-alert {
        padding: 10px 13px;
        border-radius: 6px;
        margin-bottom: 13px;
        font-size: 10px;
    }

    .sb-alert-success {
        background: #eaf7ef;
        border: 1px solid #ccebd8;
        color: #267747;
    }

    .sb-alert-danger {
        background: #fff0ef;
        border: 1px solid #f4d4d1;
        color: #b84c45;
    }

    .sb-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        padding: 13px 19px;
        border-top: 1px solid #edf1f5;
        background: #fff;
    }

    .sb-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 13px;
        border: 0;
        border-radius: 5px;
        text-decoration: none;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .sb-btn-light {
        background: #edf1f5;
        color: #53677d;
    }

    .sb-btn-light:hover {
        background: #e0e7ef;
        color: #183253;
    }

    .sb-btn-primary {
        background: #285c9d;
        color: #fff;
    }

    .sb-btn-primary:hover {
        background: #1d477b;
        color: #fff;
    }

    @media(max-width:650px) {
        .sb-top {
            align-items: flex-start;
        }

        .sb-grid,
        .sb-teacher-list {
            grid-template-columns: 1fr;
        }

        .sb-card-body {
            padding: 13px;
        }

        .sb-teacher-head {
            align-items: flex-start;
            flex-direction: column;
        }

        .sb-footer {
            flex-direction: column-reverse;
        }

        .sb-footer .sb-btn {
            width: 100%;
        }
    }
</style>

<div class="sb-edit-page">

    <div class="sb-top">
        <div class="sb-heading">
            <small>MANAJEMEN AKADEMIK</small>
            <h2>Edit Mata Pelajaran</h2>
            <p>Perbarui informasi {{ $subject->name }}.</p>
        </div>

        <a href="{{ route('admin.subjects.index') }}" class="sb-back">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="sb-alert sb-alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="sb-alert sb-alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="sb-alert sb-alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul style="margin:6px 0 0;padding-left:17px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="sb-card">

        <div class="sb-card-head">
            <div>
                <h3>Perbarui Informasi</h3>
                <p>Ubah informasi mata pelajaran dan guru pengampu.</p>
            </div>
            <div class="sb-edit-icon">
                <i class="fas fa-pen"></i>
            </div>
        </div>

        <form action="{{ route('admin.subjects.update', $subject) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="sb-card-body">

                {{-- INFORMASI MAPEL --}}
                <div class="sb-grid">
                    <div class="sb-field">
                        <label class="sb-label">
                            Kode Mata Pelajaran <span class="sb-required">*</span>
                        </label>

                        <input type="text" name="code" class="sb-input"
                            value="{{ old('code', $subject->code) }}"
                            placeholder="Masukkan kode mata pelajaran" required>

                        @error('code')
                            <span class="sb-invalid">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="sb-field">
                        <label class="sb-label">
                            Nama Mata Pelajaran <span class="sb-required">*</span>
                        </label>

                        <input type="text" name="name" class="sb-input"
                            value="{{ old('name', $subject->name) }}"
                            placeholder="Masukkan nama mata pelajaran" required>

                        @error('name')
                            <span class="sb-invalid">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="sb-field">
                    <label class="sb-label">Deskripsi</label>

                    <textarea name="description" class="sb-textarea"
                        placeholder="Tuliskan deskripsi mata pelajaran...">{{ old('description', $subject->description) }}</textarea>

                    @error('description')
                        <span class="sb-invalid">{{ $message }}</span>
                    @enderror
                </div>

                {{-- CHECKLIST GURU --}}
                <div class="sb-teacher-section">

                    <div class="sb-teacher-head">
                        <div>
                            <h4 class="sb-teacher-title">
                                <i class="fas fa-users"></i>
                                Guru Pengampu
                            </h4>
                            <p class="sb-teacher-desc">
                                Centang guru yang akan ditugaskan mengampu mata pelajaran ini.
                            </p>
                        </div>

                        @if ($activeAcademicYear)
                            <span class="sb-active-year">
                                <i class="fas fa-calendar-check"></i>
                                {{ $activeAcademicYear->name }}
                            </span>
                        @else
                            <span class="sb-active-year" style="background:#fff0ef;color:#b84c45;">
                                Tahun akademik belum aktif
                            </span>
                        @endif
                    </div>

                    <div class="sb-toolbar">
                        <div class="sb-toolbar-left">
                            <span class="sb-count">
                                <i class="fas fa-user-check"></i>
                                <span id="sbSelectedCount">0 guru dipilih</span>
                            </span>
                        </div>

                        <div class="sb-toolbar-actions">
                            <button type="button" class="sb-link-btn" id="sbSelectAll">
                                Pilih Semua
                            </button>
                            <button type="button" class="sb-link-btn" id="sbClearAll">
                                Hapus Pilihan
                            </button>
                        </div>
                    </div>

                    <div class="sb-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="sbTeacherSearch"
                            placeholder="Cari nama guru atau NUPTK...">
                    </div>

                    <div class="sb-teacher-list" id="sbTeacherList">

                        @forelse ($teachers as $teacher)
                            @php
                                $teacherName = $teacher->user->name ?? 'Guru #' . $teacher->id;
                                $initial = mb_substr(trim($teacherName), 0, 1);
                                $nuptk = $teacher->nuptk ?? $teacher->user->username ?? '-';

                                $isChecked = in_array(
                                    $teacher->id,
                                    old('teacher_ids', $selectedTeacherIds ?? [])
                                );
                            @endphp

                            <label class="sb-teacher-option {{ $isChecked ? 'is-selected' : '' }}"
                                data-search="{{ strtolower($teacherName . ' ' . $nuptk) }}">

                                <input type="checkbox"
                                    name="teacher_ids[]"
                                    value="{{ $teacher->id }}"
                                    class="sb-teacher-checkbox"
                                    {{ $isChecked ? 'checked' : '' }}>

                                <span class="sb-teacher-initial">
                                    {{ $initial }}
                                </span>

                                <span class="sb-teacher-info">
                                    <span class="sb-teacher-name">
                                        {{ $teacherName }}
                                    </span>
                                    <span class="sb-teacher-nuptk">
                                        NUPTK: {{ $nuptk }}
                                    </span>
                                </span>

                            </label>
                        @empty
                            <div class="sb-no-teacher">
                                <i class="fas fa-user-slash"></i>
                                Belum ada data guru aktif.
                            </div>
                        @endforelse

                    </div>

                    @error('teacher_ids')
                        <span class="sb-invalid">{{ $message }}</span>
                    @enderror

                    @error('teacher_ids.*')
                        <span class="sb-invalid">{{ $message }}</span>
                    @enderror

                    <div class="sb-info">
                        <i class="fas fa-info-circle"></i>
                        <span>
                            Guru yang dicentang akan ditugaskan untuk semua kelas
                            pada tahun akademik aktif. Guru yang tidak dicentang
                            akan dihapus dari penugasan umum tahun akademik aktif.
                            Riwayat penugasan tahun akademik sebelumnya tetap tersimpan.
                        </span>
                    </div>

                </div>

            </div>

            <div class="sb-footer">
                <a href="{{ route('admin.subjects.index') }}" class="sb-btn sb-btn-light">
                    Batal
                </a>

                <button type="submit" class="sb-btn sb-btn-primary"
                    onclick="return confirm('Simpan perubahan mata pelajaran dan daftar guru pengampu?')">
                    <i class="fas fa-save"></i>
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('.sb-teacher-checkbox');
    const countLabel = document.getElementById('sbSelectedCount');
    const selectAllButton = document.getElementById('sbSelectAll');
    const clearAllButton = document.getElementById('sbClearAll');
    const searchInput = document.getElementById('sbTeacherSearch');
    const teacherOptions = document.querySelectorAll('.sb-teacher-option');

    function updateCount() {
        let total = 0;

        checkboxes.forEach(function (checkbox) {
            if (checkbox.checked) {
                total++;
                checkbox.closest('.sb-teacher-option').classList.add('is-selected');
            } else {
                checkbox.closest('.sb-teacher-option').classList.remove('is-selected');
            }
        });

        countLabel.textContent = total + ' guru dipilih';
    }

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateCount);
    });

    selectAllButton.addEventListener('click', function () {
        teacherOptions.forEach(function (option) {
            if (option.style.display !== 'none') {
                const checkbox = option.querySelector('.sb-teacher-checkbox');
                if (checkbox) checkbox.checked = true;
            }
        });

        updateCount();
    });

    clearAllButton.addEventListener('click', function () {
        checkboxes.forEach(function (checkbox) {
            checkbox.checked = false;
        });

        updateCount();
    });

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();

        teacherOptions.forEach(function (option) {
            const searchText = option.getAttribute('data-search') || '';
            option.style.display = searchText.includes(keyword) ? 'flex' : 'none';
        });
    });

    updateCount();
});
</script>
@endsection
