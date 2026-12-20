<?php

namespace App\Services;

use App\Models\JadwalLayanan;
use App\Models\JenisLayanan;
use App\Models\Pengaduan;
use App\Models\Pengaturan;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Menyediakan data terpusat untuk landing page dan halaman portal publik
 * dari konfigurasi serta agregat statistik non-pribadi.
 */
class PortalDataService
{
    /**
     * Mengambil data dasar portal yang dipakai seluruh halaman publik (layout, navbar, footer).
     */
    public function dataUmum(?CarbonInterface $sekarang = null): array
    {
        $kantor = config('kantor', []);
        $portal = config('portal', []);

        return [
            'kantor' => $kantor,
            'portal' => $portal,
            'logo' => $this->resolveLogo($kantor),
            'jamKerja' => $this->hitungStatusJamKerja($kantor, $sekarang),
        ];
    }

    /**
     * Mengambil data lengkap untuk halaman beranda (/).
     */
    public function dataLanding(?User $user = null, ?CarbonInterface $sekarang = null): array
    {
        $umum = $this->dataUmum($sekarang);
        $kantor = $umum['kantor'];
        $portal = $umum['portal'];

        $program = array_values(array_filter(
            $portal['program'] ?? [],
            static fn ($item) => is_array($item) && ! empty($item['nama'])
        ));

        $pengumuman = array_values(array_filter(
            $portal['pengumuman'] ?? [],
            static fn ($item) => is_array($item) && ! empty($item['judul'])
        ));

        return array_merge($umum, [
            'gedungFoto' => $this->resolveFoto($kantor['aset']['gedung'] ?? null),
            'pintasan' => $this->resolvePintasan($portal['pintasan'] ?? [], $user),
            'statistik' => $this->ambilStatistikPublik(),
            'program' => $program,
            'pengumuman' => $pengumuman,
            'alurPengaduan' => $portal['alur']['pengaduan'] ?? [],
            'alurAntrean' => $portal['alur']['antrean'] ?? [],
            'galeri' => $this->resolveGaleri($portal['galeri'] ?? []),
            'pengaturanFaq' => [
                'maksLampiran' => (int) Pengaturan::ambil('pengaduan_maks_lampiran', 3),
                'maksUkuranMb' => (int) Pengaturan::ambil('pengaduan_maks_ukuran_mb', 2),
            ],
        ]);
    }

    /**
     * Menghitung status jam kerja hari ini berdasarkan zona waktu Asia/Jakarta.
     */
    public function hitungStatusJamKerja(array $kantor, ?CarbonInterface $sekarang = null): array
    {
        $waktuWib = ($sekarang ? Carbon::instance($sekarang) : Carbon::now('Asia/Jakarta'))
            ->copy()
            ->setTimezone('Asia/Jakarta');

        $hariIniIso = (int) $waktuWib->dayOfWeekIso;
        $jadwalHarian = $kantor['jam_operasional_per_hari'] ?? [];

        $baris = [];
        $sedangBuka = false;
        $adaJadwal = false;

        foreach ($jadwalHarian as $iso => $item) {
            if (! is_array($item) || empty($item['hari'])) {
                continue;
            }

            $isHariIni = ((int) $iso) === $hariIniIso;
            $isOperasional = (bool) ($item['operasional'] ?? false)
                && ! empty($item['buka'])
                && ! empty($item['tutup']);

            if (! empty($item['jam'])) {
                $adaJadwal = true;
            }

            $statusBaris = $isOperasional ? 'Terjadwal' : 'Tutup';

            if ($isHariIni) {
                $statusBaris = 'Tutup';
                if ($isOperasional) {
                    $mulai = $waktuWib->copy()->setTimeFromTimeString($item['buka']);
                    $selesai = $waktuWib->copy()->setTimeFromTimeString($item['tutup']);
                    if ($waktuWib->betweenIncluded($mulai, $selesai)) {
                        $sedangBuka = true;
                        $statusBaris = 'Buka';
                    }
                }
            }

            $baris[] = [
                'iso' => (int) $iso,
                'hari' => $item['hari'],
                'jam' => $item['jam'] ?? 'TODO',
                'operasional' => $isOperasional,
                'is_hari_ini' => $isHariIni,
                'status_label' => $statusBaris,
            ];
        }

        $barisHariIni = collect($baris)->firstWhere('is_hari_ini', true);

        return [
            'ada_jadwal' => $adaJadwal && count($baris) > 0,
            'hari_ini_iso' => $hariIniIso,
            'hari_ini_nama' => $barisHariIni['hari'] ?? null,
            'sedang_buka' => $sedangBuka,
            'status_teks' => $sedangBuka ? 'Buka' : 'Tutup',
            'waktu_wib_label' => $waktuWib->format('H:i') . ' WIB',
            'baris' => $baris,
        ];
    }

    /**
     * Menghitung agregat layanan publik tanpa menampilkan data pribadi atau tiket peserta.
     */
    public function ambilStatistikPublik(): array
    {
        $layananAktif = JenisLayanan::query()->aktif()->count();

        $sesiTersediaHariIni = JadwalLayanan::query()
            ->aktif()
            ->whereDate('tanggal', today())
            ->whereHas('jenisLayanan', fn ($q) => $q->aktif())
            ->withCount([
                'antrean as terpakai_count' => fn ($q) => $q->where('status', '!=', 'dibatalkan'),
            ])
            ->get()
            ->filter(function (JadwalLayanan $jadwal) {
                if ($jadwal->kuota <= (int) $jadwal->terpakai_count) {
                    return false;
                }

                return Carbon::parse($jadwal->tanggal->toDateString() . ' ' . $jadwal->jam_selesai)->isFuture();
            })
            ->count();

        $pengaduanSelesai = Pengaduan::query()
            ->where('status', 'selesai')
            ->count();

        return [
            'layanan_aktif' => $layananAktif,
            'sesi_tersedia_hari_ini' => $sesiTersediaHariIni,
            'pengaduan_selesai' => $pengaduanSelesai,
        ];
    }

    /**
     * Menyelesaikan daftar item galeri dengan verifikasi keberadaan berkas lokal di public/images.
     */
    public function resolveGaleri(array $daftarGaleri): array
    {
        return collect($daftarGaleri)
            ->filter(fn ($item) => is_array($item) && ! empty($item['judul']))
            ->map(function (array $item) {
                $foto = $this->resolveFoto($item);

                return [
                    'judul' => $item['judul'],
                    'deskripsi' => $item['deskripsi'] ?? '',
                    'kategori' => $item['kategori'] ?? 'Fasilitas',
                    'tersedia' => $foto['tersedia'],
                    'url' => $foto['url'],
                    'width' => $foto['width'],
                    'height' => $foto['height'],
                    'alt' => $foto['alt'],
                ];
            })
            ->values()
            ->all();
    }

    private function resolvePintasan(array $pintasan, ?User $user): array
    {
        return collect($pintasan)
            ->map(function (array $item) use ($user) {
                $href = '#';

                if (($item['target_type'] ?? null) === 'peserta_route' && ! empty($item['route'])) {
                    if ($user?->isPeserta()) {
                        $href = route($item['route']);
                    } elseif ($user) {
                        $href = route('dashboard');
                    } else {
                        $href = route('login');
                    }
                } elseif (($item['target_type'] ?? null) === 'route' && ! empty($item['route'])) {
                    $href = route($item['route']);
                } elseif (($item['target_type'] ?? null) === 'anchor' && ! empty($item['anchor'])) {
                    $href = route('home') . '#' . ltrim($item['anchor'], '#');
                }

                return [
                    'judul' => $item['judul'] ?? '',
                    'deskripsi' => $item['deskripsi'] ?? '',
                    'ikon' => $item['ikon'] ?? 'arrow-right',
                    'href' => $href,
                    'butuh_akun' => ($item['target_type'] ?? null) === 'peserta_route' && ! $user,
                ];
            })
            ->all();
    }

    private function resolveLogo(array $kantor): ?array
    {
        $kandidat = [
            $kantor['aset']['logo_utama'] ?? 'images/logo.png',
            $kantor['aset']['logo_cadangan'] ?? 'images/bpjs-ketenagakerjaan-logo.png',
        ];

        foreach ($kandidat as $relatif) {
            if (! is_string($relatif) || $relatif === '') {
                continue;
            }

            $penuh = public_path($relatif);
            if (! is_file($penuh)) {
                continue;
            }

            $ukuran = @getimagesize($penuh);
            $versi = @filemtime($penuh);

            return [
                'path' => $relatif,
                'url' => asset($relatif) . ($versi ? '?v=' . $versi : ''),
                'width' => $ukuran[0] ?? 1024,
                'height' => $ukuran[1] ?? 237,
            ];
        }

        return null;
    }

    private function resolveFoto(?array $foto): array
    {
        $relatif = $foto['path'] ?? null;
        $alt = $foto['alt'] ?? ($foto['judul'] ?? 'Foto kantor');

        if (! is_string($relatif) || $relatif === '') {
            return [
                'tersedia' => false,
                'url' => null,
                'width' => null,
                'height' => null,
                'alt' => $alt,
            ];
        }

        $penuh = public_path($relatif);
        if (! is_file($penuh)) {
            return [
                'tersedia' => false,
                'url' => null,
                'width' => null,
                'height' => null,
                'alt' => $alt,
            ];
        }

        $width = $foto['width'] ?? null;
        $height = $foto['height'] ?? null;

        if (! $width || ! $height) {
            $ukuran = @getimagesize($penuh);
            $width = $width ?: ($ukuran[0] ?? 1024);
            $height = $height ?: ($ukuran[1] ?? 644);
        }

        return [
            'tersedia' => true,
            'url' => asset($relatif),
            'width' => (int) $width,
            'height' => (int) $height,
            'alt' => $alt,
        ];
    }
}
