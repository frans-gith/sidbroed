@extends('guru.layouts.app')

@section('title', 'Jadwal Mengajar')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Jadwal Mengajar</h1>
            <p class="mt-1 text-sm text-slate-500">
                Jadwal mengajar aktif {{ $academicYear->name ?? 'Tahun Ajaran Berjalan' }}
                @if($semester) · {{ $semester->name }} @endif
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('guru.schedules.subjects') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Info Mata Pelajaran
            </a>
            <a href="{{ route('guru.schedules.classes') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Info Kelas & Ruang
            </a>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form action="{{ route('guru.schedules.index') }}" method="GET" class="grid grid-cols-1 gap-3 md:grid-cols-12">
            <div class="md:col-span-5">
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Hari</label>
                <select name="day_of_week" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="">Semua Hari</option>
                    @foreach($dayNames as $num => $name)
                        <option value="{{ $num }}" @selected((string) request('day_of_week') === (string) $num)>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-5">
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Kelas</label>
                <select name="class_room_id" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}" @selected((string) request('class_room_id') === (string) $cls->id)>{{ $cls->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2 md:col-span-2">
                <button type="submit" class="flex-1 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">Filter</button>
                <a href="{{ route('guru.schedules.index') }}" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-semibold text-slate-600">Reset</a>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @if($schedules->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-4">Hari</th>
                            <th class="px-5 py-4">Jam</th>
                            <th class="px-5 py-4">Mata Pelajaran</th>
                            <th class="px-5 py-4">Kelas</th>
                            <th class="px-5 py-4">Ruang</th>
                            <th class="px-5 py-4">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($schedules as $schedule)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 font-bold text-slate-800">{{ $dayNames[(int) $schedule->day_of_week] ?? $schedule->day_of_week }}</td>
                                <td class="px-5 py-4 font-medium text-blue-700">
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-slate-800">{{ $schedule->subject_name }}</div>
                                    <div class="text-xs text-slate-400">{{ $schedule->subject_code }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-700">{{ $schedule->class_name }}</span>
                                </td>
                                <td class="px-5 py-4 text-slate-700">{{ $schedule->room ?: '-' }}</td>
                                <td class="px-5 py-4 text-slate-500">{{ $schedule->notes ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12 text-center text-sm text-slate-500">Belum ada jadwal mengajar yang sesuai filter.</div>
        @endif
    </div>
</div>
@endsection
