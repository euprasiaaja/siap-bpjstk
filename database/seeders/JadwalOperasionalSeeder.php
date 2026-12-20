<?php

namespace Database\Seeders;

use App\Models\JadwalOperasional;
use App\Models\TemplateSesiJadwal;
use Illuminate\Database\Seeder;

class JadwalOperasionalSeeder extends Seeder
{
    public function run(): void
    {
        // Data contoh awal; hari dan jam operasional resmi wajib dikonfirmasi dan diatur Admin.
        $hari = [
            [1, 'Senin', true, false],
            [2, 'Selasa', true, false],
            [3, 'Rabu', true, false],
            [4, 'Kamis', true, false],
            [5, 'Jumat', true, true],
            [6, 'Sabtu', false, false],
            [7, 'Minggu', false, false],
        ];

        foreach ($hari as [$hariKe, $nama, $operasional, $jumat]) {
            JadwalOperasional::firstOrCreate(
                ['hari_ke' => $hariKe],
                ['nama_hari' => $nama, 'is_operasional' => $operasional, 'is_jumat' => $jumat]
            );
        }

        // Hanya isi template contoh awal jika belum ada konfigurasi yang dibuat Admin.
        if (TemplateSesiJadwal::count() === 0) {
            $contoh = [
                [TemplateSesiJadwal::TIPE_REGULER, 'Sesi 1 (Contoh)', '08:00:00', '10:00:00', 10],
                [TemplateSesiJadwal::TIPE_REGULER, 'Sesi 2 (Contoh)', '10:00:00', '12:00:00', 10],
                [TemplateSesiJadwal::TIPE_REGULER, 'Sesi 3 (Contoh)', '13:00:00', '15:00:00', 10],
                [TemplateSesiJadwal::TIPE_JUMAT, 'Sesi 1 Jumat (Contoh)', '08:00:00', '11:30:00', 10],
                [TemplateSesiJadwal::TIPE_JUMAT, 'Sesi 2 Jumat (Contoh)', '13:30:00', '15:30:00', 10],
            ];

            foreach ($contoh as [$tipe, $sesi, $mulai, $selesai, $kuota]) {
                TemplateSesiJadwal::create([
                    'jenis_layanan_id' => null,
                    'tipe_hari' => $tipe,
                    'nama_sesi' => $sesi,
                    'jam_mulai' => $mulai,
                    'jam_selesai' => $selesai,
                    'kuota_default' => $kuota,
                    'is_active' => true,
                ]);
            }
        }
    }
}
