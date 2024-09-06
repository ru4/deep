<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class UserTest extends TestCase
{
    use RefreshDatabase; // Ensures the database is refreshed between tests


    /**
     * Test user update.
     *
     * @return void
     */
    public function test_can_update_user()
    {
        $user = User::factory()->create();


        $token = $user->createToken('TestToken')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson('/api/users/' . $user->id, [
            'name' => 'Updated Name',
        ]);

        $response->assertStatus(200)
                 ->assertJson([
                     'data' => [
                         'name' => 'Updated Name',
                     ],
                 ]);
    }

    /**
     * Test user deletion.
     *
     * @return void
     */
    public function test_can_delete_user()
    {
        $user = User::factory()->create();


        $token = $user->createToken('TestToken')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->deleteJson('/api/users/' . $user->id);


        $response->assertStatus(200);

        // Assert the response has the correct message
        $response->assertJson([
            'message' => 'User deleted successfully'
        ]);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);

    }

    public function test_cannot_delete_nonexistent_user()
    {
        $user = User::factory()->create();


        $token = $user->createToken('TestToken')->plainTextToken;

        // Attempt to delete a user that doesn't exist
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->deleteJson("/api/users/999");

        // Assert the response is a 404 Not Found
        $response->assertStatus(404);
    }
}
