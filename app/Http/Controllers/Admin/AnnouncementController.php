<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = DB::table('announcements')
            ->leftJoin('users', 'users.id', '=', 'announcements.created_by')
            ->select('announcements.*', 'users.name as creator_name')
            ->orderByDesc('announcements.created_at')
            ->paginate(10);

        $total = DB::table('announcements')->count();
        $published = DB::table('announcements')->where('is_published', true)->count();
        $draft = $total - $published;

        return view('admin.announcements.index', compact(
            'announcements',
            'total',
            'published',
            'draft'
        ));
    }

    public function create()
    {
        return view('admin.announcements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'audience' => ['required', Rule::in(['all', 'siswa'])],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'audience.required' => 'Sasaran pengumuman wajib dipilih.',
        ]);

        $isPublished = $request->boolean('is_published');

        DB::table('announcements')->insert([
            'created_by' => Auth::id(),
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title']),
            'content' => $validated['content'],
            'audience' => $validated['audience'],
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $announcement = DB::table('announcements')->where('id', $id)->first();

        abort_if(!$announcement, 404);

        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(Request $request, string $id)
    {
        $announcement = DB::table('announcements')->where('id', $id)->first();

        abort_if(!$announcement, 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'audience' => ['required', Rule::in(['all', 'siswa'])],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'audience.required' => 'Sasaran pengumuman wajib dipilih.',
        ]);

        $isPublished = $request->boolean('is_published');

        DB::table('announcements')->where('id', $id)->update([
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title'], $id),
            'content' => $validated['content'],
            'audience' => $validated['audience'],
            'is_published' => $isPublished,
            'published_at' => $isPublished
                ? ($announcement->published_at ?? now())
                : null,
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function show(string $id)
    {
        return redirect()->route('admin.announcements.edit', $id);
    }

    public function togglePublish(string $id)
    {
        $announcement = DB::table('announcements')->where('id', $id)->first();

        abort_if(!$announcement, 404);

        $publish = !$announcement->is_published;

        DB::table('announcements')->where('id', $id)->update([
            'is_published' => $publish,
            'published_at' => $publish
                ? ($announcement->published_at ?? now())
                : null,
            'updated_at' => now(),
        ]);

        return back()->with(
            'success',
            $publish ? 'Pengumuman berhasil diterbitkan.' : 'Pengumuman berhasil ditarik dari publikasi.'
        );
    }

    public function destroy(string $id)
    {
        $announcement = DB::table('announcements')->where('id', $id)->first();

        abort_if(!$announcement, 404);

        DB::table('announcements')->where('id', $id)->delete();

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?string $ignoreId = null): string
    {
        $base = Str::slug($title);

        if ($base === '') {
            $base = 'pengumuman';
        }

        $slug = $base;
        $counter = 1;

        while (
            DB::table('announcements')
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
