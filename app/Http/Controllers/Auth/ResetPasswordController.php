<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\AktivitasUser;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Menangani pembaruan kata sandi baru menggunakan token reset yang valid.
 */
class ResetPasswordController extends Controller
{
    public function create(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function store(ResetPasswordRequest $request): RedirectResponse
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                // Cast 'password' => 'hashed' pada model User melakukan hashing otomatis.
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
                AktivitasUser::catat('reset_sandi', 'Kata sandi berhasil diatur ulang', $user->id);
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk menggunakan kata sandi baru Anda.');
        }

        $pesanError = match ($status) {
            Password::INVALID_TOKEN => 'Tautan atau token atur ulang kata sandi tidak valid atau sudah kedaluwarsa.',
            Password::INVALID_USER => 'Pengguna dengan alamat email tersebut tidak ditemukan.',
            default => 'Gagal mengatur ulang kata sandi. Silakan ajukan permintaan ulang.',
        };

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $pesanError]);
    }
}
