# TODO - Adaptation landing page (welcome.blade.php)

- [x] Inspecter `resources/views/welcome.blade.php`
- [x] Vérifier routes/variables utilisées (via `routes/web.php`, `layouts/app.blade.php`, `accueil_new.blade.php`)
- [ ] Adapter le design de `welcome.blade.php` pour qu’il soit cohérent avec le style utilisé dans les autres pages (classes Tailwind, structure similaire à `accueil.blade.php` / `accueil_new.blade.php`, navbar/sections/CTA)
- [ ] Harmoniser les IDs de sections (ex: `hero`, `offres`, `how`, `entreprises`) et les ancres dans la navbar
- [ ] Supprimer les styles/JS inline “spécifiques” à l’ancienne landing si redondants (laisser uniquement ceux utiles)
- [ ] Garder les dynamiques Blade : `@auth/@guest`, `$featuredOffers` si présent, fallback si non passé
- [ ] Ajouter les garde-fous sur les routes (utiliser `route(...)` quand dispo : `accueil`, `offres.index`, `offres.show`, `login`, `register`, `dashboard`)
- [ ] Vérifier que la landing s’affiche bien sur `/`

