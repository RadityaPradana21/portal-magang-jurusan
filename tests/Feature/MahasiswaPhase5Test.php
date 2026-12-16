<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Company;
use App\Models\Consent;
use App\Models\Cv;
use App\Models\JobPosting;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\UploadScanner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class MahasiswaPhase5Test extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_can_update_encrypted_profile(): void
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

        $profile = StudentProfile::find($student->id);
        $this->assertSame('22082010001', $profile->nim);
        $this->assertSame('081234567890', $profile->phone);
    }

    public function test_cv_upload_rejects_non_pdf_and_accepts_pdf(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);

        $this->actingAs($student)
            ->post(route('mahasiswa.cv.store'), [
                'cv' => UploadedFile::fake()->create('shell.php', 10, 'application/x-httpd-php'),
            ])
            ->assertSessionHasErrors('cv');

        $this->actingAs($student)
            ->post(route('mahasiswa.cv.store'), [
                'cv' => UploadedFile::fake()->create(
                    'cv.docx',
                    10,
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                ),
            ])
            ->assertSessionHasErrors([
                'cv' => 'Hanya berkas berekstensi PDF yang diizinkan.',
            ]);

        $this->actingAs($student)
            ->post(route('mahasiswa.cv.store'), [
                'cv' => UploadedFile::fake()->createWithContent('cv.php', "%PDF-1.4\nfile uji"),
            ])
            ->assertSessionHasErrors('cv');

        $pdf = UploadedFile::fake()->createWithContent(
            'cv.pdf',
            "%PDF-1.4\nfile uji",
        );
        $scannedPath = null;
        $this->mockScannerResult(UploadScanner::CLEAN, $scannedPath);

        try {
            $this->actingAs($student)
                ->post(route('mahasiswa.cv.store'), ['cv' => $pdf])
                ->assertRedirect();

            $cv = Cv::where('user_id', $student->id)->firstOrFail();
            $storedPath = storage_path('app/private/cv/'.$cv->stored_name);
            $this->assertSame($storedPath, $scannedPath);
            $this->assertFileExists($storedPath);
            $this->assertSame(UploadScanner::CLEAN, $cv->scan_status);
        } finally {
            $this->removeTestUpload($scannedPath);
        }

        $this->assertDatabaseHas('cvs', ['user_id' => $student->id]);
    }

    public function test_cv_upload_records_size_after_moving_the_temporary_file(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $temporaryPath = tempnam(sys_get_temp_dir(), 'cv-upload-');
        $this->assertNotFalse($temporaryPath);
        file_put_contents($temporaryPath, $this->pdfContent(128));

        $pdf = new UploadedFile($temporaryPath, 'cv.pdf', 'application/pdf', UPLOAD_ERR_OK, true);
        $scannedPath = null;
        $this->mockScannerResult(UploadScanner::CLEAN, $scannedPath);

        try {
            $this->actingAs($student)
                ->post(route('mahasiswa.cv.store'), ['cv' => $pdf])
                ->assertRedirect();

            $cv = Cv::where('user_id', $student->id)->firstOrFail();
            $this->assertSame(128, $cv->size_bytes);
            $this->assertFileDoesNotExist($temporaryPath);
        } finally {
            $this->removeTestUpload($scannedPath);
            if (is_file($temporaryPath)) {
                unlink($temporaryPath);
            }
        }
    }

    public function test_upload_at_the_exact_five_megabyte_limit_is_stored(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $scannedPath = null;
        $this->mockScannerResult(UploadScanner::CLEAN, $scannedPath);

        try {
            $this->actingAs($student)
                ->post(route('mahasiswa.cv.store'), [
                    'cv' => UploadedFile::fake()->createWithContent('cv-batas.pdf', $this->pdfContent(5242880)),
                ])
                ->assertRedirect();

            $cv = Cv::where('user_id', $student->id)->firstOrFail();
            $this->assertSame(5242880, $cv->size_bytes);
            $this->assertSame(UploadScanner::CLEAN, $cv->scan_status);
            $this->assertFileExists(storage_path('app/private/cv/'.$cv->stored_name));
        } finally {
            $this->removeTestUpload($scannedPath);
        }
    }

    public function test_empty_pdf_is_rejected_with_a_clear_validation_message(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $this->mock(UploadScanner::class, function ($mock): void {
            $mock->shouldNotReceive('scan');
        });

        $this->actingAs($student)
            ->post(route('mahasiswa.cv.store'), [
                'cv' => UploadedFile::fake()->createWithContent('kosong.pdf', ''),
            ])
            ->assertSessionHasErrors([
                'cv' => 'Berkas CV kosong atau tidak valid.',
            ]);

        $this->assertDatabaseMissing('cvs', ['user_id' => $student->id]);
    }

    public function test_plain_text_renamed_to_pdf_is_rejected(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $this->mock(UploadScanner::class, function ($mock): void {
            $mock->shouldNotReceive('scan');
        });

        $this->actingAs($student)
            ->post(route('mahasiswa.cv.store'), [
                'cv' => UploadedFile::fake()->createWithContent('palsu.pdf', 'ini bukan berkas PDF'),
            ])
            ->assertSessionHasErrors([
                'cv' => 'Isi berkas bukan PDF yang valid.',
            ]);

        $this->assertDatabaseMissing('cvs', ['user_id' => $student->id]);
    }

    public function test_upload_is_stored_but_unusable_when_the_scanner_cannot_scan_the_pdf(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $scannedPath = null;
        $this->mockScannerResult(UploadScanner::ERROR, $scannedPath);

        try {
            $this->actingAs($student)
                ->post(route('mahasiswa.cv.store'), [
                    'cv' => UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.4\nfile uji"),
                ])
                ->assertSessionHas('success', 'CV berhasil disimpan, tetapi belum dapat dipindai. CV belum bisa digunakan untuk melamar.');

            $cv = Cv::where('user_id', $student->id)->firstOrFail();
            $this->assertSame(UploadScanner::ERROR, $cv->scan_status);
            $this->assertNotNull($scannedPath);
            $this->assertFileExists($scannedPath);
            $this->get(route('mahasiswa.profil.edit'))
                ->assertOk()
                ->assertSee('Belum aman');

            $hr = User::factory()->create(['role' => 'hr', 'status' => 'active']);
            $company = Company::create([
                'user_id' => $hr->id,
                'name' => 'PT Uji',
                'verification_status' => 'verified',
            ]);
            $job = JobPosting::create([
                'company_id' => $company->id,
                'title' => 'Lowongan Uji',
                'type' => 'magang',
                'description' => 'Deskripsi',
                'status' => 'published',
            ]);
            $application = Application::create([
                'job_id' => $job->id,
                'user_id' => $student->id,
                'cv_id' => $cv->id,
                'status' => 'submitted',
            ]);
            $this->actingAs($hr)
                ->get(route('hr.pelamar.cv', $application))
                ->assertForbidden();
        } finally {
            $this->removeTestUpload($scannedPath);
        }
    }

    public function test_infected_cv_upload_is_rejected_and_removed(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $scannedPath = null;
        $this->mockScannerResult(UploadScanner::INFECTED, $scannedPath);

        try {
            $this->actingAs($student)
                ->post(route('mahasiswa.cv.store'), [
                    'cv' => UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.4\nfile uji"),
                ])
                ->assertSessionHasErrors(['cv' => 'Berkas tidak aman dan ditolak.']);

            $this->assertDatabaseMissing('cvs', ['user_id' => $student->id]);
            $this->assertNotNull($scannedPath);
            $this->assertFileDoesNotExist($scannedPath);
        } finally {
            $this->removeTestUpload($scannedPath);
        }
    }

    public function test_unexpected_scanner_status_is_rejected_and_removed(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $scannedPath = null;
        $this->mockScannerResult('UNEXPECTED', $scannedPath);

        try {
            $this->actingAs($student)
                ->post(route('mahasiswa.cv.store'), [
                    'cv' => UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.4\nfile uji"),
                ])
                ->assertSessionHasErrors([
                    'cv' => 'Berkas tidak dapat dipindai. Silakan coba lagi.',
                ]);

            $this->assertDatabaseMissing('cvs', ['user_id' => $student->id]);
            $this->assertNotNull($scannedPath);
            $this->assertFileDoesNotExist($scannedPath);
        } finally {
            $this->removeTestUpload($scannedPath);
        }
    }

    public function test_scanner_exception_rejects_upload_logs_safely_and_removes_file(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $directory = storage_path('app/private/cv');
        $filesBefore = is_dir($directory) ? (glob($directory.'/*') ?: []) : [];
        $scannedPath = null;
        $failure = new \RuntimeException('synthetic scanner failure detail');
        $this->mockScannerResult($failure, $scannedPath);
        Log::spy();

        try {
            $this->actingAs($student)
                ->post(route('mahasiswa.cv.store'), [
                    'cv' => UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.4\nfile uji"),
                ])
                ->assertSessionHasErrors([
                    'cv' => 'Berkas tidak dapat dipindai. Silakan coba lagi.',
                ]);

            $this->assertDatabaseMissing('cvs', ['user_id' => $student->id]);
            $this->assertNotNull($scannedPath);
            $this->assertFileDoesNotExist($scannedPath);
            Log::shouldHaveReceived('error')
                ->once()
                ->with('cv.scan_failed', ['exception' => \RuntimeException::class]);
        } finally {
            $this->removeTestUpload($scannedPath);
        }

        $this->assertDatabaseMissing('cvs', ['user_id' => $student->id]);
        $this->assertSame($filesBefore, is_dir($directory) ? glob($directory.'/*') : []);
    }

    public function test_application_requires_consent_cv_and_unique_job(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $hr = User::factory()->create(['role' => 'hr', 'status' => 'active']);
        $company = Company::create([
            'user_id' => $hr->id,
            'name' => 'PT Uji',
            'verification_status' => 'verified',
        ]);
        $job = JobPosting::create([
            'company_id' => $company->id,
            'title' => 'Magang Uji',
            'type' => 'magang',
            'location' => 'Surabaya',
            'description' => 'Deskripsi',
            'deadline' => now()->addDays(30)->toDateString(),
            'status' => 'published',
        ]);

        $this->actingAs($student)
            ->post(route('mahasiswa.lowongan.apply', $job), [])
            ->assertSessionHasErrors('cv');

        $storedName = bin2hex(random_bytes(20)).'.pdf';
        $path = storage_path('app/private/cv/'.$storedName);
        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0700, true);
        }
        file_put_contents($path, "%PDF-1.4\n");

        $cv = Cv::create([
            'user_id' => $student->id,
            'original_name' => 'cv.pdf',
            'stored_name' => $storedName,
            'mime' => 'application/pdf',
            'size_bytes' => filesize($path),
            'sha256' => hash_file('sha256', $path),
            'scan_status' => 'clean',
            'uploaded_at' => now(),
        ]);
        Consent::create([
            'user_id' => $student->id,
            'purpose' => 'berbagi_cv_ke_mitra',
            'version' => 'v1',
            'granted_at' => now(),
        ]);

        $this->actingAs($student)
            ->post(route('mahasiswa.lowongan.apply', $job), ['cover_note' => 'Uji'])
            ->assertRedirect(route('mahasiswa.lamaran.index'));

        $this->actingAs($student)
            ->post(route('mahasiswa.lowongan.apply', $job), ['cover_note' => 'Uji lagi'])
            ->assertSessionHas('error');

        $this->assertSame(1, Application::where('job_id', $job->id)->where('user_id', $student->id)->count());
    }

    public function test_cv_with_scan_error_is_not_safe_for_application(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $hr = User::factory()->create(['role' => 'hr', 'status' => 'active']);
        $company = Company::create([
            'user_id' => $hr->id,
            'name' => 'PT Uji',
            'verification_status' => 'verified',
        ]);
        $job = JobPosting::create([
            'company_id' => $company->id,
            'title' => 'Magang Uji',
            'type' => 'magang',
            'location' => 'Surabaya',
            'description' => 'Deskripsi',
            'deadline' => now()->addDays(30)->toDateString(),
            'status' => 'published',
        ]);
        Cv::create([
            'user_id' => $student->id,
            'original_name' => 'cv.pdf',
            'stored_name' => bin2hex(random_bytes(20)).'.pdf',
            'mime' => 'application/pdf',
            'size_bytes' => 100,
            'sha256' => str_repeat('b', 64),
            'scan_status' => 'error',
            'uploaded_at' => now(),
        ]);
        Consent::create([
            'user_id' => $student->id,
            'purpose' => 'berbagi_cv_ke_mitra',
            'version' => 'v1',
            'granted_at' => now(),
        ]);

        $this->actingAs($student)
            ->post(route('mahasiswa.lowongan.apply', $job), [])
            ->assertSessionHasErrors('cv');

        $this->assertDatabaseMissing('applications', [
            'job_id' => $job->id,
            'user_id' => $student->id,
        ]);
    }

    public function test_student_views_render_with_the_official_layout(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        StudentProfile::create([
            'user_id' => $student->id,
            'nim' => '22082010001',
            'phone' => '081234567890',
            'prodi' => 'Sistem Informasi',
            'angkatan' => 2022,
        ]);
        $hr = User::factory()->create(['role' => 'hr', 'status' => 'active']);
        $company = Company::create([
            'user_id' => $hr->id,
            'name' => 'PT Uji',
            'verification_status' => 'verified',
        ]);
        $job = JobPosting::create([
            'company_id' => $company->id,
            'title' => 'Magang Uji',
            'type' => 'magang',
            'location' => 'Surabaya',
            'description' => 'Deskripsi Lowongan',
            'deadline' => now()->addDays(30)->toDateString(),
            'status' => 'published',
        ]);
        $cv = Cv::create([
            'user_id' => $student->id,
            'original_name' => 'cv-uji.pdf',
            'stored_name' => bin2hex(random_bytes(20)).'.pdf',
            'mime' => 'application/pdf',
            'size_bytes' => 100,
            'sha256' => str_repeat('c', 64),
            'scan_status' => 'clean',
            'uploaded_at' => now(),
        ]);
        Consent::create([
            'user_id' => $student->id,
            'purpose' => 'berbagi_cv_ke_mitra',
            'version' => 'v1',
            'granted_at' => now(),
        ]);
        Application::create([
            'job_id' => $job->id,
            'user_id' => $student->id,
            'cv_id' => $cv->id,
            'status' => 'submitted',
        ]);
        $jobForApply = JobPosting::create([
            'company_id' => $company->id,
            'title' => 'Lowongan Form Uji',
            'type' => 'kerja',
            'location' => 'Surabaya',
            'description' => 'Deskripsi form',
            'deadline' => now()->addDays(30)->toDateString(),
            'status' => 'published',
        ]);

        $this->actingAs($student)
            ->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSee('Dasbor Mahasiswa');
        $this->get(route('mahasiswa.profil.edit'))->assertOk()->assertSee('Profil dan CV');
        $this->get(route('mahasiswa.lowongan.index'))->assertOk()->assertSee('Cari Lowongan');
        $this->get(route('mahasiswa.lowongan.show', $job))->assertOk()->assertSee('Deskripsi Lowongan');
        $this->get(route('mahasiswa.lowongan.apply.form', $jobForApply))->assertOk()->assertSee('Catatan lamaran');
        $this->get(route('mahasiswa.lamaran.index'))->assertOk()->assertSee('Lamaran Saya');
        $this->get(route('mahasiswa.consent.index'))->assertOk()->assertSee('Riwayat Persetujuan');
        $this->get(route('mahasiswa.akun.delete.form'))->assertOk()->assertSee('Konfirmasi password');
    }

    public function test_private_cv_cannot_be_fetched_from_a_direct_storage_url(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $otherStudent = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $storedNames = [
            $student->id => bin2hex(random_bytes(20)).'.pdf',
            $otherStudent->id => bin2hex(random_bytes(20)).'.pdf',
        ];
        $paths = [];
        $directory = storage_path('app/private/cv');
        if (! is_dir($directory)) {
            mkdir($directory, 0700, true);
        }
        foreach ($storedNames as $userId => $storedName) {
            $path = storage_path('app/private/cv/'.$storedName);
            $paths[] = $path;
            file_put_contents($path, "%PDF-1.4\nprivate test");
            Cv::create([
                'user_id' => $userId,
                'original_name' => 'cv.pdf',
                'stored_name' => $storedName,
                'mime' => 'application/pdf',
                'size_bytes' => filesize($path),
                'sha256' => hash_file('sha256', $path),
                'scan_status' => 'clean',
                'uploaded_at' => now(),
            ]);
        }

        try {
            $this->actingAs($student);
            foreach ($storedNames as $userId => $storedName) {
                $cv = Cv::where('user_id', $userId)->firstOrFail();
                $this->get('/mahasiswa/cv/'.$cv->id)->assertNotFound();
                $this->assertContains($this->get('/storage/cv/'.$storedName)->getStatusCode(), [403, 404]);
                $this->assertContains($this->get('/storage/app/private/cv/'.$storedName)->getStatusCode(), [403, 404]);
            }
        } finally {
            foreach ($paths as $path) {
                if (is_file($path)) {
                    unlink($path);
                }
            }
        }
    }

    public function test_expired_job_and_wrong_role_are_rejected(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $hr = User::factory()->create(['role' => 'hr', 'status' => 'active']);
        $company = Company::create([
            'user_id' => $hr->id,
            'name' => 'PT Uji',
            'verification_status' => 'verified',
        ]);
        $job = JobPosting::create([
            'company_id' => $company->id,
            'title' => 'Lowongan Kedaluwarsa',
            'type' => 'magang',
            'location' => 'Surabaya',
            'description' => 'Deskripsi',
            'deadline' => now()->subDay()->toDateString(),
            'status' => 'published',
        ]);

        $this->actingAs($student)
            ->get(route('mahasiswa.lowongan.show', $job))
            ->assertNotFound();

        $this->actingAs($hr)
            ->get(route('mahasiswa.dashboard'))
            ->assertForbidden();
    }

    public function test_withdrawal_is_owned_and_not_allowed_for_final_status(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $otherStudent = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $hr = User::factory()->create(['role' => 'hr', 'status' => 'active']);
        $company = Company::create([
            'user_id' => $hr->id,
            'name' => 'PT Uji',
            'verification_status' => 'verified',
        ]);
        $job = JobPosting::create([
            'company_id' => $company->id,
            'title' => 'Lowongan Uji',
            'type' => 'magang',
            'location' => 'Surabaya',
            'description' => 'Deskripsi',
            'status' => 'published',
        ]);
        $cv = Cv::create([
            'user_id' => $student->id,
            'original_name' => 'cv.pdf',
            'stored_name' => bin2hex(random_bytes(20)).'.pdf',
            'mime' => 'application/pdf',
            'size_bytes' => 100,
            'sha256' => str_repeat('a', 64),
            'scan_status' => 'clean',
            'uploaded_at' => now(),
        ]);
        $application = Application::create([
            'job_id' => $job->id,
            'user_id' => $student->id,
            'cv_id' => $cv->id,
            'status' => 'accepted',
        ]);

        $this->actingAs($otherStudent)
            ->patch(route('mahasiswa.lamaran.withdraw', $application))
            ->assertForbidden();

        $this->actingAs($student)
            ->patch(route('mahasiswa.lamaran.withdraw', $application))
            ->assertForbidden();
    }

    public function test_account_deletion_anonymizes_application_and_removes_cv(): void
    {
        $student = User::factory()->create([
            'role' => 'mahasiswa',
            'status' => 'active',
            'password' => bcrypt('UjiPortal#2026'),
        ]);
        $hr = User::factory()->create(['role' => 'hr', 'status' => 'active']);
        $company = Company::create([
            'user_id' => $hr->id,
            'name' => 'PT Uji',
            'verification_status' => 'verified',
        ]);
        $job = JobPosting::create([
            'company_id' => $company->id,
            'title' => 'Lowongan Uji',
            'type' => 'magang',
            'location' => 'Surabaya',
            'description' => 'Deskripsi',
            'status' => 'published',
        ]);
        $storedName = bin2hex(random_bytes(20)).'.pdf';
        $path = storage_path('app/private/cv/'.$storedName);
        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0700, true);
        }
        file_put_contents($path, "%PDF-1.4\n");
        $cv = Cv::create([
            'user_id' => $student->id,
            'original_name' => 'cv.pdf',
            'stored_name' => $storedName,
            'mime' => 'application/pdf',
            'size_bytes' => filesize($path),
            'sha256' => hash_file('sha256', $path),
            'scan_status' => 'clean',
            'uploaded_at' => now(),
        ]);
        $application = Application::create([
            'job_id' => $job->id,
            'user_id' => $student->id,
            'cv_id' => $cv->id,
            'status' => 'submitted',
        ]);

        $this->actingAs($student)
            ->delete(route('mahasiswa.akun.delete'), ['password' => 'UjiPortal#2026'])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('users', ['id' => $student->id]);
        $this->assertDatabaseHas('data_deletion_requests', ['user_id' => $student->id]);
        $this->assertDatabaseHas('applications', ['id' => $application->id, 'user_id' => null]);
        $this->assertDatabaseMissing('cvs', ['id' => $cv->id]);
        $this->assertFileDoesNotExist($path);
    }

    private function mockScannerResult(string|\Throwable $result, ?string &$scannedPath): void
    {
        $this->mock(UploadScanner::class, function ($mock) use ($result, &$scannedPath): void {
            $mock->shouldReceive('scan')
                ->once()
                ->andReturnUsing(function (string $absolutePath) use ($result, &$scannedPath): string {
                    $scannedPath = $absolutePath;

                    if ($result instanceof \Throwable) {
                        throw $result;
                    }

                    return $result;
                });
        });
    }

    private function removeTestUpload(?string $path): void
    {
        if ($path !== null && is_file($path)) {
            unlink($path);
        }
    }

    private function pdfContent(int $size): string
    {
        $header = "%PDF-1.4\n";
        $footer = "\n%%EOF\n";

        return $header.str_repeat('x', $size - strlen($header) - strlen($footer)).$footer;
    }
}
