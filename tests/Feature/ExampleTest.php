<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        Http::fake([
            'openlibrary.org/*' => Http::response(['works' => []], 200),
        ]);

        $response = $this->withoutVite()->get('/');
        $response->assertStatus(200);
    }
}
