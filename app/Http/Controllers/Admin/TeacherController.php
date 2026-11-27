<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public const EMPLOYMENT_STATUSES = ['PNS', 'GTY', 'GTT', 'Honorer', 'Aktif', 'Nonaktif', 'Cuti'];

    /**
     * 5.2.c Melihat data guru.
     */
    public function index(Request $request)
    {
        $query = Teacher::with(['user', 'homeroomClasses']);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nuptk', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('employment_status')) {
            $query->where('employment_status', $request->employment_status);
        }

        if ($request->filled('status')) {
            $isActive = $request->status === 'active';
            $query->whereHas('user', fn ($uq) => $uq->where('is_active', $isActive));
        }

        $teachers = $query->orderByDesc('id')->paginate(15)->withQueryString();
        $employmentStatuses = self::EMPLOYMENT_STATUSES;

        return view('admin.teachers.index', compact('teachers', 'employmentStatuses'));
    }

    /**
     * Form tambah guru.
     */
    public function create()
    {
        $employmentStatuses = self::EMPLOYMENT_STATUSES;

        return view('admin.teachers.create', compact('employmentStatuses'));
    }

    /**
     * 5.2.a Menambah data guru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'nuptk' => ['required', 'string', 'max:30', 'unique:teachers,nuptk'],
            'nip' => ['nullable', 'string', 'max:30', 'unique:teachers,nip'],
            'gender' => ['nullable', 'string', 'max:20'],
            'birth_place' => ['nullable', 'string', 'max:150'],
            'birth_date' => ['nullable', 'date'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:2000'],
            'employment_status' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $teacher = DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'guru',
                'is_active' => $request->boolean('is_active', true),
            ]);

            $teacher = Teacher::create([
                'user_id' => $user->id,
                'nuptk' => $validated['nuptk'],
                'nip' => $validated['nip'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'birth_place' => $validated['birth_place'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'employment_status' => $validated['employment_status'] ?? 'Aktif',
            ]);

            ActivityLogger::log('create_teacher', "Menambah data guru {$user->name} (NUPTK: {$teacher->nuptk})", $teacher, $request);

            return $teacher;
        });

        return redirect()
            ->route('admin.teachers.show', $teacher)
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    /**
     * 5.2.c Melihat detail data guru.
     */
    public function show(Teacher $teacher)
    {
        $teacher->load([
            'user',
            'homeroomClasses',
            'teacherSubjects.subject',
            'teacherSubjects.classRoom',
            'teacherSubjects.academicYear',
        ]);

        return view('admin.teachers.show', compact('teacher'));
    }

    /**
     * Form ubah guru.
     */
    public function edit(Teacher $teacher)
    {
        $teacher->load('user');
        $employmentStatuses = self::EMPLOYMENT_STATUSES;

        return view('admin.teachers.edit', compact('teacher', 'employmentStatuses'));
    }

    /**
     * 5.2.b Mengubah data guru & 5.2.d Mengelola status guru.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $teacher->load('user');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($teacher->user_id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($teacher->user_id)],
            'password' => ['nullable', 'string', 'min:6'],
            'nuptk' => ['required', 'string', 'max:30', Rule::unique('teachers', 'nuptk')->ignore($teacher->id)],
            'nip' => ['nullable', 'string', 'max:30', Rule::unique('teachers', 'nip')->ignore($teacher->id)],
            'gender' => ['nullable', 'string', 'max:20'],
            'birth_place' => ['nullable', 'string', 'max:150'],
            'birth_date' => ['nullable', 'date'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:2000'],
            'employment_status' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($teacher, $validated, $request) {
            $userData = [
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'is_active' => $request->boolean('is_active'),
            ];
            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }
            $teacher->user->update($userData);

            $teacher->update([
                'nuptk' => $validated['nuptk'],
                'nip' => $validated['nip'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'birth_place' => $validated['birth_place'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'employment_status' => $validated['employment_status'] ?? $teacher->employment_status,
            ]);

            ActivityLogger::log('update_teacher', "Memperbarui data guru {$teacher->user->name} (NUPTK: {$teacher->nuptk})", $teacher, $request);
        });

        return redirect()
            ->route('admin.teachers.show', $teacher)
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    /**
     * 5.2.d Mengelola status guru (aktif/nonaktif & kepegawaian).
     */
    public function toggleStatus(Request $request, Teacher $teacher)
    {
        $teacher->load('user');
        $newState = !$teacher->user->is_active;

        DB::transaction(function () use ($teacher, $newState, $request) {
            $teacher->user->update(['is_active' => $newState]);
            if ($request->filled('employment_status')) {
                $teacher->update(['employment_status' => $request->string('employment_status')->toString()]);
            }

            $label = $newState ? 'mengaktifkan' : 'menonaktifkan';
            ActivityLogger::log('toggle_teacher_status', "Admin {$label} status guru {$teacher->user->name}", $teacher, $request);
        });

        return back()->with('success', 'Status guru berhasil diperbarui.');
    }

    /**
     * Menghapus data guru.
     */
    public function destroy(Request $request, Teacher $teacher)
    {
        $teacher->load('user');
        $name = $teacher->user->name ?? $teacher->nuptk;

        DB::transaction(function () use ($teacher, $name, $request) {
            ActivityLogger::log('delete_teacher', "Menghapus data guru {$name} (NUPTK: {$teacher->nuptk})", $teacher, $request);
            $user = $teacher->user;
            $teacher->delete();
            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', "Data guru {$name} berhasil dihapus.");
    }
}
