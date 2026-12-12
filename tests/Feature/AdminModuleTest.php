<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\JobPosting;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_render_and_registered_routes_match_navigation(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dasbor Admin')
            ->assertSee(route('admin.access-review.index', ['month' => now()->format('Y-m')]));

        $this->get(route('admin.mitra.index'))->assertOk();
        $this->get(route('admin.users.index'))->assertOk();
        $this->get(route('admin.lowongan.index'))->assertOk();
        $this->get(route('admin.audit.index'))->assertOk();
        $this->get(route('admin.access-review.index', ['month' => now()->format('Y-m')]))->assertOk();
    }

    public function test_hr_and_mahasiswa_cannot_access_admin_pages(): void
    {
        foreach (['hr', 'mahasiswa'] as $role) {
            $this->actingAs($this->createUser($role))
                ->get(route('admin.dashboard'))
                ->assertForbidden();
        }
    }

    public function test_admin_can_approve_and_reject_pending_mitra_with_audit_events(): void
    {
        $admin = $this->createUser('admin');
        $approved = $this->createCompany($this->createUser('hr'), 'pending');
        $rejected = $this->createCompany($this->createUser('hr'), 'pending');

        $this->actingAs($admin)
            ->patch(route('admin.mitra.approve', $approved))
            ->assertRedirect();

        $this->assertDatabaseHas('companies', [
            'id' => $approved->id,
            'verification_status' => 'verified',
            'verified_by' => $admin->id,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'admin.company.approved',
            'entity_type' => 'company',
            'entity_id' => $approved->id,
        ]);

        $this->patch(route('admin.mitra.reject', $rejected), [])
            ->assertSessionHasErrors('reason');
        $this->patch(route('admin.mitra.reject', $rejected), ['reason' => str_repeat('x', 256)])
            ->assertSessionHasErrors('reason');
        $this->patch(route('admin.mitra.reject', $rejected), ['reason' => 'Dokumen belum lengkap'])
            ->assertRedirect();

        $this->assertDatabaseHas('companies', [
            'id' => $rejected->id,
            'verification_status' => 'rejected',
            'rejection_reason' => 'Dokumen belum lengkap',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'admin.company.rejected',
            'entity_id' => $rejected->id,
        ]);
    }

    public function test_admin_can_moderate_pending_jobs_and_cannot_approve_for_unverified_company(): void
    {
        $admin = $this->createUser('admin');
        $verifiedCompany = $this->createCompany($this->createUser('hr'), 'verified');
        $pendingCompany = $this->createCompany($this->createUser('hr'), 'pending');
        $job = $this->createJob($verifiedCompany, 'pending_review');
        $blockedJob = $this->createJob($pendingCompany, 'pending_review');

        $this->actingAs($admin)
            ->patch(route('admin.lowongan.approve', $job))
            ->assertRedirect();
        $this->assertDatabaseHas('job_postings', [
            'id' => $job->id,
            'status' => 'published',
            'reviewed_by' => $admin->id,
        ]);

        $this->patch(route('admin.lowongan.approve', $blockedJob))->assertStatus(409);
        $this->assertDatabaseHas('job_postings', ['id' => $blockedJob->id, 'status' => 'pending_review']);

        $this->patch(route('admin.lowongan.reject', $blockedJob), ['reason' => 'Informasi belum lengkap'])
            ->assertRedirect();
        $this->assertDatabaseHas('job_postings', [
            'id' => $blockedJob->id,
            'status' => 'rejected',
            'review_note' => 'Informasi belum lengkap',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'admin.job.rejected',
            'entity_id' => $blockedJob->id,
        ]);

        $this->patch(route('admin.lowongan.close', $job))->assertRedirect();
        $this->assertDatabaseHas('job_postings', ['id' => $job->id, 'status' => 'closed']);
    }

    public function test_admin_can_suspend_and_activate_users_but_not_suspend_self(): void
    {
        $admin = $this->createUser('admin');
        $target = $this->createUser('hr');

        $this->actingAs($admin)
            ->patch(route('admin.users.suspend', $admin))
            ->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'status' => 'active']);

        $this->patch(route('admin.users.suspend', $target))->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $target->id, 'status' => 'suspended']);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'admin.user.suspended',
            'entity_id' => $target->id,
        ]);

        $this->patch(route('admin.users.activate', $target))->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $target->id, 'status' => 'active']);
    }

    public function test_audit_log_is_read_only_and_filterable(): void
    {
        $admin = $this->createUser('admin');
        AuditLogger::log('admin.audit.test', userId: $admin->id);

        $this->actingAs($admin)
            ->get(route('admin.audit.index', ['action' => 'admin.audit.test']))
            ->assertOk()
            ->assertSee('admin.audit.test')
            ->assertSee($admin->name);

        $this->post('/admin/audit-log')->assertStatus(405);
    }

    public function test_access_review_records_monthly_review_in_append_only_audit_log(): void
    {
        $admin = $this->createUser('admin');
        $hr = $this->createUser('hr');
        $month = now()->format('Y-m');

        $this->actingAs($admin)
            ->post(route('admin.access-review.mark', $hr), ['month' => $month])
            ->assertRedirect(route('admin.access-review.index', ['month' => $month]));

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'access.reviewed',
            'entity_type' => 'access_review_'.$month,
            'entity_id' => $hr->id,
        ]);
        $this->get(route('admin.access-review.index', ['month' => $month]))
            ->assertOk()
            ->assertSee('Ditinjau');
    }

    private function createUser(string $role): User
    {
        return User::factory()->create([
            'role' => $role,
            'status' => 'active',
            'password' => Hash::make('SecureTestPass#2026'),
        ]);
    }

    private function createCompany(User $user, string $status): Company
    {
        return Company::create([
            'user_id' => $user->id,
            'name' => 'Perusahaan Uji '.$user->id,
            'verification_status' => $status,
        ]);
    }

    private function createJob(Company $company, string $status): JobPosting
    {
        return JobPosting::create([
            'company_id' => $company->id,
            'title' => 'Lowongan Uji '.$company->id,
            'type' => 'magang',
            'description' => 'Deskripsi pengujian.',
            'status' => $status,
        ]);
    }
}
