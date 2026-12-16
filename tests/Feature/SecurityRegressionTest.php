<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Company;
use App\Models\Cv;
use App\Models\JobPosting;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\UploadScanner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SecurityRegressionTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'SecureTestPass#2026';

    protected function setUp(): void
    {
        parent::setUp();

        Route::get('/__tests/security-error-500', static fn () => abort(500));
    }

    public function test_sql_injection_payloads_do_not_authenticate_or_bypass_job_search(): void
    {
        $student = $this->createUser('mahasiswa');
        $company = $this->createCompany($this->createUser('hr'));
        $job = $this->createJob($company, 'Lowongan Rahasia Uji');

        $this->from('/login')->post('/login', [
            'email' => $student->email,
            'password' => "' OR '1'='1",
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($student)
            ->get(route('mahasiswa.lowongan.index', ['q' => "' OR 1=1 --"]))
            ->assertOk()
            ->assertDontSee($job->title);
        $this->assertDatabaseHas('job_postings', [
            'id' => $job->id,
            'title' => 'Lowongan Rahasia Uji',
        ]);
    }

    public function test_wrong_roles_are_denied_admin_audit_and_hr_job_routes(): void
    {
        $student = $this->createUser('mahasiswa');
        $hr = $this->createUser('hr');
        $job = $this->createJob($this->createCompany($hr), 'Lowongan HR Rahasia '.$hr->id);
        $auditAction = 'admin.audit.private.'.$hr->id;
        AuditLogger::log($auditAction, userId: $hr->id);

        $this->actingAs($student)->get(route('admin.mitra.index'))->assertForbidden();
        $this->get('/hr/lowongan')->assertForbidden()->assertDontSee($job->title);
        $this->actingAs($hr)->get('/admin/audit')->assertForbidden()->assertDontSee($auditAction);
        $this->get(route('admin.audit.index'))->assertForbidden();
    }

    public function test_weak_registration_passwords_are_rejected(): void
    {
        foreach ([
            ['email' => 'weak-short@example.test', 'password' => '12345678'],
            ['email' => 'weak-simple@example.test', 'password' => 'password12345'],
        ] as $credentials) {
            $this->from('/register')->post('/register', [
                'role' => 'mahasiswa',
                'name' => 'Mahasiswa Uji',
                'email' => $credentials['email'],
                'password' => $credentials['password'],
                'password_confirmation' => $credentials['password'],
                'consent' => '1',
            ])->assertRedirect('/register')
                ->assertSessionHasErrors('password');
        }

        $this->assertDatabaseMissing('users', ['email' => 'weak-short@example.test']);
        $this->assertDatabaseMissing('users', ['email' => 'weak-simple@example.test']);
    }

    public function test_malicious_job_title_and_description_are_rendered_as_text(): void
    {
        $student = $this->createUser('mahasiswa');
        $hr = $this->createUser('hr');
        $company = $this->createCompany($hr);
        $title = '<script>alert(1)</script>';
        $description = '"><img src=x onerror=alert(1)>';
        $this->actingAs($hr)
            ->post(route('hr.lowongan.store'), [
                'title' => $title,
                'type' => 'magang',
                'location' => 'Bandung',
                'description' => $description,
            ])
            ->assertRedirect(route('hr.lowongan.index'));

        $job = JobPosting::where('company_id', $company->id)->firstOrFail();
        $job->status = 'published';
        $job->save();

        $response = $this->actingAs($student)
            ->get(route('mahasiswa.lowongan.show', $job))
            ->assertOk()
            ->assertSee($title)
            ->assertSee($description);

        $response->assertDontSee($title, false)
            ->assertDontSee($description, false);
    }

    public function test_malicious_account_name_is_escaped_in_the_navigation(): void
    {
        $name = '<b>x</b><script>alert(2)</script>';
        $this->post('/register', [
            'role' => 'mahasiswa',
            'name' => $name,
            'email' => 'xss-name@example.test',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
            'consent' => '1',
        ])->assertRedirect(route('mahasiswa.dashboard'));

        $response = $this->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSee($name);

        $response->assertDontSee($name, false);
    }

    public function test_array_and_long_search_parameters_do_not_cause_server_errors(): void
    {
        $student = $this->createUser('mahasiswa');

        $this->actingAs($student)
            ->get('/mahasiswa/lowongan?q%5B%5D=a&type%5B%5D=b')
            ->assertOk();

        $this->get(route('mahasiswa.lowongan.index', ['q' => str_repeat('a', 500)]))
            ->assertOk();

        $this->from(route('mahasiswa.lowongan.index'))
            ->get(route('mahasiswa.lowongan.index', ['q' => str_repeat('a', 501)]))
            ->assertRedirect()
            ->assertSessionHasErrors('q');
    }

    public function test_malformed_job_ids_return_safe_not_found_responses(): void
    {
        $student = $this->createUser('mahasiswa');

        $this->actingAs($student)
            ->get('/mahasiswa/lowongan/abc')
            ->assertNotFound()
            ->assertDontSee('Stack trace');

        $this->get('/mahasiswa/lowongan/999999')
            ->assertNotFound()
            ->assertDontSee('Stack trace');
    }

    public function test_extreme_and_whitespace_job_titles_fail_validation_without_server_errors(): void
    {
        $hr = $this->createUser('hr');
        $this->createCompany($hr);

        foreach ([str_repeat('a', 5000), str_repeat(' ', 8)] as $title) {
            $this->actingAs($hr)
                ->post(route('hr.lowongan.store'), [
                    'title' => $title,
                    'type' => 'magang',
                    'description' => 'Deskripsi uji',
                ])
                ->assertSessionHasErrors('title');
        }
    }

    public function test_cv_upload_above_five_megabytes_is_rejected_before_scanning(): void
    {
        $student = $this->createUser('mahasiswa');
        $this->mock(UploadScanner::class, function ($mock): void {
            $mock->shouldNotReceive('scan');
        });

        $this->actingAs($student)
            ->post(route('mahasiswa.cv.store'), [
                'cv' => UploadedFile::fake()->createWithContent('cv-lebih1.pdf', $this->pdfContent(5242881)),
            ])
            ->assertSessionHasErrors([
                'cv' => 'Ukuran CV melebihi 5 MB.',
            ]);

        $this->assertDatabaseMissing('cvs', ['user_id' => $student->id]);
    }

    public function test_uploads_with_disallowed_extensions_are_rejected(): void
    {
        $student = $this->createUser('mahasiswa');

        foreach (['cv.pdf.php', 'shell.php', 'setup.exe'] as $name) {
            $this->actingAs($student)
                ->post(route('mahasiswa.cv.store'), [
                    'cv' => UploadedFile::fake()->createWithContent($name, '<?php echo 1;'),
                ])
                ->assertSessionHasErrors('cv');
        }

        $this->assertDatabaseMissing('cvs', ['user_id' => $student->id]);
    }

    public function test_hr_cannot_download_a_cv_attached_to_another_companys_application(): void
    {
        $hr = $this->createUser('hr');
        $otherHr = $this->createUser('hr');
        $student = $this->createUser('mahasiswa');
        $this->createCompany($hr);
        $company = $this->createCompany($otherHr);
        $job = $this->createJob($company, 'Lowongan HR Lain');
        $cv = Cv::create([
            'user_id' => $student->id,
            'original_name' => 'cv-uji.pdf',
            'stored_name' => str_repeat('a', 40).'.pdf',
            'mime' => 'application/pdf',
            'size_bytes' => 16,
            'sha256' => hash('sha256', 'synthetic test file'),
            'scan_status' => UploadScanner::CLEAN,
            'uploaded_at' => now(),
        ]);
        $application = Application::create([
            'job_id' => $job->id,
            'user_id' => $student->id,
            'cv_id' => $cv->id,
            'status' => 'submitted',
        ]);

        $this->actingAs($hr)
            ->get(route('hr.lowongan.pelamar.index', $job))
            ->assertNotFound();

        $this->actingAs($hr)
            ->get(route('hr.pelamar.cv', $application))
            ->assertNotFound();

        $this->actingAs($student)
            ->get(route('hr.pelamar.cv', $application))
            ->assertForbidden();
    }

    public function test_authentication_events_are_logged_without_password_values(): void
    {
        $student = $this->createUser('mahasiswa');

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'IncorrectSyntheticPass#1',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => $student->email,
            'password' => self::PASSWORD,
        ])->assertRedirect(route('mahasiswa.dashboard'));
        $this->post('/logout')->assertRedirect(route('login'));

        foreach (['login.failed', 'login.success', 'logout'] as $action) {
            $this->assertDatabaseHas('audit_logs', [
                'user_id' => $action === 'login.failed' ? null : $student->id,
                'action' => $action,
            ]);
        }

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => null,
            'action' => 'login.failed',
            'detail' => null,
        ]);
        $this->assertSame(
            0,
            DB::table('audit_logs')
                ->whereRaw('detail LIKE ?', ['%IncorrectSyntheticPass#1%'])
                ->count(),
        );
    }

    public function test_audit_log_redacts_sensitive_values_in_nested_details(): void
    {
        $student = $this->createUser('mahasiswa');
        AuditLogger::log(
            'security.redaction.test',
            userId: $student->id,
            detail: [
                'password' => 'SyntheticSecret#1',
                'nim' => '00000000001',
                'nested' => ['phone' => '08000000000'],
            ],
        );

        $detail = DB::table('audit_logs')
            ->where('action', 'security.redaction.test')
            ->value('detail');

        $this->assertIsString($detail);
        $this->assertSame([
            'password' => '[disembunyikan]',
            'nim' => '[disembunyikan]',
            'nested' => ['phone' => '[disembunyikan]'],
        ], json_decode($detail, true, flags: JSON_THROW_ON_ERROR));
        $this->assertStringNotContainsString('SyntheticSecret#1', $detail);
        $this->assertStringNotContainsString('00000000001', $detail);
        $this->assertStringNotContainsString('08000000000', $detail);
    }

    public function test_session_security_defaults_and_protected_error_responses_are_safe(): void
    {
        $this->assertSame(30, config('session.lifetime'));
        $this->assertTrue(config('session.http_only'));
        $this->assertSame('lax', config('session.same_site'));

        $response = $this->get('/not-a-real-security-test-route')
            ->assertNotFound()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY');

        $response->assertDontSee('Stack trace')
            ->assertDontSee('vendor\\laravel')
            ->assertDontSee('C:\\proyek\\portal-magang-jurusan');
    }

    public function test_generic_internal_error_response_does_not_expose_debug_details(): void
    {
        config(['app.debug' => false]);

        $this->get('/__tests/security-error-500')
            ->assertStatus(500)
            ->assertDontSee('Stack trace')
            ->assertDontSee('Illuminate\\')
            ->assertDontSee('C:\\proyek\\portal-magang-jurusan');
    }

    private function createUser(string $role): User
    {
        return User::factory()->create([
            'role' => $role,
            'status' => 'active',
            'password' => Hash::make(self::PASSWORD),
        ]);
    }

    private function createCompany(User $user): Company
    {
        return Company::create([
            'user_id' => $user->id,
            'name' => 'Perusahaan Keamanan Uji '.$user->id,
            'verification_status' => 'verified',
        ]);
    }

    private function createJob(Company $company, string $title, string $description = 'Deskripsi uji'): JobPosting
    {
        return $company->jobPostings()->create([
            'title' => $title,
            'type' => 'magang',
            'location' => 'Bandung',
            'description' => $description,
            'deadline' => now()->addDays(30)->toDateString(),
            'status' => 'published',
        ]);
    }

    private function pdfContent(int $size): string
    {
        $header = "%PDF-1.4\n";
        $footer = "\n%%EOF\n";

        return $header.str_repeat('x', $size - strlen($header) - strlen($footer)).$footer;
    }
}
