<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Candidature;

$c = Candidature::find(1);
if (! $c) {
    echo "Candidature not found\n";
    exit(1);
}

echo "Candidature #" . $c->id . " statut=" . $c->statut . "\n";
