<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between animate-fade-in">
            <div>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Mes offres d'emploi</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Gerez et publiez vos offres de recrutement</p>
            </div>
            <a href="{{ route('recruteur.offres.create') }}"
               class="inline-flex items-center gap-2 bg-recruteur-600 hover:bg-recruteur-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all shadow-lg shadow-recruteur-500/20 hover:shadow-recruteur-500/30 hover:-translate-y-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nouvelle offre
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 animate-scale-in flex items-center gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700/80 shadow-soft overflow-hidden animate-fade-in-up">
                <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-700/80">
                    <thead class="bg-slate-50/80 dark:bg-slate-800/80">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Titre</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Clôture</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-slate-900 divide-y divide-slate-100 dark:divide-slate-700/80">
                        @forelse ($offres as $offre)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/70 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-recruteur-100 to-emerald-100 dark:from-recruteur-900/60 dark:to-emerald-900/40 flex items-center justify-center text-recruteur-700 dark:text-recruteur-200 font-bold text-sm">
                                        {{ substr($offre->titre, 0, 1) }}
                                    </div>
                                    <span class="font-medium text-slate-900 dark:text-slate-100">{{ $offre->titre }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300">
                                {{ $offre->type_contrat }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                                    {{ $offre->statut === 'publiée' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-800/40 dark:text-emerald-200' : '' }}
                                    {{ $offre->statut === 'brouillon' ? 'bg-amber-100 text-amber-700 dark:bg-amber-800/40 dark:text-amber-200' : '' }}
                                    {{ $offre->statut === 'archivée' ? 'bg-slate-100 text-slate-700 dark:bg-slate-700/40 dark:text-slate-200' : '' }}">
                                    {{ ucfirst($offre->statut) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400">
                                {{ $offre->date_cloture ? $offre->date_cloture_formatee_fr : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('recruteur.offres.edit', $offre) }}"
                                       class="text-sm text-slate-600 dark:text-slate-200 hover:text-recruteur-600 bg-slate-100 dark:bg-slate-800 hover:bg-recruteur-50 dark:hover:bg-recruteur-700/15 px-3 py-1.5 rounded-lg transition-colors font-medium flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Modifier
                                    </a>
                                    <form action="{{ route('recruteur.offres.destroy', $offre) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Supprimer cette offre ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-rose-600 dark:text-rose-200 hover:text-rose-700 dark:hover:text-rose-100 bg-rose-50 dark:bg-rose-500/10 hover:bg-rose-100 dark:hover:bg-rose-500/20 px-3 py-1.5 rounded-lg transition-colors font-medium flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400">
                                <div class="w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <p class="text-lg font-medium text-slate-700 dark:text-slate-100 mb-1">Aucune offre creee</p>
                                <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">Commencez par publier votre premiere offre</p>
                                <a href="{{ route('recruteur.offres.create') }}" class="inline-flex items-center gap-2 bg-recruteur-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-recruteur-700 transition-colors shadow-lg shadow-recruteur-500/20">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Creer une offre
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $offres->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

