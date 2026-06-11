<?php
try {
    $db = new mysqli('127.0.0.1', 'root', '', 'SmartRecruit');
    
    if ($db->connect_error) {
        echo "❌ Erreur de connexion: " . $db->connect_error . "\n";
        exit(1);
    }
    
    echo "=== COLONNES TABLE OFFRES ===\n";
    $columns = $db->query("DESCRIBE offres");
    while ($row = $columns->fetch_assoc()) {
        echo $row['Field'] . " | Type: " . $row['Type'] . "\n";
    }
    
    echo "\n=== OFFRES (ALL COLUMNS) ===\n";
    $offres = $db->query("SELECT * FROM offres LIMIT 3");
    if ($offres) {
        while ($row = $offres->fetch_assoc()) {
            echo json_encode($row) . "\n";
        }
    }
    
    $db->close();
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    exit(1);
}
