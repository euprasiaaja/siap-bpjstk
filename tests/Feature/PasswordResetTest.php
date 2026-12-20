<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordIndonesia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_menampilkan_tautan_lupa_kata_sandi_dan_form_dapat_dibuka(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Lupa kata sandi?')
            ->assertSee(route('password.request'));

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Lupa Kata Sandi')
            ->assertSee('Kirim Tautan Atur Ulang');
    }

    public function test_permintaan_lupa_sandi_mengirim_notifikasi_untuk_akun_aktif_dan_menjaga_privasi_email(): void
    {
        Notification::fake();

        $aktif = User::create([
            'name' => 'Peserta Reset',
            'email' => 'reset@siap.test',
            'password' => 'Lama12345',
            'role' => User::ROLE_PESERTA,
        ]);

        $nonaktif = User::create([
            'name' => 'Nonaktif Reset',
            'email' => 'nonaktif.reset@siap.test',
            'password' => 'Lama12345',
            'role' => User::ROLE_PESERTA,
            'is_active' => false,
        ]);

        $pesanUmum = 'Jika alamat email terdaftar di sistem kami, tautan atur ulang kata sandi telah dikirimkan.';

        // Email terdaftar dan aktif -> mengirim notifikasi token reset
        $this->post(route('password.email'), ['email' => 'reset@siap.test'])
            ->assertRedirect()
            ->assertSessionHas('status', $pesanUmum);

        Notification::assertSentTo($aktif, ResetPasswordIndonesia::class);

        // Email tidak terdaftar -> tetap menampilkan pesan umum tanpa mengirim notifikasi
        $this->post(route('password.email'), ['email' => 'tidakada@siap.test'])
            ->assertRedirect()
            ->assertSessionHas('status', $pesanUmum);

        // Email nonaktif -> tidak mengirim notifikasi
        $this->post(route('password.email'), ['email' => 'nonaktif.reset@siap.test'])
            ->assertRedirect()
            ->assertSessionHas('status', $pesanUmum);

        Notification::assertNotSentTo($nonaktif, ResetPasswordIndonesia::class);
    }

    public function test_pengguna_dapat_mengatur_ulang_kata_sandi_dan_login_dengan_sandi_baru(): void
    {
        Notification::fake();

        $user = User::create([
            'name' => 'Peserta Aktif',
            'email' => 'peserta.reset@siap.test',
            'password' => 'Lama12345',
            'role' => User::ROLE_PESERTA,
        ]);

        $this->post(route('password.email'), ['email' => $user->email])->assertRedirect();

        $tokenTertangkap = null;
        Notification::assertSentTo($user, ResetPasswordIndonesia::class, function (ResetPasswordIndonesia $notif) use (&$tokenTertangkap) {
            $tokenTertangkap = $notif->token;
            return true;
        });

        $this->assertNotNull($tokenTertangkap);

        $this->get(route('password.reset', ['token' => $tokenTertangkap, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Atur Ulang Kata Sandi')
            ->assertSee('Simpan Kata Sandi Baru');

        // Password lemah harus ditolak
        $this->post(route('password.update'), [
            'token' => $tokenTertangkap,
            'email' => $user->email,
            'password' => 'lemah',
            'password_confirmation' => 'lemah',
        ])->assertSessionHasErrors('password');

        // Reset dengan password valid
        $this->post(route('password.update'), [
            'token' => $tokenTertangkap,
            'email' => $user->email,
            'password' => 'BaruAman2026',
            'password_confirmation' => 'BaruAman2026',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $user->refresh();
        $this->assertTrue(Hash::check('BaruAman2026', $user->password));

        // Login menggunakan password baru harus berhasil
        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'BaruAman2026',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        // Token yang sama tidak dapat dipakai ulang
        $this->post('/logout')->assertRedirect(route('home'));
        $this->post(route('password.update'), [
            'token' => $tokenTertangkap,
            'email' => $user->email,
            'password' => 'SandiLain2026',
            'password_confirmation' => 'SandiLain2026',
        ])->assertSessionHasErrors('email');
    }

    public function test_kegagalan_transport_smtp_menampilkan_pesan_validasi_yang_jelas(): void
    {
        $user = User::create([
            'name' => 'Peserta SMTP',
            'email' => 'smtp@siap.test',
            'password' => 'Lama12345',
            'role' => User::ROLE_PESERTA,
        ]);

        Notification::shouldReceive('send')
            ->once()
            ->andThrow(new TransportException('SMTP gagal terhubung.'));

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHasErrors('email');
    }
}
