<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between animate-fade-in">
            <div>
                <h2 class="text-2xl font-bold gradient-text-admin">Tableau de bord Administrateur</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Vue d'ensemble et metriques globales du systeme</p>
            </div>
            <span class="px-3 py-1.5 bg-admin-100 text-admin-700 rounded-full text-xs font-semibold uppercase tracking-wider badge-glow-admin">
                Administrateur
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="space-y-8">
                @if (session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl animate-scale-in flex items-center gap-2">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('success') }}
                    </div>
                @endif

                {{-- STATS RAPIDES --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 stagger-children">
                    <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200 dark:border-slate-700/80 p-6 shadow-soft hover:shadow-2xl hover-lift animate-fade-in-up relative overflow-hidden transition-all duration-300">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-admin-100/50 rounded-full -mr-8 -mt-8 blur-xl"></div>
                        <p class="text-sm text-slate-500 dark:text-slate-400 uppercase font-semibold tracking-wider relative">Total Candidatures</p>
                        <p class="text-4xl font-bold text-slate-900 dark:text-slate-100 mt-2 relative">{{ $stats['total_candidatures'] ?? 0 }}</p>
                        <p class="text-sm text-admin-600 mt-1 relative flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            +{{ $stats['candidatures_cette_semaine'] ?? 0 }} cette semaine
                        </p>
                    </div>

                    <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200 dark:border-slate-700/80 p-6 shadow-soft hover:shadow-2xl hover-lift animate-fade-in-up relative overflow-hidden transition-all duration-300">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-100/50 rounded-full -mr-8 -mt-8 blur-xl"></div>
                        <p class="text-sm text-slate-500 dark:text-slate-400 uppercase font-semibold tracking-wider relative">Candidats Inscrits</p>
                        <p class="text-4xl font-bold text-emerald-600 mt-2 relative">{{ $stats['total_candidats'] ?? 0 }}</p>
                        <p class="text-sm text-emerald-600 mt-1 relative flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            +{{ $stats['candidats_cette_semaine'] ?? 0 }} cette semaine
                        </p>
                    </div>

                    <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200 dark:border-slate-700/80 p-6 shadow-soft hover:shadow-2xl hover-lift animate-fade-in-up relative overflow-hidden transition-all duration-300">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-recruteur-100/50 rounded-full -mr-8 -mt-8 blur-xl"></div>
                        <p class="text-sm text-slate-500 dark:text-slate-400 uppercase font-semibold tracking-wider relative">Recruteurs Actifs</p>
                        <p class="text-4xl font-bold text-recruteur-600 mt-2 relative">{{ $stats['total_recruteurs'] ?? 0 }}</p>
                        <p class="text-sm text-recruteur-600 mt-1 relative flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            +{{ $stats['recruteurs_cette_semaine'] ?? 0 }} cette semaine
                        </p>
                    </div>

                    <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200 dark:border-slate-700/80 p-6 shadow-soft hover:shadow-2xl hover-lift animate-fade-in-up relative overflow-hidden transition-all duration-300">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-amber-100/50 rounded-full -mr-8 -mt-8 blur-xl"></div>
                        <p class="text-sm text-slate-500 dark:text-slate-400 uppercase font-semibold tracking-wider relative">Offres Publiees</p>
                        <p class="text-4xl font-bold text-amber-600 mt-2 relative">{{ $stats['total_offres'] ?? 0 }}</p>
                        <p class="text-sm text-amber-600 mt-1 relative flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            +{{ $stats['offres_cette_semaine'] ?? 0 }} cette semaine
                        </p>
                    </div>
                </div>

                {{-- ACTIONS RAPIDES --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 stagger-children">
                    <a href="{{ route('admin.utilisateurs') }}"
                       class="group bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-6 shadow-soft hover:shadow-2xl hover-lift transition-all animate-fade-in-up">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-admin-50 dark:bg-admin-900/20 rounded-xl flex items-center justify-center group-hover:bg-admin-100 dark:group-hover:bg-admin-800/30 transition-colors group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-admin-600 dark:text-admin-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-800 dark:text-slate-100 text-lg">Utilisateurs</h3>
                                <p class="text-sm text-slate-500 dark:text-slate-400">Gerer les utilisateurs</p>
                            </div>
                            <svg class="w-5 h-5 text-slate-400 dark:text-slate-500 ml-auto group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>

                    <a href="{{ route('admin.parametres') }}"
                       class="group bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-6 shadow-soft hover:shadow-2xl hover-lift transition-all animate-fade-in-up">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-slate-50 dark:bg-slate-800/70 rounded-xl flex items-center justify-center group-hover:bg-slate-100 dark:group-hover:bg-slate-700/80 transition-colors group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-slate-600 dark:text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-800 dark:text-slate-100 text-lg">Parametres</h3>
                                <p class="text-sm text-slate-500 dark:text-slate-400">Configuration du systeme</p>
                            </div>
                            <svg class="w-5 h-5 text-slate-400 dark:text-slate-500 ml-auto group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>

                    <a href="{{ route('admin.logs') }}"
                       class="group bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-6 shadow-soft hover:shadow-2xl hover-lift transition-all animate-fade-in-up">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-orange-50 dark:bg-orange-900/20 rounded-xl flex items-center justify-center group-hover:bg-orange-100 dark:group-hover:bg-orange-800/30 transition-colors group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-orange-600 dark:text-orange-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-800 dark:text-slate-100 text-lg">Logs et Audit</h3>
                                <p class="text-sm text-slate-500 dark:text-slate-400">Historique et traces</p>
                            </div>
                            <svg class="w-5 h-5 text-slate-400 dark:text-slate-500 ml-auto group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>
                </div>

                {{-- CONTENU ADMINISTRATEUR --}}
                <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200 dark:border-slate-700/80 shadow-soft p-6 animate-fade-in-up">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-4">Vue d'ensemble du systeme</h3>
                    <p class="text-slate-600 dark:text-slate-300">Bienvenue dans le panneau d'administration de SmartRecruit. Vous pouvez gerer les utilisateurs, les parametres du systeme et consulter les logs d'activite.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

