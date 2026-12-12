<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationFlowTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'StrongPass#2026';

    public function test_login_register_and_home_pages_are_available(): void
    {
        $this->get('/')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_invalid_login_returns_validation_error_instead_of_server_error(): void
    {
        $this->from('/login')->post('/login', [
            'email' => 'tidak-ada@example.test',
            'password' => 'Salah#Password2026',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_active_student_can_login_and_session_id_is_regenerated(): void
    {
        $student = $this->createStudent();

        $this->get('/login')->assertOk();
        $sessionIdBeforeLogin = $this->app['session']->driver()->getId();

        $this->post('/login', [
            'email' => $student->email,
            'password' => self::PASSWORD,
        ])->assertRedirect(route('mahasiswa.dashboard'));

        $this->assertNotSame($sessionIdBeforeLogin, $this->app['session']->driver()->getId());
        $this->assertAuthenticatedAs($student);
        $this->get('/mahasiswa/dashboard')->assertOk();
    }

    public function test_guest_is_redirected_to_login_before_dashboard_middleware_returns(): void
    {
        $this->get('/mahasiswa/dashboard')->assertRedirect('/login');
    }

    public function test_non_student_and_suspended_users_cannot_login_to_student_portal(): void
    {
        $hr = User::factory()->create([
            'email' => 'hr@example.test',
            'password' => Hash::make(self::PASSWORD),
            'role' => 'hr',
            'status' => 'active',
        ]);
        $suspendedStudent = User::factory()->create([
            'email' => 'suspended@example.test',
            'password' => Hash::make(self::PASSWORD),
            'role' => 'mahasiswa',
            'status' => 'suspended',
        ]);

        $this->post('/login', ['email' => $hr->email, 'password' => self::PASSWORD])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $suspendedStudent->email, 'password' => self::PASSWORD])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($hr)->get('/mahasiswa/dashboard')->assertForbidden();
    }

    public function test_login_rate_limit_blocks_after_five_failed_attempts(): void
    {
        $email = 'student@example.test';
        $key = 'login:'.sha1($email.'|127.0.0.1');
        RateLimiter::clear($key);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', [
                'email' => $email,
                'password' => 'Salah#Password2026',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/login', [
            'email' => $email,
            'password' => self::PASSWORD,
        ])->assertSessionHasErrors('email')
            ->assertSessionHasErrors(['email' => 'Terlalu banyak percobaan masuk. Silakan coba lagi nanti.']);

        RateLimiter::clear($key);
    }

    public function test_logout_invalidates_authenticated_session(): void
    {
        $student = $this->createStudent();

        $this->actingAs($student)
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_student_registration_sets_role_and_status_server_side_and_hashes_password(): void
    {
        $this->from('/register')->post('/register', [
            'name' => 'Mahasiswa Uji',
            'email' => 'mahasiswa-baru@example.test',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
            'consent' => '1',
            'role' => 'admin',
            'status' => 'suspended',
        ])->assertRedirect(route('mahasiswa.dashboard'));

        $student = User::where('email', 'mahasiswa-baru@example.test')->firstOrFail();
        $this->assertSame('mahasiswa', $student->role);
        $this->assertSame('active', $student->status);
        $this->assertTrue(Hash::check(self::PASSWORD, $student->password));
        $this->assertAuthenticatedAs($student);
        $this->assertDatabaseHas('consents', [
            'user_id' => $student->id,
            'purpose' => 'berbagi_cv_ke_mitra',
            'version' => 'v1',
        ]);
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'existing@example.test']);

        $this->from('/register')->post('/register', [
            'name' => 'Mahasiswa Uji',
            'email' => 'existing@example.test',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
            'consent' => '1',
        ])->assertRedirect('/register')
            ->assertSessionHasErrors('email');
    }

    public function test_role_and_status_are_not_mass_assignable_on_user(): void
    {
        $user = User::create([
            'name' => 'Akun Uji',
            'email' => 'mass-assignment@example.test',
            'password' => self::PASSWORD,
            'role' => 'admin',
            'status' => 'suspended',
        ]);
        $user->refresh();

        $this->assertSame('mahasiswa', $user->role);
        $this->assertSame('active', $user->status);
    }

    private function createStudent(): User
    {
        return User::factory()->create([
            'password' => Hash::make(self::PASSWORD),
            'role' => 'mahasiswa',
            'status' => 'active',
        ]);
    }
}
