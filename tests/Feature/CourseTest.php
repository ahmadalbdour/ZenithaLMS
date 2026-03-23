<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CourseTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        // Create and authenticate a user
        $user = User::factory()->create();
        $this->actingAs($user);
        
        $response = $this->get('/');

        $response->assertRedirect('/dashboard');
    }
}
