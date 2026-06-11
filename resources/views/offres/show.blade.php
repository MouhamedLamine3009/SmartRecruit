<x-app-layout>
    <x-slot name="header">
        <div class="animate-fade-in">
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('accueil') }}" class="text-sm text-slate-500 hover:text-slate-700 dark:text-slate-300 dark:hover:text-slate-100 flex items-center gap-1 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour aux offres
                </a>
            </div>
            <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $offre->titre }}</h2>
        </div>
    </x-slot>

    <div class="py-10 dark:bg-slate-950">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-soft overflow-hidden animate-fade-in-up dark:bg-slate-900 dark:border-slate-700/80">
                {{-- Header --}}
                <div class="p-8 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white dark:border-slate-700 dark:bg-gradient-to-r dark:from-slate-900 dark:to-slate-800">
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="px-3 py-1.5 bg-candidat-100 text-candidat-700 text-sm font-medium rounded-lg dark:bg-slate-700/70 dark:text-slate-100">
                            {{ $offre->type_contrat }}
                        </span>
                        @if ($offre->localisation)
                        <span class="px-3 py-1.5 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg flex items-center gap-1 dark:bg-slate-700/60 dark:text-slate-200">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $offre->localisation }}
                        </span>
                        @endif
                        <span class="px-3 py-1.5 bg-emerald-100 text-emerald-700 text-sm font-medium rounded-lg dark:bg-slate-700/70 dark:text-slate-100">
                            {{ $offre->niveau_experience }}
                        </span>
                    </div>

                    @if ($offre->date_cloture)
                        <div class="flex items-center gap-2 text-rose-600 bg-rose-50 px-4 py-2 rounded-xl w-fit mb-2 dark:bg-rose-900/20 dark:text-rose-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm font-medium dark:text-rose-100">Date de clôture : {{ $offre->date_cloture_formatee_fr }}</span>
                    </div>
                    @endif
                </div>

                <div class="p-8 space-y-8">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Description du poste
                        </h3>
                        <p class="text-slate-600 dark:text-slate-300 whitespace-pre-line leading-relaxed">{{ $offre->description }}</p>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Profil recherche
                        </h3>
                        <p class="text-slate-600 dark:text-slate-300 whitespace-pre-line leading-relaxed">{{ $offre->profil_recherche }}</p>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                            Competences requises
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($offre->competencesArray as $comp)
                            <span class="px-3 py-1.5 bg-purple-50 text-purple-700 text-sm font-medium rounded-lg border border-purple-100 hover:bg-purple-100 transition-colors dark:bg-purple-900/25 dark:text-purple-200 dark:border-purple-700">{{ $comp }}</span>
                            @endforeach
                        </div>

                    {{-- A propos de l'entreprise --}}
                    @if ($offre->recruteur?->entreprise)
                    @php $entreprise = $offre->recruteur->entreprise; @endphp
                    <div class="pt-2">
                        <div class="bg-gradient-to-br from-slate-50 to-white rounded-2xl border border-slate-200/70 p-6 md:p-8 shadow-soft animate-fade-in-up dark:bg-slate-900 dark:from-slate-900 dark:to-slate-800 dark:border-slate-700/70">
                            <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-5 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5M9 11h.01M15 11h.01"/></svg>
                                A propos de l'entreprise
                            </h3>

                            <div class="flex flex-col sm:flex-row gap-5 items-start">
                                {{-- Logo --}}
                                <div class="shrink-0">
                                    @if ($entreprise->logo)
                                        <img src="{{ asset('storage/' . $entreprise->logo) }}" alt="{{ $entreprise->nom }}" class="w-20 h-20 rounded-xl object-cover border border-slate-200 shadow-sm dark:border-slate-700/80">
                                    @else
                                        <div class="w-20 h-20 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center dark:bg-indigo-900/30 dark:border-indigo-700">
                                            <svg class="w-8 h-8 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5M9 11h.01M15 11h.01"/></svg>
                                        </div>
                                    @endif
                                </div>

                                {{-- Infos --}}
                                <div class="flex-1 space-y-3">
                                    <div>
                                        <h4 class="text-base font-bold text-slate-900 dark:text-slate-100">{{ $entreprise->nom }}</h4>
                                        @if ($entreprise->adresse)
                                            <p class="text-sm text-slate-500 dark:text-slate-400 flex items-center gap-1.5 mt-1">
                                                <svg class="w-3.5 h-3.5 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                {{ $entreprise->adresse }}
                                            </p>
                                        @endif
                                    </div>

                                    @if ($entreprise->description)
                                        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ $entreprise->description }}</p>
                                    @endif

                                    @if ($entreprise->ambitions)
                                        <div class="flex items-start gap-2 bg-indigo-50/60 rounded-xl p-3 border border-indigo-100 dark:bg-indigo-900/30 dark:border-indigo-700/40">
                                            <svg class="w-4 h-4 text-indigo-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                            <div>
                                                <span class="text-xs font-semibold text-indigo-700 dark:text-indigo-300 uppercase tracking-wider">Nos ambitions</span>
                                                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed mt-0.5">{{ $entreprise->ambitions }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($entreprise->site_web)
                                        <a href="{{ $entreprise->site_web }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-300 dark:hover:text-indigo-200 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                                            Visiter le site web
                                        </a>
                                    @endif
                                </div>
                        </div>
                    @endif

                    <div class="pt-6 border-t border-slate-100 dark:border-slate-700">
                        <div class="flex flex-col sm:flex-row gap-4">
                            @auth
                                @if (auth()->user()->isCandidat())
                                    <a href="{{ route('candidatures.create', $offre) }}"
                                       class="flex items-center justify-center gap-2 bg-candidat-600 hover:bg-candidat-700 text-white px-8 py-3.5 rounded-xl font-semibold transition-all shadow-lg shadow-candidat-500/20 hover:shadow-candidat-500/30 hover:-translate-y-0.5">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                        Postuler maintenant
                                    </a>
                                @else
                                    <div class="flex items-center gap-2 text-amber-600 bg-amber-50 px-4 py-3 rounded-xl dark:bg-amber-900/20 dark:text-amber-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span class="text-sm font-medium dark:text-amber-200">Espace reserve aux candidats</span>
                                    </div>
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                   class="flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-8 py-3.5 rounded-xl font-semibold transition-all shadow-lg shadow-slate-900/20 hover:shadow-slate-900/30">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                    Connectez-vous pour postuler
                                </a>
                            @endauth
                        </div>
                </div>
        </div>
</x-app-layout>
