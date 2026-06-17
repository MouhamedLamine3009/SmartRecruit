<div>
    <div class="space-y-6">
        @forelse ($candidatures as $candidature)
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-soft overflow-hidden hover:shadow-2xl hover-lift transition-all animate-fade-in-up">
            {{-- Header carte --}}
            <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700/80 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-candidat-100 to-candidat-200 flex items-center justify-center text-candidat-700 font-bold text-lg">
                        {{ substr($candidature->offre->titre, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900 dark:text-slate-100 text-lg">{{ $candidature->offre->titre }}</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ $candidature->offre->type_contrat }} · {{ $candidature->offre->localisation ?? 'Remote' }}</p>
                        @php $entreprise = $candidature->offre?->recruteur?->entreprise; @endphp
                        @if($entreprise)
                            <p class="text-xs text-indigo-600 dark:text-indigo-300 font-medium mt-1">
                                {{ $entreprise->nom }}
                            </p>
                        @endif
                    </div>
                </div>
                <span class="px-3 py-1.5 text-xs font-semibold rounded-full dark:text-white
                    {{ $candidature->statut === 'convoque' ? 'bg-emerald-100 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-200 shadow-glow-recruteur' : '' }}
                    {{ $candidature->statut === 'refuse' ? 'bg-rose-100 dark:bg-rose-900/20 text-rose-700 dark:text-rose-200' : '' }}
                    {{ $candidature->statut === 'recu' ? 'bg-candidat-100 dark:bg-candidat-900/20 text-candidat-700 dark:text-candidat-200' : '' }}
                    {{ $candidature->statut === 'en_examen' ? 'bg-amber-100 dark:bg-amber-900/20 text-amber-700 dark:text-amber-200' : '' }}
                    {{ $candidature->statut === 'preselectionne' ? 'bg-purple-100 dark:bg-purple-900/20 text-purple-700 dark:text-purple-200' : '' }}
                    {{ $candidature->statut === 'archive' ? 'bg-slate-100 dark:bg-slate-700/70 text-slate-700 dark:text-slate-200' : '' }}">
                    {{ $candidature->statutLabel }}
                </span>
            </div>

            {{-- STEPPERS HORIZONTAUX --}}
            <div class="px-6 py-6">
                <h4 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-5">Suivi du dossier</h4>

                @php
                    $allSteps = [
                        ['key' => 'recu', 'label' => 'Reçu', 'icon' => 'M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4'],
                        ['key' => 'en_examen', 'label' => 'Analyse IA', 'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                        ['key' => 'preselectionne', 'label' => 'Présélection', 'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
                        ['key' => 'convoque', 'label' => 'Entretien', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                        ['key' => 'decision', 'label' => 'Décision', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ];

                    $currentIndex = -1;
                    foreach ($allSteps as $i => $step) {
                        if ($candidature->statut === $step['key']) {
                            $currentIndex = $i;
                            break;
                        }
                    }
                    if ($currentIndex === -1) {
                        // Pour les statuts finaux (refuse/archive), placer la progression sur l'étape "decision"
                        foreach ($allSteps as $i => $s) {
                            if ($s['key'] === 'decision') {
                                $currentIndex = $i;
                                break;
                            }
                        }
                        // Si jamais l'étape 'decision' n'existe pas, tomber sur la dernière étape
                        if ($currentIndex === -1) {
                            $currentIndex = count($allSteps) - 1;
                        }
                    }
                @endphp

                <div class="relative">
                    <div class="absolute top-5 left-0 right-0 h-1 bg-slate-100 rounded-full -translate-y-1/2"></div>
                    <div class="absolute top-5 left-0 h-1 bg-gradient-to-r from-candidat-500 to-emerald-500 rounded-full -translate-y-1/2 transition-all duration-700" style="width: {{ $currentIndex >= 0 ? (($currentIndex / (count($allSteps) - 1)) * 100) : 0 }}%"></div>
                    <div class="relative flex justify-between">
                        @foreach($allSteps as $index => $step)
                            @php
                                $isActive = $index <= $currentIndex;
                                $isCurrent = $index === $currentIndex;
                            @endphp
                            <div class="flex flex-col items-center gap-2 w-16">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 border-2 transition-all duration-300 z-10
                                    {{ $isCurrent ? 'bg-candidat-600 border-candidat-600 text-white shadow-lg shadow-candidat-500/30 scale-110' : '' }}
                                    {{ $isActive && !$isCurrent ? 'bg-white dark:bg-slate-900 border-candidat-500 text-candidat-600 dark:text-candidat-300' : '' }}
                                    {{ !$isActive ? 'bg-white dark:bg-slate-950 border-slate-200 dark:border-slate-700 text-slate-300 dark:text-slate-600' : '' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}"/>
                                    </svg>
                                </div>
                                <span class="text-[10px] font-semibold uppercase tracking-wider text-center leading-tight
                                    {{ $isCurrent ? 'text-candidat-700' : '' }}
                                    {{ $isActive && !$isCurrent ? 'text-candidat-600' : '' }}
                                    {{ !$isActive ? 'text-slate-300' : '' }}">
                                    {{ $step['label'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Score --}}
            @if ($candidature->score !== null)
            <div class="px-6 py-4 bg-slate-50 dark:bg-slate-800/70 border-t border-slate-100 dark:border-slate-700/80 flex items-center justify-between">
                <span class="text-sm text-slate-500 dark:text-slate-400">Score de pertinence IA</span>
                <div class="flex items-center gap-3">
                    <span class="text-sm font-bold {{ $candidature->score >= 70 ? 'text-emerald-600' : ($candidature->score >= 40 ? 'text-amber-600' : 'text-rose-600') }}">
                        {{ $candidature->score }}/100
                    </span>
                    <div class="w-24 bg-slate-200 dark:bg-slate-700 rounded-full h-2 overflow-hidden">
                        <div class="h-2 rounded-full animate-progress {{ $candidature->score >= 70 ? 'bg-emerald-500' : ($candidature->score >= 40 ? 'bg-amber-500' : 'bg-rose-500') }}"
                             style="width: {{ $candidature->score }}%"></div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Bouton Annuler --}}
            @if(in_array($candidature->statut, ['recu', 'en_examen', 'preselectionne', 'convoque']))
                <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50 dark:bg-slate-800/50">
<form method="POST" action="{{ route('candidatures.annuler', $candidature) }}" class="annuler-candidature-form">
    @csrf

@php
        // Modal global (réutilisé) : on ne génère plus d'id par candidature.
    @endphp

{{-- Modal id unique par candidature --}}
@php
    $modalId = 'annuler-candidature-' . $candidature->id;
@endphp

    {{-- Bouton : ouvre le modal (pas de submit direct) --}}
    <button type="button"
            class="annuler-candidature-trigger confirm-delete w-full inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-rose-600 hover:bg-rose-700 dark:bg-rose-600 dark:hover:bg-rose-500 px-4 py-2.5 rounded-lg transition-all duration-200 border-2 border-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-500/30"
            data-modal-target="{{ $modalId }}">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
        </svg>
        Annuler la candidature
    </button>

    {{-- Modal (unique par candidature) --}}
    <div id="{{ $modalId }}"
         class="fixed inset-0 z-50 hidden overflow-y-auto"
         role="dialog" aria-modal="true" aria-labelledby="{{ $modalId }}-title">
        {{-- Overlay --}}
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" data-modal-close="{{ $modalId }}"></div>

{{-- Fenêtre centrée --}}
        <div class="relative flex items-center justify-center px-4 py-8">
            <div class="w-full sm:max-w-lg rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700/80 shadow-2xl">
                <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800/60 flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-rose-50 dark:bg-rose-900/20 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-rose-600 dark:text-rose-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86l-8.2 14.2A2 2 0 004.01 21h15.98a2 2 0 001.72-2.94l-8.2-14.2a2 2 0 00-3.42 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 id="{{ $modalId }}-title" class="text-lg font-semibold text-slate-900 dark:text-slate-100">
                            Confirmer la suppression
                        </h3>
<p class="block text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Cette action est irréversible. Toutes les informations relatives a cette candidature seront supprimées.
                        </p>
                    </div>
                </div>

                <div class="px-6 py-5">
                    <p class="text-sm text-slate-600 dark:text-slate-300">
                        Voulez-vous vraiment annuler cette candidature ?
                        <span class="font-medium text-slate-800 dark:text-slate-100">Vous perdrez le suivi associé.</span>
                    </p>
                </div>

                <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800/60 flex items-center justify-end gap-3">
                    <button type="button"
                            class="annuler-candidature-cancel inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-slate-700/80"
                            data-modal-close="{{ $modalId }}">
                        Annuler
                    </button>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold text-white bg-rose-600 hover:bg-rose-700 dark:bg-rose-600 dark:hover:bg-rose-500 border-2 border-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-500/30">
                        Supprimer
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- Script modal (en local, pour éviter dépendances) --}}
<script>
    (function(){
        const trigger = document.querySelector('[data-modal-target="{{ $modalId }}"]');
        const modal = document.getElementById('{{ $modalId }}');
        if(!trigger || !modal) return;

        const openModal = () => modal.classList.remove('hidden');
        const closeModal = () => modal.classList.add('hidden');

        trigger.addEventListener('click', openModal);

        modal.querySelectorAll('[data-modal-close="{{ $modalId }}"]').forEach(el => {
            el.addEventListener('click', closeModal);
        });

        // ESC pour fermer
        document.addEventListener('keydown', function(e){
            if(e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
        });
    })();
</script>
                </div>
            @endif
        </div>
        @empty
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-soft p-12 text-center animate-fade-in-up">
            <div class="w-20 h-20 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-5">
                <svg class="w-10 h-10 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h3 class="text-xl font-medium text-slate-800 dark:text-slate-100 mb-2">Aucune candidature</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mb-6 max-w-sm mx-auto">Vous n'avez pas encore postulé à une offre. Commencez votre recherche maintenant !</p>
            <a href="{{ route('candidat.offres') }}" class="inline-flex items-center px-5 py-2.5 bg-candidat-600 text-white rounded-xl text-sm font-medium hover:bg-candidat-700 transition-colors shadow-lg shadow-candidat-500/20">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Parcourir les offres
            </a>
        </div>
        @endforelse
    </div>
</div>

