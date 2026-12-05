
<style>
    .cal-form-card { background:#fff; border:1px solid #e8edf4; border-radius:15px; padding:24px; max-width:900px; }
    .cal-back { display:inline-flex; gap:8px; align-items:center; color:#52647c; text-decoration:none; font-size:12px; font-weight:700; margin-bottom:18px; }
    .cal-form-title { margin:0 0 7px; font-size:22px; font-weight:800; color:#172b4d; }
    .cal-form-subtitle { margin:0 0 24px; color:#718096; font-size:12px; }
    .cal-field { margin-bottom:19px; }
    .cal-field label { display:block; color:#34445b; font-size:12px; font-weight:750; margin-bottom:8px; }
    .cal-field input, .cal-field textarea, .cal-field select { width:100%; border:1px solid #dce3ed; border-radius:9px; padding:11px 12px; color:#26384d; font:inherit; font-size:12px; outline:none; background:#fff; }
    .cal-field input:focus, .cal-field textarea:focus, .cal-field select:focus { border-color:#4778b5; box-shadow:0 0 0 3px rgba(71,120,181,.1); }
    .cal-field textarea { min-height:125px; resize:vertical; }
    .cal-form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
    .cal-hint { display:block; color:#98a4b4; font-size:10px; margin-top:6px; }
    .cal-check { display:flex; align-items:center; gap:9px; color:#52647c; font-size:12px; font-weight:650; }
    .cal-check input { width:16px; height:16px; accent-color:#173b70; }
    .cal-form-actions { display:flex; justify-content:flex-end; gap:10px; padding-top:18px; border-top:1px solid #edf0f5; }
    .cal-cancel { background:#f0f3f7; color:#52647c !important; }
    .cal-submit { background:#173b70; color:#fff; }
    .cal-error { color:#d14343; font-size:11px; margin-top:6px; }
    @media(max-width:600px) { .cal-form-grid { grid-template-columns:1fr; gap:0; } .cal-form-card { padding:17px; } }
</style>

@php
    $editing = isset($event);
    $startValue = old('start_at', $editing ? \Carbon\Carbon::parse($event->start_at)->format('Y-m-d\TH:i') : '');
    $endValue = old('end_at', $editing && $event->end_at ? \Carbon\Carbon::parse($event->end_at)->format('Y-m-d\TH:i') : '');
@endphp

<div class="cal-form-card">
    <a href="{{ route('admin.academic-calendar.index') }}" class="cal-back">
        <i class="fas fa-arrow-left"></i> Kembali ke Kalender Akademik
    </a>

    <h2 class="cal-form-title">{{ $editing ? 'Edit Kegiatan Akademik' : 'Tambah Kegiatan Akademik' }}</h2>
    <p class="cal-form-subtitle">Lengkapi informasi kegiatan yang akan dimasukkan ke kalender akademik sekolah.</p>

    <div class="cal-field">
        <label for="title">Nama Kegiatan <span style="color:#dc4545">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $event->title ?? '') }}"
               placeholder="Contoh: Penilaian Tengah Semester" required maxlength="255">
        @error('title') <div class="cal-error">{{ $message }}</div> @enderror
    </div>

    <div class="cal-form-grid">
        <div class="cal-field">
            <label for="start_at">Tanggal dan Waktu Mulai <span style="color:#dc4545">*</span></label>
            <input type="datetime-local" id="start_at" name="start_at" value="{{ $startValue }}" required>
            @error('start_at') <div class="cal-error">{{ $message }}</div> @enderror
        </div>

        <div class="cal-field">
            <label for="end_at">Tanggal dan Waktu Selesai</label>
            <input type="datetime-local" id="end_at" name="end_at" value="{{ $endValue }}">
            <span class="cal-hint">Kosongkan jika kegiatan hanya berlangsung pada satu waktu.</span>
            @error('end_at') <div class="cal-error">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="cal-field">
        <label for="description">Keterangan Kegiatan</label>
        <textarea id="description" name="description" placeholder="Tuliskan keterangan atau informasi kegiatan...">{{ old('description', $event->description ?? '') }}</textarea>
        @error('description') <div class="cal-error">{{ $message }}</div> @enderror
    </div>

    <div class="cal-field">
        <label for="audience">Sasaran Informasi</label>
        <select id="audience" name="audience" required>
            <option value="all" {{ old('audience', $event->audience ?? 'all') === 'all' ? 'selected' : '' }}>Semua pengguna</option>
            <option value="siswa" {{ old('audience', $event->audience ?? 'all') === 'siswa' ? 'selected' : '' }}>Siswa</option>
        </select>
        @error('audience') <div class="cal-error">{{ $message }}</div> @enderror
    </div>

    <div class="cal-field">
        <label class="cal-check">
            <input type="checkbox" name="is_published" value="1"
                {{ old('is_published', $event->is_published ?? false) ? 'checked' : '' }}>
            Terbitkan kegiatan agar dapat ditampilkan kepada siswa
        </label>
        <span class="cal-hint">Jika tidak dicentang, kegiatan akan disimpan sebagai draft.</span>
    </div>

    <div class="cal-form-actions">
        <a href="{{ route('admin.academic-calendar.index') }}" class="cal-btn cal-cancel">Batal</a>
        <button type="submit" class="cal-btn cal-submit">
            <i class="fas fa-save"></i> {{ $editing ? 'Simpan Perubahan' : 'Simpan Kegiatan' }}
        </button>
    </div>
</div>
