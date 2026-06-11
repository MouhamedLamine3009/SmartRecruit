# Configuration Mailtrap pour SmartRecruit

## Etape 1 : Creer un compte Mailtrap (gratuit)

1. Rendez-vous sur https://mailtrap.io/
2. Creez un compte gratuit (via Google, GitHub ou email)
3. Une fois connecte, allez dans **Email Testing** > **Inboxes**
4. Cliquez sur **My Inbox** (ou creez une nouvelle inbox)

## Etape 2 : Recuperer vos credentials SMTP

Dans votre inbox Mailtrap :
1. Cliquez sur l'icone **Settings** (engrenage) ou l'onglet **SMTP Settings**
2. Selectionnez **SMTP** dans le menu deroulant
3. Recuperez les informations suivantes :
   - **Username** (ex: `1234567890abcdef`)
   - **Password** (ex: `1a2b3c4d5e6f7g8h`)

## Etape 3 : Configurer le fichier .env

Ouvrez le fichier `.env` a la racine du projet et remplacez les placeholders :

```env
MAIL_USERNAME=<VOTRE_MAILTRAP_USERNAME>
MAIL_PASSWORD=<VOTRE_MAILTRAP_PASSWORD>
```

Par vos vraies credentials Mailtrap, par exemple :

```env
MAIL_USERNAME=1234567890abcdef
MAIL_PASSWORD=1a2b3c4d5e6f7g8h
```

## Etape 4 : Tester l'envoi d'email

1. Redemarrez votre serveur Laravel si necessaire
2. Connectez-vous en tant que **recruteur**
3. Allez sur une candidature : `http://127.0.0.1:8000/recruteur/candidatures/1`
4. Generez un message IA (convocation ou refus)
5. Cliquez sur **"Envoyer l'Email"**
6. Retournez sur **Mailtrap** dans votre navigateur
7. Vous verrez l'email arrive dans votre inbox !

## Configuration actuelle dans .env

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=<VOTRE_MAILTRAP_USERNAME>   <-- A REMPLACER
MAIL_PASSWORD=<VOTRE_MAILTRAP_PASSWORD>   <-- A REMPLACER
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@smartrecruit.test"
MAIL_FROM_NAME="SmartRecruit Test"
```

## Pourquoi Mailtrap ?

- **Gratuit** jusqu'a 100 emails/test
- **Securise** : les emails ne partent jamais vers de vraies boites
- **Debug facile** : vous voyez exactement le contenu HTML/texte de chaque email
- **Parfait pour les tests** en developpement local

## En cas de probleme

Si vous voyez encore une erreur apres configuration :
```bash
php artisan config:clear
php artisan cache:clear
```
Puis reessayez d'envoyer un email.

