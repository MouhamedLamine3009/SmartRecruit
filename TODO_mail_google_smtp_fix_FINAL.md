# Fix Gmail SMTP (535-5.7.8 BadCredentials) — Laravel

## 1) Cause
Google SMTP rejette souvent le **mot de passe du compte**.
→ Utiliser obligatoirement un **App Password** si la 2FA est activée.

## 2) Vérifier .env (valeurs typiques)
Définir :
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=smartrecruit338@gmail.com
MAIL_PASSWORD=APP_PASSWORD_Ici
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=smartrecruit338@gmail.com
MAIL_FROM_NAME="SmartRecruit"
```
> Le `MAIL_PASSWORD` doit être le **App Password** Google (pas le mot de passe du compte).

## 3) Nettoyer le cache Laravel
```bash
php artisan config:clear
php artisan cache:clear
```

## 4) Re-test en console
- Exécuter un envoi test (ex: `php artisan tinker` ou ton script `scripts/test_smtp.php`).

## 5) Si ça échoue encore
- Confirmer que l’adresse `MAIL_USERNAME` correspond exactement à l’adresse du compte Gmail.
- Recréer un nouveau **App Password** et le remplacer.
- Vérifier qu’on utilise bien STARTTLS (`MAIL_PORT=587`).

