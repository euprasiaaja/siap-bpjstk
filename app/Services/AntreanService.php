<?php

namespace App\Services;

use App\Models\AktivitasUser;
use App\Models\Antrean;
use App\Models\JadwalLayanan;
use App\Models\Notifikasi;
use App\Models\Pegawai;
use App\Models\Pengaturan;
use App\Models\Peserta;
use App\Models\RiwayatAntrean;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AntreanService
{
    /**
     * Daftar sesi jadwal layanan beserta sisa kuota dan perkiraan estimasi waktu.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function jadwalTersedia(int $jenisLayananId, string $tanggal): Collection
    {
        $jadwal = JadwalLayanan::with('jenisLayanan')
            ->withCount([
                'antrean as terpakai_count' => fn ($q) => $q->where('status', '!=', 'dibatalkan'),
                'antrean as aktif_count' => fn ($q) => $q->aktif(),
            ])
            ->where('jenis_layanan_id', $jenisLayananId)
            ->whereDate('tanggal', $tanggal)
            ->aktif()
            ->orderBy('jam_mulai')
            ->get();

        return $jadwal->map(function (JadwalLayanan $j) use ($tanggal) {
            $terpakai = (int) $j->terpakai_count;
            $sisaKuota = max(0, (int) $j->kuota - $terpakai);
            $sudahLewat = Carbon::parse($tanggal.' '.$j->jam_selesai)->isPast();
            $tersedia = $sisaKuota > 0 && ! $sudahLewat;

            $estimasi = $tersedia
                ? $this->hitungEstimasi($j, $terpakai, (int) $j->aktif_count)->format('H:i')
                : null;

            return [
                'id' => $j->id,
                'nama_sesi' => $j->nama_sesi,
                'jam_mulai' => substr((string) $j->jam_mulai, 0, 5),
                'jam_selesai' => substr((string) $j->jam_selesai, 0, 5),
                'kuota' => (int) $j->kuota,
                'terpakai' => $terpakai,
                'sisa_kuota' => $sisaKuota,
                'sudah_lewat' => $sudahLewat,
                'tersedia' => $tersedia,
                'estimasi_berikutnya' => $estimasi,
            ];
        })->values();
    }

    /**
     * Membuat reservasi antrean (online maupun datang langsung) menggunakan kuota jadwal yang sama
     * dengan penguncian baris agar kapasitas jadwal tidak pernah terlampaui.
     *
     * @param  array{nama_pengunjung?: ?string, no_hp_pengunjung?: ?string, catatan?: ?string}  $pengunjung
     */
    public function reservasi(
        JadwalLayanan $jadwal,
        User $pembuat,
        ?Peserta $peserta = null,
        string $sumber = 'online',
        array $pengunjung = [],
        ?Pegawai $petugasLoket = null
    ): Antrean {
        for ($percobaan = 1; ; $percobaan++) {
            try {
                $antrean = DB::transaction(function () use ($jadwal, $pembuat, $peserta, $sumber, $pengunjung, $petugasLoket) {
                    $jadwalTerkunci = JadwalLayanan::with('jenisLayanan')
                        ->lockForUpdate()
                        ->findOrFail($jadwal->id);

                    if (! $jadwalTerkunci->is_active || ! $jadwalTerkunci->jenisLayanan?->is_active) {
                        throw ValidationException::withMessages([
                            'jadwal_layanan_id' => 'Jadwal atau jenis layanan yang dipilih sedang tidak aktif.',
                        ]);
                    }

                    $tanggalStr = $jadwalTerkunci->tanggal->toDateString();

                    if ($sumber === 'online') {
                        $jarakHari = max(1, (int) Pengaturan::ambil('jarak_pesan_antrean_hari', 14));
                        $batasTanggal = today()->addDays($jarakHari)->toDateString();

                        if ($tanggalStr < today()->toDateString() || $tanggalStr > $batasTanggal) {
                            throw ValidationException::withMessages([
                                'tanggal_kunjungan' => "Tanggal kunjungan harus antara hari ini hingga {$jarakHari} hari ke depan.",
                            ]);
                        }
                    } else {
                        if ($tanggalStr !== today()->toDateString()) {
                            throw ValidationException::withMessages([
                                'jadwal_layanan_id' => 'Antrean datang langsung hanya dapat dibuat untuk jadwal hari ini.',
                            ]);
                        }

                        if ($pembuat->isPegawai()) {
                            $pegawai = $petugasLoket ?? $pembuat->pegawai;
                            abort_unless(
                                $pegawai && $pegawai->melayaniJenisLayanan($jadwalTerkunci->jenis_layanan_id),
                                403,
                                'Anda hanya dapat membuat antrean langsung sesuai loket/jenis layanan tanggung jawab Anda.'
                            );
                        }
                    }

                    if (Carbon::parse($tanggalStr.' '.$jadwalTerkunci->jam_selesai)->isPast()) {
                        throw ValidationException::withMessages([
                            'jadwal_layanan_id' => 'Sesi pelayanan yang dipilih sudah berakhir.',
                        ]);
                    }

                    if ($peserta && $sumber === 'online') {
                        $maksPerHari = max(1, (int) Pengaturan::ambil('maks_reservasi_aktif_per_hari', 1));
                        $jumlahAktif = Antrean::where('peserta_id', $peserta->id)
                            ->whereDate('tanggal_kunjungan', $tanggalStr)
                            ->aktif()
                            ->lockForUpdate()
                            ->count();

                        if ($jumlahAktif >= $maksPerHari) {
                            throw ValidationException::withMessages([
                                'jadwal_layanan_id' => "Anda sudah memiliki {$jumlahAktif} antrean aktif pada tanggal tersebut (maksimal {$maksPerHari} per hari).",
                            ]);
                        }
                    }

                    $terpakaiDiSesi = Antrean::where('jadwal_layanan_id', $jadwalTerkunci->id)
                        ->where('status', '!=', 'dibatalkan')
                        ->lockForUpdate()
                        ->count();

                    if ($terpakaiDiSesi >= $jadwalTerkunci->kuota) {
                        throw ValidationException::withMessages([
                            'jadwal_layanan_id' => 'Kuota jadwal yang dipilih sudah penuh. Silakan pilih sesi atau tanggal lain.',
                        ]);
                    }

                    $aktifDiSesi = Antrean::where('jadwal_layanan_id', $jadwalTerkunci->id)
                        ->aktif()
                        ->lockForUpdate()
                        ->count();

                    $urutTerakhir = (int) Antrean::where('jenis_layanan_id', $jadwalTerkunci->jenis_layanan_id)
                        ->whereDate('tanggal_kunjungan', $tanggalStr)
                        ->lockForUpdate()
                        ->max('nomor_urut');

                    $nomorUrut = $urutTerakhir + 1;
                    $nomorAntrean = $jadwalTerkunci->jenisLayanan->kode.'-'.str_pad((string) $nomorUrut, 3, '0', STR_PAD_LEFT);
                    $estimasi = $this->hitungEstimasi($jadwalTerkunci, $terpakaiDiSesi, $aktifDiSesi);

                    $loketId = ($sumber === 'langsung' && $pembuat->isPegawai())
                        ? ($petugasLoket ?? $pembuat->pegawai)?->loket_id
                        : null;

                    $antrean = Antrean::create([
                        'nomor_antrean' => $nomorAntrean,
                        'nomor_urut' => $nomorUrut,
                        'kode_qr' => 'QR-'.strtoupper(Str::random(24)),
                        'jadwal_layanan_id' => $jadwalTerkunci->id,
                        'jenis_layanan_id' => $jadwalTerkunci->jenis_layanan_id,
                        'tanggal_kunjungan' => $tanggalStr,
                        'peserta_id' => $peserta?->id,
                        'nama_pengunjung' => $pengunjung['nama_pengunjung'] ?? null,
                        'no_hp_pengunjung' => $pengunjung['no_hp_pengunjung'] ?? null,
                        'sumber' => $sumber,
                        'dibuat_oleh' => $pembuat->id,
                        'loket_id' => $loketId,
                        'status' => 'menunggu',
                        'estimasi_waktu' => $estimasi->format('H:i:s'),
                        'catatan' => $pengunjung['catatan'] ?? null,
                    ]);

                    RiwayatAntrean::create([
                        'antrean_id' => $antrean->id,
                        'user_id' => $pembuat->id,
                        'status_lama' => null,
                        'status_baru' => 'menunggu',
                        'keterangan' => $sumber === 'online'
                            ? 'Reservasi antrean online dibuat oleh peserta'
                            : 'Antrean langsung dicatat oleh petugas',
                    ]);

                    if ($peserta) {
                        Notifikasi::create([
                            'user_id' => $peserta->user_id,
                            'judul' => 'Reservasi antrean berhasil',
                            'pesan' => 'Nomor antrean Anda '.$antrean->nomor_antrean.' untuk tanggal '.$jadwalTerkunci->tanggal->translatedFormat('d M Y').' ('.substr((string) $jadwalTerkunci->jam_mulai, 0, 5).'–'.substr((string) $jadwalTerkunci->jam_selesai, 0, 5).' WIB).',
                            'tipe' => 'antrean',
                            'url' => route('peserta.antrean.show', $antrean->id, false),
                        ]);
                    }

                    return $antrean;
                });

                AktivitasUser::catat(
                    'buat_antrean',
                    'Antrean '.$antrean->nomor_antrean.' ('.$sumber.')',
                    $pembuat->id
                );

                return $antrean;
            } catch (UniqueConstraintViolationException $e) {
                if ($percobaan >= 5) {
                    throw $e;
                }
            }
        }
    }

    /** Validasi QR Code saat peserta datang; hanya boleh untuk loket/layanan pegawai terkait. */
    public function validasiQr(string $kodeQr, Pegawai $pegawai): Antrean
    {
        $kode = strtoupper(trim($kodeQr));
        if ($kode === '') {
            throw ValidationException::withMessages(['kode_qr' => 'Kode QR wajib diisi.']);
        }

        $antrean = DB::transaction(function () use ($kode, $pegawai) {
            $terkini = Antrean::with(['peserta', 'jenisLayanan'])->where('kode_qr', $kode)->lockForUpdate()->first();
            if (! $terkini) {
                throw ValidationException::withMessages(['kode_qr' => 'QR Code antrean tidak ditemukan.']);
            }

            $this->pastikanKewenanganLoket($terkini, $pegawai);

            if (! $terkini->tanggal_kunjungan->isToday()) {
                throw ValidationException::withMessages([
                    'kode_qr' => 'Tiket ini dijadwalkan untuk tanggal '.$terkini->tanggal_kunjungan->translatedFormat('d M Y').', bukan hari ini.',
                ]);
            }

            if ($terkini->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'kode_qr' => 'QR Code hanya dapat divalidasi untuk antrean berstatus Menunggu (saat ini: '.$terkini->status_label.').',
                ]);
            }

            if ($terkini->divalidasi_at) {
                throw ValidationException::withMessages([
                    'kode_qr' => 'QR Code antrean '.$terkini->nomor_antrean.' sudah divalidasi sebelumnya.',
                ]);
            }

            $pegawai->loadMissing(['user', 'loket']);

            $terkini->update([
                'divalidasi_at' => now(),
                'loket_id' => $pegawai->loket_id,
            ]);

            RiwayatAntrean::create([
                'antrean_id' => $terkini->id,
                'user_id' => $pegawai->user_id,
                'status_lama' => 'menunggu',
                'status_baru' => 'menunggu',
                'keterangan' => 'QR Code divalidasi oleh '.$pegawai->user->name.' ('.$pegawai->loket->nama.')',
            ]);

            return $terkini;
        });

        AktivitasUser::catat('validasi_qr', 'Validasi QR antrean '.$antrean->nomor_antrean, $pegawai->user_id);

        return $antrean;
    }

    public function panggil(Antrean $antrean, Pegawai $pegawai): Antrean
    {
        $pegawai->loadMissing('loket');

        return $this->ubahStatusPegawai(
            $antrean,
            $pegawai,
            'dipanggil',
            'Nomor antrean dipanggil ke '.($pegawai->loket?->nama ?? 'loket'),
            ['dipanggil_at' => now()]
        );
    }

    public function mulaiLayani(Antrean $antrean, Pegawai $pegawai): Antrean
    {
        $pegawai->loadMissing('loket');

        return $this->ubahStatusPegawai(
            $antrean,
            $pegawai,
            'sedang_dilayani',
            'Pelayanan dimulai di '.($pegawai->loket?->nama ?? 'loket'),
            ['mulai_dilayani_at' => now()]
        );
    }

    public function selesaikan(Antrean $antrean, Pegawai $pegawai, ?string $catatan = null): Antrean
    {
        $catatanBersih = $catatan ? trim($catatan) : null;

        return $this->ubahStatusPegawai(
            $antrean,
            $pegawai,
            'selesai',
            $catatanBersih ? 'Pelayanan selesai: '.$catatanBersih : 'Pelayanan antrean selesai',
            array_filter(['selesai_at' => now(), 'catatan' => $catatanBersih], fn ($v) => ! is_null($v))
        );
    }

    public function lewati(Antrean $antrean, Pegawai $pegawai, ?string $alasan = null): Antrean
    {
        $alasanBersih = $alasan ? trim($alasan) : null;

        return $this->ubahStatusPegawai(
            $antrean,
            $pegawai,
            'dilewati',
            $alasanBersih ? 'Antrean dilewati: '.$alasanBersih : 'Antrean dilewati karena belum hadir saat dipanggil',
            $alasanBersih ? ['catatan' => $alasanBersih] : []
        );
    }

    private function ubahStatusPegawai(
        Antrean $antrean,
        Pegawai $pegawai,
        string $statusBaru,
        string $keterangan,
        array $atributTambahan = []
    ): Antrean {
        $hasil = DB::transaction(function () use ($antrean, $pegawai, $statusBaru, $keterangan, $atributTambahan) {
            $terkini = Antrean::with('peserta')->lockForUpdate()->findOrFail($antrean->id);

            $this->pastikanKewenanganLoket($terkini, $pegawai);

            if (! $terkini->tanggal_kunjungan->isToday()) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya antrean hari ini yang dapat dipanggil atau dilayani.',
                ]);
            }

            $statusLama = $terkini->status;
            $izinkan = Antrean::TRANSISI_PEGAWAI[$statusLama] ?? [];
            if (! in_array($statusBaru, $izinkan, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Status '.$terkini->status_label.' tidak dapat diubah menjadi '.(Antrean::STATUS[$statusBaru] ?? $statusBaru).'.',
                ]);
            }

            $terkini->update(array_merge([
                'status' => $statusBaru,
                'dilayani_oleh' => $pegawai->id,
                'loket_id' => $pegawai->loket_id,
            ], $atributTambahan));

            RiwayatAntrean::create([
                'antrean_id' => $terkini->id,
                'user_id' => $pegawai->user_id,
                'status_lama' => $statusLama,
                'status_baru' => $statusBaru,
                'keterangan' => $keterangan,
            ]);

            if ($terkini->peserta) {
                $pegawai->loadMissing('loket');
                Notifikasi::create([
                    'user_id' => $terkini->peserta->user_id,
                    'judul' => 'Status antrean: '.(Antrean::STATUS[$statusBaru] ?? $statusBaru),
                    'pesan' => 'Antrean '.$terkini->nomor_antrean.' kini berstatus '.(Antrean::STATUS[$statusBaru] ?? $statusBaru)
                        .($pegawai->loket ? ' ('.$pegawai->loket->nama.')' : '').'.',
                    'tipe' => 'antrean',
                    'url' => route('peserta.antrean.show', $terkini->id, false),
                ]);
            }

            return $terkini;
        });

        AktivitasUser::catat(
            'ubah_status_antrean',
            'Antrean '.$hasil->nomor_antrean.' menjadi '.$statusBaru,
            $pegawai->user_id
        );

        return $hasil;
    }

    private function pastikanKewenanganLoket(Antrean $antrean, Pegawai $pegawai): void
    {
        abort_unless(
            $pegawai->loket_id && $pegawai->melayaniJenisLayanan($antrean->jenis_layanan_id),
            403,
            'Anda hanya berwenang memproses antrean sesuai loket dan jenis layanan yang ditugaskan.'
        );
    }

    /** Membatalkan antrean berstatus menunggu (mematuhi batas jam pembatalan untuk peserta). */
    public function batalkan(Antrean $antrean, User $pelaku, ?string $alasan = null): Antrean
    {
        $antrean = DB::transaction(function () use ($antrean, $pelaku, $alasan) {
            $terkini = Antrean::with(['jadwal', 'peserta'])->lockForUpdate()->findOrFail($antrean->id);

            if ($terkini->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'alasan' => 'Hanya antrean berstatus Menunggu yang dapat dibatalkan.',
                ]);
            }

            if ($pelaku->isPeserta()) {
                $batasJam = max(0, (int) Pengaturan::ambil('batas_pembatalan_jam', 2));
                $jadwalMulai = Carbon::parse($terkini->tanggal_kunjungan->toDateString().' '.$terkini->jadwal->jam_mulai);
                $batasAkhir = $jadwalMulai->copy()->subHours($batasJam);

                if (now()->gt($batasAkhir)) {
                    throw ValidationException::withMessages([
                        'alasan' => "Pembatalan hanya dapat dilakukan paling lambat {$batasJam} jam sebelum jam pelayanan dimulai.",
                    ]);
                }
            }

            $alasanBersih = $alasan ? trim($alasan) : null;

            $terkini->update([
                'status' => 'dibatalkan',
                'dibatalkan_at' => now(),
                'catatan' => $alasanBersih ?: $terkini->catatan,
            ]);

            RiwayatAntrean::create([
                'antrean_id' => $terkini->id,
                'user_id' => $pelaku->id,
                'status_lama' => 'menunggu',
                'status_baru' => 'dibatalkan',
                'keterangan' => $alasanBersih
                    ? 'Dibatalkan: '.$alasanBersih
                    : ($pelaku->isPeserta() ? 'Dibatalkan oleh peserta' : 'Dibatalkan oleh admin/petugas'),
            ]);

            if ($terkini->peserta) {
                Notifikasi::create([
                    'user_id' => $terkini->peserta->user_id,
                    'judul' => 'Antrean dibatalkan',
                    'pesan' => 'Antrean '.$terkini->nomor_antrean.' telah dibatalkan.',
                    'tipe' => 'antrean',
                    'url' => route('peserta.antrean.show', $terkini->id, false),
                ]);
            }

            return $terkini;
        });

        AktivitasUser::catat('batal_antrean', 'Membatalkan antrean '.$antrean->nomor_antrean, $pelaku->id);

        return $antrean;
    }

    /** Memeriksa apakah peserta masih memenuhi batas waktu pembatalan. */
    public function bisaDibatalkanPeserta(Antrean $antrean): bool
    {
        if ($antrean->status !== 'menunggu' || ! $antrean->jadwal) {
            return false;
        }

        $batasJam = max(0, (int) Pengaturan::ambil('batas_pembatalan_jam', 2));
        $jadwalMulai = Carbon::parse($antrean->tanggal_kunjungan->toDateString().' '.$antrean->jadwal->jam_mulai);

        return now()->lte($jadwalMulai->copy()->subHours($batasJam));
    }

    /** Perkiraan waktu pelayanan (bukan jaminan jam pelayanan). */
    public function hitungEstimasi(JadwalLayanan $jadwal, int $terpakaiSebelumnya, int $aktifSebelumnya = 0): Carbon
    {
        $tanggalStr = $jadwal->tanggal->toDateString();
        $mulai = Carbon::parse($tanggalStr.' '.$jadwal->jam_mulai);
        $selesai = Carbon::parse($tanggalStr.' '.$jadwal->jam_selesai);
        $durasi = max(1, (int) ($jadwal->jenisLayanan?->durasi_menit ?? 15));

        if (now()->gt($mulai)) {
            $estimasi = now()->copy()->addMinutes($aktifSebelumnya * $durasi);
        } else {
            $estimasi = $mulai->copy()->addMinutes($terpakaiSebelumnya * $durasi);
        }

        $batasAkhir = $selesai->copy()->subMinutes(min(5, $durasi));
        if ($estimasi->gt($batasAkhir)) {
            return $batasAkhir->lt($mulai) ? $mulai : $batasAkhir;
        }

        return $estimasi;
    }
}
