<?php

namespace App\Http\Controllers\NotulenKomisi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $user->load('pegawai');
        return view('notulen-komisi.profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'no_hp'    => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'photo'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user->name  = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($request->hasFile('photo')) {
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            $file        = $request->file('photo');
            $path        = $file->storeAs('avatars', time() . '_' . $file->getClientOriginalName(), 'public');
            $user->photo = $path;
        }

        $user->save();

        if ($user->pegawai) {
            $user->pegawai->no_hp = $request->no_hp;
            $user->pegawai->save();
        }

        return redirect()->route('notulen-komisi.profile.index')->with('success', 'Profil berhasil diperbarui!');
    }
}
