<?php

namespace Tests\Feature;

use App\Models\Antrean;
use App\Models\JadwalLayanan;
use App\Models\JadwalOperasional;
use App\Models\JenisLayanan;
use App\Models\KategoriPengaduan;
use App\Models\Loket;
use App\Models\Pegawai;
use App\Models\Pengaduan;
use App\Models\Peserta;
use App\Models\RiwayatAntrean;
use App\Models\RiwayatPengaduan;
use App\Models\TemplateSesiJadwal;
use App\Models\User;
use App\Services\AntreanService;
use App\Services\JadwalLayananService;
use App\Services\PengaduanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class BusinessRulesServiceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Pegawai $pegawaiLoket1;
    private Pegawai $pegawaiLoket2;
    private Pegawai $pegawaiTanpaLoket;
    private User $pesertaUser;
    private Peserta $peserta;
    private JenisLayanan $layananA;
    private JenisLayanan $layananB;
    private KategoriPengaduan $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@rules.test',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->layananA = JenisLayanan::create(['kode' => 'A', 'nama' => 'Pendaftaran', 'durasi_menit' => 15]);
        $this->layananB = JenisLayanan::create(['kode' => 'B', 'nama' => 'Klaim Jaminan', 'durasi_menit' => 20]);

        $loket1 = Loket::create(['nama' => 'Loket 1']);
        $loket1->jenisLayanan()->attach($this->layananA->id);

        $loket2 = Loket::create(['nama' => 'Loket 2']);
        $loket2->jenisLayanan()->attach($this->layananB->id);

        $uPeg1 = User::create(['name' => 'Pegawai Satu', 'email' => 'peg1@rules.test', 'password' => 'password123', 'role' => User::ROLE_PEGAWAI]);
        $this->pegawaiLoket1 = Pegawai::create(['user_id' => $uPeg1->id, 'nip' => '1001', 'loket_id' => $loket1->id]);

        $uPeg2 = User::create(['name' => 'Pegawai Dua', 'email' => 'peg2@rules.test', 'password' => 'password123', 'role' => User::ROLE_PEGAWAI]);
        $this->pegawaiLoket2 = Pegawai::create(['user_id' => $uPeg2->id, 'nip' => '1002', 'loket_id' => $loket2->id]);

        $uPeg3 = User::create(['name' => 'Pegawai Tanpa Loket', 'email' => 'peg3@rules.test', 'password' => 'password123', 'role' => User::ROLE_PEGAWAI]);
        $this->pegawaiTanpaLoket = Pegawai::create(['user_id' => $uPeg3->id, 'nip' => '1003', 'loket_id' => null]);

        $this->pesertaUser = User::create(['name' => 'Peserta Uji', 'email' => 'peserta@rules.test', 'password' => 'password123', 'role' => User::ROLE_PESERTA]);
        $this->peserta = Peserta::create(['user_id' => $this->pesertaUser->id, 'nik' => '1271000000000099', 'no_hp' => '081234560099']);

        $this->kategori = KategoriPengaduan::create(['nama' => 'JHT']);
    }

    public function test_alur_verifikasi_penugasan_penolakan_dan_kewenangan_pegawai_pengaduan(): void
    {
        $service = app(PengaduanService::class);

        $pengaduan = $service->buat([
            'kategori_id' => $this->kategori->id,
            'judul' => 'Saldo JHT belum sesuai',
            'deskripsi' => 'Mohon pengecekan saldo JHT bulan terakhir yang belum masuk.',
        ], [], $this->pesertaUser, $this->peserta, 'online');

        $this->assertSame('baru', $pengaduan->status);

        // Pegawai yang tidak ditugaskan tidak boleh menangani
        try {
            $service->tanggapiPegawai($pengaduan, $this->pegawaiLoket1, 'Saya coba balas', 'diproses');
            $this->fail('Seharusnya melempar HttpException 403.');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
        }

        // Admin tandai menunggu_verifikasi lalu setujui + tugaskan ke pegawaiLoket1 -> diproses
        $service->tandaiMenungguVerifikasi($pengaduan, $this->admin, 'Dokumen diperiksa');
        $this->assertSame('menunggu_verifikasi', $pengaduan->fresh()->status);

        $service->verifikasiDanTugaskan($pengaduan, $this->admin, $this->pegawaiLoket1, 'Prioritas');
        $pengaduan->refresh();
        $this->assertSame('diproses', $pengaduan->status);
        $this->assertSame($this->pegawaiLoket1->id, $pengaduan->pegawai_id);
        $this->assertSame($this->admin->id, $pengaduan->diverifikasi_oleh);

        // Pegawai lain tetap ditolak (403)
        try {
            $service->tanggapiPegawai($pengaduan, $this->pegawaiLoket2, 'Bukan tugas saya', 'selesai');
            $this->fail('Pegawai lain seharusnya ditolak 403.');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
        }

        // Pegawai yang ditugaskan tidak boleh mengubah status ke 'ditolak'
        try {
            $service->tanggapiPegawai($pengaduan, $this->pegawaiLoket1, 'Saya tolak', 'ditolak');
            $this->fail('Pegawai seharusnya tidak bisa menolak pengaduan.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('status', $e->errors());
        }

        // Pegawai yang ditugaskan ubah ke menunggu_peserta lalu selesai
        $service->tanggapiPegawai($pengaduan, $this->pegawaiLoket1, 'Mohon unggah kartu peserta.', 'menunggu_peserta');
        $this->assertSame('menunggu_peserta', $pengaduan->fresh()->status);

        $service->tanggapiPegawai($pengaduan, $this->pegawaiLoket1, 'Sudah diselesaikan dan saldo diperbarui.', 'selesai');
        $this->assertSame('selesai', $pengaduan->fresh()->status);
        $this->assertNotNull($pengaduan->fresh()->selesai_at);

        // Penolakan oleh admin wajib mengisi alasan penolakan
        $pengaduan2 = $service->buat([
            'kategori_id' => $this->kategori->id,
            'judul' => 'Pengaduan tidak lengkap',
            'deskripsi' => 'Laporan contoh tanpa data pendukung yang jelas.',
        ], [], $this->pesertaUser, $this->peserta, 'online');

        try {
            $service->tolak($pengaduan2, $this->admin, '   ');
            $this->fail('Penolakan tanpa alasan harus gagal.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('alasan_penolakan', $e->errors());
        }

        $service->tolak($pengaduan2, $this->admin, 'Data pelapor tidak sesuai kepesertaan.');
        $this->assertSame('ditolak', $pengaduan2->fresh()->status);
        $this->assertSame('Data pelapor tidak sesuai kepesertaan.', $pengaduan2->fresh()->alasan_penolakan);

        // Semua perubahan tercatat dalam riwayat_pengaduan
        $this->assertSame(5, RiwayatPengaduan::where('pengaduan_id', $pengaduan->id)->count());
        $this->assertSame(2, RiwayatPengaduan::where('pengaduan_id', $pengaduan2->id)->count());
    }

    public function test_kewenangan_loket_pegawai_dan_kuota_gabungan_online_langsung(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-10 08:30:00'));

        $jadwalA = JadwalLayanan::create([
            'jenis_layanan_id' => $this->layananA->id,
            'tanggal' => today()->toDateString(),
            'nama_sesi' => 'Sesi Pagi',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
            'kuota' => 2,
            'is_active' => true,
        ]);

        $jadwalB = JadwalLayanan::create([
            'jenis_layanan_id' => $this->layananB->id,
            'tanggal' => today()->toDateString(),
            'nama_sesi' => 'Sesi Pagi',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
            'kuota' => 2,
            'is_active' => true,
        ]);

        $service = app(AntreanService::class);

        // 1 slot diisi peserta online
        $antreanOnlineA = $service->reservasi($jadwalA, $this->pesertaUser, $this->peserta, 'online');

        // Pegawai Loket 2 (khusus B) TIDAK boleh memvalidasi QR atau memanggil antrean A
        try {
            $service->validasiQr($antreanOnlineA->kode_qr, $this->pegawaiLoket2);
            $this->fail('Pegawai Loket 2 seharusnya ditolak memvalidasi layanan A.');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
        }

        // Pegawai tanpa loket TIDAK boleh input antrean langsung
        try {
            $service->reservasi($jadwalA, $this->pegawaiTanpaLoket->user, null, 'langsung', [
                'nama_pengunjung' => 'Tamu Walk-in',
                'no_hp_pengunjung' => '081200001111',
            ], $this->pegawaiTanpaLoket);
            $this->fail('Pegawai tanpa loket seharusnya ditolak 403.');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
        }

        // Pegawai Loket 1 (layanan A) boleh memvalidasi QR, memanggil, melayani, menyelesaikan
        $service->validasiQr($antreanOnlineA->kode_qr, $this->pegawaiLoket1);
        $this->assertNotNull($antreanOnlineA->fresh()->divalidasi_at);

        $service->panggil($antreanOnlineA, $this->pegawaiLoket1);
        $service->mulaiLayani($antreanOnlineA, $this->pegawaiLoket1);
        $service->selesaikan($antreanOnlineA, $this->pegawaiLoket1);
        $this->assertSame('selesai', $antreanOnlineA->fresh()->status);

        // Pegawai Loket 1 mencatat 1 antrean langsung pada jadwalA -> kuota 2/2 penuh!
        $antreanLangsungA = $service->reservasi($jadwalA, $this->pegawaiLoket1->user, null, 'langsung', [
            'nama_pengunjung' => 'Bapak Andi',
            'no_hp_pengunjung' => '081299998888',
        ], $this->pegawaiLoket1);
        $this->assertSame('A-002', $antreanLangsungA->nomor_antrean);
        $this->assertSame(0, $jadwalA->fresh()->sisaKuota());

        // Antrean tambahan (langsung maupun online) ditolak karena kuota gabungan sudah habis
        try {
            $service->reservasi($jadwalA, $this->pegawaiLoket1->user, null, 'langsung', [
                'nama_pengunjung' => 'Ibu Sari',
                'no_hp_pengunjung' => '081277776666',
            ], $this->pegawaiLoket1);
            $this->fail('Seharusnya menolak saat kuota habis.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('jadwal_layanan_id', $e->errors());
        }

        // Pegawai Loket 1 tidak boleh membuat antrean langsung untuk layanan B
        try {
            $service->reservasi($jadwalB, $this->pegawaiLoket1->user, null, 'langsung', [
                'nama_pengunjung' => 'Tamu Salah Loket',
                'no_hp_pengunjung' => '081255554444',
            ], $this->pegawaiLoket1);
            $this->fail('Pegawai Loket 1 seharusnya ditolak membuat antrean layanan B.');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
        }

        // Setiap perubahan status antrean tercatat di riwayat_antrean (buat + validasi + panggil + layani + selesai = 5)
        $this->assertSame(5, RiwayatAntrean::where('antrean_id', $antreanOnlineA->id)->count());

        Carbon::setTestNow();
    }

    public function test_generate_massal_jadwal_memisahkan_hari_jumat_dan_validasi_kapasitas(): void
    {
        // Konfigurasi operasional: Kamis (4) & Jumat (5) buka; Sabtu (6) tutup
        JadwalOperasional::create(['hari_ke' => 4, 'nama_hari' => 'Kamis', 'is_operasional' => true, 'is_jumat' => false]);
        JadwalOperasional::create(['hari_ke' => 5, 'nama_hari' => 'Jumat', 'is_operasional' => true, 'is_jumat' => true]);
        JadwalOperasional::create(['hari_ke' => 6, 'nama_hari' => 'Sabtu', 'is_operasional' => false, 'is_jumat' => false]);

        TemplateSesiJadwal::create([
            'jenis_layanan_id' => $this->layananA->id,
            'tipe_hari' => TemplateSesiJadwal::TIPE_REGULER,
            'nama_sesi' => 'Reguler Pagi',
            'jam_mulai' => '08:30:00',
            'jam_selesai' => '11:30:00',
            'kuota_default' => 8,
        ]);

        TemplateSesiJadwal::create([
            'jenis_layanan_id' => $this->layananA->id,
            'tipe_hari' => TemplateSesiJadwal::TIPE_JUMAT,
            'nama_sesi' => 'Khusus Jumat',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '11:00:00',
            'kuota_default' => 6,
        ]);

        $service = app(JadwalLayananService::class);

        // 2026-12-10 = Kamis, 2026-12-11 = Jumat, 2026-12-12 = Sabtu
        $hasil = $service->generateMassal(
            $this->layananA,
            Carbon::parse('2026-12-10'),
            Carbon::parse('2026-12-12'),
            [],
            $this->admin->id
        );

        $this->assertSame(2, $hasil['dibuat']);

        $kamis = JadwalLayanan::whereDate('tanggal', '2026-12-10')->firstOrFail();
        $jumat = JadwalLayanan::whereDate('tanggal', '2026-12-11')->firstOrFail();

        $this->assertSame('Reguler Pagi', $kamis->nama_sesi);
        $this->assertSame('08:30:00', $kamis->jam_mulai);
        $this->assertSame(8, $kamis->kuota);

        $this->assertSame('Khusus Jumat', $jumat->nama_sesi);
        $this->assertSame('08:00:00', $jumat->jam_mulai);
        $this->assertSame(6, $jumat->kuota);

        $this->assertNull(JadwalLayanan::whereDate('tanggal', '2026-12-12')->first());

        // Uji tidak boleh mengurangi kuota di bawah jumlah antrean terdaftar
        Antrean::create([
            'nomor_antrean' => 'A-001',
            'nomor_urut' => 1,
            'kode_qr' => 'QR-KAPS1',
            'jadwal_layanan_id' => $jumat->id,
            'jenis_layanan_id' => $this->layananA->id,
            'tanggal_kunjungan' => '2026-12-11',
            'sumber' => 'online',
            'status' => 'menunggu',
        ]);
        Antrean::create([
            'nomor_antrean' => 'A-002',
            'nomor_urut' => 2,
            'kode_qr' => 'QR-KAPS2',
            'jadwal_layanan_id' => $jumat->id,
            'jenis_layanan_id' => $this->layananA->id,
            'tanggal_kunjungan' => '2026-12-11',
            'sumber' => 'online',
            'status' => 'menunggu',
        ]);

        try {
            $service->ubahJadwal($jumat, [
                'nama_sesi' => 'Khusus Jumat',
                'jam_mulai' => '08:00',
                'jam_selesai' => '11:00',
                'kuota' => 1,
            ], $this->admin->id);
            $this->fail('Tidak boleh menurunkan kuota di bawah jumlah terpakai.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('kuota', $e->errors());
        }
    }
}
