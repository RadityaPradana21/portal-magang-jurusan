<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Company;
use App\Models\Cv;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeedDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    public function test_data_uji_tersebar_sesuai_jumlah(): void
    {
        $this->assertSame(13, User::count());
        $this->assertSame(4, Company::count());
        $this->assertSame(19, JobPosting::count());
        $this->assertSame(9, Application::count());
        $this->assertSame(4, Cv::count());
    }

    public function test_daftar_publik_menampilkan_dua_belas_lowongan(): void
    {
        $this->get('/')->assertOk()->assertSee('12');
        $first = $this->get('/lowongan');
        $first->assertOk();
        $this->assertSame(12, $first->viewData('jobs')->total());
        $this->assertCount(10, $first->viewData('jobs')->items());

        $second = $this->get('/lowongan?page=2');
        $second->assertOk();
        $this->assertSame(12, $second->viewData('jobs')->total());
        $this->assertCount(2, $second->viewData('jobs')->items());
    }
}
