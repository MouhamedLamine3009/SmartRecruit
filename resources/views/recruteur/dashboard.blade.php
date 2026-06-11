<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between animate-fade-in">
            <div>
                <h2 class="text-2xl font-bold gradient-text-recruteur">Tableau de bord Recruteur</h2>
                <p class="text-sm text-slate-500 dark:text-slate-300 mt-1">Gestion operationnelle du pipeline de recrutement</p>
            </div>
            <span class="px-3 py-1.5 bg-recruteur-100 text-recruteur-700 rounded-full text-xs font-semibold uppercase tracking-wider badge-glow-recruteur">
                Recruteur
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

                {{-- STATS IA --}}
                <livewire:recruteur.stats-recruteur wire:poll.5s />

                {{-- ACTIONS RAPIDES --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 stagger-children">
                    <a href="{{ route('recruteur.offres.index') }}"
                       class="group bg-white dark:bg-slate-950 rounded-2xl border border-slate-200/80 dark:border-slate-700/70 p-6 shadow-soft hover:shadow-2xl hover-lift transition-all animate-fade-in-up">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-recruteur-50 rounded-xl flex items-center justify-center group-hover:bg-recruteur-100 transition-colors group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-recruteur-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-900 dark:text-white text-lg">Mes offres</h3>
                                <p class="text-sm text-slate-500 dark:text-slate-400">Gerer les offres d'emploi</p>
                            </div>
                            <svg class="w-5 h-5 text-slate-400 ml-auto group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>

                    <a href="{{ route('recruteur.candidatures.index') }}"
                       class="group bg-white dark:bg-slate-950 rounded-2xl border border-slate-200/80 dark:border-slate-700/70 p-6 shadow-soft hover:shadow-2xl hover-lift transition-all animate-fade-in-up">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-emerald-50 rounded-xl flex items-center justify-center group-hover:bg-emerald-100 transition-colors group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-900 dark:text-white text-lg">Candidatures</h3>
                                <p class="text-sm text-slate-500 dark:text-slate-400">Examiner les candidats</p>
                            </div>
                            <svg class="w-5 h-5 text-slate-400 ml-auto group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>

                    <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl p-6 shadow-lg hover:shadow-2xl hover-lift transition-all animate-fade-in-up">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-white/10 dark:bg-slate-950/10 rounded-xl flex items-center justify-center backdrop-blur-sm">
                                <svg class="w-7 h-7 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-white text-lg">Messages IA</h3>
                                <p class="text-slate-400 text-sm">Generes automatiquement</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PIPELINE + GENERATEUR IA ROW --}}
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    {{-- Pipeline --}}
                    <div class="xl:col-span-2">
                        <livewire:recruteur.pipeline-recrutement wire:poll.visible.5s />
                    </div>

                    {{-- Generateur IA --}}
                    <div id="generateur-ia" class="bg-white rounded-2xl border border-slate-200/80 shadow-soft p-6 animate-fade-in-up dark:bg-slate-900 dark:border-slate-700/80">
                        <h3 class="text-lg font-semibold text-slate-800 mb-5 flex items-center gap-2 dark:text-slate-100">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            Module Reponse IA
                        </h3>
                        <livewire:recruteur.generateur-message-ia />
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
