<?php
try {
    $db = new mysqli('127.0.0.1', 'root', '', 'SmartRecruit');
    
    if ($db->connect_error) {
        echo "❌ Erreur de connexion: " . $db->connect_error . "\n";
        exit(1);
    }
    
    echo "=== RECRUTEURS ===\n";
    $recruiters = $db->query("SELECT id, name, email FROM users WHERE role = 'recruteur'");
    while ($row = $recruiters->fetch_assoc()) {
        echo "ID: " . $row['id'] . " | Nom: " . $row['name'] . " | Email: " . $row['email'] . "\n";
    }
    
    echo "\n=== OFFRES CRÉÉES PAR CHAQUE RECRUTEUR ===\n";
    $offres_per_recruiter = $db->query("SELECT user_id, COUNT(*) as count FROM offres GROUP BY user_id");
    while ($row = $offres_per_recruiter->fetch_assoc()) {
        $recruiter = $db->query("SELECT name, email FROM users WHERE id = " . $row['user_id'])->fetch_assoc();
        echo "Recruteur ID " . $row['user_id'] . " (" . $recruiter['email'] . "): " . $row['count'] . " offres\n";
    }
    
    echo "\n=== SOLUTION ===\n";
    echo "Modifier l'offre #1 pour que user_id = 4 (senelamine893@gmail.com)\n";
    
    // Modifier l'offre
    $update = $db->query("UPDATE offres SET user_id = 4 WHERE id = 1");
    if ($update) {
        echo "✅ Offre #1 mise à jour vers user_id = 4\n";
        
        $check = $db->query("SELECT id, titre, user_id FROM offres WHERE id = 1")->fetch_assoc();
        echo "Vérification: " . json_encode($check) . "\n";
    }
    
    $db->close();
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    exit(1);
}
