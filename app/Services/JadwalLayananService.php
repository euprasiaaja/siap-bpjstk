<?php

namespace App\Services;

use App\Models\AktivitasUser;
use App\Models\JadwalLayanan;
use App\Models\JadwalOperasional;
use App\Models\JenisLayanan;
use App\Models\TemplateSesiJadwal;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JadwalLayananService
{
    /** Menyimpan konfigurasi hari operasional (Senin–Minggu) serta penanda hari Jumat. */
    public function simpanHariOperasional(array $hariAktif, ?int $adminId = null): void
    {
        DB::transaction(function () use ($hariAktif) {
            foreach (JadwalOperasional::all() as $hari) {
                $hari->update([
                    'is_operasional' => in_array($hari->hari_ke, $hariAktif, true),
                ]);
            }
        });

        AktivitasUser::catat('ubah_hari_operasional', 'Memperbarui konfigurasi hari operasional', $adminId);
    }

    public function simpanTemplateSesi(array $data, ?int $adminId = null): TemplateSesiJadwal
    {
        $jamMulai = $this->normalisasiJam($data['jam_mulai']);
        $jamSelesai = $this->normalisasiJam($data['jam_selesai']);

        $jenisLayananId = ! empty($data['jenis_layanan_id']) ? (int) $data['jenis_layanan_id'] : null;

        $this->pastikanJamValid($jamMulai, $jamSelesai);
        $this->pastikanTemplateTidakBentrok(
            $jenisLayananId,
            $data['tipe_hari'],
            $jamMulai,
            $jamSelesai
        );

        $template = TemplateSesiJadwal::create([
            'jenis_layanan_id' => $jenisLayananId,
            'tipe_hari' => $data['tipe_hari'],
            'nama_sesi' => trim($data['nama_sesi']),
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'kuota_default' => (int) $data['kuota_default'],
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);

        AktivitasUser::catat(
            'buat_template_sesi',
            'Menambah template sesi '.$template->nama_sesi.' ('.$template->tipe_hari.')',
            $adminId
        );

        return $template;
    }

    public function ubahTemplateSesi(TemplateSesiJadwal $template, array $data, ?int $adminId = null): TemplateSesiJadwal
    {
        $jamMulai = $this->normalisasiJam($data['jam_mulai']);
        $jamSelesai = $this->normalisasiJam($data['jam_selesai']);

        $jenisLayananId = ! empty($data['jenis_layanan_id']) ? (int) $data['jenis_layanan_id'] : null;

        $this->pastikanJamValid($jamMulai, $jamSelesai);
        $this->pastikanTemplateTidakBentrok(
            $jenisLayananId,
            $data['tipe_hari'],
            $jamMulai,
            $jamSelesai,
            $template->id
        );

        $template->update([
            'jenis_layanan_id' => $jenisLayananId,
            'tipe_hari' => $data['tipe_hari'],
            'nama_sesi' => trim($data['nama_sesi']),
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'kuota_default' => (int) $data['kuota_default'],
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);

        AktivitasUser::catat('ubah_template_sesi', 'Mengubah template sesi '.$template->nama_sesi, $adminId);

        return $template;
    }

    /** Membuat satu jadwal layanan harian dengan validasi jam bentrok. */
    public function simpanJadwal(array $data, ?int $adminId = null): JadwalLayanan
    {
        $jamMulai = $this->normalisasiJam($data['jam_mulai']);
        $jamSelesai = $this->normalisasiJam($data['jam_selesai']);

        $this->pastikanJamValid($jamMulai, $jamSelesai);
        $this->pastikanJadwalTidakBentrok((int) $data['jenis_layanan_id'], $data['tanggal'], $jamMulai, $jamSelesai);

        $jadwal = JadwalLayanan::create([
            'jenis_layanan_id' => (int) $data['jenis_layanan_id'],
            'tanggal' => $data['tanggal'],
            'nama_sesi' => isset($data['nama_sesi']) && trim((string) $data['nama_sesi']) !== ''
                ? trim((string) $data['nama_sesi'])
                : null,
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'kuota' => (int) $data['kuota'],
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);

        AktivitasUser::catat('buat_jadwal', 'Menambah jadwal '.$jadwal->tanggal->toDateString().' '.$jamMulai, $adminId);

        return $jadwal;
    }

    /** Mengubah jadwal layanan; kuota tidak boleh lebih kecil dari antrean yang sudah terdaftar. */
    public function ubahJadwal(JadwalLayanan $jadwal, array $data, ?int $adminId = null): JadwalLayanan
    {
        $jamMulai = $this->normalisasiJam($data['jam_mulai']);
        $jamSelesai = $this->normalisasiJam($data['jam_selesai']);
        $kuotaBaru = (int) $data['kuota'];

        $this->pastikanJamValid($jamMulai, $jamSelesai);

        $hasil = DB::transaction(function () use ($jadwal, $data, $jamMulai, $jamSelesai, $kuotaBaru) {
            $terkini = JadwalLayanan::lockForUpdate()->findOrFail($jadwal->id);

            $terpakai = $terkini->terpakai();
            if ($kuotaBaru < $terpakai) {
                throw ValidationException::withMessages([
                    'kuota' => "Kuota tidak dapat dikurangi menjadi {$kuotaBaru} karena sudah ada {$terpakai} antrean terdaftar.",
                ]);
            }

            $this->pastikanJadwalTidakBentrok(
                (int) $terkini->jenis_layanan_id,
                $terkini->tanggal->toDateString(),
                $jamMulai,
                $jamSelesai,
                $terkini->id
            );

            $terkini->update([
                'nama_sesi' => isset($data['nama_sesi']) && trim((string) $data['nama_sesi']) !== ''
                    ? trim((string) $data['nama_sesi'])
                    : null,
                'jam_mulai' => $jamMulai,
                'jam_selesai' => $jamSelesai,
                'kuota' => $kuotaBaru,
                'is_active' => (bool) ($data['is_active'] ?? $terkini->is_active),
            ]);

            return $terkini;
        });

        AktivitasUser::catat('ubah_jadwal', 'Mengubah jadwal #'.$hasil->id, $adminId);

        return $hasil;
    }

    public function ubahStatus(JadwalLayanan $jadwal, bool $aktif, ?int $adminId = null): JadwalLayanan
    {
        $jadwal->update(['is_active' => $aktif]);

        AktivitasUser::catat(
            'status_jadwal',
            ($aktif ? 'Mengaktifkan' : 'Menonaktifkan').' jadwal #'.$jadwal->id,
            $adminId
        );

        return $jadwal;
    }

    /**
     * Generate jadwal layanan secara massal untuk periode tertentu.
     * Memakai konfigurasi hari operasional & template reguler/Jumat dari DB (atau sesi kustom yang dikirim Admin),
     * tanpa mengasumsikan jam operasional tetap.
     *
     * @param  array{sesi_reguler?: array<int, array<string, mixed>>, sesi_jumat?: array<int, array<string, mixed>>, timpa_kuota?: bool}  $opsi
     * @return array{dibuat: int, dilewati: int}
     */
    public function generateMassal(
        JenisLayanan $layanan,
        Carbon $mulai,
        Carbon $selesai,
        array $opsi = [],
        ?int $adminId = null
    ): array {
        if ($selesai->lt($mulai)) {
            throw ValidationException::withMessages([
                'tanggal_selesai' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            ]);
        }

        if ($mulai->diffInDays($selesai) > 90) {
            throw ValidationException::withMessages([
                'tanggal_selesai' => 'Periode generate massal maksimal 90 hari dalam sekali proses.',
            ]);
        }

        $hariOperasional = JadwalOperasional::all()->keyBy('hari_ke');
        if ($hariOperasional->where('is_operasional', true)->isEmpty()) {
            throw ValidationException::withMessages([
                'periode' => 'Belum ada hari operasional yang diaktifkan. Silakan atur hari operasional terlebih dahulu.',
            ]);
        }

        $sesiRegulerKustom = $this->validasiSesiKustom($opsi['sesi_reguler'] ?? null, 'sesi_reguler');
        $sesiJumatKustom = $this->validasiSesiKustom($opsi['sesi_jumat'] ?? null, 'sesi_jumat');

        $templateReguler = is_null($sesiRegulerKustom)
            ? $this->ambilTemplateUntukLayanan($layanan->id, TemplateSesiJadwal::TIPE_REGULER)
            : $sesiRegulerKustom;

        $templateJumat = is_null($sesiJumatKustom)
            ? $this->ambilTemplateUntukLayanan($layanan->id, TemplateSesiJadwal::TIPE_JUMAT)
            : $sesiJumatKustom;

        if ($templateReguler->isEmpty() && $templateJumat->isEmpty()) {
            throw ValidationException::withMessages([
                'sesi' => 'Belum ada sesi terjadwal yang dikonfigurasi untuk layanan ini. Silakan atur sesi layanan terlebih dahulu.',
            ]);
        }

        $dibuat = 0;
        $dilewati = 0;

        DB::transaction(function () use (
            $layanan,
            $mulai,
            $selesai,
            $hariOperasional,
            $templateReguler,
            $templateJumat,
            &$dibuat,
            &$dilewati
        ) {
            for ($tgl = $mulai->copy(); $tgl->lte($selesai); $tgl->addDay()) {
                $konfig = $hariOperasional->get($tgl->dayOfWeekIso);
                if (! $konfig || ! $konfig->is_operasional) {
                    continue;
                }

                $daftarSesi = $konfig->is_jumat ? $templateJumat : $templateReguler;
                if ($daftarSesi->isEmpty()) {
                    $dilewati++;
                    continue;
                }

                $tanggalStr = $tgl->toDateString();

                foreach ($daftarSesi as $s) {
                    $bentrok = JadwalLayanan::where('jenis_layanan_id', $layanan->id)
                        ->whereDate('tanggal', $tanggalStr)
                        ->where('jam_mulai', '<', $s['jam_selesai'])
                        ->where('jam_selesai', '>', $s['jam_mulai'])
                        ->exists();

                    if ($bentrok) {
                        $dilewati++;
                        continue;
                    }

                    JadwalLayanan::create([
                        'jenis_layanan_id' => $layanan->id,
                        'tanggal' => $tanggalStr,
                        'nama_sesi' => $s['nama_sesi'],
                        'jam_mulai' => $s['jam_mulai'],
                        'jam_selesai' => $s['jam_selesai'],
                        'kuota' => (int) $s['kuota'],
                        'is_active' => true,
                    ]);
                    $dibuat++;
                }
            }
        });

        AktivitasUser::catat(
            'generate_jadwal',
            "Generate massal layanan {$layanan->kode} ({$mulai->toDateString()} s.d. {$selesai->toDateString()}): {$dibuat} dibuat, {$dilewati} dilewati",
            $adminId
        );

        return ['dibuat' => $dibuat, 'dilewati' => $dilewati];
    }

    /** @return Collection<int, array{nama_sesi: string, jam_mulai: string, jam_selesai: string, kuota: int}> */
    private function ambilTemplateUntukLayanan(int $jenisLayananId, string $tipeHari): Collection
    {
        $khusus = TemplateSesiJadwal::aktif()
            ->where('tipe_hari', $tipeHari)
            ->where('jenis_layanan_id', $jenisLayananId)
            ->orderBy('jam_mulai')
            ->get();

        $sumber = $khusus->isNotEmpty()
            ? $khusus
            : TemplateSesiJadwal::aktif()
                ->where('tipe_hari', $tipeHari)
                ->whereNull('jenis_layanan_id')
                ->orderBy('jam_mulai')
                ->get();

        return $sumber->map(fn (TemplateSesiJadwal $t) => [
            'nama_sesi' => $t->nama_sesi,
            'jam_mulai' => $this->normalisasiJam($t->jam_mulai),
            'jam_selesai' => $this->normalisasiJam($t->jam_selesai),
            'kuota' => (int) $t->kuota_default,
        ])->values();
    }

    /** @return Collection<int, array{nama_sesi: string, jam_mulai: string, jam_selesai: string, kuota: int}>|null */
    private function validasiSesiKustom(?array $daftar, string $field): ?Collection
    {
        if (is_null($daftar)) {
            return null;
        }

        $hasil = collect($daftar)->map(function ($item, $idx) use ($field) {
            $mulai = $this->normalisasiJam((string) ($item['jam_mulai'] ?? ''));
            $selesai = $this->normalisasiJam((string) ($item['jam_selesai'] ?? ''));
            $this->pastikanJamValid($mulai, $selesai, "{$field}.{$idx}.jam_selesai");

            return [
                'nama_sesi' => trim((string) ($item['nama_sesi'] ?? 'Sesi '.($idx + 1))),
                'jam_mulai' => $mulai,
                'jam_selesai' => $selesai,
                'kuota' => max(1, (int) ($item['kuota'] ?? 1)),
            ];
        })->sortBy('jam_mulai')->values();

        // Pastikan antar sesi kustom sendiri tidak saling tumpang tindih
        for ($i = 1; $i < $hasil->count(); $i++) {
            if ($hasil[$i]['jam_mulai'] < $hasil[$i - 1]['jam_selesai']) {
                throw ValidationException::withMessages([
                    $field => 'Jam antar sesi pada konfigurasi periode saling bertabrakan.',
                ]);
            }
        }

        return $hasil;
    }

    private function normalisasiJam(string $jam): string
    {
        $jam = trim($jam);

        return strlen($jam) === 5 ? $jam.':00' : $jam;
    }

    private function pastikanJamValid(string $jamMulai, string $jamSelesai, string $field = 'jam_selesai'): void
    {
        if ($jamSelesai <= $jamMulai) {
            throw ValidationException::withMessages([
                $field => 'Jam selesai harus lebih akhir daripada jam mulai.',
            ]);
        }
    }

    private function pastikanJadwalTidakBentrok(
        int $jenisLayananId,
        string $tanggal,
        string $jamMulai,
        string $jamSelesai,
        ?int $kecualiId = null
    ): void {
        $bentrok = JadwalLayanan::where('jenis_layanan_id', $jenisLayananId)
            ->whereDate('tanggal', $tanggal)
            ->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'jam_mulai' => 'Jam pelayanan bertabrakan dengan sesi jadwal lain pada tanggal dan layanan yang sama.',
            ]);
        }
    }

    private function pastikanTemplateTidakBentrok(
        ?int $jenisLayananId,
        string $tipeHari,
        string $jamMulai,
        string $jamSelesai,
        ?int $kecualiId = null
    ): void {
        $bentrok = TemplateSesiJadwal::where('tipe_hari', $tipeHari)
            ->when(
                $jenisLayananId,
                fn ($q) => $q->where('jenis_layanan_id', $jenisLayananId),
                fn ($q) => $q->whereNull('jenis_layanan_id')
            )
            ->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'jam_mulai' => 'Jam sesi bertabrakan dengan template sesi lain pada kategori hari yang sama.',
            ]);
        }
    }
}
