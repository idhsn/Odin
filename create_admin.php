<?php
use App\Models\User;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'admin@odinson.com';
$password = 'password123';

echo "Creating user...\n";

// Use Eloquent to ensure casts are applied
$user = User::where('email', $email)->first();

if (!$user) {
    $user = new User();
    $user->email = $email;
    $user->name = 'Admin User';
}

// Set plain password; Model cast 'hashed' will handle it.
$user->password = $password;
$user->is_active = true;
$user->save();

echo "User Ready.\n";
echo "Email: $email\n";
echo "Password: $password\n";
