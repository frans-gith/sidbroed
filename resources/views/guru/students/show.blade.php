@extends('guru.layouts.app')

@section('title', 'Detail Siswa')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Detail Siswa</h1>
            <p class="text-sm text-slate-500 mt-1">
                Informasi lengkap siswa pada kelas yang Anda ajar.
            </p>
        </div>

        <a href="{{ route('guru.students.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl
                  border border-slate-300 bg-white px-4 py-2.5 text-sm
                  font-semibold text-slate-700 hover:bg-slate-50 transition">
            &larr; Kembali ke Daftar Siswa
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="bg-slate-800 px-6 py-6 text-white">
            <p class="text-xs uppercase tracking-widest text-slate-300 font-semibold">
                Profil Siswa
            </p>
            <h2 class="text-xl sm:text-2xl font-bold mt-2">
                {{ $student->user->name ?? 'Nama belum tersedia' }}
            </h2>
            <p class="text-sm text-slate-300 mt-1">
                NIPD: {{ $student->nipd ?? '-' }}
            </p>
        </div>

        <div class="p-6">
            <h3 class="font-bold text-slate-800 mb-4">Informasi Akademik</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div>
                    <p class="text-xs text-slate-500 mb-1">NIPD</p>
                    <p class="font-semibold text-slate-800">{{ $student->nipd ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-1">NIS</p>
                    <p class="font-semibold text-slate-800">{{ $student->nis ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-1">NISN</p>
                    <p class="font-semibold text-slate-800">{{ $student->nisn ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-1">Kelas</p>
                    <p class="font-semibold text-slate-800">
                        {{ $student->classRoom->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-1">Tahun Ajaran</p>
                    <p class="font-semibold text-slate-800">
                        {{ $student->academicYear->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-1">Username</p>
                    <p class="font-semibold text-slate-800">
                        {{ $student->user->username ?? '-' }}
                    </p>
                </div>
            </div>

            <div class="border-t border-slate-100 my-6"></div>

            <h3 class="font-bold text-slate-800 mb-4">Informasi Pribadi</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div>
                    <p class="text-xs text-slate-500 mb-1">Jenis Kelamin</p>
                    <p class="font-semibold text-slate-800">
                        {{ $student->gender ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-1">Tempat Lahir</p>
                    <p class="font-semibold text-slate-800">
                        {{ $student->birth_place ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-1">Tanggal Lahir</p>
                    <p class="font-semibold text-slate-800">
                        {{ $student->birth_date?->format('d-m-Y') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-1">Nomor HP</p>
                    <p class="font-semibold text-slate-800">
                        {{ $student->phone ?? '-' }}
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-xs text-slate-500 mb-1">Alamat</p>
                    <p class="font-semibold text-slate-800">
                        {{ $student->address ?? '-' }}
                    </p>
                </div>
            </div>

            <div class="border-t border-slate-100 my-6"></div>

            <h3 class="font-bold text-slate-800 mb-4">Informasi Orang Tua / Wali</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <p class="text-xs text-slate-500 mb-1">Nama Orang Tua / Wali</p>
                    <p class="font-semibold text-slate-800">
                        {{ $student->parent_name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-1">Nomor HP Orang Tua / Wali</p>
                    <p class="font-semibold text-slate-800">
                        {{ $student->parent_phone ?? '-' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    @if($student->classHistories->isNotEmpty())
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
            <h3 class="font-bold text-slate-800 mb-4">Riwayat Kelas</h3>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Kelas</th>
                            <th class="px-4 py-3">Tahun Ajaran</th>
                            <th class="px-4 py-3">Mulai</th>
                            <th class="px-4 py-3">Selesai</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($student->classHistories as $history)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-slate-700">
                                    {{ $history->classRoom->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $history->academicYear->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $history->start_date?->format('d-m-Y') ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $history->end_date?->format('d-m-Y') ?? '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    @if($history->is_current)
                                        <span class="rounded-full bg-green-50 text-green-700 px-3 py-1 text-xs font-semibold">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-100 text-slate-600 px-3 py-1 text-xs font-semibold">
                                            Riwayat
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection