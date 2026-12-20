<?php

namespace Database\Seeders;

use App\Models\KategoriPengaduan;
use Illuminate\Database\Seeder;

class KategoriPengaduanSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            'Jaminan Hari Tua (JHT)',
            'Jaminan Kecelakaan Kerja (JKK)',
            'Jaminan Kematian (JKM)',
            'Jaminan Pensiun (JP)',
            'Administrasi Kepesertaan',
            'Pelayanan Kantor',
            'Lainnya',
        ];

        foreach ($kategori as $nama) {
            KategoriPengaduan::updateOrCreate(['nama' => $nama], ['is_active' => true]);
        }
    }
}