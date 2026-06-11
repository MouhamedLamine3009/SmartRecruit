<?php
try {
    $db = new mysqli('127.0.0.1', 'root', '', 'SmartRecruit');
    
    if ($db->connect_error) {
        echo "❌ Erreur de connexion: " . $db->connect_error . "\n";
        exit(1);
    }
    
    // Mettre à jour l'email du recruteur
    $result = $db->query("UPDATE users SET email = 'senelamine893@gmail.com' WHERE role = 'recruteur' LIMIT 1");
    
    if (!$result) {
        echo "❌ Erreur SQL: " . $db->error . "\n";
        exit(1);
    }
    
    echo "✅ Email du recruteur mis à jour !\n";
    echo "Rows affected: " . $db->affected_rows . "\n";
    
    // Vérifier
    $check = $db->query("SELECT id, name, email FROM users WHERE role = 'recruteur'");
    if ($row = $check->fetch_assoc()) {
        echo "ID: " . $row['id'] . "\n";
        echo "Nom: " . $row['name'] . "\n";
        echo "Email: " . $row['email'] . "\n";
    }
    
    $db->close();
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    exit(1);
}
