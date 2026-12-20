<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Mengirimkan tautan atur ulang kata sandi dalam bahasa Indonesia.
 */
class ResetPasswordIndonesia extends Notification
{
    public function __construct(
        public readonly string $token
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        $menitBerlaku = (int) config('auth.passwords.users.expire', 60);

        return (new MailMessage)
            ->subject('Atur Ulang Kata Sandi — SIAP BPJSTK')
            ->greeting('Halo, ' . ($notifiable->name ?? 'Pengguna'))
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun SIAP BPJSTK Anda.')
            ->action('Atur Ulang Kata Sandi', $url)
            ->line("Tautan atur ulang kata sandi ini hanya berlaku selama {$menitBerlaku} menit.")
            ->line('Jika Anda tidak mengajukan permintaan ini, silakan abaikan email ini.');
    }
}
