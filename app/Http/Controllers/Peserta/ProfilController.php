<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peserta\UpdatePasswordRequest;
use App\Http\Requests\Peserta\UpdateProfilRequest;
use App\Models\AktivitasUser;
use Illuminate\Support\Facades\DB;

class ProfilController extends Controller
{
    public function edit()
    {
        $user = auth()->user()->load('peserta');
        abort_unless($user->peserta, 403, 'Profil peserta tidak ditemukan.');

        return view('peserta.profil', ['user' => $user, 'peserta' => $user->peserta]);
    }

    public function update(UpdateProfilRequest $request)
    {
        $data = $request->validated();
        $user = $request->user();

        DB::transaction(function () use ($user, $data) {
            $user->update(['name' => $data['name'], 'email' => $data['email']]);

            // NIK sengaja tidak ikut diperbarui.
            $user->peserta->update([
                'no_kpj' => $data['no_kpj'] ?? null,
                'no_hp' => $data['no_hp'],
                'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
                'jenis_kelamin' => $data['jenis_kelamin'] ?? null,
                'alamat' => $data['alamat'] ?? null,
            ]);
        });

        AktivitasUser::catat('ubah_profil', 'Peserta memperbarui profil');

        return redirect()->route('peserta.profil.edit')->with('status', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $request->user()->update(['password' => $request->validated('password')]);

        AktivitasUser::catat('ubah_password', 'Peserta mengganti password');

        return redirect()->route('peserta.profil.edit')->with('status', 'Password berhasil diganti.');
    }
}