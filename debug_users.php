<?php
use App\Models\User;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Checking Users...\n";
$users = User::all();
foreach($users as $user) {
    echo "ID: {$user->id} | Name: {$user->name} | Email: {$user->email} | Is Active: " . var_export($user->is_active, true) . "\n";
}

if ($users->isEmpty()) {
    echo "No users found.\n";
}
