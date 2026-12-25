<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$email = getenv('ADMIN_EMAIL');
$password = getenv('ADMIN_PASSWORD');

if ($email && $password && ! App\Models\User::where('email', $email)->exists()) {
    App\Models\User::forceCreate([
        'name' => 'Admin',
        'email' => $email,
        'password' => Illuminate\Support\Facades\Hash::make($password),
        'role' => 'super_admin',
    ]);
    echo "Admin created\n";
}
