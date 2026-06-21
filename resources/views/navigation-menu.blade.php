@php
    $baseLink = 'sidebar-link group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors';
    $inactiveLink = 'text-slate-600 hover:bg-slate-100 hover:text-slate-950 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white';
    $defaultActive = 'bg-slate-100 text-slate-950 dark:bg-slate-800 dark:text-white';
    $candidatActive = 'bg-candidat-50 text-candidat-700 dark:bg-candidat-900/30 dark:text-candidat-100';
    $recruteurActive = 'bg-recruteur-50 text-recruteur-700 dark:bg-recruteur-900/30 dark:text-recruteur-100';
    $adminActive = 'bg-admin-50 text-admin-700 dark:bg-admin-900/30 dark:text-admin-100';
    $route = optional(request()->route());
@endphp

<nav
    x-data="{ open: false, adminOpen: {{ $route->named('admin.*') ? 'true' : 'false' }} }"
    x-effect="document.body.classList.toggle('overflow-hidden', open)"
    @keydown.escape.window="open = false"
    class="relative z-50"
>
    <!-- Mobile top bar -->
    <div class="lg:hidden sticky top-0 z-40 border-b border-slate-200/70 bg-white/90 px-4 py-3 backdrop-blur-xl dark:border-slate-700/70 dark:bg-slate-900/90">
        <div class="flex items-center justify-between">
            <a href="{{ route('accueil') }}" class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-white shadow-lg shadow-indigo-500/20">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </span>
                <span class="text-lg font-bold tracking-tight text-slate-900 dark:text-white">Smart<span class="text-indigo-600">Recruit</span></span>
            </a>

            <button type="button" @click="open = true" class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-800 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white" aria-label="Ouvrir le menu" :aria-expanded="open.toString()" aria-controls="smartrecruit-sidebar">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile overlay -->
    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden" @click="open = false"></div>

    <!-- Sidebar -->
    <aside
        id="smartrecruit-sidebar"
        class="sr-sidebar fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-slate-200/70 bg-white/95 shadow-soft backdrop-blur-xl transition-all duration-300 ease-out dark:border-slate-700/70 dark:bg-slate-900/95 lg:translate-x-0 lg:overflow-hidden lg:hover:shadow-2xl"
        :class="open ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    >
        <div class="flex h-16 items-center justify-between border-b border-slate-200/70 px-4 dark:border-slate-700/70">
            <a href="{{ route('accueil') }}" class="sidebar-brand flex items-center gap-2 overflow-hidden">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-white shadow-lg shadow-indigo-500/20">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </span>
                <span class="sidebar-label text-lg font-bold tracking-tight text-slate-900 dark:text-white">Smart<span class="text-indigo-600">Recruit</span></span>
            </a>

            <button type="button" @click="open = false" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-800 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white lg:hidden" aria-label="Fermer le menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto px-3 py-5">
            <div class="sidebar-tool-row mb-5 flex items-center justify-between rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 dark:border-slate-700 dark:bg-slate-800/60">
                <span class="sidebar-label text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Navigation</span>
                <button type="button" x-data="{ dark: false }" @click="dark = !dark; document.documentElement.classList.toggle('dark', dark); localStorage.setItem('theme', dark ? 'dark' : 'light')" x-init="dark = document.documentElement.classList.contains('dark'); $watch('dark', value => { document.documentElement.classList.toggle('dark', value); localStorage.setItem('theme', value ? 'dark' : 'light') })" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-white hover:text-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-white" aria-label="Basculer le mode sombre">
                    <svg x-show="!dark" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <svg x-show="dark" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>
            </div>

            <div class="space-y-1">
                <a href="{{ route('accueil') }}" @click="open = false" class="{{ $baseLink }} {{ $route->named('accueil') ? $defaultActive : $inactiveLink }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span class="sidebar-label">{{ __('Accueil') }}</span>
                </a>

                @guest
                    <a href="{{ route('offres.index') }}" @click="open = false" class="{{ $baseLink }} {{ $route->named('offres.index') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-100' : $inactiveLink }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span class="sidebar-label">{{ __('Offres') }}</span>
                    </a>

                    <a href="{{ route('entreprises.index') }}" @click="open = false" class="{{ $baseLink }} {{ $route->named('entreprises.*') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-100' : $inactiveLink }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5"/></svg>
                        <span class="sidebar-label">{{ __('Entreprises') }}</span>
                    </a>
                @endguest

                @auth
                    @if (auth()->user()->isCandidat())
                        <div class="pt-4">
                            <p class="sidebar-section-label px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">Candidat</p>
                            <div class="space-y-1">
                                <a href="{{ route('candidat.dashboard') }}" @click="open = false" class="{{ $baseLink }} {{ $route->named('candidat.dashboard') ? $candidatActive : $inactiveLink }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19V11m0 8h4m-4 0H3m9 0V5m0 14h4m-4 0H8m12 0v-7m0 7h1m-1 0h-4"/></svg>
                                    <span class="sidebar-label">{{ __('Tableau de bord') }}</span>
                                </a>
                                <a href="{{ route('candidat.candidatures') }}" @click="open = false" class="{{ $baseLink }} {{ $route->named('candidat.candidatures') ? $candidatActive : $inactiveLink }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span class="sidebar-label">{{ __('Mes candidatures') }}</span>
                                </a>
                                <a href="{{ route('candidat.profil') }}" @click="open = false" class="{{ $baseLink }} {{ $route->named('candidat.profil') ? $candidatActive : $inactiveLink }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span class="sidebar-label">{{ __('Mon profil') }}</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    @if (auth()->user()->isRecruteur() || auth()->user()->isAdmin())
                        <div class="pt-4">
                            <p class="sidebar-section-label px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">Recruteur</p>
                            <div class="space-y-1">
                                <a href="{{ route('recruteur.dashboard') }}" @click="open = false" class="{{ $baseLink }} {{ $route->named('recruteur.dashboard') ? $recruteurActive : $inactiveLink }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19V11m0 8h4m-4 0H3m9 0V5m0 14h4m-4 0H8m12 0v-7m0 7h1m-1 0h-4"/></svg>
                                    <span class="sidebar-label">{{ __('Tableau de bord') }}</span>
                                </a>
                                <a href="{{ route('recruteur.offres.index') }}" @click="open = false" class="{{ $baseLink }} {{ $route->named('recruteur.offres.*') ? $recruteurActive : $inactiveLink }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 6V5a2 2 0 012-2h2a2 2 0 012 2v1m-9 0h10a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2zm6 7h.01"/></svg>
                                    <span class="sidebar-label">{{ __('Offres') }}</span>
                                </a>
                                <a href="{{ route('recruteur.candidatures.index') }}" @click="open = false" class="{{ $baseLink }} {{ $route->named('recruteur.candidatures.*') ? $recruteurActive : $inactiveLink }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11a4 4 0 10-8 0 4 4 0 008 0zm-9 9a5 5 0 0110 0m2-9a3 3 0 10-2.5-2.95M19 20a4 4 0 00-2-3.46"/></svg>
                                    <span class="sidebar-label">{{ __('Candidatures') }}</span>
                                </a>
                                <a href="{{ route('recruteur.entreprise') }}" @click="open = false" class="{{ $baseLink }} {{ $route->named('recruteur.entreprise') ? $recruteurActive : $inactiveLink }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 21V5a2 2 0 012-2h10a2 2 0 012 2v16M3 21h18M9 7h1m-1 4h1m4-4h1m-1 4h1m-6 10v-5a1 1 0 011-1h2a1 1 0 011 1v5"/></svg>
                                    <span class="sidebar-label">{{ __('Mon entreprise') }}</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    @if (auth()->user()->isAdmin())
                        <div class="pt-4">
                            <button type="button" @click="adminOpen = !adminOpen" class="{{ $baseLink }} w-full justify-between {{ $route->named('admin.*') ? $adminActive : $inactiveLink }}">
                                <span class="flex items-center gap-3">
                                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 2H4m4 0h12m-2 2a2 2 0 100-4m0 4a2 2 0 110-4m0 2h2"/></svg>
                                    <span class="sidebar-label">{{ __('Administration') }}</span>
                                </span>
                                <svg class="sidebar-chevron h-4 w-4 transition-transform" :class="{ 'rotate-180': adminOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>

                            <div x-show="adminOpen" x-cloak x-transition class="sidebar-admin-children mt-1 space-y-1 pl-4">
                                <a href="{{ route('admin.dashboard') }}" @click="open = false" class="{{ $baseLink }} {{ $route->named('admin.dashboard') ? $adminActive : $inactiveLink }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19h16M4 15l4-6 4 4 4-8 4 10"/></svg>
                                    <span class="sidebar-label">Tableau de bord</span>
                                </a>
                                <a href="{{ route('admin.utilisateurs') }}" @click="open = false" class="{{ $baseLink }} {{ $route->named('admin.utilisateurs') ? $adminActive : $inactiveLink }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m6-4a4 4 0 11-8 0 4 4 0 018 0"/></svg>
                                    <span class="sidebar-label">Utilisateurs</span>
                                </a>
                                <a href="{{ route('admin.parametres') }}" @click="open = false" class="{{ $baseLink }} {{ $route->named('admin.parametres') ? $adminActive : $inactiveLink }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                                    <span class="sidebar-label">Parametres</span>
                                </a>
                                <a href="{{ route('admin.logs') }}" @click="open = false" class="{{ $baseLink }} {{ $route->named('admin.logs') ? $adminActive : $inactiveLink }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"/></svg>
                                    <span class="sidebar-label">Logs</span>
                                </a>
                            </div>
                        </div>
                    @endif
                @endauth
            </div>
        </div>

        <div class="border-t border-slate-200/70 p-3 dark:border-slate-700/70">
            @auth
                <div class="sidebar-user-card mb-3 flex items-center gap-3 rounded-lg bg-slate-50 p-3 dark:bg-slate-800/60">
                    @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                        <img class="sidebar-user-avatar h-10 w-10 shrink-0 rounded-full object-cover ring-2 ring-white dark:ring-slate-700" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                    @else
                        <span class="sidebar-user-avatar flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-200">
                            {{ Str::of(Auth::user()->name)->substr(0, 1)->upper() }}
                        </span>
                    @endif
                    <div class="sidebar-expanded-only min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ Auth::user()->name }}</p>
                        <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ Auth::user()->email }}</p>
                    </div>
                </div>

                <div class="space-y-1">
                    <a href="{{ route('profile.show') }}" @click="open = false" class="{{ $baseLink }} {{ $route->named('profile.show') ? $defaultActive : $inactiveLink }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="sidebar-label">{{ __('Profil') }}</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" x-data>
                        @csrf
                        <button type="submit" class="{{ $baseLink }} w-full text-rose-600 hover:bg-rose-50 hover:text-rose-700 dark:text-rose-300 dark:hover:bg-rose-900/20">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span class="sidebar-label">{{ __('Deconnexion') }}</span>
                        </button>
                    </form>
                </div>
            @else
                <div class="sidebar-expanded-only grid gap-2">
                    <a href="{{ route('login') }}" @click="open = false" class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">Connexion</a>
                    <a href="{{ route('register') }}" @click="open = false" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:bg-indigo-700">Inscription</a>
                </div>
            @endauth
        </div>
    </aside>
</nav>
