# TODO - Optimisation Landing Page accueil_new.blade.php

## Fichier : `resources/views/accueil_new.blade.php`

- [x] 1. Corriger le contraste dans l'en-tête `#offres`
  - [x] Changer `h2` : `text-slate-900` → `text-white`
  - [x] Changer description `p` : `text-slate-600` → `text-slate-300`
- [x] 2. Remplacer `substr()` par `Str::limit()`
  - [x] `{{ substr($offre->description, 0, 110) }}...` → `{{ Str::limit($offre->description, 110) }}`
- [x] 3. Formater le salaire avec `number_format()` + gestion null
  - [x] Afficher `À négocier` si `salaire_min` est null
  - [x] Formater avec `number_format($offre->salaire_min, 0, ',', ' ')` si présent
- [x] 4. Ajouter Alpine.js pour auto-disparition des alertes (5s)
  - [x] Alert `session('success')` : envelopper avec `x-data`, `x-init`, `x-show`, `x-transition`
  - [x] Alert `session('error')` : envelopper avec `x-data`, `x-init`, `x-show`, `x-transition`
- [x] 5. Standardiser les arrondis des alertes
  - [x] `rounded-xl` → `rounded-2xl` sur les deux alertes

## Fichier : `resources/css/app.css`

- [x] 6. Ajouter `html { scroll-behavior: smooth; }`

## Étapes finales

- [x] 7. Vider le cache des vues (`php artisan view:clear`)
- [x] 8. Recompiler les assets si nécessaire (`npm run dev` ou `npm run build`)
