<?php
try {
    $db = new mysqli('127.0.0.1', 'root', '', 'SmartRecruit');
    
    if ($db->connect_error) {
        echo "❌ Erreur de connexion: " . $db->connect_error . "\n";
        exit(1);
    }
    
    echo "=== OFFRES ===\n";
    $offres = $db->query("SELECT id, titre, recruteur_id FROM offres LIMIT 5");
    while ($row = $offres->fetch_assoc()) {
        echo "ID: " . $row['id'] . " | Titre: " . $row['titre'] . " | Recruteur ID: " . $row['recruteur_id'] . "\n";
    }
    
    echo "\n=== RECRUTEURS ===\n";
    $recruiters = $db->query("SELECT id, name, email FROM users WHERE role = 'recruteur'");
    while ($row = $recruiters->fetch_assoc()) {
        echo "ID: " . $row['id'] . " | Nom: " . $row['name'] . " | Email: " . $row['email'] . "\n";
    }
    
    echo "\n=== ADMINS ===\n";
    $admins = $db->query("SELECT id, name, email FROM users WHERE role = 'admin'");
    while ($row = $admins->fetch_assoc()) {
        echo "ID: " . $row['id'] . " | Nom: " . $row['name'] . " | Email: " . $row['email'] . "\n";
    }
    
    $db->close();
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    exit(1);
}
