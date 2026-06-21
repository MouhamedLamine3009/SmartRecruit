# TODO - Sidebar Navigation (SmartRecruit)

## Étape 1 — Inspection (déjà faite)
- [x] Localiser la navbar actuelle rendue par `@livewire('navigation-menu')` dans `resources/views/layouts/app.blade.php`
- [x] Localiser le markup nav horizontale dans `resources/views/navigation-menu.blade.php`
- [x] Localiser la navbar horizontale dashboard dans `resources/views/layouts/dashboard.blade.php`
- [x] Vérifier le composant `app/View/Components/DashboardLayout.php` (rend `layouts.dashboard`)

## Étape 2 — Implémentation sidebar (desktop + mobile)
- [ ] Transformer `resources/views/navigation-menu.blade.php` en sidebar verticale (desktop) + drawer (mobile)
- [ ] Ajuster `resources/views/layouts/app.blade.php` pour ajouter le padding-left du contenu sur desktop

- [ ] Transformer `resources/views/layouts/dashboard.blade.php` en sidebar verticale (desktop) + drawer (mobile)
- [ ] Ajuster le `main` de `layouts/dashboard.blade.php` pour éviter le chevauchement avec la sidebar

## Étape 3 — Styles & comportement
- [ ] Vérifier transitions/overlay (Alpine déjà utilisé dans le projet)
- [ ] Si nécessaire: ajouter un petit CSS dans `resources/css/app.css` (sinon tailwind-only)

## Étape 4 — Vérification
- [ ] Tester des vues principales: accueil, offres, dashboard admin/recruteur/candidat
- [ ] Vérifier état actif sur route actuelle
- [ ] Vérifier mobile: ouverture/fermeture après clic + overlay

