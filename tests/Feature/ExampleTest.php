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
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Modernising Your')
            ->assertSee('Explore Features');
    }

    public function test_authentication_and_account_pages_are_not_available(): void
    {
        foreach (['/login', '/register', '/dashboard', '/profile'] as $path) {
            $this->get($path)->assertNotFound();
        }

        foreach (['/login', '/register'] as $path) {
            $this->post($path)->assertNotFound();
        }
    }
}
