<?php

namespace Tests\Feature;

use App\Album;
use App\Blogs;
use App\SocialSetting;
use App\User;
use App\Http\Middleware\VerifyCsrfToken;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\EnforceCsrfToken;
use Tests\TestCase;

class AdminCrudAuthorizationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->assertSame(0, Artisan::call('migrate', ['--database' => 'sqlite', '--force' => true]));
    }

    #[DataProvider('unauthorizedActors')]
    public function testUnauthorizedWritesCannotChangeRecordsOrUploadFiles($authenticated)
    {
        $blog = Blogs::create(['title' => 'Original title', 'content' => 'Original content']);
        $album = Album::create(['name' => 'Original album']);
        $settings = SocialSetting::firstOrFail();
        $originalUrl = $settings->twitter_timeline_url;
        Storage::fake('public');

        if ($authenticated) {
            $this->actingAs(User::factory()->create());
        }

        $requests = [
            ['POST', '/panel/blog', ['title' => 'Untrusted title', 'content' => 'Untrusted content']],
            ['POST', '/panel/album', ['name' => 'Untrusted album']],
            ['POST', '/panel/photo', [
                'image' => UploadedFile::fake()->image('untrusted.png'), 'album_id' => $album->id,
            ]],
            ['POST', '/panel/social', ['twitter_timeline_url' => 'https://example.test/untrusted']],
            ['PUT', '/panel/blog/'.$blog->id, ['title' => 'Changed title', 'content' => 'Changed content']],
            ['PATCH', '/panel/blog/'.$blog->id, ['title' => 'Changed title']],
            ['DELETE', '/panel/blog/'.$blog->id, []],
            ['DELETE', '/panel/album/'.$album->id, []],
        ];

        foreach ($requests as [$method, $uri, $payload]) {
            $response = $this->call($method, $uri, $payload);
            $this->assertSame($authenticated ? 403 : 302, $response->status(), $method.' '.$uri);
            if (!$authenticated) {
                $response->assertRedirect('/login');
            }
        }

        $this->assertSame(1, Blogs::count());
        $this->assertSame('Original title', $blog->fresh()->title);
        $this->assertSame('Original content', $blog->fresh()->content);
        $this->assertSame(1, Album::count());
        $this->assertSame('Original album', $album->fresh()->name);
        $this->assertSame($originalUrl, $settings->fresh()->twitter_timeline_url);
        $this->assertDatabaseMissing('photos', ['album_id' => $album->id]);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public static function unauthorizedActors(): array
    {
        return ['guest' => [false], 'authenticated member' => [true]];
    }

    public function testAdminCanReadCreateUpdateAndDeleteWithValidCsrfTokens()
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();
        $this->actingAs($user);
        $this->app->bind(VerifyCsrfToken::class, EnforceCsrfToken::class);
        $this->withSession(['_token' => 'session-csrf-token']);

        $this->get('/panel')->assertStatus(200);
        foreach (['blog', 'content', 'video', 'troweqa', 'album', 'photo', 'instagram', 'twitter'] as $resource) {
            $this->get('/panel/'.$resource)->assertStatus(200);
            $this->get('/panel/'.$resource.'/create')->assertStatus(200);
        }
        $this->get('/panel/social')->assertStatus(200);

        $this->post('/panel/blog', [
            '_token' => 'session-csrf-token', 'title' => 'Admin article', 'content' => 'Article content',
        ])->assertRedirect(route('blog.create'));
        $blog = Blogs::where('title', 'Admin article')->firstOrFail();
        $this->assertSame('Article content', $blog->content);

        $this->post('/panel/social', [
            '_token' => 'session-csrf-token', 'twitter_timeline_url' => 'https://example.test/admin',
        ])->assertRedirect(route('social.edit'));
        $this->assertDatabaseHas('social_settings', ['twitter_timeline_url' => 'https://example.test/admin']);

        $this->delete('/panel/blog/'.$blog->id, ['_token' => 'session-csrf-token'])
            ->assertRedirect(route('blog.index'));
        $this->assertDatabaseMissing('blog', ['id' => $blog->id]);
    }
}
