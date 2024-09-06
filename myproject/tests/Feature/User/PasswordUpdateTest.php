<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user password update.
     *
     * @return void
     */
    public function test_can_update_password()
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($user)->patchJson('/api/users/password', [
            'current_password' => 'password123',
            'new_password' => 'newpassword456',
            'new_password_confirmation' => 'newpassword456',
        ]);

        $response->assertStatus(200)
                 ->assertJson([
                     'message' => 'Password updated successfully.',
                 ]);

        $this->assertTrue(Hash::check('newpassword456', $user->fresh()->password));
    }
}
