<?php
$logFile = 'C:\\xampp\\htdocs\\SmartRecruit\\storage\\logs\\laravel.log';

if (!file_exists($logFile)) {
    echo "❌ Fichier log non trouvé: $logFile\n";
    exit(1);
}

$content = file_get_contents($logFile);
$lines = explode("\n", $content);

// Afficher les 100 dernières lignes
$lastLines = array_slice($lines, -100);

echo "=== DERNIÈRES LIGNES DU LOG LARAVEL ===\n\n";
foreach ($lastLines as $line) {
    if (trim($line)) {
        echo $line . "\n";
    }
}

echo "\n\n=== RECHERCHE D'ERREURS MAIL ===\n";
foreach ($lastLines as $line) {
    if (stripos($line, 'mail') !== false || stripos($line, 'error') !== false || stripos($line, 'exception') !== false) {
        echo $line . "\n";
    }
}
