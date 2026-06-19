<div>
    <!-- BARRE DE FILTRES -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-soft p-6 mb-6 animate-fade-in-up dark:bg-slate-900 dark:border-slate-700/80">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- Recherche par nom -->
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Rechercher un candidat</label>
                <div class="relative">
                    <input wire:model.live="recherche" type="text" placeholder="Nom ou email..."
                           class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/70 dark:border-slate-700 dark:text-slate-100 dark:placeholder:text-slate-400">
                    <svg class="w-5 h-5 text-slate-400 dark:text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>

            <!-- Filtre statut -->
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Filtrer par statut</label>
                <select wire:model.live="filtreStatut"
                        class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 bg-slate-50/50 dark:bg-slate-800/70 dark:border-slate-700 dark:text-slate-100">
                    <option value="" class="dark:bg-slate-800 dark:text-slate-100">Tous les statuts</option>
                    <option value="recu" class="dark:bg-slate-800 dark:text-slate-100">Reçu</option>
                    <option value="en_examen" class="dark:bg-slate-800 dark:text-slate-100">En cours d'examen</option>
                    <option value="preselectionne" class="dark:bg-slate-800 dark:text-slate-100">Présélectionné</option>
                    <option value="convoque" class="dark:bg-slate-800 dark:text-slate-100">Convoqué</option>
                    <option value="refuse" class="dark:bg-slate-800 dark:text-slate-100">Refusé</option>
                    <option value="archive" class="dark:bg-slate-800 dark:text-slate-100">Archive</option>
                </select>
            </div>

            <!-- Filtre offre -->
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Filtrer par offre</label>
                <select wire:model.live="filtreOffre"
                        class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 bg-slate-50/50 dark:bg-slate-800/70 dark:border-slate-700 dark:text-slate-100">
                    <option value="" class="dark:bg-slate-800 dark:text-slate-100">Toutes les offres</option>
                    @foreach ($offres as $offre)
                        <option value="{{ $offre->id }}" class="dark:bg-slate-800 dark:text-slate-100">{{ $offre->titre }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Tri score -->
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Trier par score</label>
                <select wire:model.live="triScore"
                        class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 bg-slate-50/50 dark:bg-slate-800/70 dark:border-slate-700 dark:text-slate-100">
                    <option value="" class="dark:bg-slate-800 dark:text-slate-100">Par defaut</option>
                    <option value="desc" class="dark:bg-slate-800 dark:text-slate-100">Score decroissant</option>
                    <option value="asc" class="dark:bg-slate-800 dark:text-slate-100">Score croissant</option>
                </select>
            </div>

            <!-- Tri date -->
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Trier par date</label>
                <select wire:model.live="triDate"
                        class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 bg-slate-50/50 dark:bg-slate-800/70 dark:border-slate-700 dark:text-slate-100">
                    <option value="" class="dark:bg-slate-800 dark:text-slate-100">Plus récent</option>
                    <option value="asc" class="dark:bg-slate-800 dark:text-slate-100">Plus ancien</option>
                </select>
            </div>
        </div>

        <!-- Indicateur de chargement -->
        <div class="mt-3">
            <span wire:loading class="inline-flex items-center text-recruteur-600 text-sm bg-recruteur-50 px-3 py-1.5 rounded-lg">
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                Mise a jour...
            </span>
        </div>
    </div>

    <!-- TABLEAU DES CANDIDATURES -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-soft overflow-hidden animate-fade-in-up dark:bg-slate-900 dark:border-slate-700/80">
        <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-700">
            <thead class="bg-slate-50/80 dark:bg-slate-800/80">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase tracking-wider">Candidat</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase tracking-wider">Poste</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase tracking-wider">Score IA</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase tracking-wider">Statut</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-slate-900 divide-y divide-slate-100 dark:divide-slate-700">
                @forelse ($candidatures as $candidature)
                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/70 transition-colors group cursor-pointer"
                    wire:click="$dispatch('candidatureSelectionnee', { candidatureId: {{ $candidature->id }} })"
                    onclick="document.getElementById('generateur-ia')?.scrollIntoView({behavior:'smooth'})">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-recruteur-400 to-emerald-500 flex items-center justify-center text-white text-xs font-bold">
                                {{ substr($candidature->candidat->name, 0, 2) }}
                            </div>
                            <div>
                                <div class="font-medium text-slate-900 dark:text-slate-100">{{ $candidature->candidat->name }}</div>
                                <div class="text-sm text-slate-500 dark:text-slate-400">{{ $candidature->candidat->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-700 dark:text-slate-200">
                        {{ $candidature->offre->titre }}
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400">
                        {{ $candidature->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4">
                        @if ($candidature->score !== null)
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold
                                    {{ $candidature->score >= 70 ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-800/60 dark:text-emerald-200' :
                                       ($candidature->score >= 40 ? 'bg-amber-100 text-amber-700 dark:bg-amber-800/60 dark:text-amber-200' : 'bg-rose-100 text-rose-700 dark:bg-rose-800/60 dark:text-rose-200') }}">
                                    {{ $candidature->score }}%
                                </span>
                                <div class="w-16 bg-slate-200 dark:bg-slate-700 rounded-full h-1.5 overflow-hidden">
                                    <div class="h-1.5 rounded-full animate-progress
                                        {{ $candidature->score >= 70 ? 'bg-emerald-500 dark:bg-emerald-400' :
                                           ($candidature->score >= 40 ? 'bg-amber-500 dark:bg-amber-700' : 'bg-rose-500 dark:bg-rose-600') }}"
                                         style="width: {{ $candidature->score }}%"></div>
                                </div>
                            </div>
                        @else
                            <span class="text-slate-400 text-xs flex items-center gap-1">
                                <svg class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                Analyse...
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                            {{ $candidature->statut === 'convoque' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-800/70 dark:text-emerald-200' : '' }}
                            {{ $candidature->statut === 'refuse' ? 'bg-rose-100 text-rose-700 dark:bg-rose-800/70 dark:text-rose-200' : '' }}
                            {{ $candidature->statut === 'recu' ? 'bg-candidat-100 text-candidat-700 dark:bg-candidat-800 dark:text-candidat-200' : '' }}
                            {{ $candidature->statut === 'en_examen' ? 'bg-amber-100 text-amber-700 dark:bg-amber-800/70 dark:text-amber-200' : '' }}
                            {{ $candidature->statut === 'preselectionne' ? 'bg-purple-100 text-purple-700 dark:bg-purple-800/70 dark:text-purple-200' : '' }}
                            {{ $candidature->statut === 'archive' ? 'bg-slate-100 text-slate-700 dark:bg-slate-700/70 dark:text-slate-100' : '' }}">
                            {{ $candidature->statutLabel ?? ucfirst(str_replace('_', ' ', $candidature->statut)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('recruteur.candidatures.show', $candidature) }}"
                           class="inline-flex items-center gap-1 text-recruteur-600 dark:text-recruteur-200 hover:text-recruteur-700 dark:hover:text-recruteur-100 font-medium text-sm bg-recruteur-50 dark:bg-recruteur-900/15 hover:bg-recruteur-100 dark:hover:bg-recruteur-800/25 px-3 py-1.5 rounded-lg transition-colors">
                            Voir
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400">
                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <p class="text-lg font-medium text-slate-700 dark:text-slate-100 mb-1">Aucune candidature trouvée</p>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Essayez de modifier vos filtres</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $candidatures->links() }}
        </div>
    </div>
</div>

