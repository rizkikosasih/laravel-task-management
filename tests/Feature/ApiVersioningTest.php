<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiVersioningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_unversioned_api_routes_return_not_found(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Password123!'),
            'has_local_password' => true,
        ]);
        $user->assignRole('admin');
        $token = $user->createToken('version_check')->plainTextToken;

        $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'Password123!',
        ])->assertStatus(404)->assertJsonPath('success', false);

        $this->postJson('/api/auth/register', [
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertStatus(404)->assertJsonPath('success', false);

        $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->getJson('/api/auth/me')
            ->assertStatus(404)
            ->assertJsonPath('success', false);

        $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->getJson('/api/projects')
            ->assertStatus(404)
            ->assertJsonPath('success', false);

        $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->getJson('/api/tasks')
            ->assertStatus(404)
            ->assertJsonPath('success', false);

        $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->getJson('/api/notifications')
            ->assertStatus(404)
            ->assertJsonPath('success', false);

        $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->getJson('/api/admin/users')
            ->assertStatus(404)
            ->assertJsonPath('success', false);

        $this->getJson('/api/oauth/google/redirect')
            ->assertStatus(404)
            ->assertJsonPath('success', false);
    }

    public function test_versioned_v1_routes_and_openapi_configuration_are_active(): void
    {
        $user = User::factory()->create([
            'email' => 'v1.user@example.com',
            'password' => Hash::make('Password123!'),
            'has_local_password' => true,
        ]);
        $user->assignRole('member');

        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'v1.user@example.com',
            'password' => 'Password123!',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['token']]);

        $token = (string) $loginResponse->json('data.token');

        $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->getJson('/api/v1/auth/me')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->getJson('/api/v1/projects')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->getJson('/api/v1/tasks')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->getJson('/api/v1/notifications')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertStringEndsWith('/api/v1/auth/login', route('login'));
        $this->assertStringEndsWith('/api/v1/projects', route('projects.index'));
        $this->assertStringEndsWith('/api/v1/tasks', route('tasks.index'));
        $this->assertStringEndsWith('/api/v1/notifications', route('notifications.index'));
        $this->assertStringEndsWith('/api/v1/admin/users', route('admin.users.index'));

        $this->assertSame('api/v1', config('scramble.api_path'));
        $this->assertSame('1.0.0', config('scramble.info.version'));

        Gate::define('viewApiDocs', fn (): bool => true);

        $docsResponse = $this->getJson('/docs/api.json');
        $docsResponse->assertStatus(200)
            ->assertJsonPath('info.version', '1.0.0');

        $serverUrl = (string) $docsResponse->json('servers.0.url');
        $this->assertStringEndsWith('/api/v1', $serverUrl);
    }
}
