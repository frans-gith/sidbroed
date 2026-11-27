<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class ProfileController extends Controller
{
    private function getTeacher(): Teacher
    {
        $teacher = Teacher::with(['homeroomClasses', 'teacherSubjects'])
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$teacher, 403, 'Data guru tidak ditemukan.');

        return $teacher;
    }

    /**
     * Menampilkan profil guru.
     */
    public function show()
    {
        $user = Auth::user();
        $teacher = $this->getTeacher();

        $totalClasses = $teacher->teacherSubjects
            ->pluck('class_room_id')
            ->unique()
            ->count();

        $totalSubjects = $teacher->teacherSubjects
            ->pluck('subject_id')
            ->unique()
            ->count();

        return view('guru.profile.show', compact(
            'user',
            'teacher',
            'totalClasses',
            'totalSubjects'
        ));
    }

    /**
     * Menampilkan form edit profil guru.
     */
    public function edit()
    {
        $user = Auth::user();
        $teacher = $this->getTeacher();

        $classRooms = DB::table('class_rooms')
            ->where('is_active', 1)
            ->orderBy('grade_level')
            ->orderBy('name')
            ->get();

        $currentHomeroom = $teacher->homeroomClasses->first();

        return view('guru.profile.edit', compact(
            'user',
            'teacher',
            'classRooms',
            'currentHomeroom'
        ));
    }

    /**
     * Memperbarui profil dan penugasan wali kelas.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $teacher = $this->getTeacher();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],

            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'gender' => ['nullable', 'string', 'max:20'],
            'birth_place' => ['nullable', 'string', 'max:150'],
            'birth_date' => ['nullable', 'date'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:2000'],

            'homeroom_status' => [
                'required',
                Rule::in(['wali', 'bukan']),
            ],

            'class_room_id' => [
                'nullable',
                'required_if:homeroom_status,wali',
                Rule::exists('class_rooms', 'id')->where('is_active', 1),
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan akun lain.',

            'homeroom_status.required' => 'Pilih status wali kelas.',
            'class_room_id.required_if' => 'Pilih kelas yang menjadi tanggung jawab Anda.',
            'class_room_id.exists' => 'Kelas tidak ditemukan atau tidak aktif.',

            'photo.image' => 'Berkas harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $classRoomId = $validated['homeroom_status'] === 'wali'
            ? (int) $validated['class_room_id']
            : null;

        $oldPhotoPath = $user->profile_photo_path;
        $newPhotoPath = null;

        if ($request->hasFile('photo')) {
            $newPhotoPath = $request->file('photo')
                ->storePublicly('profile-photos', 'public');

            if (!$newPhotoPath) {
                return back()
                    ->withInput()
                    ->with('error', 'Foto gagal disimpan. Silakan coba lagi.');
            }
        }

        try {
            DB::transaction(function () use (
                $user,
                $teacher,
                $validated,
                $newPhotoPath,
                $oldPhotoPath,
                $classRoomId
            ) {
                // Perbarui data akun.
                $user->update([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'profile_photo_path' => $newPhotoPath ?: $oldPhotoPath,
                ]);

                // Perbarui identitas guru.
                $teacher->update([
                    'gender' => $validated['gender'] ?? null,
                    'birth_place' => $validated['birth_place'] ?? null,
                    'birth_date' => $validated['birth_date'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                ]);

                if ($classRoomId !== null) {
                    // Lepaskan kelas lama milik guru ini jika pindah kelas.
                    DB::table('class_rooms')
                        ->where('homeroom_teacher_id', $teacher->id)
                        ->where('id', '!=', $classRoomId)
                        ->update([
                            'homeroom_teacher_id' => null,
                            'updated_at' => now(),
                        ]);

                    // Kelas hanya boleh kosong atau sudah dimiliki guru ini.
                    $updated = DB::table('class_rooms')
                        ->where('id', $classRoomId)
                        ->where(function ($query) use ($teacher) {
                            $query->whereNull('homeroom_teacher_id')
                                ->orWhere('homeroom_teacher_id', $teacher->id);
                        })
                        ->update([
                            'homeroom_teacher_id' => $teacher->id,
                            'updated_at' => now(),
                        ]);

                    if (!$updated) {
                        throw ValidationException::withMessages([
                            'class_room_id' => 'Kelas tersebut sudah menjadi tanggung jawab wali kelas lain. Silakan pilih kelas lain.',
                        ]);
                    }
                } else {
                    // Status bukan wali kelas: lepaskan seluruh penugasan.
                    DB::table('class_rooms')
                        ->where('homeroom_teacher_id', $teacher->id)
                        ->update([
                            'homeroom_teacher_id' => null,
                            'updated_at' => now(),
                        ]);
                }
            });
        } catch (ValidationException $e) {
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $e;
        } catch (Throwable $e) {
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Profil gagal diperbarui. Silakan coba lagi.');
        }

        // Hapus foto lama setelah transaksi berhasil.
        if ($newPhotoPath && $oldPhotoPath && $oldPhotoPath !== $newPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()
            ->route('guru.profile.show')
            ->with('success', 'Profil dan penugasan wali kelas berhasil diperbarui.');
    }
}
