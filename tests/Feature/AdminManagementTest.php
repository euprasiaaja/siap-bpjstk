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
use App\Models\Pengaturan;
use App\Models\Peserta;
use App\Models\TemplateSesiJadwal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $pesertaUser;
    private Peserta $peserta;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@siap.test',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->pesertaUser = User::create([
            'name' => 'Peserta Test',
            'email' => 'peserta@siap.test',
            'password' => 'password123',
            'role' => User::ROLE_PESERTA,
        ]);
        $this->peserta = Peserta::create([
            'user_id' => $this->pesertaUser->id,
            'nik' => '1271000000000055',
            'no_hp' => '081234560055',
        ]);
    }

    public function test_halaman_utama_admin_dapat_diakses_admin_dan_ditolak_peserta(): void
    {
        $this->actingAs($this->pesertaUser)->get(route('admin.dashboard'))->assertForbidden();

        $this->actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('chart-pengaduan')
            ->assertSee('chart-antrean');

        $this->actingAs($this->admin)->get(route('admin.peserta.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.pegawai.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.loket.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.kategori.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.layanan.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.jadwal.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.jadwal.konfigurasi'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.pengaduan.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.antrean.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.laporan.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.aktivitas.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.pengaturan.index'))->assertOk();
    }

    public function test_admin_dapat_mengelola_loket_dan_menempatkan_pegawai(): void
    {
        $layanan = JenisLayanan::create(['kode' => 'A', 'nama' => 'Kepesertaan', 'durasi_menit' => 15]);

        $this->actingAs($this->admin)->post(route('admin.loket.store'), [
            'nama' => 'Loket Khusus A',
            'keterangan' => 'Pelayanan pendaftaran',
            'jenis_layanan' => [$layanan->id],
        ])->assertRedirect();

        $loket = Loket::where('nama', 'Loket Khusus A')->firstOrFail();
        $this->assertTrue($loket->jenisLayanan->contains($layanan->id));

        $this->actingAs($this->admin)->post(route('admin.pegawai.store'), [
            'name' => 'Sari CS',
            'email' => 'sari@siap.test',
            'nip' => '199501010010',
            'jabatan' => 'Customer Service',
            'no_hp' => '081234567890',
            'loket_id' => $loket->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('admin.pegawai.index'));

        $pegawai = Pegawai::where('nip', '199501010010')->firstOrFail();
        $this->assertSame($loket->id, $pegawai->loket_id);
        $this->assertTrue($pegawai->melayaniJenisLayanan($layanan->id));
    }

    public function test_admin_dapat_verifikasi_menugaskan_dan_menolak_pengaduan(): void
    {
        $kategori = KategoriPengaduan::create(['nama' => 'JHT']);
        $uPeg = User::create([
            'name' => 'Pegawai CS',
            'email' => 'pegawai@siap.test',
            'password' => 'password123',
            'role' => User::ROLE_PEGAWAI,
        ]);
        $pegawai = Pegawai::create(['user_id' => $uPeg->id, 'nip' => '1990001']);

        $pg1 = Pengaduan::create([
            'nomor_tiket' => 'PGD-20261211-001',
            'peserta_id' => $this->peserta->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Masalah saldo JHT',
            'deskripsi' => 'Saldo belum muncul pada aplikasi.',
            'status' => 'baru',
            'dibuat_oleh' => $this->pesertaUser->id,
        ]);

        $pg2 = Pengaduan::create([
            'nomor_tiket' => 'PGD-20261211-002',
            'peserta_id' => $this->peserta->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Pengaduan duplikat',
            'deskripsi' => 'Pengaduan yang sama sudah diajukan.',
            'status' => 'baru',
            'dibuat_oleh' => $this->pesertaUser->id,
        ]);

        // Setujui & tugaskan -> diproses
        $this->actingAs($this->admin)->post(route('admin.pengaduan.tugaskan', $pg1->id), [
            'pegawai_id' => $pegawai->id,
            'catatan' => 'Mohon ditindaklanjuti',
        ])->assertRedirect();

        $this->assertSame('diproses', $pg1->fresh()->status);
        $this->assertSame($pegawai->id, $pg1->fresh()->pegawai_id);

        // Tolak tanpa alasan gagal
        $this->actingAs($this->admin)->post(route('admin.pengaduan.tolak', $pg2->id), [
            'alasan_penolakan' => '',
        ])->assertSessionHasErrors('alasan_penolakan');

        // Tolak dengan alasan berhasil
        $this->actingAs($this->admin)->post(route('admin.pengaduan.tolak', $pg2->id), [
            'alasan_penolakan' => 'Laporan duplikat dengan tiket sebelumnya.',
        ])->assertRedirect();

        $this->assertSame('ditolak', $pg2->fresh()->status);
    }

    public function test_admin_dapat_konfigurasi_operasional_jumat_generate_massal_dan_pengaturan(): void
    {
        for ($i = 1; $i <= 7; $i++) {
            JadwalOperasional::create([
                'hari_ke' => $i,
                'nama_hari' => 'Hari '.$i,
                'is_operasional' => $i <= 5,
                'is_jumat' => $i === 5,
            ]);
        }

        $layanan = JenisLayanan::create(['kode' => 'B', 'nama' => 'Klaim', 'durasi_menit' => 20]);

        // Simpan hari operasional (Senin-Jumat aktif)
        $this->actingAs($this->admin)->put(route('admin.jadwal.operasional'), [
            'hari_operasional' => [1, 2, 3, 4, 5],
        ])->assertRedirect();

        // Tambah template sesi reguler & Jumat
        $this->actingAs($this->admin)->post(route('admin.jadwal.template.store'), [
            'tipe_hari' => TemplateSesiJadwal::TIPE_REGULER,
            'nama_sesi' => 'Sesi Pagi Reguler',
            'jam_mulai' => '08:30',
            'jam_selesai' => '11:30',
            'kuota_default' => 12,
        ])->assertRedirect();

        $this->actingAs($this->admin)->post(route('admin.jadwal.template.store'), [
            'tipe_hari' => TemplateSesiJadwal::TIPE_JUMAT,
            'nama_sesi' => 'Sesi Pagi Jumat',
            'jam_mulai' => '08:00',
            'jam_selesai' => '11:00',
            'kuota_default' => 8,
        ])->assertRedirect();

        // Generate massal 3 hari ke depan
        $this->actingAs($this->admin)->post(route('admin.jadwal.generate'), [
            'jenis_layanan_id' => (string) $layanan->id,
            'tanggal_mulai' => today()->toDateString(),
            'tanggal_selesai' => today()->addDays(2)->toDateString(),
        ])->assertRedirect(route('admin.jadwal.index'));

        $this->assertGreaterThan(0, JadwalLayanan::where('jenis_layanan_id', $layanan->id)->count());

        // Update pengaturan
        $this->actingAs($this->admin)->put(route('admin.pengaturan.update'), [
            'toleransi_terlambat_menit' => 20,
            'batas_pembatalan_jam' => 3,
            'maks_reservasi_aktif_per_hari' => 2,
            'jarak_pesan_antrean_hari' => 21,
            'maks_lampiran' => 4,
            'maks_ukuran_lampiran_kb' => 3072,
        ])->assertRedirect();

        $this->assertSame('20', Pengaturan::ambil('toleransi_terlambat_menit'));
    }
}
