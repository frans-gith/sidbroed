<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SchoolEventController extends Controller
{
    public function index()
    {
        $events = DB::table('school_events')
            ->leftJoin('users', 'users.id', '=', 'school_events.created_by')
            ->select('school_events.*', 'users.name as creator_name')
            ->orderBy('school_events.start_at')
            ->paginate(10);

        $total = DB::table('school_events')->count();
        $published = DB::table('school_events')->where('is_published', true)->count();
        $draft = $total - $published;

        return view('admin.school-events.index', compact(
            'events',
            'total',
            'published',
            'draft'
        ));
    }

    public function create()
    {
        return view('admin.school-events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],
            'audience' => ['required', Rule::in(['all', 'siswa'])],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul agenda wajib diisi.',
            'start_at.required' => 'Tanggal dan waktu mulai wajib diisi.',
            'end_at.after_or_equal' => 'Waktu selesai tidak boleh sebelum waktu mulai.',
        ]);

        DB::table('school_events')->insert([
            'created_by' => Auth::id(),
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title']),
            'description' => $validated['description'] ?? null,
            'location' => $validated['location'] ?? null,
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'] ?? null,
            'audience' => $validated['audience'],
            'is_published' => $request->boolean('is_published'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.school-events.index')
            ->with('success', 'Agenda sekolah berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $event = DB::table('school_events')->where('id', $id)->first();

        abort_if(!$event, 404);

        return view('admin.school-events.edit', compact('event'));
    }

    public function update(Request $request, string $id)
    {
        $event = DB::table('school_events')->where('id', $id)->first();

        abort_if(!$event, 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],
            'audience' => ['required', Rule::in(['all', 'siswa'])],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul agenda wajib diisi.',
            'start_at.required' => 'Tanggal dan waktu mulai wajib diisi.',
            'end_at.after_or_equal' => 'Waktu selesai tidak boleh sebelum waktu mulai.',
        ]);

        DB::table('school_events')->where('id', $id)->update([
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title'], $id),
            'description' => $validated['description'] ?? null,
            'location' => $validated['location'] ?? null,
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'] ?? null,
            'audience' => $validated['audience'],
            'is_published' => $request->boolean('is_published'),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.school-events.index')
            ->with('success', 'Agenda sekolah berhasil diperbarui.');
    }

    public function togglePublish(string $id)
    {
        $event = DB::table('school_events')->where('id', $id)->first();

        abort_if(!$event, 404);

        DB::table('school_events')->where('id', $id)->update([
            'is_published' => !$event->is_published,
            'updated_at' => now(),
        ]);

        return back()->with(
            'success',
            $event->is_published
                ? 'Agenda berhasil ditarik dari publikasi.'
                : 'Agenda berhasil diterbitkan.'
        );
    }

    public function destroy(string $id)
    {
        $event = DB::table('school_events')->where('id', $id)->first();

        abort_if(!$event, 404);

        DB::table('school_events')->where('id', $id)->delete();

        return redirect()
            ->route('admin.school-events.index')
            ->with('success', 'Agenda sekolah berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?string $ignoreId = null): string
    {
        $base = Str::slug($title);

        if ($base === '') {
            $base = 'agenda-sekolah';
        }

        $slug = $base;
        $counter = 1;

        while (
            DB::table('school_events')
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
