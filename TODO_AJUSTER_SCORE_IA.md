# TODO_AJUSTER_SCORE_IA

## Constat
- Le stepper affiche “Analyse IA” (statut `en_examen`) mais le score reste `NULL`.

## Cause
- `App\Services\CvAnalysisService::remplirScoreManquant()` retourne `null` (pas d’implémentation).

## Plan de correction
1. Implémenter `remplirScoreManquant(Candidature $candidature)`.
2. Récupérer le texte CV depuis `cv_path` (disk `private`).
3. Récupérer la description de l’offre depuis `Offre` (champ `description` confirmé via modèle `Offre`).
4. Appeler `analyze($cvText, $jobDescription)`.
5. Mettre à jour `Candidature` : `score`, `niveau` (si champ existe), `commentaire_recruteur` (ou équivalent), etc.
6. Ajuster le `AnalyseCvJob` pour stocker le résultat (s’il dépendait d’un ancien contrat de méthode).

## Test manuel
- Poster une candidature.
- Vérifier en DB que `candidatures.score` passe à une valeur numérique.
- Vérifier que l’affichage du score dans `resources/views/livewire/candidat/mes-candidatures.blade.php` se rend bien.

