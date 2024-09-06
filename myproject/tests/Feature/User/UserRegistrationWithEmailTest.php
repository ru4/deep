<?php

namespace Tests\Feature\User;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\UserRegistered;

class UserRegistrationWithEmailTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user registration and email sending.
     *
     * @return void
     */
    public function test_can_register_user_and_send_email()
    {
        // Fake the mail sending
        Mail::fake();

        $response = $this->postJson('/api/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'student',
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'data' => [
                         'id', 'name', 'email', 'role', 'created_at', 'updated_at'
                     ],
                     'access_token',
                     'token_type',
                 ]);

        // Assert that an email was sent to the registered user
        Mail::assertSent(UserRegistered::class, function ($mail) {
            return $mail->hasTo('john@example.com');
        });

        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
        ]);
    }
}
