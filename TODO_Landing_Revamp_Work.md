# TODO - Landing page (revamp moderne/professionnel)

- [ ] Supprimer les éléments “enfantins” (emoji multiples, animations trop lourdes, cartes trop décorées)
- [ ] Harmoniser le layout: Header fixe + HERO premium + sections valeur (Features, Comment ça marche, Offres) + CTA + Footer
- [ ] Remplacer les emojis par icônes SVG / composants Tailwind
- [ ] Réduire les animations: garder uniquement micro-interactions (hover/focus) et animations légères (scroll fade)
- [ ] Nettoyer les scripts inline dupliqués (actuellement double bloc IntersectionObserver)
- [ ] Mettre des IDs/ancres cohérentes dans navbar: #hero, #offres, #features, #how-it-works, #entreprises (ou équivalent)
- [ ] Vérifier la logique Blade: `@auth/@guest`, `$featuredOffers` si présent, fallback sinon
- [ ] Ajuster le dark mode (classes existantes + pas de `:class` non initialisé)
- [ ] Mettre à jour `resources/views/welcome.blade.php`
- [ ] Test rapide: charger `/` en light et dark, vérifier navigation + affichage offres

