
@extends('admin.layouts.app')

@section('title', 'Anggota Kelas')

@section('content')
@include('admin.classes.partials.styles')

<div class="cl-page">
    <a href="{{ route('admin.classes.show', $classRoom) }}" class="cl-back"><i class="fas fa-arrow-left"></i> Kembali ke Detail Kelas</a>

    <div class="cl-head">
        <div>
            <h2>Anggota Kelas {{ $classRoom->name }}</h2>
            <p>Kelola siswa yang terdaftar dalam kelas ini.</p>
        </div>
        <span class="cl-pill"><i class="fas fa-users"></i> {{ $classRoom->students->count() }} Siswa</span>
    </div>

    @if(session('success'))
        <div class="cl-alert cl-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="cl-alert cl-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="cl-alert cl-error">
            <strong>Periksa kembali input:</strong>
            <ul style="margin:7px 0 0;padding-left:18px">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="cl-stat-grid">
        <div class="cl-stat">
            <div class="cl-stat-icon"><i class="fas fa-school"></i></div>
            <div><div class="cl-stat-label">Kelas</div><div class="cl-stat-value">{{ $classRoom->name }}</div></div>
        </div>
        <div class="cl-stat">
            <div class="cl-stat-icon green"><i class="fas fa-users"></i></div>
            <div><div class="cl-stat-label">Jumlah Anggota</div><div class="cl-stat-value">{{ $classRoom->students->count() }}</div></div>
        </div>
        <div class="cl-stat">
            <div class="cl-stat-icon gold"><i class="fas fa-chair"></i></div>
            <div><div class="cl-stat-label">Kapasitas</div><div class="cl-stat-value">{{ $classRoom->capacity ?? 'Tidak dibatasi' }}</div></div>
        </div>
    </div>

    <div class="cl-card">
        <div class="cl-card-head">
            <div><h3><i class="fas fa-user-plus" style="color:#d6aa59;margin-right:6px"></i> Tambahkan Siswa</h3><p>Pilih siswa untuk dimasukkan ke kelas {{ $classRoom->name }}.</p></div>
        </div>

        <div class="cl-card-body">
            <form method="POST" action="{{ route('admin.classes.members.add', $classRoom) }}">
                @csrf
                <div class="cl-grid" style="grid-template-columns:2fr 1fr auto;align-items:end">
                    <div class="cl-field" style="margin:0">
                        <label>Pilih Siswa <span style="color:#d44">*</span></label>
                        <select name="student_id" class="cl-select" required>
                            <option value="">Pilih siswa yang akan ditambahkan</option>
                            @foreach($availableStudents as $student)
                                <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>
                                    {{ $student->user->name ?? 'Siswa #' . $student->id }}
                                    — NIPD: {{ $student->nipd ?? '—' }}
                                    @if($student->classRoom)
                                        (Kelas saat ini: {{ $student->classRoom->name }})
                                    @else
                                        (Belum memiliki kelas)
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')<div class="cl-invalid">{{ $message }}</div>@enderror
                        @if($availableStudents->isEmpty())
                            <div class="cl-help">Tidak ada siswa aktif yang tersedia untuk ditambahkan.</div>
                        @endif
                    </div>

                    <div class="cl-field" style="margin:0">
                        <label>Tahun Akademik</label>
                        <select name="academic_year_id" class="cl-select">
                            <option value="">Gunakan tahun siswa/aktif</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}" @selected(old('academic_year_id') == $year->id)>{{ $year->name }}</option>
                            @endforeach
                        </select>
                        @error('academic_year_id')<div class="cl-invalid">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="cl-btn cl-btn-gold" @disabled($availableStudents->isEmpty())>
                        <i class="fas fa-user-plus"></i> Tambahkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="cl-card">
        <div class="cl-card-head">
            <div><h3>Daftar Siswa</h3><p>Daftar anggota kelas {{ $classRoom->name }}.</p></div>
            <span class="cl-pill">{{ $classRoom->students->count() }} Siswa</span>
        </div>

        <div class="cl-table-wrap">
            <table class="cl-table">
                <thead>
                    <tr>
                        <th style="padding-left:20px">No.</th>
                        <th>Nama Siswa</th>
                        <th>NIPD</th>
                        <th>Tahun Akademik</th>
                        <th style="text-align:right;padding-right:20px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classRoom->students as $student)
                        <tr>
                            <td style="padding-left:20px">{{ $loop->iteration }}</td>
                            <td>
                                <span class="cl-name">{{ $student->user->name ?? '—' }}</span>
                                <span class="cl-muted">ID Siswa: {{ $student->id }}</span>
                            </td>
                            <td>{{ $student->nipd ?? '—' }}</td>
                            <td>{{ $student->academicYear->name ?? '—' }}</td>
                            <td style="text-align:right;padding-right:20px">
                                <form method="POST"
                                      action="{{ route('admin.classes.members.remove', [$classRoom, $student]) }}"
                                      class="cl-remove-form"
                                      data-student="{{ $student->user->name ?? 'siswa ini' }}"
                                      data-class="{{ $classRoom->name }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="cl-btn cl-btn-danger">
                                        <i class="fas fa-user-minus"></i> Keluarkan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="cl-empty">
                            <i class="fas fa-users"></i>
                            <strong>Belum ada anggota kelas</strong>
                            <span>Tambahkan siswa melalui formulir di atas.</span>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.cl-remove-form').forEach(function(form) {
    form.addEventListener('submit', function(event) {
        const student = form.dataset.student;
        const className = form.dataset.class;
        const message = 'Apakah kamu yakin ingin mengeluarkan ' + student + ' dari kelas ' + className + '?';

        if (!window.confirm(message)) {
            event.preventDefault();
        }
    });
});
</script>
@endsection
