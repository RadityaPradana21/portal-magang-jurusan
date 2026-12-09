<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'name' => 'Admin Portal',
            'email' => 'admin@portal.test',
            'password' => Hash::make('UjiPortal#2026'),
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    public function test_pengguna_non_admin_mendapat_403(): void
    {
        $student = User::factory()->create([
            'password' => Hash::make('UjiPortal#2026'),
            'role' => 'mahasiswa',
            'status' => 'active',
        ]);

        $this->actingAs($student)
            ->get('/admin/dashboard')
            ->assertForbidden();

        $this->actingAs($student)
            ->get('/admin/mitra')
            ->assertForbidden();
    }

    public function test_dasbor_admin_menampilkan_angka_sesuai_data(): void
    {
        $admin = $this->admin();
        $hr = User::factory()->create([
            'role' => 'hr',
            'status' => 'active',
        ]);
        $company = Company::create([
            'user_id' => $hr->id,
            'name' => 'PT Uji',
            'verification_status' => 'pending',
        ]);
        JobPosting::create([
            'company_id' => $company->id,
            'title' => 'Data Analyst Intern',
            'type' => 'magang',
            'description' => 'Deskripsi uji.',
            'status' => 'pending_review',
        ]);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Mitra menunggu')
            ->assertSee('Lowongan menunggu');
    }

    public function test_admin_dapat_menyetujui_mitra_dan_mencatat_audit(): void
    {
        $admin = $this->admin();
        $hr = User::factory()->create([
            'role' => 'hr',
            'status' => 'pending',
        ]);
        $company = Company::create([
            'user_id' => $hr->id,
            'name' => 'PT Karya Baru',
            'verification_status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->post("/admin/mitra/{$company->id}/approve")
            ->assertSessionHas('status');

        $this->assertDatabaseHas('companies', [
            'id' => $company->id,
            'verification_status' => 'verified',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $hr->id,
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'mitra.approve',
            'entity_type' => 'company',
            'entity_id' => $company->id,
        ]);
    }

    public function test_tolak_mitra_melewati_validasi_alasan(): void
    {
        $admin = $this->admin();
        $hr = User::factory()->create([
            'role' => 'hr',
            'status' => 'pending',
        ]);
        $company = Company::create([
            'user_id' => $hr->id,
            'name' => 'CV Uji Dua',
            'verification_status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->post("/admin/mitra/{$company->id}/reject", ['reason' => ''])
            ->assertSessionHasErrors('reason');

        $this->assertDatabaseHas('companies', [
            'id' => $company->id,
            'verification_status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->post("/admin/mitra/{$company->id}/reject", ['reason' => str_repeat('a', 256)])
            ->assertSessionHasErrors('reason');

        $this->actingAs($admin)
            ->post("/admin/mitra/{$company->id}/reject", ['reason' => str_repeat('a', 255)])
            ->assertSessionHas('status');

        $this->assertDatabaseHas('companies', [
            'id' => $company->id,
            'verification_status' => 'rejected',
        ]);
    }

    public function test_admin_dapat_suspend_dan_aktifkan_pengguna(): void
    {
        $admin = $this->admin();
        $student = User::factory()->create([
            'role' => 'mahasiswa',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->post("/admin/pengguna/{$student->id}/suspend")
            ->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'status' => 'suspended',
        ]);

        $this->actingAs($admin)
            ->post("/admin/pengguna/{$student->id}/activate")
            ->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'status' => 'active',
        ]);
    }

    public function test_admin_tidak_dapat_suspend_diri_sendiri(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post("/admin/pengguna/{$admin->id}/suspend")
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'status' => 'active',
        ]);
    }

    public function test_admin_dapat_menyetujui_menolak_dan_menutup_lowongan(): void
    {
        $admin = $this->admin();
        $hr = User::factory()->create([
            'role' => 'hr',
            'status' => 'active',
        ]);
        $company = Company::create([
            'user_id' => $hr->id,
            'name' => 'CV Karya Digital',
            'verification_status' => 'verified',
        ]);

        $pending = JobPosting::create([
            'company_id' => $company->id,
            'title' => 'Magang Konten Digital',
            'type' => 'magang',
            'description' => 'Deskripsi uji.',
            'status' => 'pending_review',
        ]);

        $this->actingAs($admin)
            ->post("/admin/lowongan/{$pending->id}/approve")
            ->assertSessionHas('status');
        $this->assertDatabaseHas('job_postings', [
            'id' => $pending->id,
            'status' => 'published',
        ]);

        $closed = JobPosting::create([
            'company_id' => $company->id,
            'title' => 'Frontend Developer',
            'type' => 'kerja',
            'description' => 'Deskripsi uji.',
            'status' => 'published',
        ]);

        $this->actingAs($admin)
            ->post("/admin/lowongan/{$closed->id}/close")
            ->assertSessionHas('status');
        $this->assertDatabaseHas('job_postings', [
            'id' => $closed->id,
            'status' => 'closed',
        ]);

        $reject = JobPosting::create([
            'company_id' => $company->id,
            'title' => 'Staf Administrasi',
            'type' => 'kerja',
            'description' => 'Deskripsi uji.',
            'status' => 'pending_review',
        ]);

        $this->actingAs($admin)
            ->post("/admin/lowongan/{$reject->id}/reject", ['note' => ''])
            ->assertSessionHasErrors('note');

        $this->actingAs($admin)
            ->post("/admin/lowongan/{$reject->id}/reject", ['note' => str_repeat('a', 256)])
            ->assertSessionHasErrors('note');

        $this->actingAs($admin)
            ->post("/admin/lowongan/{$reject->id}/reject", ['note' => 'Persyaratan belum jelas'])
            ->assertSessionHas('status');
        $this->assertDatabaseHas('job_postings', [
            'id' => $reject->id,
            'status' => 'rejected',
            'review_note' => 'Persyaratan belum jelas',
        ]);
    }

    public function test_audit_log_hanya_baca_dan_dapat_difilter(): void
    {
        $admin = $this->admin();
        \Illuminate\Support\Facades\DB::table('audit_logs')->insert([
            'user_id' => $admin->id,
            'action' => 'login.failed',
            'entity_type' => null,
            'entity_id' => null,
            'ip' => '127.0.0.1',
            'user_agent' => 'test',
            'detail' => null,
            'created_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get('/admin/audit?action=login.failed')
            ->assertOk()
            ->assertSee('login.failed');

        $this->actingAs($admin)
            ->get('/admin/audit?user_id=999999')
            ->assertSessionHasErrors('user_id');
    }
}
