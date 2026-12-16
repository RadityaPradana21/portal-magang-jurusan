<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Bangun langkah karier Anda melalui pengalaman magang yang bermakna')
            ->assertSee('Tentang Portal')
            ->assertSee('Fitur Utama')
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false)
            ->assertSee(route('mahasiswa.lowongan.index'), false);

        preg_match('/<nav id="site-nav"[^>]*>(.*?)<\/nav>/s', $response->getContent(), $navbar);
        $this->assertNotEmpty($navbar, 'The global navigation should be present on the home page.');

        foreach ([
            ['href' => route('home'), 'label' => 'Beranda'],
            ['href' => '#tentang', 'label' => 'Tentang'],
            ['href' => '#fitur', 'label' => 'Fitur'],
            ['href' => route('login'), 'label' => 'Login'],
            ['href' => route('register'), 'label' => 'Daftar'],
        ] as $link) {
            $pattern = '/<a\b(?=[^>]*href="'.preg_quote($link['href'], '/').'")[^>]*>\s*'
                .preg_quote($link['label'], '/').'\s*<\/a>/s';
            $this->assertMatchesRegularExpression($pattern, $navbar[1]);
        }

        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
        $this->get(route('mahasiswa.lowongan.index'))->assertRedirect(route('login'));
    }
}
