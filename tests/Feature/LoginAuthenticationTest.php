<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginAuthenticationTest extends TestCase
{

    protected function setUp(): void
    {
        parent::setUp();
        
        // Use the existing test database setup
        // The TestCase already runs migrations and seeds TestRolesSeeder
        // We just need to create test users
        $this->seedTestUsers();
    }

    private function seedTestUsers(): void
    {
        // Get existing roles from TestRolesSeeder
        $adminRole = Role::where('slug', 'admin')->first();
        $orgAdminRole = Role::where('slug', 'organization_admin')->first();
        $instructorRole = Role::where('slug', 'instructor')->first();
        $studentRole = Role::where('slug', 'student')->first();

        // Create test users
        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@zenithalms.com',
                'password' => bcrypt('admin123'),
                'role_id' => $adminRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Organization Admin User',
                'email' => 'sarah.mitchell@techacademy.zenithalms.com',
                'password' => bcrypt('admin123'),
                'role_id' => $orgAdminRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Instructor User',
                'email' => 'james.wilson@techacademy.zenithalms.com',
                'password' => bcrypt('instructor123'),
                'role_id' => $instructorRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Student User',
                'email' => 'david.brown@techacademy.zenithalms.com',
                'password' => bcrypt('student123'),
                'role_id' => $studentRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }
    }

    /** @test */
    public function admin_user_can_login_with_correct_credentials()
    {
        $response = $this->post('/login', [
            'email' => 'admin@zenithalms.com',
            'password' => 'admin123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');
        
        $user = auth()->user();
        $this->assertEquals('admin@zenithalms.com', $user->email);
        $this->assertTrue($user->hasRole('admin'));
        $this->assertTrue($user->isAdmin());
    }

    /** @test */
    public function organization_admin_user_can_login_with_correct_credentials()
    {
        $response = $this->post('/login', [
            'email' => 'sarah.mitchell@techacademy.zenithalms.com',
            'password' => 'admin123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');
        
        $user = auth()->user();
        $this->assertEquals('sarah.mitchell@techacademy.zenithalms.com', $user->email);
        $this->assertTrue($user->hasRole('organization_admin'));
    }

    /** @test */
    public function instructor_user_can_login_with_correct_credentials()
    {
        $response = $this->post('/login', [
            'email' => 'james.wilson@techacademy.zenithalms.com',
            'password' => 'instructor123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');
        
        $user = auth()->user();
        $this->assertEquals('james.wilson@techacademy.zenithalms.com', $user->email);
        $this->assertTrue($user->hasRole('instructor'));
        $this->assertTrue($user->isInstructor());
    }

    /** @test */
    public function student_user_can_login_with_correct_credentials()
    {
        $response = $this->post('/login', [
            'email' => 'david.brown@techacademy.zenithalms.com',
            'password' => 'student123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');
        
        $user = auth()->user();
        $this->assertEquals('david.brown@techacademy.zenithalms.com', $user->email);
        $this->assertTrue($user->hasRole('student'));
        $this->assertTrue($user->isStudent());
    }

    /** @test */
    public function user_cannot_login_with_incorrect_password()
    {
        $response = $this->post('/login', [
            'email' => 'admin@zenithalms.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    /** @test */
    public function user_cannot_login_with_nonexistent_email()
    {
        $response = $this->post('/login', [
            'email' => 'nonexistent@example.com',
            'password' => 'admin123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    /** @test */
    public function user_cannot_login_with_invalid_credentials()
    {
        $response = $this->post('/login', [
            'email' => 'invalid-email',
            'password' => '',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors(['email', 'password']);
    }

    /** @test */
    public function authenticated_user_can_logout()
    {
        $user = User::where('email', 'admin@zenithalms.com')->first();
        $this->actingAs($user);

        $response = $this->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    /** @test */
    public function role_methods_work_correctly_after_login()
    {
        // Test admin role methods
        $adminUser = User::where('email', 'admin@zenithalms.com')->first();
        $this->actingAs($adminUser);
        
        $this->assertTrue($adminUser->hasRole('admin'));
        $this->assertTrue($adminUser->isAdmin());
        $this->assertFalse($adminUser->isInstructor());
        $this->assertFalse($adminUser->isStudent());

        // Test instructor role methods
        $instructorUser = User::where('email', 'james.wilson@techacademy.zenithalms.com')->first();
        $this->actingAs($instructorUser);
        
        $this->assertTrue($instructorUser->hasRole('instructor'));
        $this->assertTrue($instructorUser->isInstructor());
        $this->assertFalse($instructorUser->isAdmin());
        $this->assertFalse($instructorUser->isStudent());

        // Test student role methods
        $studentUser = User::where('email', 'david.brown@techacademy.zenithalms.com')->first();
        $this->actingAs($studentUser);
        
        $this->assertTrue($studentUser->hasRole('student'));
        $this->assertTrue($studentUser->isStudent());
        $this->assertFalse($studentUser->isAdmin());
        $this->assertFalse($studentUser->isInstructor());
    }

    /** @test */
    public function login_page_is_accessible()
    {
        $response = $this->get('/login');
        
        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
    }

    /** @test */
    public function authenticated_user_is_redirected_from_login()
    {
        $user = User::where('email', 'admin@zenithalms.com')->first();
        $this->actingAs($user);

        $response = $this->get('/login');
        
        $response->assertRedirect('/dashboard');
    }
}
