<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$admin = User::where('role', 'admin')->first();
if (! $admin) {
    echo "No admin user found\n";
    exit(1);
}

$old = $admin->email;
$admin->email = 'admin@gestion-candidatures.com';
$admin->save();

echo "Admin restored: id={$admin->id}, old_email={$old}, new_email={$admin->email}\n";
