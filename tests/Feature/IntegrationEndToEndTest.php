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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class IntegrationEndToEndTest extends TestCase
{
    use RefreshDatabase;

    public function test_header_keamanan_dan_registrasi_peserta_memaksa_role_peserta(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Percobaan menyuntikkan role 'admin' saat registrasi harus diabaikan
        $this->post(route('register.store'), [
            'name' => 'Peserta Baru',
            'email' => 'baru@siap.test',
            'nik' => '1271000000001234',
            'no_hp' => '081234567890',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'role' => 'admin',
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'baru@siap.test')->firstOrFail();
        $this->assertSame(User::ROLE_PESERTA, $user->role);
        $this->assertTrue($user->is_active);
    }

    public function test_siklus_lengkap_pengaduan_dan_antrean_lintas_role(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-10 08:15:00'));
        Storage::fake('local');

        Pengaturan::simpan('maks_lampiran', '3');
        Pengaturan::simpan('maks_ukuran_lampiran_kb', '2048');
        Pengaturan::simpan('batas_pembatalan_jam', '2');
        Pengaturan::simpan('maks_reservasi_aktif_per_hari', '1');
        Pengaturan::simpan('jarak_pesan_antrean_hari', '14');
        Pengaturan::simpan('toleransi_terlambat_menit', '15');

        $admin = User::create([
            'name' => 'Admin E2E',
            'email' => 'admin.e2e@siap.test',
            'password' => 'Password123',
            'role' => User::ROLE_ADMIN,
        ]);

        $layanan = JenisLayanan::create(['kode' => 'A', 'nama' => 'Pendaftaran', 'durasi_menit' => 15]);
        $loket = Loket::create(['nama' => 'Loket 1']);
        $loket->jenisLayanan()->attach($layanan->id);

        $pegawaiUser = User::create([
            'name' => 'Pegawai E2E',
            'email' => 'peg.e2e@siap.test',
            'password' => 'Password123',
            'role' => User::ROLE_PEGAWAI,
        ]);
        $pegawai = Pegawai::create(['user_id' => $pegawaiUser->id, 'nip' => '19991122', 'loket_id' => $loket->id]);

        $pesertaUser = User::create([
            'name' => 'Peserta E2E',
            'email' => 'peserta.e2e@siap.test',
            'password' => 'Password123',
            'role' => User::ROLE_PESERTA,
        ]);
        Peserta::create(['user_id' => $pesertaUser->id, 'nik' => '1271000000004321', 'no_hp' => '081234564321']);

        $pesertaLainUser = User::create([
            'name' => 'Peserta Lain',
            'email' => 'lain.e2e@siap.test',
            'password' => 'Password123',
            'role' => User::ROLE_PESERTA,
        ]);
        Peserta::create(['user_id' => $pesertaLainUser->id, 'nik' => '1271000000009999', 'no_hp' => '081234569999']);

        $kategori = KategoriPengaduan::create(['nama' => 'JHT']);

        // 1. Peserta ajukan pengaduan dengan lampiran PDF privat
        $file = UploadedFile::fake()->create('bukti_kepesertaan.pdf', 120, 'application/pdf');
        $this->actingAs($pesertaUser)->post(route('peserta.pengaduan.store'), [
            'kategori_id' => $kategori->id,
            'judul' => 'Klaim JHT Belum Cair',
            'deskripsi' => 'Sudah mengajukan berkas klaim JHT namun belum ada pembaruan status.',
            'lampiran' => [$file],
        ])->assertRedirect();

        $pengaduan = Pengaduan::firstOrFail();
        $lampiran = $pengaduan->lampiran()->firstOrFail();
        Storage::disk('local')->assertExists($lampiran->path);

        // Peserta lain ditolak 404 saat mengakses pengaduan atau lampiran
        $this->actingAs($pesertaLainUser)->get(route('peserta.pengaduan.show', $pengaduan->id))->assertNotFound();
        $this->actingAs($pesertaLainUser)->get(route('peserta.pengaduan.lampiran', [$pengaduan->id, $lampiran->id]))->assertNotFound();

        // 2. Admin verifikasi & tugaskan ke Pegawai
        $this->actingAs($admin)->post(route('admin.pengaduan.tugaskan', $pengaduan->id), [
            'pegawai_id' => $pegawai->id,
            'catatan' => 'Segera proses',
        ])->assertRedirect();
        $this->assertSame('diproses', $pengaduan->fresh()->status);

        // 3. Pegawai unduh lampiran & minta konfirmasi peserta (menunggu_peserta)
        $this->actingAs($pegawaiUser)->get(route('pegawai.pengaduan.lampiran', [$pengaduan->id, $lampiran->id]))->assertOk();
        $this->actingAs($pegawaiUser)->post(route('pegawai.pengaduan.tanggapi', $pengaduan->id), [
            'isi' => 'Mohon konfirmasi nomor rekening aktif Anda.',
            'status' => 'menunggu_peserta',
        ])->assertRedirect();

        // 4. Peserta membalas -> kembali diproses
        $this->actingAs($pesertaUser)->post(route('peserta.pengaduan.balas', $pengaduan->id), [
            'isi' => 'Nomor rekening sudah sesuai di profil.',
        ])->assertRedirect();
        $this->assertSame('diproses', $pengaduan->fresh()->status);

        // 5. Pegawai selesaikan & peserta memberi nilai serta melacak tiket
        $this->actingAs($pegawaiUser)->post(route('pegawai.pengaduan.tanggapi', $pengaduan->id), [
            'isi' => 'Pencairan JHT sudah disetujui dan dijadwalkan.',
            'status' => 'selesai',
        ])->assertRedirect();

        $this->actingAs($pesertaUser)->post(route('peserta.pengaduan.nilai', $pengaduan->id), [
            'rating' => 5,
            'komentar' => 'Sangat membantu.',
        ])->assertRedirect();

        $this->actingAs($pesertaUser)->get(route('peserta.pengaduan.lacak', ['nomor' => $pengaduan->nomor_tiket]))
            ->assertOk()
            ->assertSee($pengaduan->nomor_tiket)
            ->assertSee('Selesai');

        // 6. Admin atur hari operasional + template + generate jadwal hari ini (2026-12-10 = Kamis)
        JadwalOperasional::create(['hari_ke' => 4, 'nama_hari' => 'Kamis', 'is_operasional' => true, 'is_jumat' => false]);
        $this->actingAs($admin)->post(route('admin.jadwal.template.store'), [
            'tipe_hari' => TemplateSesiJadwal::TIPE_REGULER,
            'nama_sesi' => 'Sesi Pagi E2E',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
            'kuota_default' => 5,
        ])->assertRedirect();

        $this->actingAs($admin)->post(route('admin.jadwal.generate'), [
            'jenis_layanan_id' => (string) $layanan->id,
            'tanggal_mulai' => today()->toDateString(),
            'tanggal_selesai' => today()->toDateString(),
        ])->assertRedirect();

        $jadwal = JadwalLayanan::firstOrFail();

        // 7. Peserta reservasi antrean -> Pegawai validasi QR, panggil, layani, selesaikan -> Peserta nilai
        $this->actingAs($pesertaUser)->post(route('peserta.antrean.store'), [
            'jenis_layanan_id' => $layanan->id,
            'tanggal_kunjungan' => today()->toDateString(),
            'jadwal_layanan_id' => $jadwal->id,
        ])->assertRedirect();

        $antrean = Antrean::firstOrFail();

        $this->actingAs($pegawaiUser)->post(route('pegawai.antrean.validasi.proses'), ['kode_qr' => $antrean->kode_qr])->assertRedirect();
        $this->actingAs($pegawaiUser)->post(route('pegawai.antrean.panggil', $antrean->id))->assertRedirect();
        $this->actingAs($pegawaiUser)->post(route('pegawai.antrean.mulai', $antrean->id))->assertRedirect();
        $this->actingAs($pegawaiUser)->post(route('pegawai.antrean.selesai', $antrean->id))->assertRedirect();

        $this->actingAs($pesertaUser)->post(route('peserta.antrean.nilai', $antrean->id), [
            'rating' => 5,
            'komentar' => 'Antrean tertib.',
        ])->assertRedirect();

        // 8. Admin ekspor laporan PDF & Excel mencakup hasil pengaduan & antrean
        $this->actingAs($admin)->get(route('admin.laporan.pdf'))->assertOk();
        $this->actingAs($admin)->get(route('admin.laporan.excel'))->assertOk();

        Carbon::setTestNow();
    }
}
