<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_dapat_login_dengan_akun_aktif(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('UjiPortal#2026'),
            'role' => 'mahasiswa',
            'status' => 'active',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'UjiPortal#2026',
        ]);

        $response->assertRedirect('/mahasiswa/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_salah_memakai_pesan_umum(): void
    {
        $response = $this->post('/login', [
            'email' => 'tidak.ada@portal.test',
            'password' => 'UjiPortal#2026',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertSame(
            'Email atau password salah.',
            session('errors')->first('email')
        );
    }

    public function test_login_dibatasi_setelah_lima_kegagalan(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'mhs2@portal.test',
                'password' => 'Salah#001',
            ]);
        }

        $response = $this->post('/login', [
            'email' => 'mhs2@portal.test',
            'password' => 'UjiPortal#2026',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertSame(
            'Terlalu banyak percobaan. Silakan coba lagi nanti.',
            session('errors')->first('email')
        );

        RateLimiter::clear('login:' . sha1('mhs2@portal.test|' . '127.0.0.1'));
    }

    public function test_registrasi_mahasiswa_menyimpan_persetujuan(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi.uji1@portal.test',
            'password' => 'UjiPortal#2026',
            'password_confirmation' => 'UjiPortal#2026',
            'role' => 'mahasiswa',
            'consent' => '1',
        ]);

        $response->assertRedirect('/mahasiswa/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'budi.uji1@portal.test',
            'role' => 'mahasiswa',
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('consents', [
            'purpose' => 'berbagi_cv_ke_mitra',
            'version' => 'v1',
        ]);
    }

    public function test_registrasi_hr_membuat_akun_pending_dan_perusahaan(): void
    {
        $response = $this->post('/register', [
            'name' => 'Sari Dewi',
            'email' => 'hr.uji1@portal.test',
            'password' => 'UjiPortal#2026',
            'password_confirmation' => 'UjiPortal#2026',
            'role' => 'hr',
            'company_name' => 'PT Uji Mitra',
            'consent' => '1',
        ]);

        $response->assertRedirect('/hr/pending-verification');
        $this->assertDatabaseHas('users', [
            'email' => 'hr.uji1@portal.test',
            'role' => 'hr',
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('companies', [
            'name' => 'PT Uji Mitra',
            'verification_status' => 'pending',
        ]);
    }

    public function test_pending_hr_hanya_melihat_halaman_menunggu_verifikasi(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('UjiPortal#2026'),
            'role' => 'hr',
            'status' => 'pending',
        ]);

        $this->actingAs($user);

        $this->get('/hr/dashboard')->assertRedirect('/hr/pending-verification');
        $this->get('/hr/pending-verification')->assertOk();
    }

    public function test_peran_salah_mendapat_403(): void
    {
        $user = User::factory()->create([
            'role' => 'mahasiswa',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_suspended_ditolak_saat_login(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('UjiPortal#2026'),
            'role' => 'mahasiswa',
            'status' => 'suspended',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'UjiPortal#2026',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_ganti_password_menguji_password_lama(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('UjiPortal#2026'),
            'role' => 'mahasiswa',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'UjiPortal#2026',
            'password' => 'UjiPortal#2028',
            'password_confirmation' => 'UjiPortal#2028',
        ]);

        $response->assertSessionHas('status');
        $this->assertTrue(Hash::check('UjiPortal#2028', $user->fresh()->password));
    }

    public function test_reset_password_menerima_tautan_sekali_pakai(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('UjiPortal#2026'),
            'role' => 'mahasiswa',
            'status' => 'active',
        ]);
        $token = Password::broker()->createToken($user);

        $response = $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'UjiPortal#2027',
            'password_confirmation' => 'UjiPortal#2027',
        ]);

        $response->assertRedirect('/login');
        $this->assertTrue(Hash::check('UjiPortal#2027', $user->fresh()->password));

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'UjiPortal#2028',
            'password_confirmation' => 'UjiPortal#2028',
        ])->assertSessionHasErrors('email');
    }

    public function test_admin_diarahkan_setup_2fa_bila_wajib(): void
    {
        config(['auth.require_two_factor' => true]);

        $user = User::factory()->create([
            'password' => Hash::make('UjiPortal#2026'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'UjiPortal#2026',
        ]);

        $response->assertRedirect('/two-factor/setup');
        $this->get('/two-factor/setup')->assertOk();
    }
}
