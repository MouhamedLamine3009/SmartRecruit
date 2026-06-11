# TODO - Message de confirmation suppression utilisateur (Admin)

## Information
- Page concernée: `http://127.0.0.1:8000/admin/utilisateurs`
- Action concernée: bouton **Supprimer** sur chaque utilisateur
- Problème: `confirm()` navigateur en mode sombre/claire + pas centré dans la vue

## Steps
1. Comprendre le markup actuel du bouton Supprimer dans `resources/views/livewire/admin/gestion-utilisateurs.blade.php`.
2. Remplacer le `onsubmit="return confirm(...)"` par une modale Blade/Tailwind (centrée).
3. Assurer un design compatible dark/light via classes Tailwind (`dark:*`).
4. Utiliser un formulaire POST/DELETE vers `admin.utilisateurs.destroy` après validation modale.
5. Prévoir l’affichage du message de confirmation (et/ou après suppression) dans la vue (alert box centrée si besoin) en utilisant `session('success'|'error')` déjà présent.
6. Tester: suppression d’un utilisateur et vérification du message + centrage + mode dark.

