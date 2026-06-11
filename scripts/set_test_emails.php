<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$adminEmail = 'test-admin@example.com';
$recruteurEmail = 'test-recruteur@example.com';

$admin = User::where('role', 'admin')->first();
$recruteur = User::where('role', 'recruteur')->first();

if ($admin) {
    $old = $admin->email;
    $admin->email = $adminEmail;
    $admin->save();
    echo "Admin updated: id={$admin->id}, old_email={$old}, new_email={$adminEmail}\n";
} else {
    echo "No admin user found\n";
}

if ($recruteur) {
    $old = $recruteur->email;
    $recruteur->email = $recruteurEmail;
    $recruteur->save();
    echo "Recruteur updated: id={$recruteur->id}, old_email={$old}, new_email={$recruteurEmail}\n";
} else {
    echo "No recruteur user found\n";
}
