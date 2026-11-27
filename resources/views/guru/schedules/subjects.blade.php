@extends('guru.layouts.app')

@section('title', 'Informasi Mata Pelajaran')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Informasi Mata Pelajaran</h1>
            <p class="mt-1 text-sm text-slate-500">Daftar mata pelajaran yang menjadi penugasan mengajar Anda.</p>
        </div>
        <a href="{{ route('guru.schedules.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">
            Lihat Jadwal Mengajar
        </a>
    </div>

    @if($subjects->isNotEmpty())
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach($subjects as $sub)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700">{{ $sub->subject_code }}</span>
                        <span class="rounded-lg px-2.5 py-1 text-xs font-bold {{ $sub->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                            {{ $sub->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <h2 class="mt-3 text-lg font-bold text-slate-800">{{ $sub->subject_name }}</h2>
                    <p class="mt-1 text-xs text-slate-500">{{ $sub->description ?: 'Tidak ada deskripsi mata pelajaran.' }}</p>
                    <div class="mt-4 flex flex-wrap gap-2 text-xs">
                        <span class="rounded-lg bg-blue-50 px-2.5 py-1 font-semibold text-blue-700">Kelas {{ $sub->class_name }}</span>
                        @if($sub->academic_year_name)
                            <span class="rounded-lg bg-slate-50 px-2.5 py-1 font-semibold text-slate-600">{{ $sub->academic_year_name }}</span>
                        @endif
                        @if($sub->semester_name)
                            <span class="rounded-lg bg-amber-50 px-2.5 py-1 font-semibold text-amber-700">{{ $sub->semester_name }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center text-sm text-slate-500">
            Belum ada mata pelajaran yang ditugaskan kepada Anda.
        </div>
    @endif
</div>
@endsection
