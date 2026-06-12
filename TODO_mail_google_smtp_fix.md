# Fix SMTP Gmail 535-5.7.8 BadCredentials

## Constats
- Erreur Gmail: `535-5.7.8 Username and Password not accepted`.
- Même si `.env` a un mot de passe, Google refuse souvent le **mot de passe de compte** pour SMTP.

## Actions à faire
1. Vérifier `.env`:
   - `MAIL_MAILER=smtp`
   - `MAIL_HOST=smtp.gmail.com`
   - `MAIL_PORT=587` (ou 465)
   - `MAIL_USERNAME` = adresse exacte (sans espaces)
   - `MAIL_PASSWORD` = **App Password** si 2FA activé.
2. Créer un **App Password** sur Google Account (si 2FA activé) et le coller dans `MAIL_PASSWORD`.
3. Nettoyer cache config Laravel:
   - `php artisan config:clear`
   - (optionnel) `php artisan cache:clear`
4. Retenter l’envoi.

## Note
- Si OAuth2 requis: config différent (XOAUTH2), sinon utiliser App Password.

