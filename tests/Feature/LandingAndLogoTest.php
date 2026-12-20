<?php

namespace Tests\Feature;

use App\Models\JadwalLayanan;
use App\Models\JenisLayanan;
use App\Models\KategoriPengaduan;
use App\Models\Pegawai;
use App\Models\Pengaduan;
use App\Models\Peserta;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingAndLogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_utama_dan_portal_publik_dapat_dibuka(): void
    {
        $res = $this->get('/');

        $res->assertOk()
            ->assertSee('Lewati ke konten')
            ->assertSee('Situs Resmi BPJS Ketenagakerjaan')
            ->assertSee('Selamat Datang di')
            ->assertSee('SIAP BPJSTK')
            ->assertSee('Reservasi Antrean')
            ->assertSee('Buat Pengaduan')
            ->assertSee('Akses Cepat Layanan Portal')
            ->assertSee('Jenis Layanan Aktif')
            ->assertSee('Sesi Antrean Tersedia Hari Ini')
            ->assertSee('Total Pengaduan Selesai')
            ->assertSee('Alur Pelayanan Portal')
            ->assertSee('Jam Kerja Pelayanan')
            ->assertSee('Kantor dan Ruang Pelayanan')
            ->assertSee('Ruang Pelayanan Terpadu')
            ->assertSee('customer service')
            ->assertSee('Lokasi dan Informasi Kantor')
            ->assertSee('Peta lokasi BPJS Ketenagakerjaan Cabang Medan Kota')
            ->assertSee('output=embed')
            ->assertSee('Pertanyaan yang Sering Diajukan')
            ->assertSee('Aksesibilitas')
            ->assertSee('images/bpjs-ketenagakerjaan-logo.png')
            ->assertSee('images/kantor/gedung-medan-kota.jpg')
            ->assertSee('images/kantor/ruang-pelayanan.jpg')
            ->assertSee('lg:min-h-[calc(100vh-4.125rem)]', false)
            ->assertDontSee('border-b border-white/10 bg-brand-blue-dark', false)
            ->assertDontSee('max-w-7xl', false)
            ->assertDontSee('Area Customer Service')
            ->assertDontSee('Area Ruang Tunggu Tambahan')
            ->assertDontSee('Foto segera ditambahkan')
            ->assertDontSee('Sistem ini dikembangkan untuk keperluan Kerja Praktik dan bukan situs resmi BPJS Ketenagakerjaan');

        foreach (['/tentang', '/program', '/pengumuman', '/kontak'] as $rutePortal) {
            $this->get($rutePortal)
                ->assertOk()
                ->assertDontSee('Sistem ini dikembangkan untuk keperluan Kerja Praktik dan bukan situs resmi BPJS Ketenagakerjaan');
        }
    }

    public function test_data_todo_dan_kotak_cek_tiket_publik_tidak_dirender(): void
    {
        $pesertaUser = User::create([
            'name' => 'Rahasia Peserta',
            'email' => 'rahasia@siap.test',
            'password' => 'password123',
            'role' => User::ROLE_PESERTA,
        ]);
        $peserta = Peserta::create([
            'user_id' => $pesertaUser->id,
            'nik' => '1271000000009876',
            'no_hp' => '081234569876',
        ]);
        $kategori = KategoriPengaduan::create(['nama' => 'JHT']);

        Pengaduan::create([
            'nomor_tiket' => 'PGD-20261216-001',
            'peserta_id' => $peserta->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Uji Privasi Portal',
            'deskripsi' => 'Isi rahasia pengaduan peserta.',
            'status' => 'selesai',
            'dibuat_oleh' => $pesertaUser->id,
        ]);

        $layanan = JenisLayanan::create([
            'kode' => 'A',
            'nama' => 'Klaim JHT',
            'durasi_menit' => 15,
            'is_active' => true,
        ]);
        JadwalLayanan::create([
            'jenis_layanan_id' => $layanan->id,
            'tanggal' => today(),
            'nama_sesi' => 'Sesi Pagi',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '23:59:00',
            'kuota' => 10,
            'is_active' => true,
        ]);

        $res = $this->get('/');

        $res->assertOk()
            ->assertDontSee('TODO')
            ->assertDontSee('Cek Status Tiket')
            ->assertDontSee('hero-cek-form')
            ->assertDontSee('cek-tiket')
            ->assertDontSee('Contact Center')
            ->assertDontSee('PGD-20261216-001')
            ->assertDontSee('Rahasia Peserta')
            ->assertDontSee('1271000000009876')
            ->assertDontSee('Pengumuman Layanan')
            ->assertDontSee('id="program"', false);

        foreach (['/tentang', '/program', '/pengumuman', '/kontak'] as $rutePortal) {
            $this->get($rutePortal)
                ->assertOk()
                ->assertDontSee('TODO');
        }

        $this->get('/cek-tiket')->assertNotFound();
    }

    public function test_hari_ini_ditandai_benar_dan_status_buka_tutup_sesuai_asia_jakarta(): void
    {
        try {
            // Senin 10:00 WIB -> Hari Ini: Senin, Status: Buka
            Carbon::setTestNow(Carbon::create(2026, 12, 14, 10, 0, 0, 'Asia/Jakarta'));
            $seninBuka = $this->get('/');
            $seninBuka->assertOk()
                ->assertSee('Status Sekarang (10:00 WIB): Buka')
                ->assertSee('data-hari-ini="true"', false);

            $kontenSeninBuka = $seninBuka->getContent();
            $this->assertMatchesRegularExpression('/data-hari-ini="true".*?Senin.*?Hari Ini.*?Buka/s', $kontenSeninBuka);

            // Senin 19:30 WIB -> Hari Ini: Senin, Status: Tutup
            Carbon::setTestNow(Carbon::create(2026, 12, 14, 19, 30, 0, 'Asia/Jakarta'));
            $seninTutup = $this->get('/');
            $seninTutup->assertOk()
                ->assertSee('Status Sekarang (19:30 WIB): Tutup');

            $kontenSeninTutup = $seninTutup->getContent();
            $this->assertMatchesRegularExpression('/data-hari-ini="true".*?Senin.*?Hari Ini.*?Tutup/s', $kontenSeninTutup);

            // Sabtu 10:00 WIB -> Hari Ini: Sabtu, Status: Tutup
            Carbon::setTestNow(Carbon::create(2026, 12, 19, 10, 0, 0, 'Asia/Jakarta'));
            $sabtu = $this->get('/');
            $sabtu->assertOk()
                ->assertSee('Status Sekarang (10:00 WIB): Tutup');

            $kontenSabtu = $sabtu->getContent();
            $this->assertMatchesRegularExpression('/data-hari-ini="true".*?Sabtu.*?Hari Ini.*?Tutup/s', $kontenSabtu);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_logo_dan_foto_kantor_tampil_konsisten_pada_auth_dan_semua_dashboard(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('brightness-0 invert', false)
            ->assertDontSee('rounded-lg bg-white px-2 py-1', false);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('images/bpjs-ketenagakerjaan-logo.png')
            ->assertDontSee('rounded-lg bg-white px-1.5 py-1', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('images/bpjs-ketenagakerjaan-logo.png')
            ->assertDontSee('rounded-lg bg-white px-1.5 py-1', false);

        $admin = User::create([
            'name' => 'Admin Logo',
            'email' => 'admin.logo@siap.test',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
        ]);

        $pegUser = User::create([
            'name' => 'Pegawai Logo',
            'email' => 'peg.logo@siap.test',
            'password' => 'password123',
            'role' => User::ROLE_PEGAWAI,
        ]);
        Pegawai::create(['user_id' => $pegUser->id, 'nip' => '19909988']);

        $pesertaUser = User::create([
            'name' => 'Peserta Logo',
            'email' => 'peserta.logo@siap.test',
            'password' => 'password123',
            'role' => User::ROLE_PESERTA,
        ]);
        Peserta::create([
            'user_id' => $pesertaUser->id,
            'nik' => '1271000000008899',
            'no_hp' => '081234568899',
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('images/bpjs-ketenagakerjaan-logo.png')
            ->assertDontSee('rounded-lg bg-white px-2 py-1', false)
            ->assertSee('images/kantor/gedung-medan-kota.jpg')
            ->assertSee('images/kantor/ruang-pelayanan.jpg');

        $this->actingAs($pegUser)->get(route('pegawai.dashboard'))
            ->assertOk()
            ->assertSee('images/bpjs-ketenagakerjaan-logo.png')
            ->assertDontSee('rounded-lg bg-white px-2 py-1', false)
            ->assertSee('images/kantor/gedung-medan-kota.jpg')
            ->assertSee('images/kantor/ruang-pelayanan.jpg');

        $this->actingAs($pesertaUser)->get(route('peserta.dashboard'))
            ->assertOk()
            ->assertSee('images/bpjs-ketenagakerjaan-logo.png')
            ->assertDontSee('rounded-lg bg-white px-2 py-1', false)
            ->assertSee('images/kantor/gedung-medan-kota.jpg')
            ->assertSee('images/kantor/ruang-pelayanan.jpg');

        $this->actingAs($pesertaUser)->get(route('peserta.profil.edit'))->assertOk()->assertSee('images/bpjs-ketenagakerjaan-logo.png');
    }
}
