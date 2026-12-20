<?php

namespace Database\Seeders;

use App\Models\Loket;
use App\Models\Pegawai;
use App\Models\Peserta;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Password semua akun dummy: "password" (di-hash otomatis oleh cast model)
        User::updateOrCreate(['email' => 'admin@siap.test'], [
            'name' => 'Admin SIAP', 'password' => 'password', 'role' => 'admin',
        ]);

        $pegawai = [
            ['Rina Pegawai', 'pegawai1@siap.test', '198801010001', 'Customer Service', 'Loket 1'],
            ['Budi Pegawai', 'pegawai2@siap.test', '199002020002', 'Customer Service', 'Loket 2'],
        ];

        foreach ($pegawai as [$nama, $email, $nip, $jabatan, $namaLoket]) {
            $user = User::updateOrCreate(['email' => $email], [
                'name' => $nama, 'password' => 'password', 'role' => 'pegawai',
            ]);
            $loketId = Loket::where('nama', $namaLoket)->value('id');
            Pegawai::updateOrCreate(['user_id' => $user->id], [
                'nip' => $nip, 'jabatan' => $jabatan, 'no_hp' => '081200000000', 'loket_id' => $loketId,
            ]);
        }

        for ($i = 1; $i <= 5; $i++) {
            $user = User::updateOrCreate(['email' => "peserta{$i}@siap.test"], [
                'name' => "Peserta Dummy $i", 'password' => 'password', 'role' => 'peserta',
            ]);
            Peserta::updateOrCreate(['user_id' => $user->id], [
                'nik' => '12710000000000' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'no_kpj' => '2300000000' . $i,
                'no_hp' => '08123456000' . $i,
                'jenis_kelamin' => $i % 2 ? 'L' : 'P',
                'alamat' => 'Alamat dummy ' . $i . ', Medan',
            ]);
        }
    }
}
