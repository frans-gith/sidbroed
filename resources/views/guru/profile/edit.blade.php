
@extends('guru.layouts.app')

@section('title', 'Edit Profil Guru')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Edit Profil Guru</h1>
            <p class="mt-1 text-sm text-slate-500">
                Perbarui informasi akun, identitas, dan penugasan Anda.
            </p>
        </div>

        <a href="{{ route('guru.profile.show') }}"
           class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            Kembali
        </a>
    </div>

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guru.profile.update') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        @csrf
        @method('PUT')

        {{-- IDENTITAS GURU --}}
        <div>
            <h2 class="text-base font-bold text-slate-800">Informasi Akun</h2>
            <p class="mt-1 text-sm text-slate-500">Data dasar akun guru.</p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Nama Lengkap
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $user->name) }}"
                       required
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Email
                </label>
                <input type="email"
                       name="email"
                       value="{{ old('email', $user->email) }}"
                       required
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    NUPTK (Baca-saja)
                </label>
                <input type="text"
                       value="{{ $teacher->nuptk }}"
                       disabled
                       class="w-full rounded-xl border border-slate-200 bg-slate-100 px-4 py-2.5 text-sm text-slate-500">
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    NIP (Baca-saja)
                </label>
                <input type="text"
                       value="{{ $teacher->nip ?: '-' }}"
                       disabled
                       class="w-full rounded-xl border border-slate-200 bg-slate-100 px-4 py-2.5 text-sm text-slate-500">
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Jenis Kelamin
                </label>
                <select name="gender"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    <option value="">Pilih jenis kelamin</option>
                    <option value="Laki-laki" @selected(old('gender', $teacher->gender) === 'Laki-laki')>
                        Laki-laki
                    </option>
                    <option value="Perempuan" @selected(old('gender', $teacher->gender) === 'Perempuan')>
                        Perempuan
                    </option>
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Nomor HP / Telepon
                </label>
                <input type="text"
                       name="phone"
                       value="{{ old('phone', $teacher->phone) }}"
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Tempat Lahir
                </label>
                <input type="text"
                       name="birth_place"
                       value="{{ old('birth_place', $teacher->birth_place) }}"
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Tanggal Lahir
                </label>
                <input type="date"
                       name="birth_date"
                       value="{{ old('birth_date', $teacher->birth_date?->format('Y-m-d')) }}"
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

        </div>

        <div>
            <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                Alamat Lengkap
            </label>
            <textarea name="address"
                      rows="3"
                      class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('address', $teacher->address) }}</textarea>
        </div>

        {{-- FOTO PROFIL --}}
        <div>
            <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                Foto Profil (JPG, PNG, WEBP, Maksimal 2 MB)
            </label>
            <input type="file"
                   name="photo"
                   accept="image/jpeg,image/png,image/webp"
                   class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
        </div>

        <div class="border-t border-slate-200 pt-6">

            <h2 class="text-base font-bold text-slate-800">
                Penugasan Wali Kelas
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Tentukan apakah Anda bertugas sebagai wali kelas.
            </p>

            @php
                $isHomeroom = $currentHomeroom !== null;
                $selectedStatus = old(
                    'homeroom_status',
                    $isHomeroom ? 'wali' : 'bukan'
                );

                $selectedClass = old(
                    'class_room_id',
                    $currentHomeroom?->id
                );
            @endphp

            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">

                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 hover:border-blue-400">
                    <input type="radio"
                           name="homeroom_status"
                           value="wali"
                           @checked($selectedStatus === 'wali')
                           class="mt-1 h-4 w-4 text-blue-600"
                           onchange="toggleHomeroomClass()">

                    <span>
                        <span class="block text-sm font-bold text-slate-800">
                            Wali Kelas
                        </span>
                        <span class="mt-1 block text-xs text-slate-500">
                            Saya bertanggung jawab atas satu kelas.
                        </span>
                    </span>
                </label>

                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 hover:border-blue-400">
                    <input type="radio"
                           name="homeroom_status"
                           value="bukan"
                           @checked($selectedStatus === 'bukan')
                           class="mt-1 h-4 w-4 text-blue-600"
                           onchange="toggleHomeroomClass()">

                    <span>
                        <span class="block text-sm font-bold text-slate-800">
                            Bukan Wali Kelas
                        </span>
                        <span class="mt-1 block text-xs text-slate-500">
                            Saya tidak memiliki penugasan wali kelas.
                        </span>
                    </span>
                </label>

            </div>

            {{-- PILIHAN KELAS --}}
            <div id="homeroomClassWrapper"
                 class="mt-4 {{ $selectedStatus === 'wali' ? '' : 'hidden' }}">

                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Pilih Kelas Wali
                </label>

                <select name="class_room_id"
                        id="class_room_id"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                    <option value="">-- Pilih kelas --</option>

                    @foreach($classRooms as $classRoom)
                        @php
                            $isOwnedByOther = $classRoom->homeroom_teacher_id !== null
                                && (int) $classRoom->homeroom_teacher_id !== (int) $teacher->id;

                            $isCurrentClass = (int) $selectedClass === (int) $classRoom->id;
                        @endphp

                        <option value="{{ $classRoom->id }}"
                                @selected($isCurrentClass)
                                @disabled($isOwnedByOther)>
                            {{ $classRoom->name }}
                            @if($isOwnedByOther)
                                — Sudah ada wali kelas
                            @elseif($isCurrentClass)
                                — Kelas Anda saat ini
                            @else
                                — Tersedia
                            @endif
                        </option>
                    @endforeach

                </select>

                <p class="mt-2 text-xs text-slate-500">
                    Kelas yang sudah memiliki wali kelas lain tidak dapat dipilih.
                </p>
            </div>

        </div>

        {{-- TOMBOL --}}
        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-200 pt-5 sm:flex-row">

            <a href="{{ route('guru.profile.show') }}"
               class="rounded-xl border border-slate-300 px-5 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Batal
            </a>

            <button type="submit"
                    class="rounded-xl bg-[#14263e] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#1d3657]">
                Simpan Perubahan
            </button>

        </div>

    </form>
</div>

<script>
    function toggleHomeroomClass() {
        const selected = document.querySelector(
            'input[name="homeroom_status"]:checked'
        );

        const wrapper = document.getElementById('homeroomClassWrapper');
        const select = document.getElementById('class_room_id');

        const isWali = selected && selected.value === 'wali';

        wrapper.classList.toggle('hidden', !isWali);
        select.required = isWali;

        if (!isWali) {
            select.value = '';
        }
    }

    document.addEventListener('DOMContentLoaded', toggleHomeroomClass);
</script>
@endsection
