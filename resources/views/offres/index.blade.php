<x-app-layout>
    <x-slot name="header">
        <div class="animate-fade-in">
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('accueil') }}" class="text-sm text-slate-500 hover:text-slate-700 dark:text-slate-100 flex items-center gap-1 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour a l'accueil
                </a>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Offres d'emploi</h2>
            <p class="text-slate-500 dark:text-slate-300 text-sm mt-1">Decouvrez les meilleures opportunites proposees par nos entreprises partenaires.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Result count --}}
            <div class="flex items-center justify-between mb-8">
                <p class="text-slate-600 dark:text-slate-300">
                    <span class="font-semibold text-slate-900 dark:text-slate-100">{{ $offres->total() }}</span> offre{{ $offres->total() > 1 ? 's' : '' }} disponible{{ $offres->total() > 1 ? 's' : '' }}
                </p>
            </div>
            {{-- Offres grid --}}
            @if($offres->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 items-stretch">
                    @foreach($offres as $offre)
                        <div class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700/60 bg-white dark:bg-slate-950 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-indigo-300/10">
                            <div class="h-2 bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-600"></div>
                            <div class="flex flex-1 flex-col p-5">
                                <div class="flex items-start justify-between mb-3 gap-3">
                                    <div class="flex-1">
                                        <h3 class="text-base font-bold text-slate-900 dark:text-slate-100 mb-1 line-clamp-2 group-hover:text-indigo-700 transition-colors">{{ $offre->titre }}</h3>
                                        <p class="text-slate-500 dark:text-slate-300 text-xs flex items-center gap-1 mt-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/></svg>
                                            {{ $offre->recruteur?->entreprise?->nom ?? 'Entreprise' }}
                                        </p>
                                    </div>
                                    <span class="ml-3 whitespace-nowrap rounded-full bg-indigo-100 dark:bg-indigo-900 px-3 py-1 text-[11px] font-semibold text-indigo-700 dark:text-indigo-200">{{ $offre->type_contrat }}</span>
                                </div>

                                @if($offre->localisation)
                                    <p class="text-slate-500 dark:text-slate-300 text-xs flex items-center gap-1.5 mb-3">
                                        <svg class="w-4 h-4 text-slate-400 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {{ $offre->localisation }}
                                    </p>
                                @endif

                                <p class="text-slate-600 dark:text-slate-300 text-sm mb-4 line-clamp-3">{{ Str::limit($offre->description, 110) }}</p>

                                <div class="mt-auto pt-4 border-t border-slate-100 dark:border-slate-700/50 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <span class="text-[11px] font-medium text-slate-500 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-lg">{{ $offre->niveau_experience }}</span>
                                    <a href="{{ route('offres.show', $offre) }}" class="inline-flex items-center gap-1 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition-all duration-300 hover:bg-indigo-700 hover:scale-105">
                                        Voir +
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-10">
                    {{ $offres->links() }}
                </div>
            @else
                <div class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl rounded-2xl border border-slate-200/60 dark:border-slate-700/70 p-16 text-center">
                    <svg class="w-16 h-16 text-slate-300 dark:text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-2">Aucune offre disponible</h3>
                    <p class="text-slate-600 dark:text-slate-300">Les offres seront bientot disponibles. Revenez nous voir !</p>
                </div>
            @endif
        </div>
</x-app-layout>
