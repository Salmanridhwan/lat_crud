<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$admin = User::firstOrCreate(
    ['email' => 'admin@example.com'],
    ['name' => 'Admin User', 'password' => Hash::make('password'), 'role' => 'admin']
);
echo "ADMIN_ID=" . $admin->id . "\n";

$user = User::firstOrCreate(
    ['email' => 'user@example.com'],
    ['name' => 'Regular User', 'password' => Hash::make('password'), 'role' => 'user']
);
echo "USER_ID=" . $user->id . "\n";
