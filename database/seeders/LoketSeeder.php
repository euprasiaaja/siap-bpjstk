<?php

namespace Database\Seeders;

use App\Models\JenisLayanan;
use App\Models\Loket;
use App\Models\User;
use Illuminate\Database\Seeder;

class LoketSeeder extends Seeder
{
    public function run(): void
    {
        $loket1 = Loket::firstOrCreate(
            ['nama' => 'Loket 1'],
            ['keterangan' => 'Pelayanan Pendaftaran, Kepesertaan, dan Konsultasi (contoh awal)', 'is_active' => true]
        );
        $layananLoket1 = JenisLayanan::whereIn('kode', ['A', 'C'])->pluck('id');
        if ($loket1->jenisLayanan()->count() === 0 && $layananLoket1->isNotEmpty()) {
            $loket1->jenisLayanan()->sync($layananLoket1);
        }

        $loket2 = Loket::firstOrCreate(
            ['nama' => 'Loket 2'],
            ['keterangan' => 'Pelayanan Klaim Jaminan (contoh awal)', 'is_active' => true]
        );
        $layananLoket2 = JenisLayanan::whereIn('kode', ['B'])->pluck('id');
        if ($loket2->jenisLayanan()->count() === 0 && $layananLoket2->isNotEmpty()) {
            $loket2->jenisLayanan()->sync($layananLoket2);
        }

        // Hubungkan akun pegawai dummy yang belum memiliki loket_id.
        $pemetaan = [
            'pegawai1@siap.test' => $loket1->id,
            'pegawai2@siap.test' => $loket2->id,
        ];

        foreach ($pemetaan as $email => $loketId) {
            $user = User::where('email', $email)->first();
            if ($user?->pegawai && is_null($user->pegawai->loket_id)) {
                $user->pegawai->update(['loket_id' => $loketId]);
            }
        }
    }
}
