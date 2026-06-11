<?php
try {
    $db = new mysqli('127.0.0.1', 'root', '', 'SmartRecruit');
    
    if ($db->connect_error) {
        echo "❌ Erreur de connexion: " . $db->connect_error . "\n";
        exit(1);
    }
    
    echo "=== DERNIÈRES CANDIDATURES CRÉÉES ===\n\n";
    
    $result = $db->query("SELECT c.id, c.user_id, c.offre_id, c.statut, c.created_at, u.name, u.email, o.titre 
                          FROM candidatures c
                          LEFT JOIN users u ON u.id = c.user_id
                          LEFT JOIN offres o ON o.id = c.offre_id
                          ORDER BY c.created_at DESC
                          LIMIT 10");
    
    if (!$result) {
        echo "❌ Erreur SQL: " . $db->error . "\n";
        exit(1);
    }
    
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id'] . " | Candidat: " . $row['name'] . " (" . $row['email'] . ")\n";
        echo "  Offre: " . $row['titre'] . " (ID: " . $row['offre_id'] . ")\n";
        echo "  Statut: " . $row['statut'] . " | Créé: " . $row['created_at'] . "\n\n";
    }
    
    echo "\n=== RECRUTEUR DE L'OFFRE #1 ===\n";
    $recruiter = $db->query("SELECT user_id, titre FROM offres WHERE id = 1")->fetch_assoc();
    if ($recruiter) {
        $recruiter_user = $db->query("SELECT id, name, email FROM users WHERE id = " . $recruiter['user_id'])->fetch_assoc();
        echo "Offre: " . $recruiter['titre'] . "\n";
        echo "Recruteur: " . $recruiter_user['name'] . " <" . $recruiter_user['email'] . ">\n";
    }
    
    $db->close();
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    exit(1);
}
