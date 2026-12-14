<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;   // the facade, not App\Models\Notification
use Tests\TestCase;

class PasswordLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_logged_in_user_gets_a_password_link_by_email(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->actingAs($user)->post('/profile/password-link')->assertRedirect();
        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_reset_link_works_only_once(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $this->post('/forgot-password', ['email' => $user->email]);

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($n) use (&$token) {
            $token = $n->token;
            return true;
        });

        $form = ['token' => $token, 'email' => $user->email, 'password' => 'NewPassw0rd', 'password_confirmation' => 'NewPassw0rd'];
        $this->post('/reset-password', $form)->assertRedirect('/login');
        $this->post('/reset-password', $form)->assertSessionHasErrors('email');   // second use fails
    }

    public function test_account_locks_after_five_wrong_passwords(): void
    {
        $user = User::factory()->create();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => 'Too many attempts. Try again in 15 minute(s).']);
        $this->assertGuest();
    }
}
