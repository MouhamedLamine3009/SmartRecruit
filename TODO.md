# TODO - Ajustement score IA (CvAnalysisService)

- [x] Modifier `app/Services/CvAnalysisService.php` pour appliquer STRICTEMENT `score = experience + hard_skills + projects + soft_skills` (suppression du fallback qui conservait `scoreClamped` quand `sum === 0`).
- [x] Recalculer `niveau` et `badge_color` à partir du `score` final pour garantir la compatibilité de l’échelle.
- [ ] Vérifier rapidement la cohérence du JSON renvoyé (clamp maxima, type, présence des clés).
- [x] Lancer une vérification PHP (`php -l`) : OK.


