<?php
require_once __DIR__ . '/../bootstrap/app.php';

use App\Models\User;
use Illuminate\Support\Facades\DB;

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    // Récupérer le recruteur (id=2)
    $recruiter = User::where('role', 'recruteur')->first();
    
    if (!$recruiter) {
        echo "❌ Aucun recruteur trouvé.\n";
        exit(1);
    }
    
    $oldEmail = $recruiter->email;
    
    // Mettre à jour l'email
    $recruiter->update([
        'email' => 'senelamine893@gmail.com'
    ]);
    
    echo "✅ Email du recruteur mis à jour !\n";
    echo "ID: " . $recruiter->id . "\n";
    echo "Ancien email: " . $oldEmail . "\n";
    echo "Nouvel email: " . $recruiter->email . "\n";
} catch (\Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    exit(1);
}
