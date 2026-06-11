<?php
try {
    $db = new mysqli('127.0.0.1', 'root', '', 'SmartRecruit');
    
    if ($db->connect_error) {
        echo "❌ Erreur de connexion: " . $db->connect_error . "\n";
        exit(1);
    }
    
    // Créer une nouvelle candidature de test
    $candidat_id = 3; // Candidat Test
    $offre_id = 1;    // Offre Developpeur java (recruteur = senelamine893@gmail.com)
    
    $timestamp = date('Y-m-d H:i:s');
    $insert = $db->query("INSERT INTO candidatures (user_id, offre_id, statut, cv_path, pretention_salariale, created_at, updated_at) 
                          VALUES ($candidat_id, $offre_id, 'recu', 'test.pdf', 50000, '$timestamp', '$timestamp')");
    
    if (!$insert) {
        echo "❌ Erreur SQL: " . $db->error . "\n";
        exit(1);
    }
    
    $candidature_id = $db->insert_id;
    
    echo "✅ Candidature de test créée (ID: $candidature_id)\n";
    echo "   Candidat: Candidat Test (candidat@gestion-candidatures.com)\n";
    echo "   Offre: Developpeur java\n";
    echo "   Recruteur: muhamed sene <senelamine893@gmail.com>\n";
    echo "\nCréez une autre candidature via l'interface pour tester l'envoi d'email.\n";
    echo "Allez à http://127.0.0.1:8000/candidatures/1/creer\n";
    
    $db->close();
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    exit(1);
}
