<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The app has no mail server: requesting a reset returns the reset link
 * in the session instead of emailing it.
 */
class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $this->get('/forgot-password')->assertStatus(200);
    }

    public function test_reset_password_link_is_returned_for_known_email(): void
    {
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas('reset_link');
    }

    public function test_unknown_email_is_rejected(): void
    {
        $this->post('/forgot-password', ['email' => 'nobody@example.com'])
            ->assertSessionHasErrors('email');
    }

    public function test_password_can_be_reset_with_returned_link(): void
    {
        $user = User::factory()->create();

        $link = $this->post('/forgot-password', ['email' => $user->email])
            ->getSession()->get('reset_link');
        $token = basename(parse_url($link, PHP_URL_PATH));

        $this->get('/reset-password/'.$token)->assertStatus(200);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasNoErrors()->assertRedirect(route('login'));
    }
}
