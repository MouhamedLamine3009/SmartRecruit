# TODO - Convocation avec date/heure (IA)

- [x] Choix retenu: sans migration (la date/heure sera incluse uniquement dans le texte généré).
- [ ] Modifier `app/Livewire/Recruteur/GenerateurMessageIa.php` pour gérer une date/heure d’entretien (propriété + envoi au service).

- [ ] Modifier `resources/views/livewire/recruteur/generateur-message-ia.blade.php` pour afficher date + heure (inputs) avant génération (uniquement pour type convocation).
- [ ] Modifier `app/Services/GroqService.php` pour intégrer la date/heure choisie dans le prompt `convocation`.

- [ ] Faire un contrôle rapide : génération, affichage du message (date incluse), pas de régression sur les autres types.

