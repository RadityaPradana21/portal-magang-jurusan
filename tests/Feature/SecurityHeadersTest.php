<?php

namespace Tests\Feature;

use App\Http\Middleware\SecurityHeaders;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    public function test_standard_security_headers_are_added_to_responses(): void
    {
        $request = Request::create('http://portal.test/', 'GET');
        $response = (new SecurityHeaders())->handle(
            $request,
            static fn (Request $request): Response => new Response('OK'),
        );

        $this->assertSame('nosniff', $response->headers->get('X-Content-Type-Options'));
        $this->assertSame('DENY', $response->headers->get('X-Frame-Options'));
        $this->assertSame('strict-origin-when-cross-origin', $response->headers->get('Referrer-Policy'));
        $this->assertSame('camera=(), microphone=(), geolocation=()', $response->headers->get('Permissions-Policy'));
        $this->assertNull($response->headers->get('Content-Security-Policy'));
        $this->assertNull($response->headers->get('Strict-Transport-Security'));
    }

    public function test_production_csp_and_hsts_require_production_https(): void
    {
        config(['app.env' => 'production']);

        $request = Request::create('https://portal.test/', 'GET');
        $response = (new SecurityHeaders())->handle(
            $request,
            static fn (Request $request): Response => new Response('OK'),
        );

        $this->assertSame(
            "default-src 'self'; base-uri 'self'; object-src 'none'; frame-ancestors 'none'; form-action 'self'; img-src 'self' data:; script-src 'self'; style-src 'self'; font-src 'self'; connect-src 'self'",
            $response->headers->get('Content-Security-Policy'),
        );
        $this->assertSame(
            'max-age=31536000; includeSubDomains',
            $response->headers->get('Strict-Transport-Security'),
        );

        $insecureRequest = Request::create('http://portal.test/', 'GET');
        $insecureResponse = (new SecurityHeaders())->handle(
            $insecureRequest,
            static fn (Request $request): Response => new Response('OK'),
        );

        $this->assertNull($insecureResponse->headers->get('Strict-Transport-Security'));
    }

    public function test_security_headers_are_also_added_to_framework_error_responses(): void
    {
        $this->get('/not-a-real-route')
            ->assertNotFound()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY');
    }

    public function test_private_local_files_are_not_exposed_by_framework_storage_routes(): void
    {
        $this->assertFalse(Route::has('storage.local'));
        $this->assertFalse(Route::has('storage.local.upload'));
        $this->get('/storage/cv/private-probe.pdf')->assertNotFound();
    }
}
