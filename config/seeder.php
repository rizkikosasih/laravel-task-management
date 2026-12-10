<?php

declare(strict_types=1);

return [
    'admin' => [
        'name' => env('SEED_ADMIN_NAME', 'Administrator'),
        'email' => env('SEED_ADMIN_EMAIL', 'admin@example.com'),
        'password' => env('SEED_ADMIN_PASSWORD'),
    ],
    'secondary_admin' => [
        'name' => env('SEED_SECONDARY_ADMIN_NAME', 'Admin Sekunder'),
        'email' => env('SEED_SECONDARY_ADMIN_EMAIL', 'admin.sekunder@example.com'),
    ],
    'default_password' => env('SEED_DEFAULT_PASSWORD'),
];
