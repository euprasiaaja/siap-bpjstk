<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Models\AktivitasUser;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

/**
 * Menangani permintaan pengiriman tautan atur ulang kata sandi.
 */
class ForgotPasswordController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(ForgotPasswordRequest $request): RedirectResponse
    {
        $pesanUmum = 'Jika alamat email terdaftar di sistem kami, tautan atur ulang kata sandi telah dikirimkan.';
        $user = User::where('email', $request->string('email')->toString())->first();

        // Jangan membocorkan keberadaan email maupun status nonaktif kepada publik.
        if (! $user || ! $user->is_active) {
            return back()->with('status', $pesanUmum);
        }

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (TransportExceptionInterface $e) {
            report($e);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Gagal mengirim email melalui server SMTP. Periksa pengaturan MAIL_* di file .env Anda.']);
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Terlalu banyak permintaan reset kata sandi. Silakan tunggu sebentar.']);
        }

        AktivitasUser::catat('lupa_sandi', 'Permintaan tautan reset kata sandi dikirim', $user->id);

        return back()->with('status', $pesanUmum);
    }
}
