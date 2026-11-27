
@extends('siswa.layouts.app')

@section('title', 'Mata Pelajaran')
@section('page-heading', 'Mata Pelajaran')

@section('content')

<style>
    .subjects-page {
        max-width: 1250px;
        margin: 0 auto;
    }

    .subjects-hero {
        padding: 27px 30px;
        color: white;
        border-radius: 17px;
        background: linear-gradient(115deg, #14243B, #315C79);
    }

    .subjects-hero small {
        color: #E8D3A5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.7px;
    }

    .subjects-hero h2 {
        margin: 9px 0 6px;
        font-size: 25px;
        font-weight: 800;
    }

    .subjects-hero p {
        margin: 0;
        color: #C5D3E1;
        font-size: 12px;
    }

    .subjects-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 23px 0 15px;
    }

    .subjects-toolbar h3 {
        margin: 0;
        color: #203F63;
        font-size: 15px;
        font-weight: 800;
    }

    .subjects-count {
        padding: 7px 12px;
        color: #315C79;
        font-size: 10px;
        font-weight: 800;
        border-radius: 8px;
        background: #EAF1F7;
    }

    .subjects-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: 15px;
    }

    .subject-card {
        position: relative;
        overflow: hidden;
        padding: 19px;
        border: 1px solid #0f0f0f;
        border-radius: 14px;
        background: white;
        transition: .2s ease;
    }

    .subject-card:hover {
        border-color: #D9BC7D;
        box-shadow: 0 9px 24px rgba(20,36,59,.07);
        transform: translateY(-3px);
    }

    .subject-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .subject-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        color: #315C79;
        border-radius: 12px;
        background: #EDF3F8;
    }

    .subject-number {
        color: #A0AABA;
        font-size: 10px;
        font-weight: 800;
    }

    .subject-card h4 {
        margin: 19px 0 6px;
        color: #253247;
        font-size: 14px;
        font-weight: 800;
    }

    .subject-code {
        color: #A0AABA;
        font-size: 10px;
    }

    .subject-description {
        min-height: 34px;
        margin: 13px 0;
        color: #778498;
        font-size: 10px;
        line-height: 1.7;
    }

    .subject-card-footer {
        display: flex;
        align-items: center;
        gap: 7px;
        padding-top: 12px;
        color: #315C79;
        font-size: 10px;
        font-weight: 700;
        border-top: 1px solid #F0F2F5;
    }

    .subject-empty {
        grid-column: 1 / -1;
        padding: 55px 20px;
        text-align: center;
        border: 1px solid #E9EDF2;
        border-radius: 14px;
        background: white;
    }

    .subject-empty h4 {
        margin: 0 0 7px;
        color: #253247;
        font-size: 14px;
    }

    .subject-empty p {
        margin: 0;
        color: #98A2B0;
        font-size: 11px;
    }

    @media(max-width:900px) {
        .subjects-grid {
            grid-template-columns: repeat(2, minmax(0,1fr));
        }
    }

    @media(max-width:580px) {
        .subjects-hero {
            padding: 23px 19px;
        }

        .subjects-hero h2 {
            font-size: 21px;
        }

        .subjects-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .subject-card {
            padding: 16px;
        }
    }
</style>

<div class="subjects-page">

    <section class="subjects-hero">
        <small>AKADEMIK · SIDBROED</small>
        <h2>Mata Pelajaran</h2>
        <p>
            Daftar mata pelajaran yang diberikan untuk kelas
            {{ $student->class_name ?? 'Anda' }}.
        </p>
    </section>

    <div class="subjects-toolbar">
        <h3>Daftar Mata Pelajaran</h3>
        <span class="subjects-count">
            {{ $subjects->count() }} Mata Pelajaran
        </span>
    </div>

    <div class="subjects-grid">

        @forelse($subjects as $index => $subject)

            <article class="subject-card">

                <div class="subject-card-top">
                    <div class="subject-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M4 5.5A2.5 2.5 0 016.5 3H20v17H6.5A2.5 2.5 0 014 17.5v-12zM4 17.5A2.5 2.5 0 016.5 15H20"/>
                        </svg>
                    </div>

                    <span class="subject-number">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>
                </div>

                <h4>{{ $subject->name }}</h4>

                <div class="subject-code">
                    Kode: {{ $subject->code ?: 'Belum tersedia' }}
                </div>

                <p class="subject-description">
                    {{ $subject->description ?: 'Mata pelajaran dalam kurikulum pembelajaran sekolah.' }}
                </p>

                <div class="subject-card-footer">
                    <svg width="14" height="14" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 3l9 5-9 5-9-5 9-5zM5 10v6c4.5 3.5 9.5 3.5 14 0v-6"/>
                    </svg>

                    {{ $subject->class_name ?: 'Kelas siswa' }}
                </div>

            </article>

        @empty

            <div class="subject-empty">
                <h4>Belum Ada Mata Pelajaran</h4>
                <p>
                    Daftar mata pelajaran untuk kelas Anda belum tersedia.
                    Silakan hubungi administrator sekolah.
                </p>
            </div>

        @endforelse

    </div>

</div>

@endsection
