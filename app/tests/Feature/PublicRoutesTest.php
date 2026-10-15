<?php

namespace Tests\Feature;

use App\Album;
use App\Blogs;
use App\Content;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicRoutesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->assertSame(0, Artisan::call('migrate', ['--database' => 'sqlite', '--force' => true]));
    }

    public function testPublicPagesAndLoginRemainAvailableToGuests()
    {
        $blog = Blogs::create(['title' => 'Public article', 'content' => 'Public article content']);
        $album = Album::create(['name' => 'Public album']);
        $content = new Content();
        $content->name = 'Public work';
        $content->descreption = 'Public work description';
        $content->save();

        foreach (['/', '/health', '/login', '/blogs', '/visits', '/portfolio', '/news',
            '/troweqa', '/albums', '/albums/'.$album->id, '/v/'.$blog->id, '/view/'.$content->id] as $uri) {
            $response = $this->get($uri);
            $this->assertSame(200, $response->status(), $uri);
        }
    }

    public function testGuestCanStillSubmitCommentsAndContactMessages()
    {
        $blog = Blogs::create(['title' => 'Public article', 'content' => 'Public article content']);
        $this->from('/v/'.$blog->id)->post('/blog/'.$blog->id.'/comment', [
            'name' => 'Visitor', 'comment' => 'Public feedback',
        ])->assertRedirect('/v/'.$blog->id);
        $this->assertDatabaseHas('comments', ['blog_id' => $blog->id, 'comment' => 'Public feedback']);

        Mail::fake();
        config(['mail.contact_recipient' => 'contact@example.test']);
        $this->from('/')->post('/contact', [
            'name' => 'Visitor', 'email' => 'visitor@example.test', 'message' => 'Public enquiry',
        ])->assertRedirect('/')->assertSessionHas('success');
    }
}
