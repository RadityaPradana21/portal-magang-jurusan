<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // CI tidak selalu menjalankan npm run build; tes tampilan tidak butuh berkas hasil build.
        $this->withoutVite();
    }

    public function test_beranda_tampil(): void
    {
        $this->get('/')->assertOk()->assertSee('Lowongan magang dan kerja');
    }

    public function test_daftar_lowongan_tampil_walau_belum_ada_data(): void
    {
        $this->get('/lowongan')->assertOk()->assertSee('Cari judul');
    }

    public function test_parameter_aneh_tidak_membuat_galat(): void
    {
        $this->get('/lowongan?q[]=a&type[]=b')->assertOk();
        $this->get('/lowongan?q='.str_repeat('x', 500).'&type=bukan-jenis')->assertOk();
    }

    public function test_id_bukan_angka_atau_tidak_ada_menghasilkan_404(): void
    {
        $this->get('/lowongan/abc')->assertNotFound();
        $this->get('/lowongan/999999')->assertNotFound();
    }

    public function test_halaman_404_ramah_dan_tidak_membocorkan_detail_teknis(): void
    {
        $this->get('/tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertDontSee('NotFoundHttpException');
    }
}
