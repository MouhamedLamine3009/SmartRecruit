<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Candidature;
use Illuminate\Support\Facades\Auth;

$c = Candidature::whereNotIn('statut', ['refuse', 'archive', 'annule'])->first();
if (! $c) {
    echo "NO_CAND\n";
    exit(0);
}

Auth::loginUsingId($c->user_id);

$ctrl = app(App\Http\Controllers\CandidatureController::class);
$ctrl->annuler($c);

echo "CANCELLED: " . $c->id . "\n";
