<?php

namespace Database\Seeders;

use App\Models\JenisLayanan;
use Illuminate\Database\Seeder;

class JenisLayananSeeder extends Seeder
{
    public function run(): void
    {
        $layanan = [
            ['A', 'Pendaftaran dan Kepesertaan', 15],
            ['B', 'Klaim Jaminan', 20],
            ['C', 'Konsultasi dan Informasi', 10],
        ];

        foreach ($layanan as [$kode, $nama, $durasi]) {
            JenisLayanan::updateOrCreate(['kode' => $kode], [
                'nama' => $nama, 'durasi_menit' => $durasi, 'is_active' => true,
            ]);
        }
    }
}