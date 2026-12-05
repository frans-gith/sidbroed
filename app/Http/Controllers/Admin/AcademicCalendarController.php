<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AcademicCalendarController extends Controller
{
    public function index()
    {
        $events = DB::table('academic_calendar_events')
            ->leftJoin('users', 'users.id', '=', 'academic_calendar_events.created_by')
            ->select('academic_calendar_events.*', 'users.name as creator_name')
            ->orderBy('academic_calendar_events.start_at')
            ->paginate(10);

        $total = DB::table('academic_calendar_events')->count();

        $published = DB::table('academic_calendar_events')
            ->where('is_published', true)
            ->count();

        $draft = $total - $published;

        return view('admin.academic-calendar.index', compact(
            'events',
            'total',
            'published',
            'draft'
        ));
    }

    public function create()
    {
        return view('admin.academic-calendar.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],
            'audience' => ['required', Rule::in(['all', 'siswa'])],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Nama kegiatan wajib diisi.',
            'start_at.required' => 'Tanggal mulai wajib diisi.',
            'end_at.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);

        DB::table('academic_calendar_events')->insert([
            'created_by' => Auth::id(),
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title']),
            'description' => $validated['description'] ?? null,
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'] ?? null,
            'audience' => $validated['audience'],
            'is_published' => $request->boolean('is_published'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.academic-calendar.index')
            ->with('success', 'Kegiatan kalender akademik berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $event = DB::table('academic_calendar_events')
            ->where('id', $id)
            ->first();

        abort_if(!$event, 404);

        return view('admin.academic-calendar.edit', compact('event'));
    }

    public function update(Request $request, string $id)
    {
        $event = DB::table('academic_calendar_events')
            ->where('id', $id)
            ->first();

        abort_if(!$event, 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],
            'audience' => ['required', Rule::in(['all', 'siswa'])],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Nama kegiatan wajib diisi.',
            'start_at.required' => 'Tanggal mulai wajib diisi.',
            'end_at.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);

        DB::table('academic_calendar_events')
            ->where('id', $id)
            ->update([
                'title' => $validated['title'],
                'slug' => $this->uniqueSlug($validated['title'], $id),
                'description' => $validated['description'] ?? null,
                'start_at' => $validated['start_at'],
                'end_at' => $validated['end_at'] ?? null,
                'audience' => $validated['audience'],
                'is_published' => $request->boolean('is_published'),
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.academic-calendar.index')
            ->with('success', 'Kegiatan kalender akademik berhasil diperbarui.');
    }

    public function togglePublish(string $id)
    {
        $event = DB::table('academic_calendar_events')
            ->where('id', $id)
            ->first();

        abort_if(!$event, 404);

        DB::table('academic_calendar_events')
            ->where('id', $id)
            ->update([
                'is_published' => !$event->is_published,
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            $event->is_published
                ? 'Kegiatan berhasil ditarik dari publikasi.'
                : 'Kegiatan berhasil diterbitkan.'
        );
    }

    public function destroy(string $id)
    {
        $event = DB::table('academic_calendar_events')
            ->where('id', $id)
            ->first();

        abort_if(!$event, 404);

        DB::table('academic_calendar_events')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.academic-calendar.index')
            ->with('success', 'Kegiatan kalender akademik berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?string $ignoreId = null): string
    {
        $base = Str::slug($title);

        if ($base === '') {
            $base = 'kalender-akademik';
        }

        $slug = $base;
        $counter = 1;

        while (
            DB::table('academic_calendar_events')
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
