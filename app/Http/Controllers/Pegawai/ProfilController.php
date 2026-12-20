<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\AktivitasUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function edit()
    {
        $user = auth()->user()->load('pegawai.loket.jenisLayanan');
        abort_unless($user->pegawai, 403, 'Profil pegawai tidak ditemukan.');

        return view('pegawai.profil', [
            'user' => $user,
            'pegawai' => $user->pegawai,
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        abort_unless($user->pegawai, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
        ], [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'unique' => 'Email sudah digunakan akun lain.',
            'no_hp.regex' => 'Nomor HP tidak valid.',
        ]);

        DB::transaction(function () use ($user, $data) {
            $user->update(['name' => $data['name'], 'email' => $data['email']]);
            $user->pegawai->update([
                'jabatan' => $data['jabatan'] ?? null,
                'no_hp' => $data['no_hp'] ?? null,
            ]);
        });

        AktivitasUser::catat('ubah_profil', 'Pegawai memperbarui profil');

        return redirect()->route('pegawai.profil.edit')->with('status', 'Profil pegawai berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:password_lama', Password::min(8)->letters()->numbers()],
        ], [
            'required' => ':attribute wajib diisi.',
            'current_password' => 'Password lama salah.',
            'confirmed' => 'Konfirmasi password tidak cocok.',
            'different' => 'Password baru harus berbeda dari password lama.',
            'password.min' => 'Password minimal :min karakter.',
            'password.letters' => 'Password harus mengandung huruf.',
            'password.numbers' => 'Password harus mengandung angka.',
        ]);

        $request->user()->update(['password' => $data['password']]);
        AktivitasUser::catat('ubah_password', 'Pegawai mengganti password');

        return redirect()->route('pegawai.profil.edit')->with('status', 'Password berhasil diganti.');
    }
}
