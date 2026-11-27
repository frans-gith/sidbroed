@extends('guru.layouts.app')

@section('title', 'Daftar Siswa')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Daftar Siswa</h1>
            <p class="mt-1 text-sm text-slate-500">
                Data siswa dari kelas yang menjadi penugasan mengajar Anda.
            </p>
        </div>

        <div class="rounded-xl bg-white border border-slate-200 px-5 py-3 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                Total siswa ditemukan
            </p>
            <p class="mt-1 text-2xl font-bold text-slate-800">
                {{ number_format($totalStudents) }}
            </p>
        </div>
    </div>

    {{-- Filter --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
        <form action="{{ route('guru.students.index') }}" method="GET"
              class="grid grid-cols-1 md:grid-cols-12 gap-3">

            <div class="md:col-span-7">
                <label for="search" class="block text-sm font-semibold text-slate-700 mb-2">
                    Cari siswa
                </label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, NIPD, NIS, atau NISN..."
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm
                           focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none"
                >
            </div>

            <div class="md:col-span-3">
                <label for="class_room_id" class="block text-sm font-semibold text-slate-700 mb-2">
                    Filter kelas
                </label>
                <select
                    id="class_room_id"
                    name="class_room_id"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm
                           focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none"
                >
                    <option value="">Semua kelas yang diajar</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}"
                            @selected((string) request('class_room_id') === (string) $class->id)>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex items-end gap-2">
                <button type="submit"
                    class="flex-1 rounded-xl bg-slate-800 hover:bg-slate-900
                           text-white text-sm font-semibold py-3 transition">
                    Cari
                </button>

                <a href="{{ route('guru.students.index') }}"
                   class="rounded-xl border border-slate-300 hover:bg-slate-50
                          text-slate-600 text-sm font-semibold px-4 py-3 transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel siswa --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-slate-100">
            <div>
                <h2 class="font-bold text-slate-800">Data Siswa</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Hanya siswa dari kelas penugasan Anda yang ditampilkan.
                </p>
            </div>
            <span class="text-xs font-semibold text-slate-500">
                {{ $students->total() }} data
            </span>
        </div>

        @if($students->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wide">
                        <tr>
                            <th class="px-5 py-4 font-bold">No.</th>
                            <th class="px-5 py-4 font-bold">Siswa</th>
                            <th class="px-5 py-4 font-bold">NIPD</th>
                            <th class="px-5 py-4 font-bold">Kelas</th>
                            <th class="px-5 py-4 font-bold">Tahun Ajaran</th>
                            <th class="px-5 py-4 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach($students as $index => $student)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 text-slate-500">
                                    {{ $students->firstItem() + $index }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="font-semibold text-slate-800">
                                        {{ $student->user->name ?? 'Nama belum tersedia' }}
                                    </div>
                                    <div class="text-xs text-slate-500 mt-1">
                                        {{ $student->user->username ?? '-' }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 font-medium text-slate-700">
                                    {{ $student->nipd ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-lg bg-blue-50 text-blue-700
                                                 px-3 py-1 font-semibold text-xs">
                                        {{ $student->classRoom->name ?? '-' }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $student->academicYear->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('guru.students.show', $student->id) }}"
                                       class="inline-flex items-center gap-2 rounded-lg
                                              bg-slate-800 hover:bg-slate-900 text-white
                                              px-3 py-2 text-xs font-semibold transition">
                                        Lihat Detail
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-4 border-t border-slate-100">
                {{ $students->links() }}
            </div>
        @else
            <div class="px-6 py-16 text-center">
                <div class="mx-auto w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center">
                    <span class="text-2xl">👨‍🎓</span>
                </div>
                <h3 class="mt-4 font-bold text-slate-800">Siswa tidak ditemukan</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Belum ada siswa pada kelas penugasan Anda atau pencarian tidak cocok.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection