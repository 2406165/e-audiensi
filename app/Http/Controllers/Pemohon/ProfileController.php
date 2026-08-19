<?php

namespace App\Http\Controllers\Pemohon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Tampilkan form profil.
     */
    public function index()
    {
        $user = auth()->user();
        
        // Masking NIK
        $maskedNik = '';
        if ($user->nik && strlen($user->nik) >= 6) {
            $maskedNik = substr($user->nik, 0, 3) . str_repeat('*', strlen($user->nik) - 6) . substr($user->nik, -3);
        } else {
            $maskedNik = $user->nik;
        }

        return view('pemohon.profile.index', compact('user', 'maskedNik'));
    }

    /**
     * AJAX untuk reveal NIK
     */
    public function revealNik(Request $request)
    {
        $user = auth()->user();

        // Jika user Google tanpa password
        if ($user->google_id && empty($user->password)) {
            return response()->json(['nik' => $user->nik]);
        }

        if (\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            return response()->json(['nik' => $user->nik]);
        }

        return response()->json(['error' => 'Kata sandi tidak valid.'], 403);
    }

    /**
     * Proses update profil pengguna.
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        // Cek apakah NIK diubah
        $isSensitiveChanged = ($request->nik !== $user->nik) && ($request->nik && !str_contains($request->nik, '*'));
        
        $rules = [
            'name' => 'required|string|max:255',
            'email' => [
                'required', 'string', 'email', 'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'nik' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        // Jika data sensitif berubah dan bukan user dari Google, maka current_password wajib dan harus cocok
        if ($isSensitiveChanged && empty($user->google_id)) {
            $rules['current_password'] = 'required|current_password';
        }

        $request->validate($rules, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
            'photo.max' => 'Ukuran gambar maksimal 2MB.',
            'current_password.required' => 'Kata sandi saat ini wajib diisi untuk keamanan.',
            'current_password.current_password' => 'Kata sandi saat ini tidak cocok.',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        
        // Update NIK jika tidak mengandung bintang (berarti diubah/diinput manual)
        if ($request->nik && !str_contains($request->nik, '*')) {
            $user->nik = $request->nik;
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('avatars', $filename, 'public');
            $user->photo = $path;
        }

        $user->save();

        return redirect()->route('pemohon.profile.index')->with('success', 'Profil berhasil diperbarui!');
    }
}
