<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PengaturanSeeder::class,
            KategoriPengaduanSeeder::class,
            JenisLayananSeeder::class,
            LoketSeeder::class,
            UserSeeder::class,
            JadwalOperasionalSeeder::class,
            JadwalLayananSeeder::class,
        ]);
    }
}
