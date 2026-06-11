<?php
try {
    $db = new mysqli('127.0.0.1', 'root', '', 'SmartRecruit');
    
    if ($db->connect_error) {
        echo "❌ Erreur de connexion: " . $db->connect_error . "\n";
        exit(1);
    }
    
    // Vérifier qui a cet email
    $check = $db->query("SELECT id, name, email, role FROM users WHERE email = 'senelamine893@gmail.com'");
    
    echo "Utilisateurs avec senelamine893@gmail.com:\n";
    while ($row = $check->fetch_assoc()) {
        echo "ID: " . $row['id'] . " | Nom: " . $row['name'] . " | Email: " . $row['email'] . " | Rôle: " . $row['role'] . "\n";
    }
    
    echo "\nTous les recruteurs:\n";
    $recruiters = $db->query("SELECT id, name, email, role FROM users WHERE role = 'recruteur'");
    while ($row = $recruiters->fetch_assoc()) {
        echo "ID: " . $row['id'] . " | Nom: " . $row['name'] . " | Email: " . $row['email'] . "\n";
    }
    
    $db->close();
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    exit(1);
}
