<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between animate-fade-in">
            <div>
                <h2 class="text-2xl font-bold gradient-text-candidat">Bonjour, {{ auth()->user()->name }} !</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Voici un apercu de votre activite de candidature</p>
            </div>
            <span class="px-3 py-1.5 bg-candidat-100 text-candidat-700 rounded-full text-xs font-semibold uppercase tracking-wider badge-glow-candidat">
                Candidat
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="space-y-8">
                @if (session('success'))
                    <div class="bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-600/40 text-emerald-700 dark:text-emerald-200 px-4 py-3 rounded-xl animate-scale-in flex items-center gap-2">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('success') }}
                    </div>
                @endif

                {{-- STATS RAPIDES --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 stagger-children">
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-6 shadow-soft hover:shadow-2xl hover-lift animate-fade-in-up transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Candidatures envoyees</p>
                                <p class="text-3xl font-bold text-slate-900 dark:text-slate-100 mt-1">{{ auth()->user()->candidatures()->count() }}</p>
                            </div>
                            <div class="w-12 h-12 bg-candidat-50 dark:bg-candidat-900/20 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-candidat-600 dark:text-candidat-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-6 shadow-soft hover:shadow-2xl hover-lift animate-fade-in-up transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">En cours d'examen</p>
                                <p class="text-3xl font-bold text-amber-600 dark:text-amber-300 mt-1">{{ auth()->user()->candidatures()->whereIn('statut', ['recu', 'en_examen', 'preselectionne'])->count() }}</p>
                            </div>
                            <div class="w-12 h-12 bg-amber-50 dark:bg-amber-900/20 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-amber-600 dark:text-amber-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-6 shadow-soft hover:shadow-2xl hover-lift animate-fade-in-up transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Entretiens prevus</p>
                                <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-300 mt-1">{{ auth()->user()->candidatures()->where('statut', 'convoque')->count() }}</p>
                            </div>
                            <div class="w-12 h-12 bg-emerald-50 dark:bg-emerald-900/20 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- UPLOAD CV + HISTORIQUE ROW --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-1">
                        <livewire:candidat.upload-cv />
                    </div>
                    <div class="lg:col-span-2">
                        <livewire:candidat.historique-reponses />
                    </div>
                </div>

                {{-- MES CANDIDATURES AVEC STEPPERS --}}
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-soft p-6 animate-fade-in-up">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Mes candidatures en cours</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400">Suivi visuel de l'avancement de vos dossiers</p>
                        </div>
                        <a href="{{ route('candidat.candidatures') }}" class="text-sm text-candidat-600 dark:text-candidat-300 hover:text-candidat-700 font-medium">Voir tout</a>
                    </div>
                    <livewire:candidat.mes-candidatures />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
