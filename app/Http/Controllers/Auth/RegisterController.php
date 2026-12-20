<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\AktivitasUser;
use App\Models\Notifikasi;
use App\Models\Peserta;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request)
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data) {
            // Role dipaksa 'peserta'; tidak pernah dari input pengguna.
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'], // di-hash oleh cast model
                'role' => User::ROLE_PESERTA,
            ]);

            Peserta::create([
                'user_id' => $user->id,
                'nik' => $data['nik'],
                'no_kpj' => $data['no_kpj'] ?? null,
                'no_hp' => $data['no_hp'],
                'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
                'jenis_kelamin' => $data['jenis_kelamin'] ?? null,
                'alamat' => $data['alamat'] ?? null,
            ]);

            Notifikasi::create([
                'user_id' => $user->id,
                'judul' => 'Selamat datang di SIAP BPJSTK',
                'pesan' => 'Akun Anda berhasil dibuat. Anda dapat mengajukan pengaduan dan reservasi antrean.',
                'tipe' => 'sistem',
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        $user->update(['last_login_at' => now()]);
        AktivitasUser::catat('registrasi', 'Peserta baru mendaftar', $user->id);

        return redirect()->route('dashboard')->with('status', 'Registrasi berhasil. Selamat datang!');
    }
}