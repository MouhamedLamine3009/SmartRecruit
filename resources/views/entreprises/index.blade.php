<x-app-layout>
    <x-slot name="header">
        <div class="animate-fade-in">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Entreprises</h2>
            <p class="text-slate-500 dark:text-slate-300 text-sm mt-1">Découvrez les entreprises qui recrutent et filtrez les offres selon votre cible.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
                <div>
                    <p class="text-slate-600 dark:text-slate-300">
                        <span class="font-semibold text-slate-900 dark:text-slate-100">{{ $entreprises->total() }}</span>
                        entreprise{{ $entreprises->total() > 1 ? 's' : '' }} inscrite{{ $entreprises->total() > 1 ? 's' : '' }}
                    </p>
                </div>
            </div>

            @if($entreprises->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($entreprises as $entreprise)
                        <a href="{{ route('entreprises.offres', $entreprise->id) }}" class="group">
                            <div class="h-full rounded-2xl border border-slate-200 dark:border-slate-700/60 bg-white dark:bg-slate-950 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-indigo-300/10 overflow-hidden">
                                <div class="h-2 bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-600"></div>

                                <div class="p-6 flex flex-col gap-4">
                                    <div class="flex items-start gap-4">
                                        <div class="shrink-0">
                                            @if($entreprise->logo)
                                                <img
                                                    src="{{ asset('storage/' . $entreprise->logo) }}"
                                                    alt="{{ $entreprise->nom }}"
                                                    class="w-14 h-14 rounded-xl object-cover border border-slate-200 dark:border-slate-700/80"
                                                />
                                            @else
                                                <div class="w-14 h-14 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center dark:bg-indigo-900/30 dark:border-indigo-700">
                                                    <svg class="w-8 h-8 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="min-w-0">
                                            <h3 class="font-bold text-slate-900 dark:text-slate-100 text-base line-clamp-2 group-hover:text-indigo-700 transition-colors">
                                                {{ $entreprise->nom }}
                                            </h3>
                                            @if($entreprise->adresse)
                                                <p class="text-slate-500 dark:text-slate-300 text-xs mt-1 line-clamp-1">
                                                    {{ $entreprise->adresse }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>

                                    @if($entreprise->description)
                                        <p class="text-slate-600 dark:text-slate-300 text-sm line-clamp-3">
                                            {{ 
                                                Illuminate\Support\Str::limit($entreprise->description, 140)
                                            }}
                                        </p>
                                    @endif

                                    <div class="mt-auto pt-2 flex items-center justify-between">
                                        <span class="text-[11px] font-semibold text-indigo-700 dark:text-indigo-200 bg-indigo-100 dark:bg-indigo-900 px-2.5 py-1 rounded-lg">
                                            Voir les offres
                                        </span>
                                        <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $entreprises->links() }}
                </div>
            @else
                <div class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl rounded-2xl border border-slate-200/60 dark:border-slate-700/70 p-16 text-center">
                    <h3 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-2">Aucune entreprise trouvée</h3>
                    <p class="text-slate-600 dark:text-slate-300">Les entreprises inscrites apparaîtront ici.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

