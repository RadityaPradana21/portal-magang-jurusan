<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\JobPosting;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_and_status_are_not_mass_assignable(): void
    {
        $user = new User();
        $user->fill([
            'name' => 'Mahasiswa Uji',
            'email' => 'mahasiswa@example.test',
            'password' => 'password',
            'role' => 'admin',
            'status' => 'suspended',
        ]);

        $this->assertArrayNotHasKey('role', $user->getAttributes());
        $this->assertArrayNotHasKey('status', $user->getAttributes());
    }

    public function test_audit_details_redact_personal_fields_and_omit_request_identifiers(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $this->actingAs($user)->get(route('mahasiswa.dashboard'));

        AuditLogger::log('security.test', request(), detail: [
            'email' => 'private@example.test',
            'nested' => [
                'name' => 'Nama Pribadi',
                'phone' => '081234567890',
            ],
            'note' => 'status updated',
        ]);

        $log = \DB::table('audit_logs')->where('action', 'security.test')->first();

        $this->assertNotNull($log);
        $this->assertNull($log->ip);
        $this->assertNull($log->user_agent);
        $this->assertSame([
            'email' => '[disembunyikan]',
            'nested' => [
                'name' => '[disembunyikan]',
                'phone' => '[disembunyikan]',
            ],
            'note' => 'status updated',
        ], json_decode($log->detail, true));
    }

    public function test_profile_update_is_audited_without_profile_data(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);

        $this->actingAs($student)
            ->put(route('mahasiswa.profil.update'), [
                'nim' => '22082010001',
                'phone' => '081234567890',
                'prodi' => 'Sistem Informasi',
                'angkatan' => 2022,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $student->id,
            'action' => 'student.profile.updated',
            'ip' => null,
            'user_agent' => null,
            'detail' => null,
        ]);
    }

    public function test_student_module_routes_are_protected_by_auth_and_student_role(): void
    {
        $routes = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($route) => str_starts_with($route->uri(), 'mahasiswa/'));

        $this->assertNotEmpty($routes);

        foreach ($routes as $route) {
            $middleware = $route->gatherMiddleware();
            $this->assertContains('auth', $middleware, $route->uri());
            $this->assertContains('role:mahasiswa', $middleware, $route->uri());
        }
    }

    public function test_wrong_role_receives_generic_forbidden_page(): void
    {
        $hr = User::factory()->create(['role' => 'hr', 'status' => 'active']);

        $this->actingAs($hr)
            ->get(route('mahasiswa.dashboard'))
            ->assertForbidden()
            ->assertSee('Akses ditolak')
            ->assertDontSee('Illuminate\\')
            ->assertDontSee('vendor/');
    }

    public function test_http_error_pages_are_generic_and_do_not_expose_debug_details(): void
    {
        config(['app.debug' => false]);

        Route::get('/__security-error/{status}', function (int $status) {
            abort($status);
        });

        $messages = [
            403 => 'Akses ditolak',
            404 => 'Halaman tidak ditemukan',
            419 => 'Sesi kedaluwarsa',
            429 => 'Terlalu banyak permintaan',
            500 => 'Terjadi gangguan',
        ];

        foreach ($messages as $status => $message) {
            $this->get('/__security-error/'.$status)
                ->assertStatus($status)
                ->assertSee($message)
                ->assertDontSee('Illuminate\\')
                ->assertDontSee('vendor/')
                ->assertDontSee('C:\\proyek\\');
        }
    }

    public function test_search_ignores_array_parameters_and_binds_sql_injection_input(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $hr = User::factory()->create(['role' => 'hr', 'status' => 'active']);
        $company = Company::create([
            'user_id' => $hr->id,
            'name' => 'Perusahaan Uji',
            'verification_status' => 'verified',
        ]);
        JobPosting::create([
            'company_id' => $company->id,
            'title' => 'Lowongan Rahasia Uji',
            'type' => 'magang',
            'description' => 'Deskripsi uji',
            'status' => 'published',
        ]);

        $this->actingAs($student)
            ->get(route('mahasiswa.lowongan.index', ['q' => ['a'], 'type' => ['b']]))
            ->assertOk();

        $this->get(route('mahasiswa.lowongan.index', ['q' => "' OR 1=1 --"]))
            ->assertOk()
            ->assertDontSee('Lowongan Rahasia Uji');
    }

    public function test_cv_upload_rejects_non_pdf_and_double_extensions(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $invalidFiles = [
            ['cv.pdf.php', 'application/x-httpd-php'],
            ['shell.php', 'application/x-httpd-php'],
            ['setup.exe', 'application/x-msdownload'],
        ];

        foreach ($invalidFiles as [$name, $mime]) {
            $this->actingAs($student)
                ->post(route('mahasiswa.cv.store'), [
                    'cv' => UploadedFile::fake()->create($name, 1, $mime),
                ])
                ->assertSessionHasErrors('cv');
        }
    }

    public function test_student_name_and_job_content_are_rendered_as_text(): void
    {
        $payload = '<script>alert(1)</script>';
        $student = User::factory()->create([
            'name' => $payload,
            'role' => 'mahasiswa',
            'status' => 'active',
        ]);
        $hr = User::factory()->create(['role' => 'hr', 'status' => 'active']);
        $company = Company::create([
            'user_id' => $hr->id,
            'name' => 'Perusahaan Uji',
            'verification_status' => 'verified',
        ]);
        $job = JobPosting::create([
            'company_id' => $company->id,
            'title' => $payload,
            'type' => 'magang',
            'description' => $payload,
            'status' => 'published',
        ]);

        $this->actingAs($student)
            ->get(route('mahasiswa.lowongan.show', $job))
            ->assertOk()
            ->assertSee(e($payload), false)
            ->assertDontSee($payload, false);
    }
}
