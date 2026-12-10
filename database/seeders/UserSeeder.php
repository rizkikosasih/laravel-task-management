<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;

use function count;

use Illuminate\Database\Seeder;

use function is_string;
use function random_int;
use function strlen;
use function trim;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminName = $this->resolveStringConfig('seeder.admin.name', 'Administrator');
        $adminEmail = $this->resolveStringConfig('seeder.admin.email', 'admin@example.com');
        $adminPassword = $this->resolvePassword(
            config('seeder.admin.password'),
            "Akun Admin Utama ({$adminEmail})",
            'SEED_ADMIN_PASSWORD',
        );

        $secondaryName = $this->resolveStringConfig('seeder.secondary_admin.name', 'Admin Sekunder');
        $secondaryEmail = $this->resolveStringConfig('seeder.secondary_admin.email', 'admin.sekunder@example.com');
        $defaultPassword = $this->resolvePassword(
            config('seeder.default_password'),
            "Akun Admin Sekunder ({$secondaryEmail}) & Member Seeder",
            'SEED_DEFAULT_PASSWORD',
        );

        $admin = User::factory()->create([
            'name' => $adminName,
            'email' => $adminEmail,
            'password' => $adminPassword,
        ]);

        $admin->assignRole('admin');

        $secondaryAdmin = User::factory()->create([
            'name' => $secondaryName,
            'email' => $secondaryEmail,
            'password' => $defaultPassword,
        ]);

        $secondaryAdmin->assignRole('admin');

        $members = User::factory(5)->create([
            'password' => $defaultPassword,
        ]);

        foreach ($members as $member) {
            $member->assignRole('member');
        }
    }

    private function resolveStringConfig(string $key, string $fallback): string
    {
        $value = config($key);

        if (is_string($value) && trim($value) !== '') {
            return trim($value);
        }

        return $fallback;
    }

    private function resolvePassword(mixed $configuredPassword, string $label, string $envKey): string
    {
        if (is_string($configuredPassword) && trim($configuredPassword) !== '') {
            return $configuredPassword;
        }

        $generated = $this->generateCompliantPassword(16);

        $this->command?->warn(sprintf(
            '[UserSeeder] %s kosong. Kata sandi acak untuk %s: %s',
            $envKey,
            $label,
            $generated,
        ));

        return $generated;
    }

    private function generateCompliantPassword(int $length = 16): string
    {
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $symbols = '!@#$%^&*()-_=+';
        $all = $lowercase.$uppercase.$numbers.$symbols;

        $chars = [
            $lowercase[random_int(0, strlen($lowercase) - 1)],
            $uppercase[random_int(0, strlen($uppercase) - 1)],
            $numbers[random_int(0, strlen($numbers) - 1)],
            $symbols[random_int(0, strlen($symbols) - 1)],
        ];

        $maxAll = strlen($all) - 1;

        for ($i = count($chars); $i < $length; $i++) {
            $chars[] = $all[random_int(0, $maxAll)];
        }

        for ($i = count($chars) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$chars[$i], $chars[$j]] = [$chars[$j], $chars[$i]];
        }

        return implode('', $chars);
    }
}
