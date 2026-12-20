<?php

namespace Tests\Feature;

use App\Models\Antrean;
use App\Models\JadwalLayanan;
use App\Models\JenisLayanan;
use App\Models\KategoriPengaduan;
use App\Models\Loket;
use App\Models\Notifikasi;
use App\Models\Pegawai;
use App\Models\Peserta;
use App\Models\User;
use App\Services\PengaduanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotifikasiDanLaporanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $pegawaiUser;
    private Pegawai $pegawai;
    private User $pesertaUser;
    private Peserta $peserta;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Laporan',
            'email' => 'admin.lap@siap.test',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
        ]);

        $loket = Loket::create(['nama' => 'Loket 1']);

        $this->pegawaiUser = User::create([
            'name' => 'Pegawai Laporan',
            'email' => 'peg.lap@siap.test',
            'password' => 'password123',
            'role' => User::ROLE_PEGAWAI,
        ]);
        $this->pegawai = Pegawai::create([
            'user_id' => $this->pegawaiUser->id,
            'nip' => '19990011',
            'loket_id' => $loket->id,
        ]);

        $this->pesertaUser = User::create([
            'name' => 'Peserta Laporan',
            'email' => 'peserta.lap@siap.test',
            'password' => 'password123',
            'role' => User::ROLE_PESERTA,
        ]);
        $this->peserta = Peserta::create([
            'user_id' => $this->pesertaUser->id,
            'nik' => '1271000000000077',
            'no_hp' => '081234560077',
        ]);
    }

    public function test_notifikasi_berfungsi_di_ketiga_role_dan_terisolasi(): void
    {
        $kategori = KategoriPengaduan::create(['nama' => 'JHT']);
        $service = app(PengaduanService::class);

        $pengaduan = $service->buat([
            'kategori_id' => $kategori->id,
            'judul' => 'Uji Notifikasi Pengaduan',
            'deskripsi' => 'Menguji pemicu notifikasi admin, pegawai, dan peserta.',
        ], [], $this->pesertaUser, $this->peserta, 'online');

        $notifAdmin = Notifikasi::where('user_id', $this->admin->id)->firstOrFail();
        $this->assertSame(route('admin.pengaduan.show', $pengaduan->id, false), $notifAdmin->url);

        $this->actingAs($this->admin)->get(route('admin.notifikasi.index'))->assertOk()->assertSee('Pengaduan baru');
        $this->actingAs($this->admin)->get(route('admin.notifikasi.baca', $notifAdmin->id))
            ->assertRedirect(route('admin.pengaduan.show', $pengaduan->id, false));
        $this->assertNotNull($notifAdmin->fresh()->dibaca_at);

        // Peserta lain/user lain tidak dapat membaca notifikasi admin
        $this->actingAs($this->pesertaUser)->get(route('peserta.notifikasi.baca', $notifAdmin->id))->assertNotFound();

        // Admin menugaskan ke pegawai -> notif pegawai terisi URL
        $service->verifikasiDanTugaskan($pengaduan, $this->admin, $this->pegawai);
        $notifPegawai = Notifikasi::where('user_id', $this->pegawaiUser->id)->firstOrFail();
        $this->assertSame(route('pegawai.pengaduan.show', $pengaduan->id, false), $notifPegawai->url);

        $this->actingAs($this->pegawaiUser)->get(route('pegawai.notifikasi.index'))->assertOk()->assertSee('Tugas pengaduan baru');
        $this->actingAs($this->pegawaiUser)->post(route('pegawai.notifikasi.baca-semua'))->assertRedirect();
        $this->assertNotNull($notifPegawai->fresh()->dibaca_at);
    }

    public function test_admin_dapat_mengekspor_laporan_pdf_dan_excel(): void
    {
        $kategori = KategoriPengaduan::create(['nama' => 'JKM']);
        $layanan = JenisLayanan::create(['kode' => 'A', 'nama' => 'Pendaftaran', 'durasi_menit' => 15]);
        $jadwal = JadwalLayanan::create([
            'jenis_layanan_id' => $layanan->id,
            'tanggal' => today()->toDateString(),
            'nama_sesi' => 'Sesi Pagi',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'kuota' => 10,
        ]);

        app(PengaduanService::class)->buat([
            'kategori_id' => $kategori->id,
            'judul' => 'Data Ekspor PDF Excel',
            'deskripsi' => 'Isi deskripsi pengaduan untuk uji ekspor laporan.',
        ], [], $this->pesertaUser, $this->peserta, 'online');

        Antrean::create([
            'nomor_antrean' => 'A-001',
            'nomor_urut' => 1,
            'kode_qr' => 'QR-EKSPOR001',
            'jadwal_layanan_id' => $jadwal->id,
            'jenis_layanan_id' => $layanan->id,
            'tanggal_kunjungan' => today()->toDateString(),
            'peserta_id' => $this->peserta->id,
            'sumber' => 'online',
            'status' => 'selesai',
        ]);

        // Non-admin ditolak
        $this->actingAs($this->pesertaUser)->get(route('admin.laporan.pdf'))->assertForbidden();
        $this->actingAs($this->pegawaiUser)->get(route('admin.laporan.excel'))->assertForbidden();

        // Ekspor PDF
        $pdfRes = $this->actingAs($this->admin)->get(route('admin.laporan.pdf', [
            'dari' => today()->toDateString(),
            'sampai' => today()->toDateString(),
        ]));
        $pdfRes->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF-', $pdfRes->getContent());

        // Ekspor Excel (gabungan, pengaduan, antrean)
        $this->actingAs($this->admin)->get(route('admin.laporan.excel', [
            'dari' => today()->toDateString(),
            'sampai' => today()->toDateString(),
        ]))->assertOk()->assertHeader('Content-Disposition');

        $this->actingAs($this->admin)->get(route('admin.laporan.excel.pengaduan'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.laporan.excel.antrean'))->assertOk();

        $this->assertDatabaseHas('aktivitas_user', ['aksi' => 'ekspor_laporan_pdf']);
        $this->assertDatabaseHas('aktivitas_user', ['aksi' => 'ekspor_laporan_excel']);
    }
}
