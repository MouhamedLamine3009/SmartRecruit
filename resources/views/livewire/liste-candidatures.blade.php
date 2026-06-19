<div>
    <!-- BARRE DE FILTRES -->
    <div class="bg-white dark:bg-slate-950 p-4 rounded-lg shadow mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- Recherche par nom -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-1">
                    Rechercher un candidat
                </label>
                <input
                    wire:model.live="recherche"
                    type="text"
                    placeholder="Nom ou email..."
                    class="w-full border-gray-300 dark:border-slate-700 dark:bg-slate-900/70 dark:text-slate-100 rounded-md shadow-sm focus:ring-blue-500"
                >
            </div>

            <!-- Filtre statut -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-200 mb-1">
                    Filtrer par statut
                </label>
                <select wire:model.live="filtreStatut"
                        class="w-full border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-blue-500 shadow-sm">
                    <option value="" class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">Tous les statuts</option>
                    <option value="recu" class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">Reçu</option>
                    <option value="en_examen" class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">En cours d'examen</option>
                    <option value="preselectionne" class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">Présélectionné</option>
                    <option value="convoque" class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">Convoqué</option>
                    <option value="accepte" class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">Accepté</option>
                    <option value="refuse" class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">Refusé</option>
                    <option value="archive" class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">Archivé</option>
                </select>
                <style>
                    select option { color: #0f172a !important; background: #ffffff !important; }
                    .dark select option { color: #e2e8f0 !important; background: #0b1220 !important; }
                </style>
            </div>

            <!-- Indicateur de chargement -->
            <div class="flex items-end">
                <span wire:loading class="text-blue-500 text-sm">
                    Mise a jour...
                </span>
            </div>
        </div>
    </div>

    <!-- TABLEAU DES CANDIDATURES -->
    <div class="bg-white dark:bg-slate-950 shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-700/80">
            <thead class="bg-gray-50 dark:bg-slate-900/80">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Candidat</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Poste</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Score</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Statut</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-400 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-slate-950 divide-y divide-gray-200 dark:divide-slate-700/80">
                @forelse ($candidatures as $candidature)
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/70">
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900 dark:text-slate-100">{{ $candidature->candidat->name }}</div>
                        <div class="text-sm text-gray-500 dark:text-slate-400">{{ $candidature->candidat->email }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900 dark:text-slate-100">
                        {{ $candidature->offre->titre }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 dark:text-slate-400">
                        {{ $candidature->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4">
                        @if ($candidature->score !== null)
                            <!-- Barre de score coloree -->
                            <div class="flex items-center">
                                <span class="font-bold mr-2
                                    {{ $candidature->score >= 70 ? 'text-green-600' :
                                       ($candidature->score >= 40 ? 'text-yellow-600' : 'text-red-600') }}">
                                    {{ $candidature->score }}/100
                                </span>
                                <div class="w-16 bg-gray-200 dark:bg-slate-800 rounded-full h-2">
                                    <div class="h-2 rounded-full
                                        {{ $candidature->score >= 70 ? 'bg-green-500' :
                                           ($candidature->score >= 40 ? 'bg-yellow-500' : 'bg-red-500') }}"
                                         style="width: {{ $candidature->score }}%">
                                    </div>
                                </div>
                            </div>
                        @else
                            <span class="text-gray-400 dark:text-slate-500 text-xs">En cours...</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <!-- Badge de statut colore -->
                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                            {{ $candidature->statut === 'convoque'        ? 'bg-green-100 text-green-800 dark:bg-emerald-800/30 dark:text-emerald-200' : '' }}
                            {{ $candidature->statut === 'refuse'          ? 'bg-red-100 text-red-800 dark:bg-rose-800/30 dark:text-rose-200' : '' }}
                            {{ $candidature->statut === 'recu'            ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-200' : '' }}
                            {{ $candidature->statut === 'en_examen'       ? 'bg-yellow-100 text-yellow-800 dark:bg-amber-900/30 dark:text-amber-200' : '' }}
                            {{ $candidature->statut === 'preselectionne'  ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-200' : '' }}
                            {{ $candidature->statut === 'archive'         ? 'bg-gray-100 text-gray-800 dark:bg-slate-800 dark:text-slate-100' : '' }}">
                            {{ $candidature->statutLabel }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <a href="{{ route('recruteur.candidatures.show', $candidature) }}"
                           class="text-blue-600 hover:text-blue-800 dark:text-blue-300 dark:hover:text-blue-100 font-medium">
                            Voir
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-slate-400">
                        Aucune candidature trouvée.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="px-6 py-4">
            {{ $candidatures->links() }}
        </div>
    </div>
</div>

