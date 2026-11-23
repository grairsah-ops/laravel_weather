<?php

namespace Tests\Feature;

use Database\Seeders\CitySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed(CitySeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);

        $response->assertViewIs('weather');
    }
}
