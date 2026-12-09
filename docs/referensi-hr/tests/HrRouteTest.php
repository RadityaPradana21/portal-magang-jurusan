<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HrRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_profile_page_and_delete_route_work(): void
    {
        $user = User::factory()->create(['role' => 'hr']);
        $company = $user->company()->create([
            'name' => 'Example Company',
            'industry' => 'Technology',
            'description' => 'A company description long enough for validation.',
            'address' => '123 Example Street',
            'phone' => '1234567890',
        ]);

        $response = $this->actingAs($user)
            ->get(route('hr.company-profile.edit'));

        $response
            ->assertOk()
            ->assertSee(route('hr.company-profile.destroy'))
            ->assertSee($user->name)
            ->assertSee($company->name)
            ->assertSee('action="'.route('logout').'"', false)
            ->assertSee('method="POST"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('x-data="{ sidebarOpen: JSON.parse(localStorage.getItem(\'hr_sidebar_open\') ?? \'true\') }"', false)
            ->assertSee('localStorage.setItem(\'hr_sidebar_open\', sidebarOpen)', false)
            ->assertSee('transition-all duration-300 ease-in-out', false)
            ->assertSee(':class="sidebarOpen ? \'flex-row justify-between gap-3\' : \'flex-col items-center gap-3\'"', false)
            ->assertSee(':class="sidebarOpen ? \'order-first\' : \'order-last\'"', false)
            ->assertSee(':class="sidebarOpen ? \'order-last\' : \'order-first\'"', false)
            ->assertSee('w-10 h-10 shrink-0', false)
            ->assertSee('w-8 h-8 shrink-0', false)
            ->assertSee('title="Dasbor"', false)
            ->assertSee('x-show="sidebarOpen"', false);
        $this->assertSame(1, substr_count($response->getContent(), 'action="'.route('logout').'"'));
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));

        $this->delete(route('hr.company-profile.destroy'))
            ->assertRedirect(route('hr.company-profile.edit'));

        $this->assertDatabaseMissing('companies', ['id' => $company->id]);
    }

    public function test_vacancy_page_and_status_toggle_route_work(): void
    {
        $user = User::factory()->create(['role' => 'hr']);
        $company = $user->company()->create([
            'name' => 'Example Company',
            'industry' => 'Technology',
            'description' => 'A company description long enough for validation.',
            'address' => '123 Example Street',
            'phone' => '1234567890',
        ]);
        $vacancy = $company->vacancies()->create([
            'title' => 'Software Engineer',
            'type' => 'kerja',
            'location' => 'Jakarta',
            'description' => 'A vacancy description long enough for the page.',
            'requirements' => 'Requirements long enough for this vacancy.',
            'quota' => 1,
            'deadline' => now()->addWeek()->toDateString(),
            'status' => 'open',
        ]);

        $this->actingAs($user)
            ->get(route('hr.vacancies.index'))
            ->assertOk()
            ->assertSee(route('hr.vacancies.toggle-status', $vacancy));

        $this->patch(route('hr.vacancies.toggle-status', $vacancy))
            ->assertRedirect(route('hr.vacancies.index'));

        $this->assertDatabaseHas('vacancies', [
            'id' => $vacancy->id,
            'status' => 'closed',
        ]);
    }
}
