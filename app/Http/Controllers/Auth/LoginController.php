<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman form login.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Proses autentikasi user.
     */
    public function login(Request $request): RedirectResponse
    {
        // Tentukan apakah input adalah email atau NIK
        $loginField = filter_var($request->input('email'), FILTER_VALIDATE_EMAIL) ? 'email' : 'nik';

        // Gabungkan field dinamis ke request untuk divalidasi
        $request->merge([
            $loginField => $request->input('email')
        ]);

        // Validasi input
        $credentials = $request->validate([
            $loginField => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            $loginField . '.required' => 'Email atau NIK wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.'
        ]);

        $remember = $request->boolean('remember');

        // Coba melakukan autentikasi
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return $this->redirectBasedOnRole(Auth::user());
        }

        // Jika gagal
        return back()->withErrors([
            'email' => 'Kredensial yang diberikan tidak cocok dengan catatan kami.',
        ])->onlyInput('email')->with('error', 'Login gagal. Periksa kembali Email/NIK dan kata sandi Anda.');
    }

    /**
     * Redirect user berdasarkan role menggunakan Spatie Permission.
     */
    protected function redirectBasedOnRole($user): RedirectResponse
    {
        // Sesuai dengan Blueprint alur.json
        if ($user->hasRole('Pemohon')) {
            return redirect()->intended('/pemohon/dashboard');
        } elseif ($user->hasRole('TU')) {
            return redirect()->intended('/tu/dashboard');
        } elseif ($user->hasRole('Pimpinan')) {
            return redirect()->intended('/pimpinan/dashboard');
        } elseif ($user->hasRole('Sekwan')) {
            return redirect()->intended('/sekwan/dashboard');
        } elseif ($user->hasRole('Kabag Umum')) {
            return redirect()->intended('/kabag-umum/dashboard');
        } elseif ($user->hasRole('Notulen Komisi')) {
            return redirect()->intended('/notulen-komisi/dashboard');
        }

        // Default fallback jika tidak ada role yang cocok
        return redirect()->intended('/dashboard');
    }

    /**
     * Proses logout user.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
