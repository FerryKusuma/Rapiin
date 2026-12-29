<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_homepage_displays_rapiin_instead_of_the_laravel_welcome_page(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Hidup lebih teratur,')
            ->assertSee('semua dalam satu tempat.')
            ->assertDontSee('Laravel');
    }
}
