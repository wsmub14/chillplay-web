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

        $response->assertStatus(200);
        $response->assertDontSee('Hello World');
        $response->assertSee('Peta Kabupaten Sampang');
        $response->assertSee('1.046.574 jiwa');
        $response->assertSee('2.485 satuan');
        $response->assertSee('16 Dinas');
    }
}
