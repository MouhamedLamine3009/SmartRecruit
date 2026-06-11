<?php
/**
 * Script pour tester l'envoi d'email via SMTP Gmail
 */

// Charger Composer autoloader
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // Configuration SMTP
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'smartrecruit338@gmail.com';
    $mail->Password = 'lkojynshhbosujfn';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    
    // Destinataire et expéditeur
    $mail->setFrom('smartrecruit338@gmail.com', 'SmartRecruit');
    $mail->addAddress('senelamine893@gmail.com', 'Muhamed Sene');
    
    // Contenu
    $mail->isHTML(true);
    $mail->Subject = 'Test Email - Nouvelle Candidature';
    $mail->Body = '<p>Bonjour,</p>
                   <p>Test d\'email pour vérifier la configuration SMTP.</p>
                   <p>Si vous recevez ce message, la configuration est correcte.</p>
                   <p>Cordialement,<br>SmartRecruit</p>';
    $mail->AltBody = 'Test d\'email pour vérifier la configuration SMTP.';
    
    // Envoyer
    if ($mail->send()) {
        echo "✅ Email envoyé avec succès à senelamine893@gmail.com\n";
    } else {
        echo "❌ Erreur lors de l'envoi: " . $mail->ErrorInfo . "\n";
    }
} catch (Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "\n";
    echo "Détails: " . $mail->ErrorInfo . "\n";
}
