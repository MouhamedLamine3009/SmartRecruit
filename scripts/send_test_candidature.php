<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Candidature;
use App\Models\Offre;
use App\Models\User;
use App\Notifications\NouvelleCandidatureNotification;
use Illuminate\Support\Facades\Notification;

$offre = Offre::first();
$candidat = User::where('role', 'candidat')->first();
if (! $offre || ! $candidat) {
    echo "Missing offre or candidat\n";
    exit(1);
}

$candidature = Candidature::create([
    'user_id' => $candidat->id,
    'offre_id' => $offre->id,
    'statut' => 'recu',
    'cv_path' => 'cvs/test-cv.pdf',
]);

$admins = User::where('role', 'admin')->get();
$recruteur = $offre->recruteur;
$notifiables = $admins;
if ($recruteur) {
    $notifiables = $notifiables->push($recruteur)->unique('id');
}

$texteNotification = "Objet : Nouvelle candidature pour {$offre->titre}\n\nLe candidat {$candidat->name} vient de postuler pour l'offre '{$offre->titre}'.";

Notification::send($notifiables, new NouvelleCandidatureNotification($candidature, $texteNotification));

echo "Notification sent to: " . implode(', ', $notifiables->pluck('email')->toArray()) . "\n";
