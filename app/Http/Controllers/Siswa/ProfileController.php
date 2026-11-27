<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class ProfileController extends Controller
{
    /**
     * Menampilkan profil siswa.
     */
    public function index()
    {
        $user = Auth::user();

        $student = DB::table('students')
            ->leftJoin(
                'class_rooms',
                'class_rooms.id',
                '=',
                'students.class_room_id'
            )
            ->where('students.user_id', $user->id)
            ->select(
                'students.*',
                'class_rooms.name as class_name'
            )
            ->first();

        abort_if(!$student, 404, 'Data siswa tidak ditemukan.');

        return view('siswa.profile.index', compact(
            'user',
            'student'
        ));
    }

    /**
     * Memperbarui profil siswa.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $student = DB::table('students')
            ->where('user_id', $user->id)
            ->first();

        abort_if(!$student, 404, 'Data siswa tidak ditemukan.');

        /*
        |--------------------------------------------------------------------------
        | Validasi Data
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'email' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'birth_place' => [
                'nullable',
                'string',
                'max:100',
            ],

            'birth_date' => [
                'nullable',
                'date',
            ],

            'gender' => [
                'nullable',
                'string',
                'max:30',
            ],

            'address' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:25',
            ],

            'parent_name' => [
                'nullable',
                'string',
                'max:150',
            ],

            'parent_phone' => [
                'nullable',
                'string',
                'max:25',
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'birth_date.date' => 'Tanggal lahir tidak valid.',
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Simpan Foto Baru
        |--------------------------------------------------------------------------
        */

        $oldPhotoPath = $user->profile_photo_path;
        $newPhotoPath = null;

        if ($request->hasFile('photo')) {
            $newPhotoPath = $request->file('photo')
                ->storePublicly('profile-photos', 'public');

            if (!$newPhotoPath) {
                return back()
                    ->withInput()
                    ->with('error', 'Foto gagal disimpan. Silakan coba kembali.');
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Update Database
        |--------------------------------------------------------------------------
        */

        try {
            DB::transaction(function () use (
                $user,
                $validated,
                $newPhotoPath,
                $oldPhotoPath
            ) {
                // Update akun pengguna.
                DB::table('users')
                    ->where('id', $user->id)
                    ->update([
                        'name' => $validated['name'],

                        // Email lama tetap dipertahankan jika input kosong.
                        'email' => !empty($validated['email'])
                            ? $validated['email']
                            : $user->email,

                        // Pertahankan foto lama jika tidak upload foto baru.
                        'profile_photo_path' => $newPhotoPath
                            ?: $oldPhotoPath,

                        'updated_at' => now(),
                    ]);

                // Update data pribadi siswa.
                DB::table('students')
                    ->where('user_id', $user->id)
                    ->update([
                        'birth_place' => $validated['birth_place'] ?? null,
                        'birth_date' => $validated['birth_date'] ?? null,
                        'gender' => $validated['gender'] ?? null,
                        'address' => $validated['address'] ?? null,
                        'phone' => $validated['phone'] ?? null,
                        'parent_name' => $validated['parent_name'] ?? null,
                        'parent_phone' => $validated['parent_phone'] ?? null,
                        'updated_at' => now(),
                    ]);
            });

        } catch (Throwable $e) {
            // Jika database gagal, hapus foto baru agar tidak menjadi file yatim.
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Profil gagal diperbarui. Silakan coba kembali.');
        }

        /*
        |--------------------------------------------------------------------------
        | Hapus Foto Lama Setelah Update Berhasil
        |--------------------------------------------------------------------------
        */

        if (
            $newPhotoPath &&
            $oldPhotoPath &&
            $oldPhotoPath !== $newPhotoPath
        ) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()
            ->route('siswa.profile.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
