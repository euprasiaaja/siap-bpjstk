<?php

namespace Tests\Feature;

use App\Models\Antrean;
use App\Models\JadwalLayanan;
use App\Models\JenisLayanan;
use App\Models\KategoriPengaduan;
use App\Models\Loket;
use App\Models\Pegawai;
use App\Models\Pengaduan;
use App\Models\Peserta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PegawaiPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $pegawaiUser1;
    private Pegawai $pegawai1;
    private User $pegawaiUser2;
    private Pegawai $pegawai2;
    private User $pesertaUser;
    private Peserta $peserta;
    private JenisLayanan $layananA;
    private JenisLayanan $layananB;
    private KategoriPengaduan $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        $this->layananA = JenisLayanan::create(['kode' => 'A', 'nama' => 'Kepesertaan', 'durasi_menit' => 15]);
        $this->layananB = JenisLayanan::create(['kode' => 'B', 'nama' => 'Klaim', 'durasi_menit' => 20]);

        $loket1 = Loket::create(['nama' => 'Loket 1']);
        $loket1->jenisLayanan()->attach($this->layananA->id);

        $loket2 = Loket::create(['nama' => 'Loket 2']);
        $loket2->jenisLayanan()->attach($this->layananB->id);

        $this->pegawaiUser1 = User::create([
            'name' => 'Rina CS',
            'email' => 'rina@siap.test',
            'password' => 'password123',
            'role' => User::ROLE_PEGAWAI,
        ]);
        $this->pegawai1 = Pegawai::create([
            'user_id' => $this->pegawaiUser1->id,
            'nip' => '1990010101',
            'jabatan' => 'CS',
            'loket_id' => $loket1->id,
        ]);

        $this->pegawaiUser2 = User::create([
            'name' => 'Budi CS',
            'email' => 'budi@siap.test',
            'password' => 'password123',
            'role' => User::ROLE_PEGAWAI,
        ]);
        $this->pegawai2 = Pegawai::create([
            'user_id' => $this->pegawaiUser2->id,
            'nip' => '1990020202',
            'jabatan' => 'CS',
            'loket_id' => $loket2->id,
        ]);

        $this->pesertaUser = User::create([
            'name' => 'Peserta Uji',
            'email' => 'peserta@siap.test',
            'password' => 'password123',
            'role' => User::ROLE_PESERTA,
        ]);
        $this->peserta = Peserta::create([
            'user_id' => $this->pesertaUser->id,
            'nik' => '1271000000000088',
            'no_hp' => '081234560088',
        ]);

        $this->kategori = KategoriPengaduan::create(['nama' => 'JHT']);
    }

    public function test_semua_halaman_pegawai_dapat_diakses_dan_ditolak_peserta(): void
    {
        $this->actingAs($this->pesertaUser)->get(route('pegawai.dashboard'))->assertForbidden();

        $this->actingAs($this->pegawaiUser1)->get(route('pegawai.dashboard'))->assertOk()->assertSee('Loket 1');
        $this->actingAs($this->pegawaiUser1)->get(route('pegawai.pengaduan.index'))->assertOk();
        $this->actingAs($this->pegawaiUser1)->get(route('pegawai.pengaduan.create'))->assertOk();
        $this->actingAs($this->pegawaiUser1)->get(route('pegawai.antrean.validasi'))->assertOk();
        $this->actingAs($this->pegawaiUser1)->get(route('pegawai.antrean.create'))->assertOk();
        $this->actingAs($this->pegawaiUser1)->get(route('pegawai.antrean.index'))->assertOk();
        $this->actingAs($this->pegawaiUser1)->get(route('pegawai.riwayat.index'))->assertOk();
        $this->actingAs($this->pegawaiUser1)->get(route('pegawai.profil.edit'))->assertOk();
    }

    public function test_pegawai_hanya_bisa_menangani_pengaduan_ditugaskan_dan_bisa_input_pengaduan_langsung(): void
    {
        $tugasP1 = Pengaduan::create([
            'nomor_tiket' => 'PGD-20261211-001',
            'peserta_id' => $this->peserta->id,
            'kategori_id' => $this->kategori->id,
            'judul' => 'Tugas Pegawai 1',
            'deskripsi' => 'Deskripsi lengkap tugas untuk pegawai satu.',
            'status' => 'diproses',
            'pegawai_id' => $this->pegawai1->id,
            'ditugaskan_at' => now(),
        ]);

        $tugasP2 = Pengaduan::create([
            'nomor_tiket' => 'PGD-20261211-002',
            'peserta_id' => $this->peserta->id,
            'kategori_id' => $this->kategori->id,
            'judul' => 'Tugas Pegawai 2',
            'deskripsi' => 'Deskripsi lengkap tugas untuk pegawai dua.',
            'status' => 'diproses',
            'pegawai_id' => $this->pegawai2->id,
            'ditugaskan_at' => now(),
        ]);

        // Pegawai 1 bisa akses & tanggapi miliknya
        $this->actingAs($this->pegawaiUser1)->get(route('pegawai.pengaduan.show', $tugasP1->id))->assertOk();
        $this->actingAs($this->pegawaiUser1)->post(route('pegawai.pengaduan.tanggapi', $tugasP1->id), [
            'isi' => 'Sudah kami proses dan periksa.',
            'status' => 'selesai',
        ])->assertRedirect();
        $this->assertSame('selesai', $tugasP1->fresh()->status);

        // Pegawai 1 ditolak 403 saat membuka atau menanggapi tugas Pegawai 2
        $this->actingAs($this->pegawaiUser1)->get(route('pegawai.pengaduan.show', $tugasP2->id))->assertForbidden();
        $this->actingAs($this->pegawaiUser1)->post(route('pegawai.pengaduan.tanggapi', $tugasP2->id), [
            'isi' => 'Coba tanggapi milik orang lain',
            'status' => 'selesai',
        ])->assertForbidden();

        // Input pengaduan langsung -> status awal 'baru', sumber 'langsung'
        $this->actingAs($this->pegawaiUser1)->post(route('pegawai.pengaduan.store'), [
            'nama_pelapor' => 'Pak Hendra',
            'no_hp_pelapor' => '081234561122',
            'kategori_id' => $this->kategori->id,
            'judul' => 'Kartu kepesertaan rusak',
            'deskripsi' => 'Peserta datang langsung meminta penerbitan ulang informasi kartu.',
        ])->assertRedirect(route('pegawai.pengaduan.create'));

        $this->assertDatabaseHas('pengaduan', [
            'nama_pelapor' => 'Pak Hendra',
            'sumber' => 'langsung',
            'status' => 'baru',
        ]);
    }

    public function test_pegawai_validasi_qr_pemanggilan_dan_antrean_langsung_terbatas_pada_loketnya(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-11 08:30:00'));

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

        $antreanA = Antrean::create([
            'nomor_antrean' => 'A-001',
            'nomor_urut' => 1,
            'kode_qr' => 'QR-LAYANANA001',
            'jadwal_layanan_id' => $jadwalA->id,
            'jenis_layanan_id' => $this->layananA->id,
            'tanggal_kunjungan' => today()->toDateString(),
            'peserta_id' => $this->peserta->id,
            'sumber' => 'online',
            'status' => 'menunggu',
        ]);

        $antreanB = Antrean::create([
            'nomor_antrean' => 'B-001',
            'nomor_urut' => 1,
            'kode_qr' => 'QR-LAYANANB001',
            'jadwal_layanan_id' => $jadwalB->id,
            'jenis_layanan_id' => $this->layananB->id,
            'tanggal_kunjungan' => today()->toDateString(),
            'peserta_id' => $this->peserta->id,
            'sumber' => 'online',
            'status' => 'menunggu',
        ]);

        // Pegawai 1 (Loket 1 -> A) ditolak 403 saat mencoba validasi QR / panggil / input langsung untuk layanan B
        $this->actingAs($this->pegawaiUser1)->post(route('pegawai.antrean.validasi.proses'), [
            'kode_qr' => 'QR-LAYANANB001',
        ])->assertForbidden();

        $this->actingAs($this->pegawaiUser1)->post(route('pegawai.antrean.panggil', $antreanB->id))->assertForbidden();

        $this->actingAs($this->pegawaiUser1)->post(route('pegawai.antrean.store'), [
            'jadwal_layanan_id' => $jadwalB->id,
            'nama_pengunjung' => 'Pengunjung B',
            'no_hp_pengunjung' => '081200001122',
        ])->assertForbidden();

        // Pegawai 1 validasi QR A, panggil, mulai layani, selesaikan
        $this->actingAs($this->pegawaiUser1)->post(route('pegawai.antrean.validasi.proses'), [
            'kode_qr' => 'QR-LAYANANA001',
        ])->assertRedirect(route('pegawai.antrean.validasi'));
        $this->assertNotNull($antreanA->fresh()->divalidasi_at);

        $this->actingAs($this->pegawaiUser1)->post(route('pegawai.antrean.panggil', $antreanA->id))->assertRedirect();
        $this->actingAs($this->pegawaiUser1)->post(route('pegawai.antrean.mulai', $antreanA->id))->assertRedirect();
        $this->actingAs($this->pegawaiUser1)->post(route('pegawai.antrean.selesai', $antreanA->id))->assertRedirect();
        $this->assertSame('selesai', $antreanA->fresh()->status);

        // Pegawai 1 input antrean langsung untuk A -> sisa kuota 1 terpakai (2/2)
        $this->actingAs($this->pegawaiUser1)->post(route('pegawai.antrean.store'), [
            'jadwal_layanan_id' => $jadwalA->id,
            'nama_pengunjung' => 'Pengunjung Langsung A',
            'no_hp_pengunjung' => '081200003344',
        ])->assertRedirect(route('pegawai.antrean.create'));

        // Kuota A penuh -> antrean langsung berikutnya ditolak
        $this->actingAs($this->pegawaiUser1)->post(route('pegawai.antrean.store'), [
            'jadwal_layanan_id' => $jadwalA->id,
            'nama_pengunjung' => 'Pengunjung Penuh',
            'no_hp_pengunjung' => '081200005566',
        ])->assertSessionHasErrors('jadwal_layanan_id');

        Carbon::setTestNow();
    }
}
