@extends('guru.layouts.app')

@section('title', 'Rekap Nilai Siswa')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Rekap Nilai Siswa</h1>
        <p class="mt-1 text-sm text-slate-500">Ringkasan rata-rata nilai siswa per kategori penilaian dalam satu kelas dan mata pelajaran.</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form action="{{ route('guru.grades.recap') }}" method="GET" class="grid grid-cols-1 gap-3 md:grid-cols-12">
            <div class="md:col-span-9">
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Pilih Kelas & Mata Pelajaran</label>
                <select name="teacher_subject_id" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    @forelse($assignments as $a)
                        <option value="{{ $a->id }}" @selected((string) ($selectedAssignment?->id) === (string) $a->id)>
                            {{ $a->classRoom->name ?? '-' }} — {{ $a->subject->name ?? '-' }} ({{ $a->academicYear->name ?? '-' }})
                        </option>
                    @empty
                        <option value="">Belum ada penugasan mengajar</option>
                    @endforelse
                </select>
            </div>
            <div class="flex items-end md:col-span-3">
                <button type="submit" class="w-full rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">
                    Tampilkan Rekap
                </button>
            </div>
        </form>
    </div>

    @if($selectedAssignment)
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="font-bold text-slate-800">
                    {{ $selectedAssignment->subject->name ?? '-' }} — Kelas {{ $selectedAssignment->classRoom->name ?? '-' }}
                </h2>
            </div>

            @if($recapRows->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-4">No.</th>
                                <th class="px-5 py-4">NIPD</th>
                                <th class="px-5 py-4">Nama Siswa</th>
                                @foreach($assessmentTypes as $label)
                                    <th class="px-5 py-4">{{ $label }}</th>
                                @endforeach
                                <th class="px-5 py-4">Rata-rata Akhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($recapRows as $idx => $row)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-4 text-slate-500">{{ $idx + 1 }}</td>
                                    <td class="px-5 py-4 font-medium text-slate-700">{{ $row->nipd }}</td>
                                    <td class="px-5 py-4 font-semibold text-slate-800">{{ $row->name }}</td>
                                    @foreach(array_keys($assessmentTypes) as $typeKey)
                                        <td class="px-5 py-4 text-slate-700">
                                            {{ $row->by_type[$typeKey] !== null ? number_format($row->by_type[$typeKey], 1) : '-' }}
                                        </td>
                                    @endforeach
                                    <td class="px-5 py-4">
                                        @if($row->overall_average !== null)
                                            <span class="rounded-lg px-3 py-1 font-bold {{ $row->overall_average >= 75 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                                {{ number_format($row->overall_average, 2) }}
                                            </span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-10 text-center text-sm text-slate-500">Belum ada siswa pada kelas ini.</div>
            @endif
        </div>
    @endif
</div>
@endsection
