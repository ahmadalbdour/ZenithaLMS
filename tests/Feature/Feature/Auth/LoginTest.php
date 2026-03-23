<?php

namespace Tests\Feature\Feature\Auth;

use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class LoginTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        // Accept 200 (direct response) or 302 (redirect to login/dashboard)
        $this->assertContains($response->getStatusCode(), [200, 302]);
    }
}
