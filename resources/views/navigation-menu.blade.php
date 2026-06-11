<nav x-data="{ open: false }" class="bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl border-b border-slate-200/60 dark:border-slate-700/60 sticky top-0 z-50">

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('accueil') }}" class="flex items-center gap-2 group">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/20 group-hover:shadow-indigo-500/40 transition-shadow">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="font-bold text-lg text-slate-800 dark:text-white tracking-tight">Smart<span class="text-indigo-600">Recruit</span></span>
                    </a>
                </div>

<!-- Navigation Links -->
                <div class="hidden space-x-1 sm:-my-px sm:ms-8 sm:flex">
                    <x-nav-link href="{{ route('accueil') }}" :active="optional(request()->route())->named('accueil')"
                        class="px-3 py-2 rounded-lg text-sm font-medium transition-all {{ optional(request()->route())->named('accueil') ? 'bg-slate-100 text-slate-900 dark:bg-slate-700/50 dark:text-slate-100' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 hover:bg-slate-50 dark:hover:text-slate-100 dark:hover:bg-slate-700/30' }}">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            {{ __('Accueil') }}
                        </span>
                    </x-nav-link>

                    {{-- PUBLIC LINKS FOR GUESTS --}}
                    @guest
                        <x-nav-link href="{{ route('offres.index') }}" :active="optional(request()->route())->named('offres.index')"
                            class="px-3 py-2 rounded-lg text-sm font-medium transition-all {{ optional(request()->route())->named('offres.index') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300' : 'text-slate-600 dark:text-slate-200 hover:text-indigo-600 dark:hover:text-indigo-300 hover:bg-indigo-50/50 dark:hover:bg-indigo-900/20' }}">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                {{ __('Offres') }}
                            </span>
                        </x-nav-link>

                        <x-nav-link href="#" :active="false"
                            class="px-3 py-2 rounded-lg text-sm font-medium transition-all text-slate-600 dark:text-slate-200 hover:text-violet-600 dark:hover:text-violet-300 hover:bg-violet-50/50 dark:hover:bg-violet-900/20">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5M9 11h.01M15 11h.01"/></svg>
                                {{ __('Entreprises') }}
                            </span>
                        </x-nav-link>

                        <x-nav-link href="#" :active="false"
                            class="px-3 py-2 rounded-lg text-sm font-medium transition-all text-slate-600 dark:text-slate-200 hover:text-violet-600 dark:hover:text-violet-300 hover:bg-violet-50/50 dark:hover:bg-violet-900/20">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ __('À propos') }}
                            </span>
                        </x-nav-link>
                    @endguest

                    @auth
                        {{-- CANDIDAT --}}
                        @if (auth()->user()->isCandidat())
                            <x-nav-link href="{{ route('candidat.dashboard') }}" :active="optional(request()->route())->named('candidat.dashboard')"
                                class="px-3 py-2 rounded-lg text-sm font-medium transition-all {{ optional(request()->route())->named('candidat.dashboard') ? 'bg-candidat-50 text-candidat-700 dark:bg-candidat-900/20 dark:text-candidat-200' : 'text-slate-600 dark:text-slate-200 hover:text-candidat-600 dark:hover:text-candidat-200 hover:bg-candidat-50/50 dark:hover:bg-candidat-900/20' }}">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                    {{ __('Tableau de bord') }}
                                </span>
                            </x-nav-link>
                            <x-nav-link href="{{ route('candidat.candidatures') }}" :active="optional(request()->route())->named('candidat.candidatures')"
                                class="px-3 py-2 rounded-lg text-sm font-medium transition-all {{ optional(request()->route())->named('candidat.candidatures') ? 'bg-candidat-50 text-candidat-700 dark:bg-candidat-900/20 dark:text-candidat-200' : 'text-slate-600 dark:text-slate-200 hover:text-candidat-600 dark:hover:text-candidat-200 hover:bg-candidat-50/50 dark:hover:bg-candidat-900/20' }}">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    {{ __('Mes candidatures') }}
                                </span>
                            </x-nav-link>
                            <x-nav-link href="{{ route('candidat.profil') }}" :active="optional(request()->route())->named('candidat.profil')"
                                class="px-3 py-2 rounded-lg text-sm font-medium transition-all {{ optional(request()->route())->named('candidat.profil') ? 'bg-candidat-50 text-candidat-700 dark:bg-candidat-900/20 dark:text-candidat-200' : 'text-slate-600 dark:text-slate-200 hover:text-candidat-600 dark:hover:text-candidat-200 hover:bg-candidat-50/50 dark:hover:bg-candidat-900/20' }}">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    {{ __('Mon profil') }}
                                </span>
                            </x-nav-link>
                        @endif

                        {{-- RECRUTEUR --}}
                        @if (auth()->user()->isRecruteur() || auth()->user()->isAdmin())
                            <x-nav-link href="{{ route('recruteur.dashboard') }}" :active="optional(request()->route())->named('recruteur.dashboard')"
                                class="px-3 py-2 rounded-lg text-sm font-medium transition-all {{ optional(request()->route())->named('recruteur.dashboard') ? 'bg-recruteur-50 text-recruteur-700 dark:bg-recruteur-900/20 dark:text-recruteur-200' : 'text-slate-600 dark:text-slate-200 hover:text-recruteur-600 dark:hover:text-recruteur-200 hover:bg-recruteur-50/50 dark:hover:bg-recruteur-900/20' }}">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                    {{ __('Tableau de bord') }}
                                </span>
                            </x-nav-link>
                            <x-nav-link href="{{ route('recruteur.offres.index') }}" :active="optional(request()->route())->named('recruteur.offres.*')"
                                class="px-3 py-2 rounded-lg text-sm font-medium transition-all {{ optional(request()->route())->named('recruteur.offres.*') ? 'bg-recruteur-50 text-recruteur-700 dark:bg-recruteur-900/20 dark:text-recruteur-200' : 'text-slate-600 dark:text-slate-200 hover:text-recruteur-600 dark:hover:text-recruteur-200 hover:bg-recruteur-50/50 dark:hover:bg-recruteur-900/20' }}">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    {{ __('Offres') }}
                                </span>
                            </x-nav-link>
                            <x-nav-link href="{{ route('recruteur.candidatures.index') }}" :active="optional(request()->route())->named('recruteur.candidatures.*')"
                                class="px-3 py-2 rounded-lg text-sm font-medium transition-all {{ optional(request()->route())->named('recruteur.candidatures.*') ? 'bg-recruteur-50 text-recruteur-700 dark:bg-recruteur-900/20 dark:text-recruteur-200' : 'text-slate-600 dark:text-slate-200 hover:text-recruteur-600 dark:hover:text-recruteur-200 hover:bg-recruteur-50/50 dark:hover:bg-recruteur-900/20' }}">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ __('Candidatures') }}
                                </span>
                            </x-nav-link>
                            <x-nav-link href="{{ route('recruteur.entreprise') }}" :active="optional(request()->route())->named('recruteur.entreprise')"
                                class="px-3 py-2 rounded-lg text-sm font-medium transition-all {{ optional(request()->route())->named('recruteur.entreprise') ? 'bg-recruteur-50 text-recruteur-700 dark:bg-recruteur-900/20 dark:text-recruteur-200' : 'text-slate-600 dark:text-slate-200 hover:text-recruteur-600 dark:hover:text-recruteur-200 hover:bg-recruteur-50/50 dark:hover:bg-recruteur-900/20' }}">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5M9 11h.01M15 11h.01"/></svg>
                                    {{ __('Mon entreprise') }}
                                </span>
                            </x-nav-link>
                        @endif

                        {{-- ADMIN --}}
                        @if (auth()->user()->isAdmin())
            <div class="relative" x-data="{ adminOpen: false }">

                            <button @click="adminOpen = !adminOpen" @click.away="adminOpen = false"
                                    class="px-3 py-2 rounded-lg text-sm font-medium transition-all flex items-center gap-1.5 {{ optional(request()->route())->named('admin.*') ? 'bg-admin-900/40 text-slate-50' : 'text-slate-600 dark:text-slate-200 hover:text-admin-600 hover:bg-admin-50/50 dark:hover:text-admin-200 dark:hover:bg-admin-900/20' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                {{ __('Administration') }}
                                <svg class="w-3 h-3 transition-transform" :class="{ 'rotate-180': adminOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>

                            <div x-show="adminOpen"
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute left-0 mt-2 w-56 bg-white dark:bg-slate-950 rounded-xl shadow-soft border border-slate-100 overflow-hidden z-50">

                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-slate-700 dark:text-slate-100 hover:bg-admin-50 dark:hover:bg-slate-800 hover:text-admin-700 dark:hover:text-admin-400 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                    Tableau de bord
                                </a>

                                <a href="{{ route('admin.utilisateurs') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-slate-700 dark:text-slate-100 hover:bg-admin-50 dark:hover:bg-slate-800 hover:text-admin-700 dark:hover:text-admin-400 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                    Utilisateurs
                                </a>

                                <a href="{{ route('admin.parametres') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-slate-700 dark:text-slate-100 hover:bg-admin-50 dark:hover:bg-slate-800 hover:text-admin-700 dark:hover:text-admin-400 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Parametres
                                </a>

                                <a href="{{ route('admin.logs') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-slate-700 dark:text-slate-100 hover:bg-admin-50 dark:hover:bg-slate-800 hover:text-admin-700 dark:hover:text-admin-400 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Logs
                                </a>
                            </div>
                        @endif
                    @endauth
                </div>

<div class="hidden sm:flex sm:items-center sm:ms-6">
                <!-- Dark Mode Toggle -->
                <button id="dark-mode-toggle" type="button" x-data="{ dark: false }" @click="dark = !dark; document.documentElement.classList.toggle('dark', dark); localStorage.setItem('theme', dark ? 'dark' : 'light')"
                    class="relative inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 focus:outline-none transition-colors duration-200 mr-2"
                    :class="{ 'bg-slate-100 dark:bg-slate-700': dark }"
                    x-init="dark = document.documentElement.classList.contains('dark'); $watch('dark', value => { document.documentElement.classList.toggle('dark', value); localStorage.setItem('theme', value ? 'dark' : 'light') })"
                    aria-label="Basculer le mode sombre">
                    <!-- Sun icon -->
                    <svg x-show="!dark" class="h-5 w-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <!-- Moon icon -->
                    <svg x-show="dark" x-cloak class="h-5 w-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>

                <!-- Settings Dropdown -->
                    @auth
                    	<div class="ms-3 relative flex items-center gap-3">
                    		<!-- Role Badge -->
                    		@if(auth()->user() && auth()->user()->isAdmin())

                        <span class="hidden md:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase tracking-wider badge-glow-admin">
                            Administrateur
                        </span>
                    @elseif(auth()->user()->isRecruteur())
                        <span class="hidden md:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase tracking-wider badge-glow-recruteur">
                            Recruteur
                        </span>
                    @elseif(auth()->user()->isCandidat())
                        <span class="hidden md:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase tracking-wider badge-glow-candidat">
                            Candidat
                        </span>
                    @endif

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <button class="flex items-center gap-2 text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-indigo-300 transition">
                                    <img class="size-9 rounded-full object-cover ring-2 ring-slate-100" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                    <span class="hidden lg:block text-slate-700 dark:text-slate-100 font-medium">{{ Auth::user()->name }}</span>
                                    <svg class="w-4 h-4 text-slate-400 hidden lg:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                            @else
                                <span class="inline-flex rounded-md">
                                    <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-lg text-slate-600 bg-white dark:bg-slate-950 hover:text-slate-800 dark:text-slate-100 hover:bg-slate-50 focus:outline-none transition ease-in-out duration-150">
                                        {{ Auth::user()->name }}
                                        <svg class="ms-2 -me-0.5 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>
                                </span>
                            @endif
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-2 border-b border-slate-100">
                                <p class="text-sm font-medium text-slate-900 dark:text-slate-100">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ Auth::user()->email }}</p>
                            </div>
                            <x-dropdown-link href="{{ route('profile.show') }}" class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                {{ __('Profil') }}
                            </x-dropdown-link>
                            <div class="border-t border-slate-100"></div>
                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf
                                <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();" class="flex items-center gap-2 text-rose-600 hover:text-rose-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    {{ __('Deconnexion') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
                @else
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 dark:text-slate-100 transition-colors">Connexion</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg transition-colors shadow-lg shadow-indigo-500/20">Inscription</a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-slate-400 hover:text-slate-600 dark:text-slate-300 hover:bg-slate-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="size-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
    </div>

<!-- Responsive Navigation Menu -->
    <div x-show="open" x-transition class="sm:hidden bg-white/95 dark:bg-slate-800/95 backdrop-blur-xl border-t border-slate-100 dark:border-slate-700">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link href="{{ route('accueil') }}" :active="optional(request()->route())->named('accueil')"
                class="block px-3 py-2 rounded-lg text-base font-medium {{ optional(request()->route())->named('accueil') ? 'bg-slate-100 text-slate-900 dark:bg-slate-700/50 dark:text-slate-100' : 'text-slate-600 dark:text-slate-200 hover:bg-slate-50 dark:hover:text-slate-100 dark:hover:bg-slate-700/30' }}">
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    {{ __('Accueil') }}
                </span>
            </x-responsive-nav-link>

            {{-- PUBLIC MOBILE LINKS FOR GUESTS --}}
            @guest
            <x-responsive-nav-link href="{{ route('offres.index') }}" :active="optional(request()->route())->named('offres.index')"
                class="block px-3 py-2 rounded-lg text-base font-medium {{ optional(request()->route())->named('offres.index') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300' : 'text-slate-600 dark:text-slate-200 hover:bg-indigo-50 dark:hover:text-indigo-300 dark:hover:bg-indigo-900/20' }}">
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    {{ __('Offres') }}
                </span>
            </x-responsive-nav-link>
            @endguest
        </div>
    </div>
</nav>
