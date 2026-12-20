<?php

namespace App\Services;

use App\Models\AktivitasUser;
use App\Models\Notifikasi;
use App\Models\Pegawai;
use App\Models\Pengaduan;
use App\Models\Peserta;
use App\Models\RiwayatPengaduan;
use App\Models\Tanggapan;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class PengaduanService
{
    /**
     * Membuat pengaduan beserta lampiran, riwayat, dan notifikasi.
     * Status awal selalu 'baru'.
     *
     * @param  array  $data   kategori_id, judul, deskripsi, (opsional) nama_pelapor, no_hp_pelapor
     * @param  array  $files  daftar UploadedFile yang sudah tervalidasi
     * @param  User   $pembuat akun yang menginput (peserta sendiri atau pegawai)
     * @param  Peserta|null $peserta pemilik pengaduan; null untuk pelapor tanpa akun
     */
    public function buat(array $data, array $files, User $pembuat, ?Peserta $peserta = null, string $sumber = 'online'): Pengaduan
    {
        $tersimpan = [];

        try {
            foreach ($files as $file) {
                $tersimpan[] = [
                    'nama_asli' => $this->bersihkanNama($file->getClientOriginalName()),
                    'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                    'ukuran' => $file->getSize(),
                    'path' => $file->store('lampiran/'.now()->format('Y/m'), 'local'),
                ];
            }

            $pengaduan = $this->simpan($data, $tersimpan, $pembuat, $peserta, $sumber);
        } catch (Throwable $e) {
            foreach ($tersimpan as $f) {
                Storage::disk('local')->delete($f['path']);
            }
            throw $e;
        }

        $this->beritahuAdmin($pengaduan);
        AktivitasUser::catat('buat_pengaduan', 'Pengaduan '.$pengaduan->nomor_tiket.' ('.$sumber.')', $pembuat->id);

        return $pengaduan;
    }

    /** Admin menandai pengaduan 'baru' menjadi 'menunggu_verifikasi'. */
    public function tandaiMenungguVerifikasi(Pengaduan $pengaduan, User $admin, ?string $keterangan = null): Pengaduan
    {
        abort_unless($admin->isAdmin(), 403, 'Hanya admin yang berwenang memverifikasi pengaduan.');

        $hasil = DB::transaction(function () use ($pengaduan, $admin, $keterangan) {
            $terkini = Pengaduan::with('peserta')->lockForUpdate()->findOrFail($pengaduan->id);

            if ($terkini->status !== 'baru') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pengaduan berstatus Baru yang dapat ditandai Menunggu Verifikasi.',
                ]);
            }

            $terkini->update([
                'status' => 'menunggu_verifikasi',
                'diverifikasi_oleh' => $admin->id,
                'diverifikasi_at' => now(),
            ]);

            RiwayatPengaduan::create([
                'pengaduan_id' => $terkini->id,
                'user_id' => $admin->id,
                'status_lama' => 'baru',
                'status_baru' => 'menunggu_verifikasi',
                'keterangan' => $keterangan ? trim($keterangan) : 'Pengaduan sedang diverifikasi admin',
            ]);

            if ($terkini->peserta) {
                Notifikasi::create([
                    'user_id' => $terkini->peserta->user_id,
                    'judul' => 'Pengaduan sedang diverifikasi',
                    'pesan' => 'Pengaduan '.$terkini->nomor_tiket.' sedang dalam tahap verifikasi admin.',
                    'tipe' => 'pengaduan',
                    'url' => route('peserta.pengaduan.show', $terkini->id, false),
                ]);
            }

            return $terkini;
        });

        AktivitasUser::catat('verifikasi_pengaduan', 'Pengaduan '.$hasil->nomor_tiket.' ditandai menunggu verifikasi', $admin->id);

        return $hasil;
    }

    /** Admin menyetujui sekaligus menugaskan pengaduan kepada pegawai -> status menjadi 'diproses'. */
    public function verifikasiDanTugaskan(Pengaduan $pengaduan, User $admin, Pegawai $pegawai, ?string $catatan = null): Pengaduan
    {
        abort_unless($admin->isAdmin(), 403, 'Hanya admin yang berwenang memverifikasi dan menugaskan pengaduan.');

        $hasil = DB::transaction(function () use ($pengaduan, $admin, $pegawai, $catatan) {
            $terkini = Pengaduan::with('peserta')->lockForUpdate()->findOrFail($pengaduan->id);

            if (! $terkini->bisaDiverifikasi()) {
                throw ValidationException::withMessages([
                    'status' => 'Pengaduan berstatus '.$terkini->status_label.' tidak dapat diverifikasi ulang.',
                ]);
            }

            $pegawaiTarget = Pegawai::with('user')->findOrFail($pegawai->id);
            if (! $pegawaiTarget->user || ! $pegawaiTarget->user->is_active || ! $pegawaiTarget->user->isPegawai()) {
                throw ValidationException::withMessages([
                    'pegawai_id' => 'Pegawai yang dipilih tidak aktif atau tidak valid.',
                ]);
            }

            $statusLama = $terkini->status;
            $catatanBersih = $catatan ? trim($catatan) : null;

            $terkini->update([
                'status' => 'diproses',
                'pegawai_id' => $pegawaiTarget->id,
                'ditugaskan_at' => now(),
                'diverifikasi_oleh' => $admin->id,
                'diverifikasi_at' => $terkini->diverifikasi_at ?? now(),
                'alasan_penolakan' => null,
            ]);

            RiwayatPengaduan::create([
                'pengaduan_id' => $terkini->id,
                'user_id' => $admin->id,
                'status_lama' => $statusLama,
                'status_baru' => 'diproses',
                'keterangan' => 'Diverifikasi admin dan ditugaskan kepada '.$pegawaiTarget->user->name
                    .($catatanBersih ? ' ('.$catatanBersih.')' : ''),
            ]);

            if ($terkini->peserta) {
                Notifikasi::create([
                    'user_id' => $terkini->peserta->user_id,
                    'judul' => 'Pengaduan diproses',
                    'pesan' => 'Pengaduan '.$terkini->nomor_tiket.' telah diverifikasi dan sedang ditangani petugas.',
                    'tipe' => 'pengaduan',
                    'url' => route('peserta.pengaduan.show', $terkini->id, false),
                ]);
            }

            Notifikasi::create([
                'user_id' => $pegawaiTarget->user_id,
                'judul' => 'Tugas pengaduan baru',
                'pesan' => 'Anda ditugaskan menangani pengaduan '.$terkini->nomor_tiket.': '.$terkini->judul.'.',
                'tipe' => 'pengaduan',
                'url' => Route::has('pegawai.pengaduan.show')
                    ? route('pegawai.pengaduan.show', $terkini->id, false)
                    : null,
            ]);

            return $terkini;
        });

        AktivitasUser::catat(
            'tugaskan_pengaduan',
            'Menyetujui & menugaskan pengaduan '.$hasil->nomor_tiket.' ke pegawai #'.$pegawai->id,
            $admin->id
        );

        return $hasil;
    }

    /** Admin menolak pengaduan saat verifikasi dengan alasan penolakan wajib. */
    public function tolak(Pengaduan $pengaduan, User $admin, string $alasan): Pengaduan
    {
        abort_unless($admin->isAdmin(), 403, 'Hanya admin yang berwenang menolak pengaduan.');

        $alasanBersih = trim($alasan);
        if ($alasanBersih === '') {
            throw ValidationException::withMessages([
                'alasan_penolakan' => 'Alasan penolakan wajib diisi.',
            ]);
        }

        $hasil = DB::transaction(function () use ($pengaduan, $admin, $alasanBersih) {
            $terkini = Pengaduan::with('peserta')->lockForUpdate()->findOrFail($pengaduan->id);

            if (! $terkini->bisaDiverifikasi()) {
                throw ValidationException::withMessages([
                    'status' => 'Pengaduan berstatus '.$terkini->status_label.' tidak dapat ditolak pada tahap ini.',
                ]);
            }

            $statusLama = $terkini->status;

            $terkini->update([
                'status' => 'ditolak',
                'alasan_penolakan' => $alasanBersih,
                'diverifikasi_oleh' => $admin->id,
                'diverifikasi_at' => now(),
                'selesai_at' => now(),
            ]);

            RiwayatPengaduan::create([
                'pengaduan_id' => $terkini->id,
                'user_id' => $admin->id,
                'status_lama' => $statusLama,
                'status_baru' => 'ditolak',
                'keterangan' => 'Ditolak oleh admin: '.$alasanBersih,
            ]);

            if ($terkini->peserta) {
                Notifikasi::create([
                    'user_id' => $terkini->peserta->user_id,
                    'judul' => 'Pengaduan ditolak',
                    'pesan' => 'Pengaduan '.$terkini->nomor_tiket.' ditolak saat verifikasi. Silakan lihat detail alasan penolakan.',
                    'tipe' => 'pengaduan',
                    'url' => route('peserta.pengaduan.show', $terkini->id, false),
                ]);
            }

            return $terkini;
        });

        AktivitasUser::catat('tolak_pengaduan', 'Menolak pengaduan '.$hasil->nomor_tiket, $admin->id);

        return $hasil;
    }

    /**
     * Pegawai yang ditugaskan memberikan tanggapan dan memperbarui status sesuai kewenangannya
     * (diproses, menunggu_peserta, atau selesai).
     */
    public function tanggapiPegawai(
        Pengaduan $pengaduan,
        Pegawai $pegawai,
        string $isiTanggapan,
        string $statusBaru
    ): Pengaduan {
        abort_unless(
            (int) $pengaduan->pegawai_id === (int) $pegawai->id,
            403,
            'Anda hanya dapat menangani pengaduan yang ditugaskan kepada Anda.'
        );

        $statusDiizinkan = ['diproses', 'menunggu_peserta', 'selesai'];
        if (! in_array($statusBaru, $statusDiizinkan, true)) {
            throw ValidationException::withMessages([
                'status' => 'Pegawai hanya dapat memperbarui status ke Diproses, Menunggu Peserta, atau Selesai.',
            ]);
        }

        $isiBersih = trim($isiTanggapan);
        if ($isiBersih === '') {
            throw ValidationException::withMessages([
                'isi' => 'Tanggapan wajib diisi.',
            ]);
        }

        $hasil = DB::transaction(function () use ($pengaduan, $pegawai, $isiBersih, $statusBaru) {
            $terkini = Pengaduan::with('peserta')->lockForUpdate()->findOrFail($pengaduan->id);

            abort_unless(
                (int) $terkini->pegawai_id === (int) $pegawai->id,
                403,
                'Anda hanya dapat menangani pengaduan yang ditugaskan kepada Anda.'
            );

            if (! $terkini->bisaDitanganiPegawai()) {
                throw ValidationException::withMessages([
                    'status' => 'Pengaduan berstatus '.$terkini->status_label.' tidak dapat diperbarui oleh pegawai.',
                ]);
            }

            $statusLama = $terkini->status;

            Tanggapan::create([
                'pengaduan_id' => $terkini->id,
                'user_id' => $pegawai->user_id,
                'isi' => $isiBersih,
            ]);

            if ($statusBaru !== $statusLama) {
                $terkini->update([
                    'status' => $statusBaru,
                    'selesai_at' => $statusBaru === 'selesai' ? now() : null,
                ]);

                RiwayatPengaduan::create([
                    'pengaduan_id' => $terkini->id,
                    'user_id' => $pegawai->user_id,
                    'status_lama' => $statusLama,
                    'status_baru' => $statusBaru,
                    'keterangan' => match ($statusBaru) {
                        'menunggu_peserta' => 'Petugas meminta konfirmasi/balasan peserta',
                        'selesai' => 'Pengaduan dinyatakan selesai oleh petugas',
                        default => 'Petugas memperbarui penanganan pengaduan',
                    },
                ]);
            }

            if ($terkini->peserta) {
                $judul = $statusBaru === 'selesai'
                    ? 'Pengaduan selesai'
                    : ($statusBaru === 'menunggu_peserta' ? 'Menunggu balasan Anda' : 'Tanggapan baru petugas');

                Notifikasi::create([
                    'user_id' => $terkini->peserta->user_id,
                    'judul' => $judul,
                    'pesan' => 'Ada pembaruan pada pengaduan '.$terkini->nomor_tiket.'.',
                    'tipe' => 'pengaduan',
                    'url' => route('peserta.pengaduan.show', $terkini->id, false),
                ]);
            }

            return $terkini;
        });

        AktivitasUser::catat(
            'tanggapi_pengaduan',
            'Menanggapi pengaduan '.$hasil->nomor_tiket.' (status: '.$statusBaru.')',
            $pegawai->user_id
        );

        return $hasil;
    }

    private function simpan(array $data, array $lampiran, User $pembuat, ?Peserta $peserta, string $sumber): Pengaduan
    {
        for ($percobaan = 1; ; $percobaan++) {
            try {
                return DB::transaction(function () use ($data, $lampiran, $pembuat, $peserta, $sumber) {
                    $pengaduan = Pengaduan::create([
                        'nomor_tiket' => $this->nomorTiketBerikutnya(),
                        'peserta_id' => $peserta?->id,
                        'nama_pelapor' => $data['nama_pelapor'] ?? null,
                        'no_hp_pelapor' => $data['no_hp_pelapor'] ?? null,
                        'kategori_id' => $data['kategori_id'],
                        'judul' => $data['judul'],
                        'deskripsi' => $data['deskripsi'],
                        'status' => 'baru',
                        'sumber' => $sumber,
                        'dibuat_oleh' => $pembuat->id,
                    ]);

                    foreach ($lampiran as $l) {
                        $pengaduan->lampiran()->create($l);
                    }

                    RiwayatPengaduan::create([
                        'pengaduan_id' => $pengaduan->id,
                        'user_id' => $pembuat->id,
                        'status_lama' => null,
                        'status_baru' => 'baru',
                        'keterangan' => $sumber === 'online'
                            ? 'Pengaduan diajukan oleh peserta'
                            : 'Pengaduan dicatat langsung oleh petugas',
                    ]);

                    if ($peserta) {
                        Notifikasi::create([
                            'user_id' => $peserta->user_id,
                            'judul' => 'Pengaduan diterima',
                            'pesan' => 'Pengaduan Anda berhasil dikirim dengan nomor tiket '.$pengaduan->nomor_tiket.'.',
                            'tipe' => 'pengaduan',
                            'url' => route('peserta.pengaduan.show', $pengaduan->id, false),
                        ]);
                    }

                    return $pengaduan;
                });
            } catch (UniqueConstraintViolationException $e) {
                if ($percobaan >= 5) {
                    throw $e;
                }
            }
        }
    }

    /** Format PGD-YYYYMMDD-001, urutan reset setiap hari. */
    private function nomorTiketBerikutnya(): string
    {
        $prefix = 'PGD-'.now()->format('Ymd').'-';

        $terakhir = Pengaduan::where('nomor_tiket', 'like', $prefix.'%')
            ->lockForUpdate()
            ->pluck('nomor_tiket')
            ->map(fn (string $tiket) => (int) substr($tiket, strlen($prefix)))
            ->max() ?? 0;

        return $prefix.str_pad((string) ($terakhir + 1), 3, '0', STR_PAD_LEFT);
    }

    private function beritahuAdmin(Pengaduan $pengaduan): void
    {
        $adminIds = User::where('role', User::ROLE_ADMIN)->where('is_active', true)->pluck('id');
        if ($adminIds->isEmpty()) {
            return;
        }

        $url = Route::has('admin.pengaduan.show')
            ? route('admin.pengaduan.show', $pengaduan->id, false)
            : null;

        $now = now();
        Notifikasi::insert($adminIds->map(fn ($id) => [
            'user_id' => $id,
            'judul' => 'Pengaduan baru',
            'pesan' => 'Pengaduan '.$pengaduan->nomor_tiket.' menunggu verifikasi.',
            'tipe' => 'pengaduan',
            'url' => $url,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all());
    }

    /** Nama file hanya untuk tampilan dan unduhan; file di disk memakai nama acak. */
    private function bersihkanNama(string $nama): string
    {
        $nama = preg_replace('/[^\pL\pN\s._-]/u', '', basename($nama)) ?: 'lampiran';

        return mb_substr($nama, -120);
    }
}
