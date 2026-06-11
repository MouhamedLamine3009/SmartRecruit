<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SmartRecruit') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:300,400,500,600,700,800&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles

        <style>
            body { font-family: 'Inter', 'Figtree', sans-serif; }
        </style>
</head>
    <body class="font-sans antialiased bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200">

        <x-banner />

        <div class="min-h-screen flex flex-col">
<!-- TOP NAVBAR -->
            <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-transparent">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center h-16">
                        <!-- Logo (left) -->
                        <div class="flex-shrink-0">
                            <a href="{{ route('accueil') }}" class="flex items-center gap-3 group">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                                     style="background: linear-gradient(135deg, var(--accent), var(--accent2))">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                </div>
                                <span class="text-xl font-bold font-display">
                                    <span class="text-slate-900 dark:text-white">Smart</span>
                                    <span class="gradient-text">Recruit</span>
                                </span>
                            </a>
                        </div>


                        <!-- Nav links (centered) -->
                        <div class="hidden md:flex flex-1 items-center justify-center gap-1">
                            @if(auth()->user()->isAdmin())
                                <x-dashboard-nav-item route="admin.dashboard" icon="chart" label="Dashboard" color="admin" />
                                <x-dashboard-nav-item route="admin.utilisateurs" icon="users" label="Utilisateurs" color="admin" />
                                <x-dashboard-nav-item route="admin.parametres" icon="cog" label="Paramètres" color="admin" />
                                <x-dashboard-nav-item route="admin.logs" icon="shield" label="Logs" color="admin" />
                            @elseif(auth()->user()->isRecruteur())
                                <x-dashboard-nav-item route="recruteur.dashboard" icon="chart" label="Dashboard" color="recruteur" />
                                <x-dashboard-nav-item route="recruteur.offres.index" icon="briefcase" label="Offres" color="recruteur" />
                                <x-dashboard-nav-item route="recruteur.candidatures.index" icon="users" label="Candidatures" color="recruteur" />
                            @elseif(auth()->user()->isCandidat())
                                <x-dashboard-nav-item route="candidat.dashboard" icon="chart" label="Dashboard" color="candidat" />
                                <x-dashboard-nav-item route="candidat.candidatures" icon="document" label="Mes candidatures" color="candidat" />
                                <x-dashboard-nav-item route="candidat.profil" icon="user" label="Profil" color="candidat" />
                                <x-dashboard-nav-item route="accueil" icon="search" label="Offres" color="candidat" />
                            @endif
                        </div>

                        <!-- User menu (right) -->
                        <div class="flex items-center gap-3 flex-shrink-0">
                            <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ auth()->user()->isAdmin() ? 'bg-admin-100 text-admin-700 dark:bg-admin-700/25 dark:text-admin-100' : '' }}
                                {{ auth()->user()->isRecruteur() ? 'bg-recruteur-100 text-recruteur-700 dark:bg-recruteur-700/25 dark:text-recruteur-100' : '' }}
                                {{ auth()->user()->isCandidat() ? 'bg-candidat-100 text-candidat-700 dark:bg-candidat-700/25 dark:text-candidat-100' : '' }}">
                                {{ ucfirst(auth()->user()->role) }}
                            </span>

                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button class="flex items-center gap-2 text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-indigo-300 transition">
                                        <img class="size-8 rounded-full object-cover ring-2 ring-slate-100" src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}" />
                                    </button>
                                </x-slot>
<x-slot name="content">
                                    <div class="px-4 py-2 border-b border-slate-100 dark:border-slate-700">
                                        <p class="text-sm font-medium text-slate-900 dark:text-white">{{ auth()->user()->name }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ auth()->user()->email }}</p>
                                    </div>
                                    <x-dropdown-link href="{{ route('profile.show') }}">Profil</x-dropdown-link>
                                    <div class="border-t border-slate-100"></div>
                                    <form method="POST" action="{{ route('logout') }}" x-data>
                                        @csrf
                                        <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();" class="text-rose-600">Déconnexion</x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>
                </div>

<!-- Mobile nav -->
                <div class="md:hidden border-t border-slate-100 dark:border-slate-700 overflow-x-auto">
                    <div class="flex items-center gap-1 px-4 py-2">
                        @if(auth()->user()->isAdmin())
                            <x-dashboard-nav-item route="admin.dashboard" icon="chart" label="Dashboard" color="admin" />
                            <x-dashboard-nav-item route="admin.utilisateurs" icon="users" label="Utilisateurs" color="admin" />
                            <x-dashboard-nav-item route="admin.parametres" icon="cog" label="Paramètres" color="admin" />
                            <x-dashboard-nav-item route="admin.logs" icon="shield" label="Logs" color="admin" />
                        @elseif(auth()->user()->isRecruteur())
                            <x-dashboard-nav-item route="recruteur.dashboard" icon="chart" label="Dashboard" color="recruteur" />
                            <x-dashboard-nav-item route="recruteur.offres.index" icon="briefcase" label="Offres" color="recruteur" />
                            <x-dashboard-nav-item route="recruteur.candidatures.index" icon="users" label="Candidatures" color="recruteur" />
                        @elseif(auth()->user()->isCandidat())
                            <x-dashboard-nav-item route="candidat.dashboard" icon="chart" label="Dashboard" color="candidat" />
                            <x-dashboard-nav-item route="candidat.candidatures" icon="document" label="Candidatures" color="candidat" />
                            <x-dashboard-nav-item route="candidat.profil" icon="user" label="Profil" color="candidat" />
                            <x-dashboard-nav-item route="accueil" icon="search" label="Offres" color="candidat" />
                        @endif
                    </div>
            </nav>

@if (isset($header))
                <header class="bg-white/80 dark:bg-slate-800/80 backdrop-blur-md border-b border-slate-200/60 dark:border-slate-700/60 sticky top-16 z-30">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8 animate-fade-in">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main class="flex-1 page-transition">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    {{ $slot }}
                </div>
            </main>

<footer class="bg-white/60 dark:bg-slate-800/60 border-t border-slate-200/60 dark:border-slate-700/60 mt-auto">

                <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                        <p class="text-xs text-slate-400 dark:text-slate-500">&copy; {{ date('Y') }} SmartRecruit. Tous droits réservés.</p>
                        <span class="flex items-center gap-1.5 text-xs text-slate-400 dark:text-slate-500">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            Système opérationnel
                        </span>
                    </div>
            </footer>
        </div>

        @stack('modals')
        @livewireScripts
    </body>
</html>
