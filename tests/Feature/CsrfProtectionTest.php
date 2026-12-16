<?php

namespace Tests\Feature;

use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class CsrfProtectionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->app->bind(ValidateCsrfToken::class, EnforcedCsrfTokenMiddleware::class);

        Route::middleware('web')->match(
            ['POST', 'PUT', 'PATCH', 'DELETE'],
            '/__tests/csrf-probe',
            static fn (Request $request) => response()->json(['method' => $request->method()]),
        );
    }

    public function test_post_without_a_csrf_token_is_rejected(): void
    {
        $this->post('/__tests/csrf-probe')
            ->assertStatus(419)
            ->assertDontSee('Stack trace')
            ->assertDontSee('vendor\\laravel');
    }

    public function test_post_with_a_valid_csrf_token_reaches_the_safe_probe_endpoint(): void
    {
        $token = str_repeat('a', 40);

        $this->withSession(['_token' => $token])
            ->post('/__tests/csrf-probe', ['_token' => $token])
            ->assertOk()
            ->assertExactJson(['method' => 'POST']);
    }

    public function test_put_patch_and_delete_without_a_csrf_token_are_rejected(): void
    {
        foreach (['PUT', 'PATCH', 'DELETE'] as $method) {
            $this->call($method, '/__tests/csrf-probe')->assertStatus(419);
        }
    }

    public function test_an_invalid_csrf_token_is_rejected(): void
    {
        $this->withSession(['_token' => str_repeat('a', 40)])
            ->post('/__tests/csrf-probe', ['_token' => str_repeat('b', 40)])
            ->assertStatus(419);
    }

    public function test_logout_does_not_accept_get_requests(): void
    {
        $this->get('/logout')->assertMethodNotAllowed();
    }

    public function test_state_changing_application_routes_use_web_middleware_without_exclusions(): void
    {
        $mutatingMethods = ['POST', 'PUT', 'PATCH', 'DELETE'];
        $protectedRoutes = [];

        foreach (Route::getRoutes()->getRoutes() as $route) {
            if (array_intersect($mutatingMethods, $route->methods()) === []) {
                continue;
            }

            $protectedRoutes[] = $route;
            $this->assertContains(
                'web',
                $route->gatherMiddleware(),
                sprintf('Route %s [%s] must use the web middleware group.', $route->uri(), implode('|', $route->methods())),
            );
        }

        $this->assertNotEmpty($protectedRoutes, 'Expected state-changing routes to be registered.');

        $csrfMiddleware = $this->app->make(ValidateCsrfToken::class);
        $except = (new \ReflectionClass($csrfMiddleware))->getProperty('except');
        $except->setAccessible(true);

        $this->assertSame([], $except->getValue($csrfMiddleware));
    }
}

class EnforcedCsrfTokenMiddleware extends ValidateCsrfToken
{
    protected function runningUnitTests(): bool
    {
        return false;
    }
}
