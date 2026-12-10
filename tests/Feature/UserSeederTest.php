<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Tests\TestCase;

class UserSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_user_seeder_uses_configured_env_credentials_without_printing_passwords(): void
    {
        config()->set('seeder', [
            'admin' => [
                'name' => 'Admin Env',
                'email' => 'admin.env@example.com',
                'password' => 'EnvAdmin#123',
            ],
            'secondary_admin' => [
                'name' => 'Admin Kedua Env',
                'email' => 'admin2.env@example.com',
            ],
            'default_password' => 'EnvMember#456',
        ]);

        $exitCode = Artisan::call('db:seed', ['--class' => UserSeeder::class]);
        $output = Artisan::output();

        $this->assertSame(0, $exitCode);
        $this->assertStringNotContainsString('SEED_ADMIN_PASSWORD kosong', $output);
        $this->assertStringNotContainsString('SEED_DEFAULT_PASSWORD kosong', $output);

        $primaryAdmin = User::where('email', 'admin.env@example.com')->firstOrFail();
        $this->assertSame('Admin Env', $primaryAdmin->name);
        $this->assertTrue($primaryAdmin->hasRole('admin'));
        $this->assertTrue(Hash::check('EnvAdmin#123', (string) $primaryAdmin->password));

        $secondaryAdmin = User::where('email', 'admin2.env@example.com')->firstOrFail();
        $this->assertSame('Admin Kedua Env', $secondaryAdmin->name);
        $this->assertTrue($secondaryAdmin->hasRole('admin'));
        $this->assertTrue(Hash::check('EnvMember#456', (string) $secondaryAdmin->password));

        $members = User::role('member')->get();
        $this->assertCount(5, $members);
        foreach ($members as $member) {
            $this->assertTrue(Hash::check('EnvMember#456', (string) $member->password));
        }
    }

    public function test_user_seeder_generates_and_prints_compliant_passwords_when_env_is_empty(): void
    {
        config()->set('seeder', [
            'admin' => [
                'name' => 'Admin Fallback',
                'email' => 'fallback.admin@example.com',
                'password' => null,
            ],
            'secondary_admin' => [
                'name' => 'Admin Fallback Kedua',
                'email' => 'fallback.admin2@example.com',
            ],
            'default_password' => '',
        ]);

        $exitCode = Artisan::call('db:seed', ['--class' => UserSeeder::class]);
        $output = Artisan::output();

        $this->assertSame(0, $exitCode);

        $this->assertMatchesRegularExpression('/\[UserSeeder\] SEED_ADMIN_PASSWORD kosong\. Kata sandi acak untuk .+?: (\S+)/', $output);
        $this->assertMatchesRegularExpression('/\[UserSeeder\] SEED_DEFAULT_PASSWORD kosong\. Kata sandi acak untuk .+?: (\S+)/', $output);

        preg_match('/\[UserSeeder\] SEED_ADMIN_PASSWORD kosong\. Kata sandi acak untuk .+?: (\S+)/', $output, $adminMatch);
        preg_match('/\[UserSeeder\] SEED_DEFAULT_PASSWORD kosong\. Kata sandi acak untuk .+?: (\S+)/', $output, $defaultMatch);

        $generatedAdminPassword = $adminMatch[1] ?? '';
        $generatedDefaultPassword = $defaultMatch[1] ?? '';

        foreach ([$generatedAdminPassword, $generatedDefaultPassword] as $candidate) {
            $validator = Validator::make(
                ['password' => $candidate],
                ['password' => ['required', Password::min(8)->letters()->numbers()->symbols()]],
            );
            $this->assertFalse($validator->fails(), 'Kata sandi acak wajib memenuhi kebijakan kompleksitas.');
        }

        $primaryAdmin = User::where('email', 'fallback.admin@example.com')->firstOrFail();
        $this->assertTrue(Hash::check($generatedAdminPassword, (string) $primaryAdmin->password));

        $secondaryAdmin = User::where('email', 'fallback.admin2@example.com')->firstOrFail();
        $this->assertTrue(Hash::check($generatedDefaultPassword, (string) $secondaryAdmin->password));

        $members = User::role('member')->get();
        $this->assertCount(5, $members);
        foreach ($members as $member) {
            $this->assertTrue(Hash::check($generatedDefaultPassword, (string) $member->password));
        }
    }
}
