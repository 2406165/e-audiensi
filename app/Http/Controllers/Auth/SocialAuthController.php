<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    /**
     * Redirect the user to the Google authentication page.
     */
    public function redirectToGoogle()
    {
        try {
            return Socialite::driver('google')->redirect();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Konfigurasi Google Login belum diatur atau terjadi kesalahan sistem.');
        }
    }

    /**
     * Obtain the user information from Google.
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Cari user berdasarkan google_id atau email
            $user = User::where('google_id', $googleUser->getId())
                        ->orWhere('email', $googleUser->getEmail())
                        ->first();

            if ($user) {
                // Jika user sudah ada tapi google_id belum tersimpan (mungkin daftar manual sebelumnya)
                if (!$user->google_id) {
                    $user->update([
                        'google_id' => $googleUser->getId()
                    ]);
                }
                
                Auth::login($user);
            } else {
                // Jika user belum ada sama sekali, buat baru
                $newUser = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => null, // Password null karena login via google
                ]);
                
                // Assign role Pemohon secara otomatis
                $newUser->assignRole('Pemohon');
                
                Auth::login($newUser);
            }

            // Redirect ke halaman dashboard khusus Pemohon (atau rute default)
            return redirect()->route('pemohon.dashboard')->with('success', 'Berhasil masuk melalui akun Google!');
            
        } catch (\Exception $e) {
            // Jika terjadi kesalahan (contoh: user batal login)
            return redirect()->route('login')->with('error', 'Terjadi kesalahan saat masuk menggunakan Google. Silakan coba lagi.');
        }
    }
}
