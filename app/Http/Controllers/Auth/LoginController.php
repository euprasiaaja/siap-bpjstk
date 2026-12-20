<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\AktivitasUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request)
    {
        $credentials = $request->validated();

        // is_active ikut dicek: akun nonaktif diperlakukan sama seperti kredensial salah.
        $berhasil = Auth::attempt(
            ['email' => $credentials['email'], 'password' => $credentials['password'], 'is_active' => true],
            $request->boolean('remember')
        );

        if (! $berhasil) {
            // Jangan pernah mencatat password.
            AktivitasUser::catat('login_gagal', 'Percobaan login gagal untuk: '.$credentials['email']);

            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        $request->session()->regenerate();

        $user = $request->user();
        $user->update(['last_login_at' => now()]);
        AktivitasUser::catat('login', 'Login berhasil sebagai '.$user->role, $user->id);

        return redirect()->route('dashboard');
    }

    public function destroy(Request $request)
    {
        if (Auth::check()) {
            AktivitasUser::catat('logout', 'Logout');
            Auth::logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Anda telah keluar.');
    }
}