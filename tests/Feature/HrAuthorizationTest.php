<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Company;
use App\Models\Cv;
use App\Models\JobPosting;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HrAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_hr_is_redirected_to_waiting_page(): void
    {
        $pendingHr = User::factory()->create([
            'name' => 'HR Menunggu',
            'email' => 'pending-hr@portal.test',
            'role' => 'hr',
            'status' => 'pending',
        ]);

        $this->actingAs($pendingHr)
            ->get(route('hr.lowongan.create'))
            ->assertRedirect(route('hr.verifikasi-menunggu'));
    }

    public function test_hr_a_cannot_edit_hr_b_job(): void
    {
        [$hrA, $hrB] = $this->twoVerifiedHrUsers();
        $jobB = $this->jobFor($hrB, 'Lowongan HR B');

        $this->actingAs($hrA)
            ->get(route('hr.lowongan.edit', $jobB))
            ->assertForbidden();

        $this->actingAs($hrA)
            ->patch(route('hr.lowongan.update', $jobB), [
                'title' => 'Diubah tanpa hak',
                'type' => 'magang',
                'description' => 'Deskripsi uji',
                'deadline' => now()->addDays(7)->toDateString(),
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('job_postings', [
            'id' => $jobB->id,
            'title' => 'Diubah tanpa hak',
        ]);
    }

    public function test_hr_a_cannot_open_hr_b_applicants(): void
    {
        [$hrA, $hrB] = $this->twoVerifiedHrUsers();
        $jobB = $this->jobFor($hrB, 'Lowongan HR B');
        $student = $this->student();
        $application = $this->applicationFor($student, $jobB);

        $this->actingAs($hrA)
            ->get(route('hr.lowongan.lamaran.index', $jobB))
            ->assertForbidden();

        $this->actingAs($hrA)
            ->get(route('hr.lamaran.show', $application))
            ->assertForbidden();
    }

    public function test_application_status_must_follow_allowed_order(): void
    {
        [$hrA] = $this->twoVerifiedHrUsers();
        $job = $this->jobFor($hrA, 'Lowongan HR A');
        $application = $this->applicationFor($this->student(), $job);

        $this->actingAs($hrA)
            ->patch(route('hr.lamaran.status.update', $application), ['status' => 'accepted'])
            ->assertSessionHasErrors('status');

        $this->actingAs($hrA)
            ->patch(route('hr.lamaran.status.update', $application), ['status' => 'reviewed'])
            ->assertRedirect();

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'reviewed',
            'status_changed_by' => $hrA->id,
        ]);
    }

    public function test_job_title_and_past_deadline_are_validated(): void
    {
        [$hrA] = $this->twoVerifiedHrUsers();

        $this->actingAs($hrA)
            ->post(route('hr.lowongan.store'), [
                'title' => str_repeat('a', 161),
                'type' => 'magang',
                'description' => 'Deskripsi uji',
                'deadline' => now()->addDays(7)->toDateString(),
            ])
            ->assertSessionHasErrors('title');

        $this->actingAs($hrA)
            ->post(route('hr.lowongan.store'), [
                'title' => 'Lowongan valid',
                'type' => 'magang',
                'description' => 'Deskripsi uji',
                'deadline' => now()->subDay()->toDateString(),
            ])
            ->assertSessionHasErrors('deadline');
    }

    public function test_job_with_applications_cannot_be_deleted_but_can_be_closed(): void
    {
        [$hrA] = $this->twoVerifiedHrUsers();
        $job = $this->jobFor($hrA, 'Lowongan berpelamar');
        $job->update(['status' => 'published']);
        $this->applicationFor($this->student(), $job);

        $this->actingAs($hrA)
            ->delete(route('hr.lowongan.destroy', $job))
            ->assertForbidden();

        $this->actingAs($hrA)
            ->patch(route('hr.lowongan.close', $job))
            ->assertRedirect();

        $this->assertDatabaseHas('job_postings', [
            'id' => $job->id,
            'status' => 'closed',
        ]);
    }

    public function test_cv_download_requires_owner_clean_cv_and_not_withdrawn(): void
    {
        [$hrA, $hrB] = $this->twoVerifiedHrUsers();
        $jobA = $this->jobFor($hrA, 'Lowongan HR A');
        $student = $this->student();
        $application = $this->applicationFor($student, $jobA);

        $storedName = str_repeat('a', 40);
        $application->cv->update(['stored_name' => $storedName, 'scan_status' => 'clean']);
        $directory = storage_path('app/private/cvs');
        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }
        $cvPath = $directory.DIRECTORY_SEPARATOR.$storedName;
        file_put_contents($cvPath, "%PDF-1.4\n");

        $this->actingAs($hrB)
            ->get(route('hr.lamaran.cv.download', $application))
            ->assertForbidden();

        $response = $this->actingAs($hrA)
            ->get(route('hr.lamaran.cv.download', $application));
        $response->assertOk();
        $response->assertDownload('CV-'.$student->name.'.pdf');
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'cv.download',
            'entity_type' => 'cv',
            'entity_id' => $application->cv_id,
            'user_id' => $hrA->id,
        ]);

        $application->update(['status' => 'withdrawn']);
        $this->actingAs($hrA)
            ->get(route('hr.lamaran.cv.download', $application))
            ->assertForbidden();
        @unlink($cvPath);
    }

    private function twoVerifiedHrUsers(): array
    {
        $hrA = User::factory()->create([
            'name' => 'HR Satu',
            'email' => 'hr-a@portal.test',
            'role' => 'hr',
            'status' => 'active',
        ]);
        $hrB = User::factory()->create([
            'name' => 'HR Dua',
            'email' => 'hr-b@portal.test',
            'role' => 'hr',
            'status' => 'active',
        ]);

        Company::create([
            'user_id' => $hrA->id,
            'name' => 'Perusahaan A',
            'verification_status' => 'verified',
        ]);
        Company::create([
            'user_id' => $hrB->id,
            'name' => 'Perusahaan B',
            'verification_status' => 'verified',
        ]);

        return [$hrA, $hrB];
    }

    private function jobFor(User $hr, string $title): JobPosting
    {
        return JobPosting::create([
            'company_id' => $hr->company->id,
            'title' => $title,
            'type' => 'magang',
            'location' => 'Surabaya',
            'description' => 'Deskripsi Lowongan uji.',
            'requirements' => 'Persyaratan Lowongan uji.',
            'deadline' => now()->addDays(30)->toDateString(),
            'status' => 'draft',
        ]);
    }

    private function student(): User
    {
        $student = User::factory()->create([
            'name' => 'Mahasiswa Uji',
            'email' => uniqid('mhs-', true).'@portal.test',
            'role' => 'mahasiswa',
            'status' => 'active',
        ]);

        StudentProfile::create([
            'user_id' => $student->id,
            'nim' => '22082010001',
            'phone' => '081234567890',
            'prodi' => 'Teknik Informatika',
            'angkatan' => 2022,
        ]);

        return $student;
    }

    private function applicationFor(User $student, JobPosting $job): Application
    {
        $cv = Cv::create([
            'user_id' => $student->id,
            'original_name' => 'cv.pdf',
            'stored_name' => str_repeat('b', 40),
            'mime' => 'application/pdf',
            'size_bytes' => 1024,
            'sha256' => str_repeat('c', 64),
            'scan_status' => 'clean',
            'uploaded_at' => now(),
        ]);

        return Application::create([
            'job_id' => $job->id,
            'user_id' => $student->id,
            'cv_id' => $cv->id,
            'status' => 'submitted',
        ]);
    }
}
