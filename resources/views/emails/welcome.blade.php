<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue sur SmartRecruit</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            background-color: #4f46e5;
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
            color: #333333;
            line-height: 1.6;
        }
        .footer {
            background-color: #f9fafb;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Bienvenue sur SmartRecruit !</h1>
        </div>
        <div class="content">
            <p>Bonjour,</p>
            <p>Nous sommes ravis de vous accueillir sur <strong>SmartRecruit</strong>, votre plateforme de recrutement intelligente.</p>
            <p>Notre solution utilise l'intelligence artificielle pour optimiser votre processus de recrutement et vous aider à trouver les meilleurs talents.</p>
            <p>Si vous avez des questions, n'hésitez pas à contacter notre équipe.</p>
            <p>Cordialement,<br>L'équipe SmartRecruit</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} SmartRecruit. Tous droits réservés.</p>
        </div>
    </div>
</body>
</html>

