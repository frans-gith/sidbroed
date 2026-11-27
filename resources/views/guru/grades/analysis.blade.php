@extends('guru.layouts.app')

@section('title', 'Analisis Butir Soal & Evaluasi Nilai')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Analisis Butir Soal & Evaluasi Penilaian</h1>
        <p class="mt-1 text-sm text-slate-500">Evaluasi ketuntasan belajar dan distribusi capaian nilai per asesmen berdasarkan KKM.</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form action="{{ route('guru.grades.analysis') }}" method="GET" class="grid grid-cols-1 gap-3 md:grid-cols-12">
            <div class="md:col-span-4">
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Kelas & Mapel</label>
                <select name="teacher_subject_id" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="">Semua Kelas & Mapel</option>
                    @foreach($assignments as $a)
                        <option value="{{ $a->id }}" @selected((string) request('teacher_subject_id') === (string) $a->id)>
                            {{ $a->classRoom->name ?? '-' }} - {{ $a->subject->name ?? '-' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Jenis Penilaian</label>
                <select name="assessment_type" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="">Semua Jenis</option>
                    @foreach($assessmentTypes as $key => $label)
                        <option value="{{ $key }}" @selected(request('assessment_type') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Nilai KKM</label>
                <input type="number" name="kkm" min="0" max="100" value="{{ $kkm }}"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            </div>

            <div class="flex items-end md:col-span-2">
                <button type="submit" class="w-full rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                    Analisis
                </button>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @if($analyses->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-4">Penilaian</th>
                            <th class="px-5 py-4">Kelas & Mapel</th>
                            <th class="px-5 py-4">Peserta</th>
                            <th class="px-5 py-4">Rata-rata</th>
                            <th class="px-5 py-4">Min / Max</th>
                            <th class="px-5 py-4">Tuntas (&ge; {{ $kkm }})</th>
                            <th class="px-5 py-4">Remedial</th>
                            <th class="px-5 py-4">Distribusi (A / B / C / D)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($analyses as $row)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4">
                                    <div class="font-bold text-slate-800">{{ $row->assessment_name }}</div>
                                    <span class="text-xs font-semibold uppercase text-blue-700">{{ $assessmentTypes[$row->assessment_type] ?? $row->assessment_type }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-medium text-slate-700">{{ $row->subject_name }}</div>
                                    <div class="text-xs text-slate-400">Kelas {{ $row->class_name }}</div>
                                </td>
                                <td class="px-5 py-4 font-semibold text-slate-700">{{ $row->total_students }}</td>
                                <td class="px-5 py-4 font-bold text-slate-800">{{ number_format($row->average, 2) }}</td>
                                <td class="px-5 py-4 text-xs text-slate-600">{{ number_format($row->lowest, 1) }} / {{ number_format($row->highest, 1) }}</td>
                                <td class="px-5 py-4">
                                    <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">
                                        {{ $row->passed_count }} ({{ $row->pass_rate }}%)
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="rounded-lg bg-rose-50 px-2.5 py-1 text-xs font-bold text-rose-700">
                                        {{ $row->remedial_count }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-600">
                                    {{ $row->excellent_count }} / {{ $row->good_count }} / {{ $row->fair_count }} / {{ $row->poor_count }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12 text-center text-sm text-slate-500">Belum ada data penilaian yang dapat dianalisis.</div>
        @endif
    </div>
</div>
@endsection
