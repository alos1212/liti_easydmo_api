<?php

namespace Tests\Feature;

use App\Models\Dmo;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receive_a_token(): void
    {
        Role::query()->create(['name' => 'user', 'description' => 'Standard API access.']);

        $response = $this->postJson('/api/auth/register', [
            'name' => 'Jane Doe',
            'username' => 'janedoe',
            'email' => 'jane@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'device_name' => 'phpunit',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.user.username', 'janedoe')
            ->assertJsonStructure([
                'message',
                'data' => [
                    'token',
                    'token_type',
                    'user' => ['id', 'name', 'username', 'email', 'roles', 'permissions', 'dmo'],
                ],
            ]);

        $this->assertDatabaseHas('users', ['email' => 'jane@example.com']);
        $this->assertDatabaseHas('roles', ['name' => 'user']);
        $this->assertDatabaseHas('role_user', ['user_id' => User::query()->where('email', 'jane@example.com')->value('id')]);
    }

    public function test_user_can_login_with_username_and_fetch_profile(): void
    {
        $role = Role::query()->create(['name' => 'user', 'description' => 'Standard API access.']);
        $dmo = Dmo::factory()->create([
            'name' => 'Cartagena DMO',
            'primary_color' => '#123456',
            'secondary_color' => '#ABCDEF',
            'title_color' => null,
        ]);

        $user = User::factory()->create([
            'name' => 'John Doe',
            'username' => 'johndoe',
            'email' => 'john@example.com',
            'dmo_id' => $dmo->id,
            'password' => 'Password123!',
        ]);

        $user->roles()->attach($role->id);

        $loginResponse = $this->postJson('/api/auth/login', [
            'login' => 'johndoe',
            'password' => 'Password123!',
            'device_name' => 'phpunit',
        ]);

        $loginResponse
            ->assertOk()
            ->assertJsonPath('data.user.email', 'john@example.com')
            ->assertJsonPath('data.user.dmo.name', 'Cartagena DMO')
            ->assertJsonPath('data.user.dmo.primary_color', '#123456')
            ->assertJsonPath('data.user.dmo.title_color', '#FFFFFF')
            ->assertJsonMissingPath('data.user.dmo.destination_name');

        Sanctum::actingAs($user, ['user']);

        $this->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('data.user.username', 'johndoe')
            ->assertJsonPath('data.user.dmo.secondary_color', '#ABCDEF')
            ->assertJsonPath('data.user.dmo.title_color', '#FFFFFF')
            ->assertJsonMissingPath('data.user.dmo.destination_name');
    }

    public function test_user_can_login_with_email(): void
    {
        $role = Role::query()->create(['name' => 'user', 'description' => 'Standard API access.']);

        $user = User::factory()->create([
            'name' => 'John Doe',
            'username' => 'johndoe',
            'email' => 'john@example.com',
            'password' => 'Password123!',
        ]);

        $user->roles()->attach($role->id);

        $this->postJson('/api/auth/login', [
            'email' => 'john@example.com',
            'password' => 'Password123!',
            'device_name' => 'phpunit',
        ])->assertOk()
            ->assertJsonPath('data.user.username', 'johndoe');
    }

    public function test_authenticated_user_can_logout_current_token(): void
    {
        $role = Role::query()->create(['name' => 'user', 'description' => 'Standard API access.']);

        $user = User::factory()->create();
        $user->roles()->attach($role->id);

        $token = $user->createToken('phpunit', ['user']);

        $this->withHeader('Authorization', 'Bearer '.$token->plainTextToken)
            ->postJson('/api/auth/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Logged out successfully.');

        $this->assertDatabaseMissing('personal_access_tokens', [
            'id' => $token->accessToken->id,
        ]);
    }
}
