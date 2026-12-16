<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Company;
use App\Models\JobPosting;
use App\Models\User;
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
