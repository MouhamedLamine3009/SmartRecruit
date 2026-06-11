<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$recruteur = User::where('role', 'recruteur')->first();
if (! $recruteur) {
    echo "No recruteur user found\n";
    exit(1);
}

$old = $recruteur->email;
$recruteur->email = 'recruteur@gestion-candidatures.com';
$recruteur->save();

echo "Recruteur restored: id={$recruteur->id}, old_email={$old}, new_email={$recruteur->email}\n";
