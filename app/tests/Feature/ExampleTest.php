<?php

namespace Tests\Feature;

use App\User;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function testHealthEndpointRemainsPublic()
    {
        $response = $this->get('/health');

        $response->assertStatus(200)
            ->assertJson(['status' => 'ok']);
    }

    public function testGuestIsRedirectedFromTheAdminPanel()
    {
        $this->get('/panel')
            ->assertRedirect('/login');
    }

    public function testAuthenticatedNonAdminCannotOpenTheAdminPanel()
    {
        $user = new User([
            'name' => 'Portfolio Reviewer',
            'email' => 'reviewer@example.test',
        ]);
        $user->id = 1;

        $this->actingAs($user)
            ->get('/panel')
            ->assertStatus(403);
    }

    public function testAuthorizedAdminCanOpenTheAdminPanel()
    {
        $user = new User([
            'name' => 'CMS Administrator',
            'email' => 'admin@example.test',
        ]);
        $user->id = 2;
        $user->is_admin = true;

        $this->actingAs($user)
            ->get('/panel')
            ->assertStatus(200);
    }
}
