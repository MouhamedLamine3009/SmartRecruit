# Script interactif pour configurer les credentials Mailtrap
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "  Configuration Mailtrap - SmartRecruit" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. Allez sur https://mailtrap.io/" -ForegroundColor Yellow
Write-Host "2. Connectez-vous a votre compte (gratuit)" -ForegroundColor Yellow
Write-Host "3. Dans Email Testing > Inboxes, cliquez sur My Inbox" -ForegroundColor Yellow
Write-Host "4. Cliquez sur l'onglet SMTP Settings" -ForegroundColor Yellow
Write-Host "5. Copiez le Username et le Password" -ForegroundColor Yellow
Write-Host ""

$username = Read-Host -Prompt "Entrez votre MAILTRAP USERNAME"
$password = Read-Host -Prompt "Entrez votre MAILTRAP PASSWORD" -AsSecureString
$passwordPlain = [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($password))

$envPath = 'c:\xampp\htdocs\SmartRecruit\.env'
$content = Get-Content $envPath -Raw

# Remplacer les placeholders
$content = $content -replace '<VOTRE_MAILTRAP_USERNAME>', $username
$content = $content -replace '<VOTRE_MAILTRAP_PASSWORD>', $passwordPlain

Set-Content $envPath $content -NoNewline

Write-Host ""
Write-Host "SUCCESS: Credentials Mailtrap mis a jour !" -ForegroundColor Green
Write-Host ""
Write-Host "Prochaine etape : videz le cache Laravel" -ForegroundColor Cyan
Write-Host "  php artisan config:clear" -ForegroundColor White
Write-Host ""
Write-Host "Puis testez l'envoi d'email dans l'application." -ForegroundColor Cyan

