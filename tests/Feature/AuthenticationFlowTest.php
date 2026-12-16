<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Application;
use App\Models\JobPosting;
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
        $this->get('/login')->assertOk()
            ->assertDontSee('Pilih peran')
            ->assertSee('Daftar')
            ->assertDontSee('Daftar sebagai Mahasiswa');
        $this->get('/register')->assertOk()
            ->assertSee('Pilih peran')
            ->assertSee('Mahasiswa')
            ->assertSee('HR/Mitra')
            ->assertSee('data-register-role', false)
            ->assertSee('data-register-company', false)
            ->assertSee('data-register-hr-note', false)
            ->assertSee('name="company_name"', false)
            ->assertDontSee('<x-input', false)
            ->assertSee('hidden', false)
            ->assertDontSee('<option value="admin"', false);
    }

    public function test_invalid_login_returns_validation_error_instead_of_server_error(): void
    {
        $this->from('/login')->post('/login', [
            'email' => 'tidak-ada@example.test',
            'password' => 'Salah#Password2026',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak sesuai.']);

        $this->assertGuest();
    }

    public function test_wrong_password_for_existing_account_is_rejected(): void
    {
        $student = $this->createStudent();

        $this->from('/login')->post('/login', [
            'email' => $student->email,
            'password' => 'Salah#Password2026',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak sesuai.']);

        $this->assertGuest();
    }

    public function test_active_student_can_login_and_session_id_is_regenerated(): void
    {
        $student = $this->createStudent();

        $this->get('/login')->assertOk();
        $sessionIdBeforeLogin = $this->app['session']->driver()->getId();

        $this->post('/login', [
            'role' => 'admin',
            'email' => $student->email,
            'password' => self::PASSWORD,
        ])->assertRedirect(route('mahasiswa.dashboard'));

        $this->assertNotSame($sessionIdBeforeLogin, $this->app['session']->driver()->getId());
        $this->assertAuthenticatedAs($student);
        $this->get('/mahasiswa/dashboard')->assertOk();
    }

    public function test_active_hr_can_login_with_hr_role(): void
    {
        $hr = User::factory()->create([
            'email' => 'hr@example.test',
            'password' => Hash::make(self::PASSWORD),
            'role' => 'hr',
            'status' => 'active',
        ]);

        $this->post('/login', [
            'role' => 'mahasiswa',
            'email' => $hr->email,
            'password' => self::PASSWORD,
        ])->assertRedirect(route('hr.dashboard'));

        $this->assertAuthenticatedAs($hr);
    }

    public function test_active_admin_can_login_with_admin_role(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make(self::PASSWORD),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->post('/login', [
            'role' => 'hr',
            'email' => $admin->email,
            'password' => self::PASSWORD,
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_guest_is_redirected_to_login_before_dashboard_middleware_returns(): void
    {
        $this->get('/mahasiswa/dashboard')->assertRedirect('/login');
        $this->get(route('hr.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_active_users_cannot_access_routes_for_another_role(): void
    {
        $roleRoutes = [
            'admin' => ['admin.dashboard', 'admin.users.index'],
            'hr' => ['hr.dashboard', 'hr.perusahaan.edit'],
            'mahasiswa' => ['mahasiswa.dashboard', 'mahasiswa.profil.edit'],
        ];

        foreach (array_keys($roleRoutes) as $userRole) {
            $user = User::factory()->create([
                'role' => $userRole,
                'status' => 'active',
            ]);

            foreach ($roleRoutes as $routeRole => $routes) {
                if ($routeRole === $userRole) {
                    continue;
                }

                foreach ($routes as $routeName) {
                    $this->actingAs($user)
                        ->get(route($routeName))
                        ->assertForbidden();
                }
            }
        }
    }

    public function test_hr_cannot_access_jobs_or_applications_owned_by_another_company(): void
    {
        $owner = User::factory()->create(['role' => 'hr', 'status' => 'active']);
        $otherHr = User::factory()->create(['role' => 'hr', 'status' => 'active']);
        $ownerCompany = Company::create([
            'user_id' => $owner->id,
            'name' => 'Perusahaan Pemilik',
            'verification_status' => 'verified',
        ]);
        Company::create([
            'user_id' => $otherHr->id,
            'name' => 'Perusahaan Lain',
            'verification_status' => 'verified',
        ]);
        $job = JobPosting::create([
            'company_id' => $ownerCompany->id,
            'title' => 'Lowongan Milik Pemilik',
            'type' => 'magang',
            'location' => 'Surabaya',
            'description' => 'Deskripsi pengujian.',
            'status' => 'published',
        ]);
        $student = $this->createStudent();
        $application = Application::create([
            'job_id' => $job->id,
            'user_id' => $student->id,
            'status' => 'submitted',
        ]);

        $this->actingAs($otherHr)
            ->get(route('hr.lowongan.edit', $job))
            ->assertNotFound();
        $this->get(route('hr.pelamar.show', $application))->assertNotFound();
        $applicationBefore = [
            'job_id' => $application->job_id,
            'user_id' => $application->user_id,
            'cv_id' => $application->cv_id,
            'cover_note' => $application->cover_note,
            'status' => $application->status,
            'status_changed_by' => $application->status_changed_by,
            'status_changed_at' => $application->getRawOriginal('status_changed_at'),
        ];
        $response = $this->patch(route('hr.pelamar.status', $application), ['status' => 'reviewed']);
        $this->assertContains($response->getStatusCode(), [403, 404]);

        $application->refresh();
        $this->assertSame($applicationBefore, [
            'job_id' => $application->job_id,
            'user_id' => $application->user_id,
            'cv_id' => $application->cv_id,
            'cover_note' => $application->cover_note,
            'status' => $application->status,
            'status_changed_by' => $application->status_changed_by,
            'status_changed_at' => $application->getRawOriginal('status_changed_at'),
        ]);
    }

    public function test_private_responses_are_not_cached_after_logout(): void
    {
        $student = $this->createStudent();

        $response = $this->actingAs($student)->get(route('mahasiswa.dashboard'));
        $response->assertOk()
            ->assertHeader('Cache-Control', 'max-age=0, must-revalidate, no-store, private')
            ->assertHeader('Pragma', 'no-cache')
            ->assertHeader('Expires', '0');

        $response = $this->post('/logout');
        $response->assertRedirect('/login')
            ->assertHeader('Cache-Control', 'max-age=0, must-revalidate, no-store, private');
        $this->assertGuest();
    }

    public function test_intended_redirect_to_another_roles_dashboard_is_still_forbidden(): void
    {
        $hr = User::factory()->create([
            'email' => 'hr-intended@example.test',
            'password' => Hash::make(self::PASSWORD),
            'role' => 'hr',
            'status' => 'active',
        ]);

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->post('/login', [
            'email' => $hr->email,
            'password' => self::PASSWORD,
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_unknown_database_role_is_rejected_without_throwing_or_authenticating(): void
    {
        $user = User::factory()->create([
            'email' => 'legacy-role@example.test',
            'password' => Hash::make(self::PASSWORD),
            'role' => 'unknown-role',
            'status' => 'active',
        ]);

        $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => self::PASSWORD,
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_suspended_users_cannot_login_and_other_roles_are_forbidden(): void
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

        $this->post('/login', [
            'email' => $suspendedStudent->email,
            'password' => self::PASSWORD,
        ])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($hr)->get('/mahasiswa/dashboard')->assertForbidden();
    }

    public function test_login_rate_limit_blocks_after_five_failed_attempts(): void
    {
        $student = $this->createStudent();
        $key = 'login:'.sha1($student->email.'|127.0.0.1');
        RateLimiter::clear($key);

        try {
            $this->assertSame('active', $student->status);

            for ($attempt = 0; $attempt < 5; $attempt++) {
                $this->post('/login', [
                    'email' => $student->email,
                    'password' => 'Salah#Password2026',
                ])->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
            }

            $this->post('/login', [
                'email' => $student->email,
                'password' => 'Salah#Password2026',
            ])->assertSessionHasErrors([
                'email' => 'Terlalu banyak percobaan masuk. Silakan coba lagi nanti.',
            ]);

            $this->assertGuest();
        } finally {
            RateLimiter::clear($key);
        }
    }

    public function test_correct_password_is_rejected_during_login_rate_limit(): void
    {
        $student = $this->createStudent();
        $key = 'login:'.sha1($student->email.'|127.0.0.1');
        RateLimiter::clear($key);

        try {
            for ($attempt = 0; $attempt < 5; $attempt++) {
                $this->post('/login', [
                    'email' => $student->email,
                    'password' => 'Salah#Password2026',
                ])->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
            }

            $this->post('/login', [
                'email' => $student->email,
                'password' => self::PASSWORD,
            ])->assertSessionHasErrors([
                'email' => 'Terlalu banyak percobaan masuk. Silakan coba lagi nanti.',
            ]);

            $this->assertGuest();
        } finally {
            RateLimiter::clear($key);
        }
    }

    public function test_login_rate_limit_expires_after_fifteen_minutes(): void
    {
        $student = $this->createStudent();
        $key = 'login:'.sha1($student->email.'|127.0.0.1');
        RateLimiter::clear($key);

        try {
            for ($attempt = 0; $attempt < 5; $attempt++) {
                $this->post('/login', [
                    'email' => $student->email,
                    'password' => 'Incorrect#Pass2026',
                ])->assertSessionHasErrors('email');
            }

            $this->post('/login', [
                'email' => $student->email,
                'password' => self::PASSWORD,
            ])->assertSessionHasErrors('email');

            $this->travel(16)->minutes();
            $this->post('/login', [
                'email' => $student->email,
                'password' => self::PASSWORD,
            ])->assertRedirect(route('mahasiswa.dashboard'));

            $this->assertAuthenticatedAs($student);
        } finally {
            RateLimiter::clear($key);
        }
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
            'role' => 'mahasiswa',
            'name' => 'Mahasiswa Uji',
            'email' => 'mahasiswa-baru@example.test',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
            'consent' => '1',
            'status' => 'suspended',
        ])->assertRedirect(route('mahasiswa.dashboard'));

        $student = User::where('email', 'mahasiswa-baru@example.test')->firstOrFail();
        $this->assertSame('mahasiswa', $student->role);
        $this->assertSame('active', $student->status);
        $this->assertDatabaseMissing('companies', ['user_id' => $student->id]);
        $this->assertTrue(Hash::check(self::PASSWORD, $student->password));
        $this->assertAuthenticatedAs($student);
        $this->assertDatabaseHas('consents', [
            'user_id' => $student->id,
            'purpose' => 'berbagi_cv_ke_mitra',
            'version' => 'v1',
        ]);
    }

    public function test_hr_registration_creates_pending_company_and_waits_for_admin_approval(): void
    {
        $this->from('/register')->post('/register', [
            'role' => 'hr',
            'name' => 'HR Uji',
            'email' => 'hr-baru@example.test',
            'company_name' => 'PT Uji Menunggu',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
            'consent' => '1',
        ])->assertRedirect(route('hr.dashboard'));

        $hr = User::where('email', 'hr-baru@example.test')->firstOrFail();
        $company = Company::where('user_id', $hr->id)->firstOrFail();

        $this->assertSame('hr', $hr->role);
        $this->assertSame('active', $hr->status);
        $this->assertSame('pending', $company->verification_status);
        $this->assertAuthenticatedAs($hr);
        $this->assertDatabaseHas('consents', [
            'user_id' => $hr->id,
            'purpose' => 'pengolahan_profil',
        ]);
        $this->assertDatabaseMissing('consents', [
            'user_id' => $hr->id,
            'purpose' => 'berbagi_cv_ke_mitra',
        ]);

        $this->get('/hr/dashboard')->assertOk()
            ->assertSee('menunggu verifikasi Admin')
            ->assertDontSee(route('hr.lowongan.index'), false)
            ->assertDontSee(route('hr.perusahaan.edit'), false);
        $this->get('/hr/lowongan')->assertRedirect(route('hr.dashboard'));
        $this->get(route('hr.lowongan.create'))->assertRedirect(route('hr.dashboard'));
        $jobsBefore = JobPosting::count();
        $this->post(route('hr.lowongan.store'), [
            'title' => 'Lowongan uji HR menunggu',
            'type' => 'magang',
            'location' => 'Bandung',
            'description' => 'Lowongan sintetis untuk pengujian.',
        ])->assertRedirect(route('hr.dashboard'));
        $this->assertSame($jobsBefore, JobPosting::count());
        $this->assertDatabaseMissing('job_postings', [
            'company_id' => $company->id,
            'title' => 'Lowongan uji HR menunggu',
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);
        $this->actingAs($admin)
            ->patch(route('admin.mitra.approve', $company))
            ->assertRedirect();

        $this->actingAs($hr)->get('/hr/lowongan')->assertOk()
            ->assertSee(route('hr.lowongan.index'), false);
    }

    public function test_hr_registration_requires_company_name_and_admin_cannot_register(): void
    {
        $this->from('/register')->post('/register', [
            'role' => 'hr',
            'name' => 'HR Tanpa Perusahaan',
            'email' => 'hr-tanpa-perusahaan@example.test',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
            'consent' => '1',
        ])->assertRedirect('/register')
            ->assertSessionHasErrors('company_name');

        $this->from('/register')->post('/register', [
            'role' => 'admin',
            'name' => 'Admin Tidak Diizinkan',
            'email' => 'admin-baru@example.test',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
            'consent' => '1',
        ])->assertRedirect('/register')
            ->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'hr-tanpa-perusahaan@example.test']);
        $this->assertDatabaseMissing('users', ['email' => 'admin-baru@example.test']);
        $this->assertGuest();
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'existing@example.test']);

        $this->from('/register')->post('/register', [
            'role' => 'mahasiswa',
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
