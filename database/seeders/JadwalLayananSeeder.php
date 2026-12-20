<?php

namespace Database\Seeders;

use App\Models\JadwalLayanan;
use App\Models\JadwalOperasional;
use App\Models\JenisLayanan;
use App\Models\TemplateSesiJadwal;
use Illuminate\Database\Seeder;

class JadwalLayananSeeder extends Seeder
{
    public function run(): void
    {
        // Mengambil konfigurasi operasional & template sesi contoh dari DB (bukan jam tetap di kode).
        $hariOperasional = JadwalOperasional::all()->keyBy('hari_ke');

        foreach (JenisLayanan::aktif()->get() as $layanan) {
            for ($i = 0; $i < 14; $i++) {
                $tanggal = today()->addDays($i);
                $konfigHari = $hariOperasional->get($tanggal->dayOfWeekIso);

                if (! $konfigHari || ! $konfigHari->is_operasional) {
                    continue;
                }

                $tipeHari = $konfigHari->is_jumat
                    ? TemplateSesiJadwal::TIPE_JUMAT
                    : TemplateSesiJadwal::TIPE_REGULER;

                $sesi = TemplateSesiJadwal::aktif()
                    ->where('tipe_hari', $tipeHari)
                    ->where('jenis_layanan_id', $layanan->id)
                    ->orderBy('jam_mulai')
                    ->get();

                if ($sesi->isEmpty()) {
                    $sesi = TemplateSesiJadwal::aktif()
                        ->where('tipe_hari', $tipeHari)
                        ->whereNull('jenis_layanan_id')
                        ->orderBy('jam_mulai')
                        ->get();
                }

                foreach ($sesi as $s) {
                    JadwalLayanan::firstOrCreate(
                        [
                            'jenis_layanan_id' => $layanan->id,
                            'tanggal' => $tanggal->toDateString(),
                            'jam_mulai' => $s->jam_mulai,
                        ],
                        [
                            'nama_sesi' => $s->nama_sesi,
                            'jam_selesai' => $s->jam_selesai,
                            'kuota' => $s->kuota_default,
                            'is_active' => true,
                        ]
                    );
                }
            }
        }
    }
}
