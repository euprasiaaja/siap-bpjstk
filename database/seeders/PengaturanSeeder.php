<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['toleransi_terlambat_menit', '15', 'Toleransi keterlambatan sebelum antrean dilewati (menit)'],
            ['batas_pembatalan_jam', '2', 'Batas pembatalan reservasi sebelum jadwal (jam)'],
            ['maks_reservasi_aktif_per_hari', '1', 'Maks. reservasi aktif per peserta per hari'],
            ['maks_lampiran', '3', 'Maks. jumlah lampiran per pengaduan'],
            ['maks_ukuran_lampiran_kb', '2048', 'Maks. ukuran tiap lampiran (KB)'],
            ['jarak_pesan_antrean_hari', '14', 'Reservasi dapat dibuat maks. berapa hari ke depan'],
        ];

        foreach ($data as [$kunci, $nilai, $ket]) {
            Pengaturan::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai, 'keterangan' => $ket]);
        }
    }
}