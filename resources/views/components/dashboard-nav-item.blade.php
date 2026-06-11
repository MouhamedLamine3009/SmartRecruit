@props(['route', 'icon', 'label', 'color' => 'slate'])

@php
$isActive = optional(request()->route())->named(is_array($route) ? $route : [$route]);

$colorClasses = match($color) {
    // Note: le composant peut être utilisé avec d’autres valeurs de $color.
    // En dark mode, on veut toujours un texte icon contrasté.

    'admin' => [
        // En dark: éviter les fonds trop clairs (bg-*-50) => utiliser un fond dark + texte clair
        'active' => 'bg-admin-900/40 text-slate-50 dark:bg-admin-900/40 dark:text-slate-50',
        'hover' => 'hover:bg-admin-50/50 hover:text-slate-900 dark:hover:bg-admin-50/50 dark:hover:text-slate-900',
        'icon' => 'text-slate-500 dark:text-slate-500',
        'activeIcon' => 'text-slate-900 dark:text-slate-900',
    ],
    'recruteur' => [
        'active' => 'bg-recruteur-50 text-slate-900 dark:bg-recruteur-50 dark:text-slate-900',
        'hover' => 'hover:bg-recruteur-50/50 hover:text-slate-900 dark:hover:bg-recruteur-50/50 dark:hover:text-slate-900',
        'icon' => 'text-slate-500 dark:text-slate-500',
        'activeIcon' => 'text-slate-900 dark:text-slate-900',
    ],
    'candidat' => [
        'active' => 'bg-candidat-50 text-slate-900 dark:bg-candidat-50 dark:text-slate-900',
        'hover' => 'hover:bg-candidat-50/50 hover:text-slate-900 dark:hover:bg-candidat-50/50 dark:hover:text-slate-900',
        'icon' => 'text-slate-500 dark:text-slate-500',
        'activeIcon' => 'text-slate-900 dark:text-slate-900',
    ],
    default => [
        'active' => 'bg-slate-100 text-slate-900 dark:bg-slate-100 dark:text-slate-900',
        'hover' => 'hover:bg-slate-50 hover:text-slate-900 dark:hover:bg-slate-50 dark:hover:text-slate-900',
        'icon' => 'text-slate-500 dark:text-slate-500',
        'activeIcon' => 'text-slate-900 dark:text-slate-900',
    ],
};

$activeC = $isActive ? $colorClasses['active'] : $colorClasses['hover'];

// En mode sombre, certains fond clairs (bg-*-50) rendent le texte/icon illisibles.
// On force donc une couleur de texte/icon très contrastée en dark.
$textC = $isActive ? 'text-slate-900 dark:text-slate-100' : 'text-slate-600 dark:text-slate-300';
$iconC = $isActive
    ? ($colorClasses['activeIcon'] . ' text-slate-900 dark:text-slate-100')
    : 'text-slate-400 group-hover:text-slate-900 dark:text-slate-400 dark:group-hover:text-slate-100';


$iconSvg = match($icon) {
    'chart' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
    'users' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
    'cog' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
    'shield' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
    'briefcase' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
    'document' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
    'user' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
    'search' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z',
    default => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z',
};

$path = '#';
try {
    $path = route($route);
} catch(\Exception $e) {
    $path = '#';
}
@endphp

<a href="{{ $path }}" class="group flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 whitespace-nowrap {{ $activeC }}">
    <svg class="w-4 h-4 flex-shrink-0 transition-colors {{ $iconC }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconSvg }}"/>
    </svg>
    <span class="{{ $textC }}">{{ $label }}</span>
</a>








    