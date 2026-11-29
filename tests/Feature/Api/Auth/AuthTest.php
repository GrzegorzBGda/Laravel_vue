<?php
namespace Tests\Feature\Api\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{

    use RefreshDatabase;

    public function test_user_can_login_and_receive_token(): void
    {
        //Arrange
        $user = User::factory()->create();

        //Act
        $response = $this->postJson('/api/auth/login', [
            'email'    => $user->email,
            'password' => 'password',
        ]);

        //Assert
        $response->assertOk();
        $response->assertJsonStructure(['token', 'user']);
    }

    public function test_user_cannot_login_with_incorrect_credentials(): void
    {
        //Arrange
        $user = User::factory()->create();

        //Act
        $response = $this->postJson('/api/auth/login', [
            'email'    => $user->email,
            'password' => 'wrong-password',
        ]);

        //Assert
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_user_can_register_and_receive_token(): void
    {
        //Arrange
        $payload = [
            'name'                  => 'New User',
            'email'                 => 'newuser@example.com',
            'password'              => 'password',
            'password_confirmation' => 'password',
        ];

        //Act
        $response = $this->postJson('/api/auth/register', $payload);

        //Assert
        $response->assertCreated();
        $response->assertJsonStructure(['token', 'user']);
        $this->assertDatabaseHas('users',
            [
                'email' => $payload['email'],
            ]);
    }

    public function test_user_cannot_register_with_invalid_data(): void
    {
        //Arrange
        $payload = [
            'name'                  => '',
            'email'                 => 'wrong-email ',
            'password'              => 'short',
            'password_confirmation' => 'password',
        ];

        //Act
        $response = $this->postJson('/api/auth/register', $payload);

        //Assert
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(
            [
                'name',
                'email',
                'password',
            ]);
    }

    public function test_user_cant_logout_and_token_is_revoked(): void
    {
        //Arrange
        $user  = User::factory()->create();
        $token = $user->createToken('laravel_api_token')->plainTextToken;

        //Act
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/auth/logout');

        //Assert
        $response->assertNoContent();
        
        $this->app['auth']->forgetGuards();
        $protected = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/user');

        $protected->assertStatus(401);
    }
}
