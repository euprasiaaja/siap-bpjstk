<?php

namespace Tests\Feature;

use App\Models\Pegawai;
use App\Models\Peserta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_mengarahkan_berdasarkan_role(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
        ]);

        $pegawaiUser = User::create([
            'name' => 'Pegawai Test',
            'email' => 'pegawai@test.local',
            'password' => 'password123',
            'role' => User::ROLE_PEGAWAI,
        ]);
        Pegawai::create(['user_id' => $pegawaiUser->id, 'nip' => '199001010001']);

        $pesertaUser = User::create([
            'name' => 'Peserta Test',
            'email' => 'peserta@test.local',
            'password' => 'password123',
            'role' => User::ROLE_PESERTA,
        ]);
        Peserta::create([
            'user_id' => $pesertaUser->id,
            'nik' => '1271000000000001',
            'no_hp' => '081234567890',
        ]);

        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($pegawaiUser)->get('/dashboard')->assertRedirect(route('pegawai.dashboard'));
        $this->actingAs($pesertaUser)->get('/dashboard')->assertRedirect(route('peserta.dashboard'));

        $this->actingAs($pesertaUser)->get(route('peserta.dashboard'))
            ->assertOk()
            ->assertSee('Aktivitas Terbaru')
            ->assertSee('Reservasi Antrean');
    }

    public function test_peserta_tidak_dapat_mengakses_dashboard_admin_atau_pegawai(): void
    {
        $pesertaUser = User::create([
            'name' => 'Peserta Test',
            'email' => 'peserta@test.local',
            'password' => 'password123',
            'role' => User::ROLE_PESERTA,
        ]);
        Peserta::create([
            'user_id' => $pesertaUser->id,
            'nik' => '1271000000000002',
            'no_hp' => '081234567891',
        ]);

        $this->actingAs($pesertaUser)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($pesertaUser)->get(route('pegawai.dashboard'))->assertForbidden();
    }

    public function test_akun_nonaktif_dikeluarkan_otomatis(): void
    {
        $nonaktif = User::create([
            'name' => 'Nonaktif',
            'email' => 'nonaktif@test.local',
            'password' => 'password123',
            'role' => User::ROLE_PESERTA,
            'is_active' => false,
        ]);

        $this->actingAs($nonaktif)
            ->get(route('peserta.dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_peserta_dapat_logout_dan_kembali_ke_landing_page(): void
    {
        $pesertaUser = User::create([
            'name' => 'Peserta Logout',
            'email' => 'logout.peserta@test.local',
            'password' => 'password123',
            'role' => User::ROLE_PESERTA,
        ]);
        Peserta::create([
            'user_id' => $pesertaUser->id,
            'nik' => '1271000000000099',
            'no_hp' => '081234567899',
        ]);

        // Dashboard peserta menampilkan tautan Beranda, tombol Keluar, sidebar sticky viewport, serta header no-store
        $dashboardRes = $this->actingAs($pesertaUser)
            ->get(route('peserta.dashboard'))
            ->assertOk()
            ->assertSee('Beranda')
            ->assertSee('Keluar')
            ->assertSee('lg:sticky lg:top-0 lg:h-screen', false);

        $this->assertStringContainsString('no-store', (string) $dashboardRes->headers->get('Cache-Control'));

        // POST /logout mengakhiri sesi dan mengarahkan kembali ke landing page (/)
        $this->actingAs($pesertaUser)
            ->post(route('logout'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('status', 'Anda telah keluar.');

        $this->assertGuest();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Anda telah keluar.');

        // Akses GET /logout juga diarahkan dengan aman ke landing page
        $this->get('/logout')->assertRedirect(route('home'));
    }

    public function test_logout_tanpa_sesi_atau_token_kedaluwarsa_tidak_menampilkan_419(): void
    {
        $this->post('/logout')->assertRedirect(route('home'));

        $this->withMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
            ->post('/logout', ['_token' => 'token-usang'])
            ->assertRedirect(route('home'));
    }
}
