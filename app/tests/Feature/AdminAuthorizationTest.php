<?php

namespace Tests\Feature;

use App\User;
use App\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;
use Tests\Support\EnforceCsrfToken;

class AdminAuthorizationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Creates tables only in the in-memory connection guarded by CreatesApplication.
        $this->assertSame(0, Artisan::call('migrate', ['--database' => 'sqlite', '--force' => true]));
    }

    private function adminEndpoints()
    {
        $endpoints = [];
        foreach ($this->app['router']->getRoutes() as $route) {
            if (strpos($route->uri(), 'panel') !== 0
                && strpos($route->getActionName(), 'App\\Http\\Controllers\\Panel\\') !== 0) {
                continue;
            }

            $uri = '/'.preg_replace('/\{[^}]+\}/', '1', $route->uri());
            foreach ($route->methods() as $method) {
                $endpoints[] = [$method, $uri];
            }
        }

        $this->assertNotEmpty($endpoints);

        return $endpoints;
    }

    public function testGuestCannotAccessAnyAdminEndpoint()
    {
        foreach ($this->adminEndpoints() as [$method, $uri]) {
            $response = $this->call($method, $uri);
            $this->assertSame(302, $response->status(), $method.' '.$uri);
            $response->assertRedirect('/login');
        }
    }

    public function testAuthenticatedNonAdminCannotAccessAnyAdminEndpoint()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        foreach ($this->adminEndpoints() as [$method, $uri]) {
            $response = $this->call($method, $uri);
            $this->assertSame(403, $response->status(), $method.' '.$uri);
        }
    }

    public function testJsonGuestReceivesUnauthorizedForEveryAdminEndpoint()
    {
        foreach ($this->adminEndpoints() as [$method, $uri]) {
            $response = $this->json($method, $uri);
            $this->assertSame(401, $response->status(), $method.' '.$uri);
        }
    }

    public function testEveryAdminRouteRequiresAuthenticationAndTheAdminGate()
    {
        $resources = ['panel', 'panel/blog', 'panel/content', 'panel/video',
            'panel/troweqa', 'panel/album', 'panel/photo', 'panel/instagram', 'panel/twitter'];
        $uris = [];

        foreach ($this->app['router']->getRoutes() as $route) {
            if (strpos($route->uri(), 'panel') === 0
                || strpos($route->getActionName(), 'App\\Http\\Controllers\\Panel\\') === 0) {
                $middleware = $route->gatherMiddleware();
                $this->assertContains('web', $middleware, $route->uri());
                $this->assertContains('auth', $middleware, $route->uri());
                $this->assertContains('can:manage-cms', $middleware, $route->uri());
                $uris[] = $route->uri();
            }
        }

        foreach ($resources as $resource) {
            $this->assertContains($resource, $uris);
            $this->assertContains($resource.'/create', $uris);
        }
    }

    public function testDatabaseDefaultsNewUsersToNonAdmin()
    {
        $id = DB::table('users')->insertGetId([
            'name' => 'Member', 'email' => 'member@example.test',
            'password' => Hash::make('isolated-test-password'),
        ]);

        $this->assertFalse(User::findOrFail($id)->is_admin);
    }

    #[DataProvider('loginRoles')]
    public function testExistingSessionLoginEnforcesAdminAuthorization($admin, $status)
    {
        $user = User::factory()->create([
            'password' => Hash::make('isolated-test-password'),
        ]);
        $user->is_admin = $admin;
        $user->save();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'isolated-test-password',
            'is_admin' => true,
        ])->assertRedirect('/panel');

        $this->assertAuthenticatedAs($user);
        $this->assertSame($admin, $user->fresh()->is_admin);
        $this->get('/panel')->assertStatus($status);
    }

    public static function loginRoles(): array
    {
        return ['member' => [false, 403], 'administrator' => [true, 200]];
    }

    public function testPublicRegistrationIsUnavailable()
    {
        $this->get('/register')->assertStatus(404);
        $this->post('/register', [
            'name' => 'Untrusted', 'email' => 'untrusted@example.test',
            'password' => 'isolated-test-password',
            'password_confirmation' => 'isolated-test-password', 'is_admin' => true,
        ])->assertStatus(404);

        $this->assertSame(0, User::count());
    }

    public function testEveryAdminWriteRejectsMissingOrInvalidCsrfTokens()
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();
        $this->actingAs($user);
        $this->app->bind(VerifyCsrfToken::class, EnforceCsrfToken::class);

        foreach ($this->adminEndpoints() as [$method, $uri]) {
            if (in_array($method, ['GET', 'HEAD', 'OPTIONS'], true)) {
                continue;
            }

            foreach ([[], ['_token' => 'incorrect-token']] as $payload) {
                $response = $this->withSession(['_token' => 'session-csrf-token'])
                    ->call($method, $uri, $payload);
                $this->assertSame(419, $response->status(), $method.' '.$uri);
            }
        }
    }

    public function testValidCsrfTokenAllowsSessionLogout()
    {
        $this->actingAs(User::factory()->create());
        $this->app->bind(VerifyCsrfToken::class, EnforceCsrfToken::class);

        $this->withSession(['_token' => 'session-csrf-token'])
            ->post('/logout', ['_token' => 'session-csrf-token'])
            ->assertRedirect('/');

        $this->assertGuest();
    }
}
