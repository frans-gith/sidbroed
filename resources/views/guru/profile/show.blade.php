
@extends('guru.layouts.app')

@section('title', 'Profil Guru')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800">
                Profil Saya
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Informasi identitas, akun, dan penugasan guru SIDBROED.
            </p>
        </div>

        <a href="{{ route('guru.profile.edit') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#14263e] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1d3657]">
            <svg xmlns="http://www.w3.org/2000/svg"
                 width="18" height="18" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round"
                 stroke-linejoin="round">
                <path d="M12 20h9"/>
                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
            </svg>
            Edit Profil
        </a>
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            <svg xmlns="http://www.w3.org/2000/svg"
                 width="20" height="20" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor"
                 stroke-width="2">
                <path d="M20 6 9 17l-5-5"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- PROFILE HEADER CARD --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="h-32 bg-gradient-to-r from-[#14263e] via-[#1d3657] to-[#34577c] sm:h-40"></div>

        <div class="px-5 pb-6 sm:px-8">

            <div class="-mt-12 flex flex-col gap-4 sm:-mt-14 sm:flex-row sm:items-end sm:justify-between">

                <div class="flex flex-col items-start gap-4 sm:flex-row sm:items-end">

                    {{-- FOTO PROFIL --}}
                    <div class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-2xl border-4 border-white bg-slate-100 shadow-md sm:h-28 sm:w-28">
                        @if($user->profile_photo_path)
                            <img src="{{ asset('storage/' . $user->profile_photo_path) }}"
                                 alt="Foto Profil Guru"
                                 class="h-full w-full object-cover">
                        @else
                            <span class="text-3xl font-bold text-slate-400">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                        @endif
                    </div>

                    <div class="pb-1">
                        <h2 class="text-xl font-bold text-slate-800 sm:text-2xl">
                            {{ $user->name }}
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            {{ $teacher->nuptk ?: 'NUPTK belum diisi' }}
                        </p>

                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                Guru
                            </span>

                            @if($teacher->homeroomClasses->isNotEmpty())
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                    Wali Kelas
                                </span>
                            @else
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                    Bukan Wali Kelas
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="pb-1">
                    <span class="text-xs text-slate-400">
                        ID Guru: #{{ $teacher->id }}
                    </span>
                </div>

            </div>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Kelas Diampu</p>
                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $totalClasses ?? 0 }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">
                        Berdasarkan penugasan mata pelajaran
                    </p>
                </div>

                <div class="rounded-xl bg-blue-50 p-3 text-blue-700">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="25" height="25" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <path d="M8 8h8M8 12h8M8 16h4"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Mata Pelajaran</p>
                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $totalSubjects ?? 0 }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">
                        Jumlah mata pelajaran yang diampu
                    </p>
                </div>

                <div class="rounded-xl bg-violet-50 p-3 text-violet-700">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="25" height="25" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>

    {{-- INFORMASI PRIBADI --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

            <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                <div class="rounded-xl bg-blue-50 p-2.5 text-blue-700">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="21" height="21" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                    </svg>
                </div>

                <div>
                    <h3 class="font-bold text-slate-800">
                        Informasi Pribadi
                    </h3>
                    <p class="text-xs text-slate-500">
                        Identitas dan data diri guru
                    </p>
                </div>
            </div>

            <div class="space-y-4">

                @php
                    $personalData = [
                        ['label' => 'Nama Lengkap', 'value' => $user->name],
                        ['label' => 'NUPTK', 'value' => $teacher->nuptk],
                        ['label' => 'NIP', 'value' => $teacher->nip],
                        ['label' => 'Jenis Kelamin', 'value' => $teacher->gender],
                        ['label' => 'Tempat Lahir', 'value' => $teacher->birth_place],
                        [
                            'label' => 'Tanggal Lahir',
                            'value' => $teacher->birth_date
                                ? $teacher->birth_date->format('d-m-Y')
                                : null
                        ],
                        ['label' => 'Status Kepegawaian', 'value' => $teacher->employment_status],
                    ];
                @endphp

                @foreach($personalData as $item)
                    <div class="flex flex-col justify-between gap-1 sm:flex-row sm:gap-4">
                        <span class="text-sm text-slate-500">
                            {{ $item['label'] }}
                        </span>

                        <span class="text-sm font-semibold text-slate-800 sm:text-right">
                            {{ $item['value'] ?: '-' }}
                        </span>
                    </div>
                @endforeach

            </div>
        </div>

        {{-- INFORMASI KONTAK --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

            <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                <div class="rounded-xl bg-emerald-50 p-2.5 text-emerald-700">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="21" height="21" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2
                        19.79 19.79 0 0 1-8.63-3.07
                        19.5 19.5 0 0 1-6-6
                        A19.79 19.79 0 0 1 2.12 4.18
                        2 2 0 0 1 4.11 2h3
                        a2 2 0 0 1 2 1.72
                        c.12.96.36 1.9.7 2.79
                        a2 2 0 0 1-.45 2.11L8.09 9.91
                        a16 16 0 0 0 6 6l1.27-1.27
                        a2 2 0 0 1 2.11-.45
                        c.89.34 1.83.58 2.79.7
                        A2 2 0 0 1 22 16.92Z"/>
                    </svg>
                </div>

                <div>
                    <h3 class="font-bold text-slate-800">
                        Informasi Kontak
                    </h3>
                    <p class="text-xs text-slate-500">
                        Informasi komunikasi dan alamat
                    </p>
                </div>
            </div>

            <div class="space-y-5">

                <div>
                    <p class="mb-1 text-xs font-medium text-slate-400">
                        EMAIL
                    </p>
                    <p class="break-all text-sm font-semibold text-slate-800">
                        {{ $user->email ?: '-' }}
                    </p>
                </div>

                <div>
                    <p class="mb-1 text-xs font-medium text-slate-400">
                        NOMOR TELEPON
                    </p>
                    <p class="text-sm font-semibold text-slate-800">
                        {{ $teacher->phone ?: '-' }}
                    </p>
                </div>

                <div>
                    <p class="mb-1 text-xs font-medium text-slate-400">
                        ALAMAT LENGKAP
                    </p>
                    <p class="whitespace-pre-line text-sm leading-6 text-slate-700">
                        {{ $teacher->address ?: 'Alamat belum diisi.' }}
                    </p>
                </div>

            </div>
        </div>

    </div>

    {{-- INFORMASI WALI KELAS --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

        <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">

            <div class="rounded-xl bg-amber-50 p-2.5 text-amber-700">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="22" height="22" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8">
                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                    <path d="M8 9h8M8 13h5"/>
                    <path d="M8 4V2M16 4V2"/>
                </svg>
            </div>

            <div>
                <h3 class="font-bold text-slate-800">
                    Penugasan Wali Kelas
                </h3>
                <p class="text-xs text-slate-500">
                    Informasi tanggung jawab kelas
                </p>
            </div>

        </div>

        @if($teacher->homeroomClasses->isNotEmpty())

            <div class="mb-4 flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                    WALI KELAS AKTIF
                </span>

                <span class="text-sm text-slate-500">
                    {{ $teacher->homeroomClasses->count() }} kelas
                </span>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                @foreach($teacher->homeroomClasses as $classRoom)

                    <div class="flex items-center gap-3 rounded-xl border border-emerald-100 bg-emerald-50/50 p-4">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 width="22" height="22" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="1.8">
                                <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                                <path d="M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500">
                                Kelas Wali
                            </p>

                            <p class="font-bold text-slate-800">
                                {{ $classRoom->name }}
                            </p>
                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-5 text-center">

                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-200 text-slate-500">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="23" height="23" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8">
                        <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                    </svg>
                </div>

                <p class="font-semibold text-slate-700">
                    Bukan Wali Kelas
                </p>

                <p class="mt-1 text-sm text-slate-500">
                    Saat ini Anda belum memiliki penugasan sebagai wali kelas.
                </p>

                <a href="{{ route('guru.profile.edit') }}"
                   class="mt-4 inline-flex rounded-lg bg-[#14263e] px-4 py-2 text-xs font-semibold text-white hover:bg-[#1d3657]">
                    Atur Penugasan
                </a>

            </div>

        @endif

    </div>

</div>
@endsection
