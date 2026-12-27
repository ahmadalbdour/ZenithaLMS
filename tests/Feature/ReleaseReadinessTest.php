<?php

namespace Tests\Feature;

use App\Mail\ContactConfirmation;
use App\Mail\ContactMessage;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ReleaseReadinessTest extends TestCase
{
    private function userWithRole(string $slug): User
    {
        $role = Role::where('slug', $slug)->first() ?? Role::factory()->create(['slug' => $slug, 'name' => $slug]);

        return User::factory()->create(['role_id' => $role->id]);
    }

    public function test_student_cannot_list_create_or_delete_users_from_dashboard(): void
    {
        $student = $this->userWithRole('student');
        $victim = User::factory()->create();

        $this->actingAs($student)->getJson('/api/dashboard/users')->assertForbidden();
        $this->actingAs($student)->postJson('/api/dashboard/users', [
            'name' => 'X', 'email' => 'x@example.com', 'role' => 'admin', 'password' => 'password123',
        ])->assertForbidden();
        $this->actingAs($student)->deleteJson("/api/dashboard/users/{$victim->id}")->assertForbidden();

        $this->assertNotNull(User::find($victim->id));
    }

    public function test_admin_can_list_users_but_not_delete_self(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)->getJson('/api/dashboard/users')->assertOk();
        $this->actingAs($admin)->deleteJson("/api/dashboard/users/{$admin->id}")->assertStatus(422);
    }

    public function test_csrf_protection_is_in_the_web_group(): void
    {
        $this->assertContains(
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            app('router')->getMiddlewareGroups()['web']
        );
    }

    public function test_wallet_cannot_be_topped_up_for_free_when_simulation_is_off(): void
    {
        config(['zenithalms.payment.simulate' => false]);
        $user = User::factory()->create();
        \DB::table('wallets')->insert([
            'user_id' => $user->id, 'balance' => 5, 'currency' => 'USD', 'is_active' => 1,
            'total_earned' => 0, 'total_spent' => 0, 'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->actingAs($user, 'sanctum')->postJson('/api/v1/wallet/add-funds', [
            'amount' => 25, 'payment_method' => 'credit_card', 'payment_details' => ['payment_method_id' => 'pm_x'],
        ])->assertStatus(503);

        $this->assertEquals(5, \DB::table('wallets')->where('user_id', $user->id)->value('balance'));
    }

    public function test_contact_form_delivers_message_and_confirmation(): void
    {
        Mail::fake();
        config(['zenithalms.contact.email' => 'owner@example.com']);

        $this->post('/contact', [
            'name' => 'Sara', 'email' => 'sara@example.com', 'subject' => 'general', 'message' => 'Hello, a question.',
        ])->assertRedirect('/contact')->assertSessionHas('status');

        Mail::assertSent(ContactMessage::class, fn ($m) => $m->hasTo('owner@example.com'));
        Mail::assertSent(ContactConfirmation::class, fn ($m) => $m->hasTo('sara@example.com'));
    }

    public function test_contact_form_does_not_claim_success_without_a_recipient(): void
    {
        Mail::fake();
        config(['zenithalms.contact.email' => null]);

        $this->post('/contact', [
            'name' => 'Sara', 'email' => 'sara@example.com', 'subject' => 'general', 'message' => 'Hello, a question.',
        ])->assertSessionHasErrors('form');
        Mail::assertNothingSent();
    }

    public function test_public_pages_have_title_preview_menu_and_no_dead_links(): void
    {
        foreach (['/', '/about', '/features', '/pricing', '/contact', '/privacy'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertSame(1, substr_count($html, '<title>'), $url);
            $this->assertStringContainsString('og:image', $html, $url);
            $this->assertStringContainsString('id="mobile-menu"', $html, $url);
            $this->assertStringNotContainsString('href="#"', $html, $url);
        }
    }

    public function test_unknown_page_returns_404(): void
    {
        $this->get('/no-such-page-here')->assertNotFound()->assertSee('Page Not Found');
    }

    public function test_whatsapp_button_only_shows_when_configured(): void
    {
        config(['zenithalms.contact.whatsapp' => null]);
        $this->get('/')->assertDontSee('wa.me', false);
        config(['zenithalms.contact.whatsapp' => '+962 7 0000 0000']);
        $this->get('/')->assertSee('https://wa.me/962700000000', false);
    }

    public function test_new_user_becomes_a_student_and_is_asked_to_verify_email(): void
    {
        Notification::fake();
        $role = Role::where('slug', 'student')->first() ?? Role::factory()->create(['slug' => 'student', 'name' => 'student']);

        $this->post('/register', [
            'name' => 'New', 'email' => 'new@example.com', 'password' => 'password', 'password_confirmation' => 'password',
        ]);
        $user = User::where('email', 'new@example.com')->firstOrFail();

        $this->assertEquals($role->id, $user->role_id);
        Notification::assertSentTo($user, VerifyEmail::class);
        $this->get('/dashboard')->assertRedirect(route('verification.notice'));

        $user->markEmailAsVerified();
        $this->actingAs($user->fresh())->get('/dashboard')->assertRedirect(route('zenithalms.tenant.dashboard.student'));
        $this->get('/dashboard/student')->assertOk();
    }

    public function test_admin_dashboard_shows_real_figures(): void
    {
        $this->actingAs($this->userWithRole('admin'))->get('/dashboard')
            ->assertOk()->assertDontSee('45,678')->assertDontSee('John Doe');
    }
}
