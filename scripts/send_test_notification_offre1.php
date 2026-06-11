<?php
require_once __DIR__ . '/../bootstrap/app.php';

use App\Models\Candidature;
use App\Models\Offre;
use App\Models\User;
use App\Notifications\NouvelleCandidatureNotification;
use Illuminate\Support\Facades\Notification;

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    // Créer une candidature de test pour l'offre #1
    $offre = Offre::find(1);
    if (!$offre) {
        echo "❌ Offre #1 non trouvée\n";
        exit(1);
    }
    
    // Utiliser un candidat existant ou le créer
    $candidat = User::where('role', 'candidat')->first();
    if (!$candidat) {
        echo "❌ Aucun candidat trouvé\n";
        exit(1);
    }
    
    // Créer une candidature
    $candidature = Candidature::create([
        'user_id' => $candidat->id,
        'offre_id' => $offre->id,
        'statut' => 'recu',
        'cv_path' => 'test.pdf',
        'pretention_salariale' => 50000,
    ]);
    
    echo "✅ Candidature créée (ID: " . $candidature->id . ")\n";
    echo "   Candidat: " . $candidat->email . "\n";
    echo "   Offre: " . $offre->titre . "\n";
    echo "   Recruteur de l'offre: ID " . $offre->user_id . "\n";
    
    // Récupérer les recruteurs et admins
    $admins = User::where('role', 'admin')->get();
    $recruteur = $offre->recruteur;
    $notifiables = $admins;
    if ($recruteur) {
        $notifiables = $notifiables->push($recruteur)->unique('id');
    }
    
    echo "\n✉️  Notification envoyée à:\n";
    foreach ($notifiables as $user) {
        echo "   - " . $user->name . " <" . $user->email . ">\n";
    }
    
    // Envoyer la notification
    $texteNotification = "Objet : Nouvelle candidature pour " . $offre->titre . "\n\n" .
                         "Le candidat " . $candidat->name . " vient de postuler pour l'offre '" . $offre->titre . "'.";
    
    Notification::send($notifiables, new NouvelleCandidatureNotification($candidature, $texteNotification));
    
    echo "\n✅ Notification envoyée avec succès !\n";
    
} catch (\Throwable $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
