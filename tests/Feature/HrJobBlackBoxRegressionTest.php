<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Company;
use App\Models\Cv;
use App\Models\JobPosting;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\UploadScanner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HrJobBlackBoxRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_form_displays_required_fields_and_enforces_the_160_character_title_limit(): void
    {
        [$hr, $company] = $this->createVerifiedHr();
        [, $otherCompany] = $this->createVerifiedHr();

        $this->actingAs($hr)
            ->get(route('hr.lowongan.create'))
            ->assertOk()
            ->assertSee('Judul Lowongan (maksimal 160 karakter)')
            ->assertSee('name="title"', false)
            ->assertSee('maxlength="160"', false)
            ->assertSee('name="type"', false)
            ->assertSee('name="location"', false)
            ->assertSee('name="description"', false)
            ->assertSee('name="requirements"', false)
            ->assertSee('name="deadline"', false);

        $title160 = str_repeat('a', 160);
        $this->post(route('hr.lowongan.store'), [
            'title' => $title160,
            'type' => 'magang',
            'location' => 'Bandung',
            'description' => 'Deskripsi pengujian.',
            'company_id' => $otherCompany->id,
            'status' => 'published',
        ])->assertRedirect(route('hr.lowongan.index'));

        $this->assertDatabaseHas('job_postings', [
            'company_id' => $company->id,
            'title' => $title160,
            'status' => 'draft',
        ]);
        $this->assertDatabaseMissing('job_postings', ['company_id' => $otherCompany->id, 'title' => $title160]);

        $title161 = str_repeat('b', 161);
        $this->from(route('hr.lowongan.create'))
            ->post(route('hr.lowongan.store'), [
                'title' => $title161,
                'type' => 'magang',
                'location' => 'Bandung',
                'description' => 'Deskripsi pengujian.',
            ])
            ->assertRedirect(route('hr.lowongan.create'))
            ->assertSessionHasErrors([
                'title' => 'Judul Lowongan maksimal 160 karakter. Kurangi jumlah karakter sebelum menyimpan.',
            ]);

        $this->assertDatabaseMissing('job_postings', ['title' => $title161]);
    }

    public function test_job_with_applicants_cannot_be_deleted_and_published_job_can_be_closed(): void
    {
        [$hr, $company] = $this->createVerifiedHr();
        $draft = $this->createJob($company, 'draft');
        $published = $this->createJob($company, 'published');
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        Application::create([
            'job_id' => $published->id,
            'user_id' => $student->id,
            'status' => 'submitted',
        ]);

        $this->actingAs($hr)
            ->get(route('hr.lowongan.index'))
            ->assertOk()
            ->assertSee('data-confirm="Hapus draf Lowongan ini?"', false)
            ->assertSee('data-confirm="Tutup Lowongan ini?"', false)
            ->assertSee('Tutup Lowongan');

        $this->delete(route('hr.lowongan.destroy', $draft))
            ->assertRedirect(route('hr.lowongan.index'));
        $this->assertDatabaseMissing('job_postings', ['id' => $draft->id]);

        $this->delete(route('hr.lowongan.destroy', $published))
            ->assertRedirect(route('hr.lowongan.index'))
            ->assertSessionHas(
                'error',
                'Lowongan yang sudah memiliki pelamar tidak dapat dihapus. Jika statusnya Terbit, gunakan tindakan Tutup.',
            );
        $this->assertDatabaseHas('job_postings', ['id' => $published->id, 'status' => 'published']);

        $this->patch(route('hr.lowongan.close', $published))
            ->assertRedirect();
        $this->assertDatabaseHas('job_postings', ['id' => $published->id, 'status' => 'closed']);
    }

    public function test_pending_review_job_cannot_be_cancelled_or_deleted_by_hr(): void
    {
        [$hr, $company] = $this->createVerifiedHr();
        $job = $this->createJob($company, 'pending_review');

        $this->actingAs($hr)
            ->get(route('hr.lowongan.index'))
            ->assertOk()
            ->assertSee('Menunggu moderasi')
            ->assertDontSee(route('hr.lowongan.destroy', $job), false)
            ->assertDontSee(route('hr.lowongan.submit', $job), false);

        $this->delete(route('hr.lowongan.destroy', $job))->assertForbidden();
        $this->patch(route('hr.lowongan.close', $job))->assertForbidden();
        $this->assertDatabaseHas('job_postings', ['id' => $job->id, 'status' => 'pending_review']);
    }

    public function test_hr_cannot_edit_or_view_applicants_for_another_companys_job(): void
    {
        [$hr1, $company1] = $this->createVerifiedHr();
        [, $company2] = $this->createVerifiedHr();
        $ownJob = $this->createJob($company1, 'draft');
        $otherJob = $this->createJob($company2, 'draft');
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        Application::create([
            'job_id' => $otherJob->id,
            'user_id' => $student->id,
            'status' => 'submitted',
        ]);

        $this->actingAs($hr1)
            ->get(route('hr.lowongan.edit', $ownJob))
            ->assertOk();
        $this->get(route('hr.lowongan.pelamar.index', $ownJob))->assertOk();
        $this->get(route('hr.lowongan.edit', $otherJob))->assertNotFound();
        $this->get(route('hr.lowongan.pelamar.index', $otherJob))->assertNotFound();
        $this->put(route('hr.lowongan.update', $otherJob), [
            'title' => 'Judul yang tidak berhak diubah',
            'type' => 'magang',
            'location' => 'Bandung',
            'description' => 'Perubahan tidak boleh tersimpan.',
        ])->assertNotFound();

        $this->assertDatabaseHas('job_postings', [
            'id' => $otherJob->id,
            'company_id' => $company2->id,
            'title' => $otherJob->title,
        ]);
        $this->assertDatabaseMissing('job_postings', [
            'id' => $otherJob->id,
            'title' => 'Judul yang tidak berhak diubah',
        ]);
    }

    public function test_hr_can_view_own_applicants_and_sensitive_profile_is_only_shown_after_shortlisting(): void
    {
        [$hr, $company] = $this->createVerifiedHr();
        $job = $this->createJob($company, 'published');
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        StudentProfile::create([
            'user_id' => $student->id,
            'nim' => '22123456789',
            'phone' => '081234567890',
            'prodi' => 'Sistem Informasi',
            'angkatan' => 2024,
        ]);
        $application = Application::create([
            'job_id' => $job->id,
            'user_id' => $student->id,
            'cover_note' => 'Catatan lamaran uji.',
            'status' => 'submitted',
        ]);

        $this->actingAs($hr)
            ->get(route('hr.lowongan.pelamar.index', $job))
            ->assertOk()
            ->assertSee($job->title)
            ->assertSee($student->name)
            ->assertSee('••••')
            ->assertDontSee('22123456789')
            ->assertDontSee('081234567890');

        $this->get(route('hr.pelamar.show', $application))
            ->assertOk()
            ->assertSee('name="status"', false)
            ->assertSee('Catatan lamaran uji.')
            ->assertSee('••••')
            ->assertDontSee('22123456789')
            ->assertDontSee('081234567890');

        $application->update(['status' => 'shortlisted']);
        $this->get(route('hr.pelamar.show', $application))
            ->assertOk()
            ->assertSee('22123456789')
            ->assertSee('081234567890');

        $cv = Cv::create([
            'user_id' => $student->id,
            'original_name' => 'cv-uji.pdf',
            'stored_name' => str_repeat('a', 40),
            'mime' => 'application/pdf',
            'size_bytes' => 16,
            'sha256' => hash('sha256', 'synthetic test file'),
            'scan_status' => UploadScanner::CLEAN,
            'uploaded_at' => now(),
        ]);
        $application->update(['cv_id' => $cv->id, 'status' => 'withdrawn']);

        $this->get(route('hr.pelamar.show', $application))
            ->assertOk()
            ->assertDontSee('Unduh CV')
            ->assertDontSee('name="status"', false);
        $this->get(route('hr.pelamar.cv', $application))->assertForbidden();
    }

    public function test_hr_applicant_list_shows_an_empty_state(): void
    {
        [$hr, $company] = $this->createVerifiedHr();
        $job = $this->createJob($company, 'published');

        $this->actingAs($hr)
            ->get(route('hr.lowongan.pelamar.index', $job))
            ->assertOk()
            ->assertSee('Belum ada Pelamar untuk Lowongan ini.');
    }

    /**
     * @return array{User, Company}
     */
    private function createVerifiedHr(): array
    {
        $hr = User::factory()->create(['role' => 'hr', 'status' => 'active']);
        $company = Company::create([
            'user_id' => $hr->id,
            'name' => 'Perusahaan Uji '.$hr->id,
            'verification_status' => 'verified',
        ]);

        return [$hr, $company];
    }

    private function createJob(Company $company, string $status): JobPosting
    {
        return JobPosting::create([
            'company_id' => $company->id,
            'title' => 'Lowongan Uji '.$status,
            'type' => 'magang',
            'location' => 'Bandung',
            'description' => 'Deskripsi lowongan uji.',
            'status' => $status,
        ]);
    }
}
