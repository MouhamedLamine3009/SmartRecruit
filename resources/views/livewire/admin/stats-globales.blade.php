<div>
    {{-- BARRE D'OUTILS --}}
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Vue d'ensemble en temps réel</h3>
        <button wire:click="refreshStats" wire:loading.attr="disabled"
                class="inline-flex items-center px-3 py-2 bg-white dark:bg-slate-950 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
            <svg wire:loading.remove wire:target="refreshStats" class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            <svg wire:loading wire:target="refreshStats" class="w-4 h-4 mr-2 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            Actualiser
        </button>
    </div>

    @if ($chargement)
        {{-- SKELETON LOADER --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            @for ($i = 0; $i < 8; $i++)
                <div class="bg-white dark:bg-slate-950 rounded-xl border border-gray-200 p-6 animate-pulse">
                    <div class="h-3 bg-gray-200 rounded w-2/3 mb-3"></div>
                    <div class="h-8 bg-gray-200 rounded w-1/3 mb-2"></div>
                    <div class="h-3 bg-gray-200 rounded w-1/2"></div>
            @endfor
        </div>
    @else
        {{-- KPI CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            {{-- Total Candidatures --}}
            <div class="bg-white dark:bg-slate-950 rounded-xl border border-gray-200 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Candidatures</span>
                    <span class="p-2 bg-blue-50 rounded-lg">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-bold text-slate-900 dark:text-slate-100">{{ number_format($stats['total_candidatures']) }}</p>
                <p class="text-sm text-emerald-600 mt-1 font-medium">+{{ $stats['candidatures_cette_semaine'] }} cette semaine</p>
            </div>

            {{-- Offres Actives --}}
            <div class="bg-white dark:bg-slate-950 rounded-xl border border-gray-200 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Offres Actives</span>
                    <span class="p-2 bg-emerald-50 rounded-lg">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-bold text-slate-900 dark:text-slate-100">{{ number_format($stats['total_offres_publiees']) }}</p>
                <p class="text-sm text-gray-500 mt-1">sur {{ $stats['total_offres'] }} total</p>
            </div>

            {{-- Recruteurs --}}
            <div class="bg-white dark:bg-slate-950 rounded-xl border border-gray-200 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Recruteurs</span>
                    <span class="p-2 bg-purple-50 rounded-lg">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-bold text-slate-900 dark:text-slate-100">{{ number_format($stats['total_recruteurs']) }}</p>
                <p class="text-sm text-purple-600 mt-1 font-medium">{{ $stats['total_candidats'] }} candidats</p>
            </div>

            {{-- Messages IA --}}
            <div class="bg-white dark:bg-slate-950 rounded-xl border border-gray-200 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Messages IA Envoyés</span>
                    <span class="p-2 bg-amber-50 rounded-lg">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-bold text-slate-900 dark:text-slate-100">{{ number_format($stats['messages_envoyes']) }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ $stats['messages_generees'] }} en attente</p>
            </div>

            {{-- Taux Conversion --}}
            <div class="bg-white dark:bg-slate-950 rounded-xl border border-gray-200 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Taux Conversion</span>
                    <span class="p-2 bg-rose-50 rounded-lg">
                        <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"/>
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-bold text-slate-900 dark:text-slate-100">{{ $stats['taux_conversion'] }}%</p>
                <p class="text-sm text-gray-500 mt-1">convoqués / total</p>
            </div>

            {{-- Délai Moyen --}}
            <div class="bg-white dark:bg-slate-950 rounded-xl border border-gray-200 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Délai Moyen Réponse</span>
                    <span class="p-2 bg-cyan-50 rounded-lg">
                        <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-bold text-slate-900 dark:text-slate-100">{{ round($stats['delai_moyen_reponse'], 1) }}h</p>
                <p class="text-sm text-gray-500 mt-1">entre candidature et réponse</p>
            </div>

            {{-- Messages Validés --}}
            <div class="bg-white dark:bg-slate-950 rounded-xl border border-gray-200 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Messages Validés</span>
                    <span class="p-2 bg-indigo-50 rounded-lg">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-bold text-slate-900 dark:text-slate-100">{{ number_format($stats['messages_validees']) }}</p>
                <p class="text-sm text-gray-500 mt-1">en attente d'envoi</p>
            </div>

            {{-- Candidatures Mois --}}
            <div class="bg-white dark:bg-slate-950 rounded-xl border border-gray-200 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Ce Mois</span>
                    <span class="p-2 bg-teal-50 rounded-lg">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-bold text-slate-900 dark:text-slate-100">{{ number_format($stats['candidatures_ce_mois']) }}</p>
                <p class="text-sm text-emerald-600 mt-1 font-medium">candidatures</p>
            </div>

        {{-- GRAPHIQUES ET DONNEES --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Répartition par statut --}}
            <div class="bg-white dark:bg-slate-950 rounded-xl border border-gray-200 p-6 shadow-sm">
                <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100 mb-4 uppercase tracking-wider">Répartition par statut</h4>
                @forelse ($stats['par_statut'] as $statut => $total)
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-sm text-gray-600 capitalize">{{ str_replace('_', ' ', $statut) }}</span>
                        <div class="flex items-center flex-1 mx-4">
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="h-2 rounded-full
                                    {{ $statut === 'recu' ? 'bg-blue-500' : '' }}
                                    {{ $statut === 'en_examen' ? 'bg-amber-500' : '' }}
                                    {{ $statut === 'preselectionne' ? 'bg-purple-500' : '' }}
                                    {{ $statut === 'convoque' ? 'bg-emerald-500' : '' }}
                                    {{ $statut === 'refuse' ? 'bg-rose-500' : '' }}
                                    {{ $statut === 'archive' ? 'bg-gray-500' : '' }}"
                                    style="width: {{ $stats['total_candidatures'] > 0 ? ($total / $stats['total_candidatures'] * 100) : 0 }}%">
                                </div>
                        </div>
                        <span class="font-semibold text-slate-900 dark:text-slate-100 text-sm w-8 text-right">{{ $total }}</span>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm text-center py-4">Aucune donnée disponible</p>
                @endforelse
            </div>

            {{-- Messages IA par type --}}
            <div class="bg-white dark:bg-slate-950 rounded-xl border border-gray-200 p-6 shadow-sm">
                <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100 mb-4 uppercase tracking-wider">Messages IA par type</h4>
                @forelse ($stats['messages_par_type'] as $type => $total)
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center">
                            <span class="w-2 h-2 rounded-full mr-2
                                {{ $type === 'accuse_reception' ? 'bg-blue-500' : '' }}
                                {{ $type === 'convocation' ? 'bg-emerald-500' : '' }}
                                {{ $type === 'refus' ? 'bg-rose-500' : '' }}">
                            </span>
                            <span class="text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $type)) }}</span>
                        </div>
                        <span class="font-semibold text-slate-900 dark:text-slate-100 text-sm">{{ $total }}</span>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm text-center py-4">Aucun message généré</p>
                @endforelse
            </div>

            {{-- Logs de sécurité récents --}}
            <div class="bg-white dark:bg-slate-950 rounded-xl border border-gray-200 p-6 shadow-sm">
                <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100 mb-4 uppercase tracking-wider">Logs de sécurité récents</h4>
                <div class="space-y-3 max-h-64 overflow-y-auto">
                    @forelse ($logsSecurite as $log)
                        <div class="flex items-start gap-3 text-sm">
                            <span class="mt-1 w-2 h-2 rounded-full flex-shrink-0
                                {{ in_array($log->action, ['user_delete', 'role_update']) ? 'bg-rose-500' : 'bg-blue-500' }}">
                            </span>
                            <div class="flex-1 min-w-0">
                                <p class="text-gray-900 font-medium truncate">{{ $log->description }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $log->user?->name ?? 'Système' }} · {{ $log->created_at->diffForHumans() }}
                                </p>
                            </div>
                    @empty
                        <p class="text-gray-400 text-sm text-center py-4">Aucun log récent</p>
                    @endforelse
                </div>
                <a href="{{ route('admin.logs') }}" class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 mt-4 font-medium">
                    Voir tous les logs
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

        {{-- Candidatures récentes --}}
        <div class="mt-6 bg-white dark:bg-slate-950 rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100 uppercase tracking-wider">Candidatures récentes</h4>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($dernieresCandidatures as $candidature)
                    <div class="flex items-center justify-between px-6 py-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm">
                                {{ substr($candidature->candidat->name, 0, 2) }}
                            </div>
                            <div>
                                <p class="font-medium text-slate-900 dark:text-slate-100 text-sm">{{ $candidature->candidat->name }}</p>
                                <p class="text-xs text-gray-500">{{ $candidature->offre->titre }}</p>
                            </div>
                        <div class="flex items-center gap-4">
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full
                                {{ $candidature->statut === 'convoque' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-800/60 dark:text-emerald-200' : '' }}
                                {{ $candidature->statut === 'refuse' ? 'bg-rose-100 text-rose-700 dark:bg-rose-800/60 dark:text-rose-200' : '' }}
                                {{ $candidature->statut === 'recu' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/60 dark:text-blue-200' : '' }}
                                {{ $candidature->statut === 'en_examen' ? 'bg-amber-100 text-amber-700 dark:bg-amber-800/60 dark:text-amber-200' : '' }}
                                {{ $candidature->statut === 'preselectionne' ? 'bg-purple-100 text-purple-700 dark:bg-purple-800/60 dark:text-purple-200' : '' }}
                                {{ $candidature->statut === 'archive' ? 'bg-gray-100 text-gray-700 dark:bg-slate-700/60 dark:text-slate-100' : '' }}">
                                {{ $candidature->statutLabel }}
                            </span>
                            <span class="text-xs text-gray-400">{{ $candidature->created_at->diffForHumans() }}</span>
                        </div>
                @empty
                    <div class="px-6 py-12 text-center text-gray-400 text-sm">Aucune candidature récente</div>
                @endforelse
            </div>
    @endif
</div>
