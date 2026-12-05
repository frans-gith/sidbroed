
@extends('admin.layouts.app')

@section('title', 'Data Guru')

@section('content')

<style>
    /* =========================================
       SI-BROED - HALAMAN DATA GURU
    ========================================= */

    .teacher-page {
        width: 100%;
        max-width: 100%;
        color: #24364b;
        font-family: inherit;
        box-sizing: border-box;
    }

    .teacher-page *,
    .teacher-page *::before,
    .teacher-page *::after {
        box-sizing: border-box;
    }

    .teacher-page a {
        text-decoration: none;
    }

    /* HEADER */
    .teacher-page .tp-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 26px;
        flex-wrap: wrap;
    }

    .teacher-page .tp-eyebrow {
        color: #bd8b36;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.3px;
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    .teacher-page .tp-title {
        color: #142b49;
        font-size: 27px;
        font-weight: 800;
        line-height: 1.3;
        margin: 0;
    }

    .teacher-page .tp-description {
        color: #7b899b;
        font-size: 13px;
        margin: 7px 0 0;
    }

    .teacher-page .tp-primary-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        background: #142b49;
        color: #ffffff;
        border: 1px solid #142b49;
        border-radius: 10px;
        padding: 12px 18px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
        white-space: nowrap;
    }

    .teacher-page .tp-primary-btn:hover {
        background: #203f65;
        border-color: #203f65;
        color: #ffffff;
        transform: translateY(-1px);
    }

    .teacher-page .tp-plus {
        display: inline-flex;
        width: 20px;
        height: 20px;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,.55);
        border-radius: 6px;
        font-size: 17px;
        line-height: 1;
    }

    /* ALERT */
    .teacher-page .tp-alert {
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .teacher-page .tp-alert-success {
        color: #13734d;
        background: #eaf8f1;
        border: 1px solid #c6ead8;
    }

    .teacher-page .tp-alert-error {
        color: #a93232;
        background: #fff0f0;
        border: 1px solid #f2cccc;
    }

    /* STATISTIK */
    .teacher-page .tp-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 23px;
    }

    .teacher-page .tp-stat-card {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        min-height: 125px;
        padding: 21px;
        background: #ffffff;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(20, 43, 73, .035);
        overflow: hidden;
    }

    .teacher-page .tp-stat-card::after {
        content: "";
        position: absolute;
        width: 85px;
        height: 85px;
        right: -27px;
        bottom: -35px;
        border-radius: 50%;
        background: rgba(196, 151, 69, .07);
    }

    .teacher-page .tp-stat-label {
        color: #8793a3;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .teacher-page .tp-stat-number {
        color: #142b49;
        font-size: 29px;
        font-weight: 800;
        line-height: 1.1;
    }

    .teacher-page .tp-stat-note {
        color: #a0a9b5;
        font-size: 11px;
        margin-top: 7px;
    }

    .teacher-page .tp-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 49px;
        height: 49px;
        flex-shrink: 0;
        border-radius: 13px;
        font-size: 21px;
        font-weight: 700;
    }

    .teacher-page .tp-icon-navy {
        color: #183b63;
        background: #edf3fa;
    }

    .teacher-page .tp-icon-gold {
        color: #ae7b27;
        background: #fbf4e7;
    }

    .teacher-page .tp-icon-green {
        color: #18815b;
        background: #eaf7f1;
    }

    /* TABLE CARD */
    .teacher-page .tp-card {
        background: #ffffff;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(20, 43, 73, .035);
        overflow: hidden;
    }

    .teacher-page .tp-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 18px;
        padding: 21px 22px;
        border-bottom: 1px solid #edf0f4;
    }

    .teacher-page .tp-card-title {
        color: #18324f;
        font-size: 16px;
        font-weight: 800;
        margin: 0;
    }

    .teacher-page .tp-card-subtitle {
        color: #929dad;
        font-size: 12px;
        margin: 5px 0 0;
    }

    /* SEARCH */
    .teacher-page .tp-search {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .teacher-page .tp-search-input {
        width: 270px;
        max-width: 100%;
        height: 41px;
        padding: 0 13px;
        color: #34465c;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        outline: none;
        font-family: inherit;
        font-size: 12px;
        transition: .2s;
    }

    .teacher-page .tp-search-input:focus {
        border-color: #c69a4b;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(198,154,75,.12);
    }

    .teacher-page .tp-search-btn {
        height: 41px;
        padding: 0 17px;
        color: #ffffff;
        background: #142b49;
        border: none;
        border-radius: 9px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .teacher-page .tp-search-btn:hover {
        background: #25466d;
    }

    .teacher-page .tp-reset-btn {
        height: 41px;
        display: inline-flex;
        align-items: center;
        padding: 0 13px;
        color: #68778a;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 600;
    }

    .teacher-page .tp-reset-btn:hover {
        background: #f5f7fa;
    }

    /* TABLE */
    .teacher-page .tp-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .teacher-page .tp-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
        text-align: left;
    }

    .teacher-page .tp-table thead {
        background: #f7f9fc;
    }

    .teacher-page .tp-table th {
        padding: 14px 17px;
        color: #8290a2;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
        white-space: nowrap;
        border-bottom: 1px solid #e9edf2;
    }

    .teacher-page .tp-table td {
        padding: 14px 17px;
        color: #536276;
        font-size: 12px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f2f5;
    }

    .teacher-page .tp-table tbody tr {
        transition: background .15s ease;
    }

    .teacher-page .tp-table tbody tr:hover {
        background: #fafbfd;
    }

    .teacher-page .tp-table tbody tr:last-child td {
        border-bottom: none;
    }

    .teacher-page .tp-number {
        width: 48px;
        color: #9aa5b3 !important;
        font-weight: 600;
    }

    /* FOTO PROFIL */
    .teacher-page .tp-profile {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 205px;
    }

    .teacher-page .tp-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 39px;
        height: 39px;
        min-width: 39px;
        border-radius: 11px;
        color: #f5d58f;
        background: #173453;
        font-size: 14px;
        font-weight: 800;
        text-transform: uppercase;
        position: relative;
        overflow: hidden;
        flex-shrink: 0;
    }

    .teacher-page .tp-avatar img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: inherit;
    }

    .teacher-page .tp-avatar-fallback {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        color: #f5d58f;
        background: #173453;
        font-size: 14px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .teacher-page .tp-name {
        color: #263d57;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.5;
    }

    .teacher-page .tp-role {
        color: #a0a9b5;
        font-size: 10px;
        margin-top: 2px;
    }

    .teacher-page .tp-identifier {
        color: #536276;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .teacher-page .tp-email {
        max-width: 240px;
        overflow-wrap: anywhere;
        color: #718096;
    }

    /* STATUS */
    .teacher-page .tp-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .teacher-page .tp-status::before {
        content: "";
        display: inline-block;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .teacher-page .tp-status-active {
        color: #16815a;
        background: #eaf7f1;
    }

    .teacher-page .tp-status-inactive {
        color: #8993a1;
        background: #f0f2f5;
    }

    /* ACTION */
    .teacher-page .tp-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .teacher-page .tp-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 32px;
        padding: 0 9px;
        border: 1px solid #e5eaf0;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        transition: .15s;
        white-space: nowrap;
    }

    .teacher-page .tp-action-detail {
        color: #285c91;
        background: #f2f7fc;
    }

    .teacher-page .tp-action-detail:hover {
        color: #ffffff;
        background: #285c91;
        border-color: #285c91;
    }

    .teacher-page .tp-action-edit {
        color: #a77a2d;
        background: #fffaf0;
    }

    .teacher-page .tp-action-edit:hover {
        color: #ffffff;
        background: #b68a3d;
        border-color: #b68a3d;
    }

    /* EMPTY */
    .teacher-page .tp-empty {
        padding: 55px 20px !important;
        text-align: center;
    }

    .teacher-page .tp-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        margin: 0 auto 14px;
        color: #9ba8b8;
        background: #f1f4f8;
        border-radius: 16px;
        font-size: 24px;
    }

    .teacher-page .tp-empty-title {
        color: #34465c;
        font-size: 14px;
        font-weight: 800;
    }

    .teacher-page .tp-empty-text {
        color: #929dad;
        font-size: 12px;
        margin-top: 6px;
    }

    /* FOOTER */
    .teacher-page .tp-table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 15px 21px;
        border-top: 1px solid #edf0f4;
    }

    .teacher-page .tp-pagination-info {
        color: #929dad;
        font-size: 11px;
    }

    .teacher-page .tp-pagination-info strong {
        color: #42556d;
    }

    .teacher-page .tp-table-footer nav {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .teacher-page .tp-table-footer nav a,
    .teacher-page .tp-table-footer nav span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 30px;
        padding: 0 8px;
        border: 1px solid #e8edf3;
        border-radius: 7px;
        color: #617187;
        font-size: 11px;
    }

    .teacher-page .tp-table-footer nav span[aria-current="page"] {
        color: #ffffff;
        background: #142b49;
        border-color: #142b49;
    }

    .teacher-page .tp-note {
        color: #a0a9b5;
        font-size: 10px;
        margin-top: 15px;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .teacher-page .tp-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .teacher-page .tp-stats .tp-stat-card:last-child {
            grid-column: span 2;
        }
    }

    @media (max-width: 600px) {
        .teacher-page .tp-title {
            font-size: 23px;
        }

        .teacher-page .tp-stats {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .teacher-page .tp-stats .tp-stat-card:last-child {
            grid-column: auto;
        }

        .teacher-page .tp-stat-card {
            min-height: 105px;
            padding: 17px;
        }

        .teacher-page .tp-card-header {
            padding: 17px;
        }

        .teacher-page .tp-search {
            width: 100%;
        }

        .teacher-page .tp-search-input {
            width: 100%;
            flex: 1;
        }

        .teacher-page .tp-table-footer {
            align-items: flex-start;
        }
    }
</style>

<div class="teacher-page">

    {{-- HEADER --}}
    <div class="tp-header">
        <div>
            <div class="tp-eyebrow">Manajemen Akademik</div>
            <h1 class="tp-title">Data Guru</h1>
            <p class="tp-description">
                Kelola informasi dan data tenaga pendidik SI-BROED.
            </p>
        </div>

        <a href="{{ route('admin.teachers.create') }}" class="tp-primary-btn">
            <span class="tp-plus">+</span>
            Tambah Guru
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="tp-alert tp-alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="tp-alert tp-alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    @php
        $totalTeachers = method_exists($teachers, 'total')
            ? $teachers->total()
            : $teachers->count();

        $shownTeachers = $teachers->count();
    @endphp

    <div class="tp-stats">

        <div class="tp-stat-card">
            <div>
                <div class="tp-stat-label">Total Data Guru</div>
                <div class="tp-stat-number">{{ $totalTeachers }}</div>
                <div class="tp-stat-note">Seluruh tenaga pendidik terdaftar</div>
            </div>
            <div class="tp-stat-icon tp-icon-navy">♟</div>
        </div>

        <div class="tp-stat-card">
            <div>
                <div class="tp-stat-label">Guru Ditampilkan</div>
                <div class="tp-stat-number">{{ $shownTeachers }}</div>
                <div class="tp-stat-note">Data pada halaman saat ini</div>
            </div>
            <div class="tp-stat-icon tp-icon-gold">▤</div>
        </div>

        <div class="tp-stat-card">
            <div>
                <div class="tp-stat-label">Status Data</div>
                <div class="tp-stat-number" style="font-size:20px;">Terdaftar</div>
                <div class="tp-stat-note">Data tenaga pendidik SI-BROED</div>
            </div>
            <div class="tp-stat-icon tp-icon-green">✓</div>
        </div>

    </div>

    {{-- DAFTAR GURU --}}
    <div class="tp-card">

        <div class="tp-card-header">
            <div>
                <h2 class="tp-card-title">Daftar Tenaga Pendidik</h2>
                <p class="tp-card-subtitle">
                    Informasi guru yang terdaftar dalam sistem.
                </p>
            </div>

            <form action="{{ route('admin.teachers.index') }}"
                  method="GET"
                  class="tp-search">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="tp-search-input"
                    placeholder="Cari nama, NUPTK, atau NIP..."
                >

                <button type="submit" class="tp-search-btn">
                    Cari
                </button>

                @if(request()->filled('search'))
                    <a href="{{ route('admin.teachers.index') }}"
                       class="tp-reset-btn">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- TABLE --}}
        <div class="tp-table-wrap">
            <table class="tp-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Identitas Guru</th>
                        <th>NUPTK</th>
                        <th>Email</th>
                        <th>Status Akun</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($teachers as $index => $teacher)

                        @php
                            $user = $teacher->user ?? null;

                            $teacherName = $user->name
                                ?? $teacher->name
                                ?? 'Nama belum tersedia';

                            $teacherEmail = $user->email ?? '-';

                            $isActive = $user
                                ? (bool) $user->is_active
                                : false;

                            /*
                             * Foto profil diambil dari:
                             * users.profile_photo_path
                             * File disimpan pada storage/app/public.
                             */
                            $profilePhoto = !empty($user?->profile_photo_path)
                                ? \Illuminate\Support\Facades\Storage::disk('public')->url($user->profile_photo_path)
                                : null;

                            $initial = mb_substr(trim($teacherName), 0, 1);
                            $initial = $initial !== '' ? $initial : 'G';
                        @endphp

                        <tr>

                            <td class="tp-number">
                                @if(method_exists($teachers, 'firstItem'))
                                    {{ $teachers->firstItem() + $index }}
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </td>

                            {{-- IDENTITAS DAN FOTO GURU --}}
                            <td>
                                <div class="tp-profile">

                                    <div class="tp-avatar">

                                        @if($profilePhoto)
                                            <img
                                                src="{{ $profilePhoto }}"
                                                alt="Foto {{ $teacherName }}"
                                                loading="lazy"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                            >

                                            <span
                                                class="tp-avatar-fallback"
                                                style="display:none;"
                                            >
                                                {{ $initial }}
                                            </span>
                                        @else
                                            <span class="tp-avatar-fallback">
                                                {{ $initial }}
                                            </span>
                                        @endif

                                    </div>

                                    <div>
                                        <div class="tp-name">
                                            {{ $teacherName }}
                                        </div>

                                        <div class="tp-role">
                                            Tenaga Pendidik
                                        </div>
                                    </div>

                                </div>
                            </td>

                            <td class="tp-identifier">
                                {{ $teacher->nuptk ?: '-' }}
                            </td>

                            <td>
                                <div class="tp-email">
                                    {{ $teacherEmail }}
                                </div>
                            </td>

                            <td>
                                @if($isActive)
                                    <span class="tp-status tp-status-active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="tp-status tp-status-inactive">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="tp-actions">

                                    <a
                                        href="{{ route('admin.teachers.show', $teacher->id) }}"
                                        class="tp-action tp-action-detail"
                                        title="Lihat detail guru"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('admin.teachers.edit', $teacher->id) }}"
                                        class="tp-action tp-action-edit"
                                        title="Edit data guru"
                                    >
                                        Edit
                                    </a>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="tp-empty">

                                <div class="tp-empty-icon">♟</div>

                                <div class="tp-empty-title">
                                    Data guru belum ditemukan
                                </div>

                                <div class="tp-empty-text">
                                    @if(request()->filled('search'))
                                        Tidak ada guru yang cocok dengan kata kunci pencarian.
                                    @else
                                        Belum ada data guru yang terdaftar dalam sistem.
                                    @endif
                                </div>

                                @if(!request()->filled('search'))
                                    <div style="margin-top:18px;">
                                        <a
                                            href="{{ route('admin.teachers.create') }}"
                                            class="tp-primary-btn"
                                        >
                                            <span class="tp-plus">+</span>
                                            Tambah Guru
                                        </a>
                                    </div>
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- FOOTER / PAGINATION --}}
        <div class="tp-table-footer">

            <div class="tp-pagination-info">
                @if($teachers->count() > 0)
                    Menampilkan
                    <strong>
                        {{ method_exists($teachers, 'firstItem') ? $teachers->firstItem() : 1 }}
                    </strong>
                    -
                    <strong>
                        {{ method_exists($teachers, 'lastItem') ? $teachers->lastItem() : $teachers->count() }}
                    </strong>
                    dari
                    <strong>{{ $totalTeachers }}</strong>
                    data guru
                @else
                    Belum ada data untuk ditampilkan.
                @endif
            </div>

            @if(method_exists($teachers, 'links'))
                <div class="tp-pagination">
                    {{ $teachers->withQueryString()->links() }}
                </div>
            @endif

        </div>

    </div>

    <div class="tp-note">
        SI-BROED · School Information System · Manajemen Data Guru
    </div>

</div>
@endsection
