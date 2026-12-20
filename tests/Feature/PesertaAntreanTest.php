<?php

namespace Tests\Feature;

use App\Models\Antrean;
use App\Models\JadwalLayanan;
use App\Models\JenisLayanan;
use App\Models\Notifikasi;
use App\Models\Pengaturan;
use App\Models\Peserta;
use App\Models\RiwayatAntrean;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PesertaAntreanTest extends TestCase
{
    use RefreshDatabase;

    private User $userA;
    private Peserta $pesertaA;
    private User $userB;
    private Peserta $pesertaB;
    private JenisLayanan $layanan;

    protected function setUp(): void
    {
        parent::setUp();

        Pengaturan::simpan('batas_pembatalan_jam', '2');
        Pengaturan::simpan('maks_reservasi_aktif_per_hari', '1');
        Pengaturan::simpan('jarak_pesan_antrean_hari', '14');
        Pengaturan::simpan('toleransi_terlambat_menit', '15');

        $this->userA = User::create([
            'name' => 'Peserta Satu',
            'email' => 'peserta1@test.local',
            'password' => 'password123',
            'role' => User::ROLE_PESERTA,
        ]);
        $this->pesertaA = Peserta::create([
            'user_id' => $this->userA->id,
            'nik' => '1271000000000011',
            'no_hp' => '081234560011',
        ]);

        $this->userB = User::create([
            'name' => 'Peserta Dua',
            'email' => 'peserta2@test.local',
            'password' => 'password123',
            'role' => User::ROLE_PESERTA,
        ]);
        $this->pesertaB = Peserta::create([
            'user_id' => $this->userB->id,
            'nik' => '1271000000000012',
            'no_hp' => '081234560012',
        ]);

        $this->layanan = JenisLayanan::create([
            'kode' => 'A',
            'nama' => 'Pendaftaran dan Kepesertaan',
            'durasi_menit' => 15,
            'is_active' => true,
        ]);
    }

    public function test_peserta_dapat_membuat_reservasi_antrean_dan_melihat_qr(): void
    {
        $besok = today()->addDay();
        $jadwal = JadwalLayanan::create([
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal' => $besok->toDateString(),
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'kuota' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($this->userA)
            ->get(route('peserta.antrean.jadwal', [
                'jenis_layanan_id' => $this->layanan->id,
                'tanggal' => $besok->toDateString(),
            ]))
            ->assertOk()
            ->assertJsonPath('jadwal.0.sisa_kuota', 5)
            ->assertJsonPath('jadwal.0.tersedia', true);

        $res = $this->actingAs($this->userA)->post(route('peserta.antrean.store'), [
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal_kunjungan' => $besok->toDateString(),
            'jadwal_layanan_id' => $jadwal->id,
            'catatan' => 'Pendaftaran peserta baru',
        ]);

        $antrean = Antrean::firstOrFail();
        $res->assertRedirect(route('peserta.antrean.show', $antrean->id));

        $this->assertSame('A-001', $antrean->nomor_antrean);
        $this->assertSame(1, $antrean->nomor_urut);
        $this->assertSame('menunggu', $antrean->status);
        $this->assertSame('08:00:00', $antrean->estimasi_waktu);
        $this->assertNotEmpty($antrean->kode_qr);

        $this->assertDatabaseHas(RiwayatAntrean::class, [
            'antrean_id' => $antrean->id,
            'status_baru' => 'menunggu',
        ]);
        $this->assertDatabaseHas(Notifikasi::class, [
            'user_id' => $this->userA->id,
            'tipe' => 'antrean',
        ]);

        $this->actingAs($this->userA)
            ->get(route('peserta.antrean.show', $antrean->id))
            ->assertOk()
            ->assertSee('A-001')
            ->assertSee('<svg', false)
            ->assertSee('bukan merupakan waktu pelayanan yang dijamin');

        $this->actingAs($this->userA)
            ->get(route('peserta.antrean.qr', $antrean->id))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml');
    }

    public function test_reservasi_ditolak_jika_kuota_penuh(): void
    {
        $besok = today()->addDay();
        $jadwal = JadwalLayanan::create([
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal' => $besok->toDateString(),
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'kuota' => 1,
            'is_active' => true,
        ]);

        // Peserta A mengambil satu-satunya kuota
        $this->actingAs($this->userA)->post(route('peserta.antrean.store'), [
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal_kunjungan' => $besok->toDateString(),
            'jadwal_layanan_id' => $jadwal->id,
        ])->assertRedirect();

        // Peserta B mencoba mengambil jadwal yang sudah penuh
        $this->actingAs($this->userB)->post(route('peserta.antrean.store'), [
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal_kunjungan' => $besok->toDateString(),
            'jadwal_layanan_id' => $jadwal->id,
        ])->assertSessionHasErrors('jadwal_layanan_id');

        $this->assertSame(1, Antrean::count());
    }

    public function test_maksimal_satu_reservasi_aktif_per_hari_per_peserta(): void
    {
        $besok = today()->addDay();
        $jadwal1 = JadwalLayanan::create([
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal' => $besok->toDateString(),
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'kuota' => 5,
            'is_active' => true,
        ]);
        $jadwal2 = JadwalLayanan::create([
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal' => $besok->toDateString(),
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '12:00:00',
            'kuota' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($this->userA)->post(route('peserta.antrean.store'), [
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal_kunjungan' => $besok->toDateString(),
            'jadwal_layanan_id' => $jadwal1->id,
        ])->assertRedirect();

        $this->actingAs($this->userA)->post(route('peserta.antrean.store'), [
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal_kunjungan' => $besok->toDateString(),
            'jadwal_layanan_id' => $jadwal2->id,
        ])->assertSessionHasErrors('jadwal_layanan_id');

        $this->assertSame(1, Antrean::where('peserta_id', $this->pesertaA->id)->count());
    }

    public function test_peserta_tidak_dapat_mengakses_antrean_peserta_lain(): void
    {
        $besok = today()->addDay();
        $jadwal = JadwalLayanan::create([
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal' => $besok->toDateString(),
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'kuota' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($this->userA)->post(route('peserta.antrean.store'), [
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal_kunjungan' => $besok->toDateString(),
            'jadwal_layanan_id' => $jadwal->id,
        ]);

        $antrean = Antrean::firstOrFail();

        $this->actingAs($this->userB)->get(route('peserta.antrean.show', $antrean->id))->assertNotFound();
        $this->actingAs($this->userB)->get(route('peserta.antrean.qr', $antrean->id))->assertNotFound();
        $this->actingAs($this->userB)->post(route('peserta.antrean.batal', $antrean->id))->assertNotFound();
    }

    public function test_pembatalan_mengembalikan_kuota_dan_menghormati_batas_jam(): void
    {
        $lusa = today()->addDays(2);
        $jadwal = JadwalLayanan::create([
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal' => $lusa->toDateString(),
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'kuota' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($this->userA)->post(route('peserta.antrean.store'), [
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal_kunjungan' => $lusa->toDateString(),
            'jadwal_layanan_id' => $jadwal->id,
        ]);
        $antrean = Antrean::firstOrFail();

        // Pembatalan > 2 jam sebelum jadwal berhasil
        $this->actingAs($this->userA)
            ->post(route('peserta.antrean.batal', $antrean->id), ['alasan' => 'Berhalangan hadir'])
            ->assertRedirect(route('peserta.antrean.show', $antrean->id));

        $this->assertSame('dibatalkan', $antrean->fresh()->status);
        $this->assertSame(1, $jadwal->fresh()->sisaKuota());

        // Peserta B bisa memesan kembali slot yang baru kosong, nomor urut lanjut ke A-002
        $this->actingAs($this->userB)->post(route('peserta.antrean.store'), [
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal_kunjungan' => $lusa->toDateString(),
            'jadwal_layanan_id' => $jadwal->id,
        ])->assertRedirect();

        $antreanB = Antrean::where('peserta_id', $this->pesertaB->id)->firstOrFail();
        $this->assertSame('A-002', $antreanB->nomor_antrean);

        // Travel ke 30 menit sebelum jadwal -> pembatalan ditolak
        Carbon::setTestNow(Carbon::parse($lusa->toDateString().' 07:30:00'));

        $this->actingAs($this->userB)
            ->post(route('peserta.antrean.batal', $antreanB->id))
            ->assertSessionHasErrors('alasan');

        Carbon::setTestNow();
    }

    public function test_peserta_dapat_memberi_penilaian_setelah_antrean_selesai(): void
    {
        $hariIni = today();
        $jadwal = JadwalLayanan::create([
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal' => $hariIni->toDateString(),
            'jam_mulai' => '22:00:00',
            'jam_selesai' => '23:59:00',
            'kuota' => 5,
            'is_active' => true,
        ]);

        $antrean = Antrean::create([
            'nomor_antrean' => 'A-001',
            'nomor_urut' => 1,
            'kode_qr' => 'QR-TESTPENILAIAN123',
            'jadwal_layanan_id' => $jadwal->id,
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal_kunjungan' => $hariIni->toDateString(),
            'peserta_id' => $this->pesertaA->id,
            'sumber' => 'online',
            'dibuat_oleh' => $this->userA->id,
            'status' => 'selesai',
            'selesai_at' => now(),
        ]);

        $this->actingAs($this->userA)
            ->post(route('peserta.antrean.nilai', $antrean->id), [
                'rating' => 5,
                'komentar' => 'Pelayanan cepat dan ramah.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('penilaian', [
            'antrean_id' => $antrean->id,
            'peserta_id' => $this->pesertaA->id,
            'rating' => 5,
        ]);
    }

    public function test_halaman_daftar_riwayat_dan_form_reservasi_dapat_dibuka_serta_menolak_jadwal_tidak_cocok(): void
    {
        $besok = today()->addDay();
        $layananLain = JenisLayanan::create([
            'kode' => 'B',
            'nama' => 'Klaim Jaminan',
            'durasi_menit' => 20,
            'is_active' => true,
        ]);
        $jadwal = JadwalLayanan::create([
            'jenis_layanan_id' => $this->layanan->id,
            'tanggal' => $besok->toDateString(),
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'kuota' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($this->userA)->get(route('peserta.antrean.index'))->assertOk()->assertSee('Antrean Online');
        $this->actingAs($this->userA)->get(route('peserta.antrean.riwayat'))->assertOk()->assertSee('Riwayat Antrean');
        $this->actingAs($this->userA)->get(route('peserta.antrean.create'))->assertOk()->assertSee('Reservasi Antrean Online');

        // Mengirim jadwal milik layanan A dengan jenis_layanan_id B harus ditolak
        $this->actingAs($this->userA)->post(route('peserta.antrean.store'), [
            'jenis_layanan_id' => $layananLain->id,
            'tanggal_kunjungan' => $besok->toDateString(),
            'jadwal_layanan_id' => $jadwal->id,
        ])->assertSessionHasErrors('jadwal_layanan_id');
    }
}
