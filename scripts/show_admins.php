<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$admins = User::where('role', 'admin')->get();
$recruteurs = User::where('role', 'recruteur')->get();

echo "Admins:\n";
foreach ($admins as $u) {
    echo "id={$u->id} name={$u->name} email={$u->email}\n";
}

echo "\nRecruteurs:\n";
foreach ($recruteurs as $u) {
    echo "id={$u->id} name={$u->name} email={$u->email}\n";
}
