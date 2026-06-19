# TODO - Templates de messages IA (réduction tokens)

## Objectif
Générer des messages “prêts à envoyer” basés sur des templates par statut (convoque/refuse/accepte/etc.) au lieu d’appeler Groq au changement de statut.
Le recruteur garde la main : il modifie le contenu avant validation/envoi.

## Étapes
1. (Relecture) Vérifier mapping statut -> type message.
   - `CandidatureController@changerStatut` gère `convoque/refuse/accepte`.
   - `GroqService` supporte `acceptation` aussi.
   - `messages` en DB actuellement ne liste que `accuse_reception`, `convocation`, `refus` côté UI Livewire.

2. Ajouter une génération sans IA
   - Dans `app/Services/GroqService.php`, ajouter une méthode `genererMessageTemplate(string $type, Candidature $candidature, ?string $dateEntretien=null): ?Message|array`.
   - Produire du texte “Objet : ...” + 2/3 paragraphes max, sans placeholders type `[NOM]`.

3. Créer le message à la place de l’appel Groq
   - Modifier `app/Http/Controllers/CandidatureController.php`:
     - Remplacer les appels `groqService->genererMessage(...)` par la création d’un `Message::create([...])` avec le contenu template.
     - Mettre `statut_envoi = 'genere'`.

4. Alignement `type`
   - Ajouter/aligner `type` pour `accepte` (actuellement probablement `acceptation` côté Groq).
   - Mettre à jour UI/labels si besoin.

5. Optionnel : fallback IA
   - Ajouter un bouton “Rafraîchir avec IA” (garde Groq) sur la vue Livewire, mais non obligatoire pour la première passe.

6. Tests manuels
   - Changer statut -> vérifier qu’un message s’affiche immédiatement.
   - Vérifier édition + sauvegarde (textarea) -> l’utilisateur modifie bien le message.

## Fait / À faire
- [ ] 1. Relecture mapping statut/type
- [ ] 2. Ajouter `genererMessageTemplate` dans `GroqService`
- [ ] 3. Modifier `CandidatureController@changerStatut`
- [ ] 4. Alignement type/label (acceptation, etc.)
- [ ] 5. (Optionnel) bouton refresh IA
- [ ] 6. Tests manuels

