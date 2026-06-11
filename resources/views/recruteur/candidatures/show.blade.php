<x-app-layout>
    <x-slot name="header">
        <div class="animate-fade-in">
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('recruteur.candidatures.index') }}" class="text-sm text-slate-500 hover:text-slate-700 dark:text-slate-100 flex items-center gap-1 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour aux candidatures
                </a>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Detail de la candidature</h2>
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

            @if (session('message'))
                <div class="bg-candidat-50 border border-candidat-200 text-candidat-700 px-4 py-3 rounded-xl mb-6 animate-scale-in flex items-center gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('message') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Informations candidat -->
                <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200/80 dark:border-slate-700/70 shadow-soft p-6 animate-fade-in-up">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-recruteur-400 to-emerald-500 flex items-center justify-center text-white font-bold text-lg">
                            {{ substr($candidature->candidat->name, 0, 2) }}
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Candidat</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400">Informations personnelles</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="p-3 bg-slate-50 dark:bg-slate-900 rounded-xl">
                            <span class="text-slate-500 dark:text-slate-400 text-xs font-medium uppercase tracking-wider">Nom</span>
                            <p class="font-medium text-slate-900 dark:text-slate-100 mt-0.5">{{ $candidature->candidat->name }}</p>
                        </div>
                        <div class="p-3 bg-slate-50 dark:bg-slate-900 rounded-xl">
                            <span class="text-slate-500 dark:text-slate-400 text-xs font-medium uppercase tracking-wider">Email</span>
                            <p class="font-medium text-slate-900 dark:text-slate-100 mt-0.5">{{ $candidature->candidat->email }}</p>
                        </div>
                        <div class="p-3 bg-slate-50 dark:bg-slate-900 rounded-xl">
                            <span class="text-slate-500 dark:text-slate-400 text-xs font-medium uppercase tracking-wider">Date de soumission</span>
                            <p class="font-medium text-slate-900 dark:text-slate-100 mt-0.5">{{ $candidature->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        @if ($candidature->pretention_salariale)
                        <div class="p-3 bg-emerald-50 dark:bg-emerald-950 rounded-xl border border-emerald-100 dark:border-emerald-700">
                            <span class="text-emerald-600 dark:text-emerald-300 text-xs font-medium uppercase tracking-wider">Pretention salariale</span>
<p class="font-bold text-emerald-800 dark:text-emerald-200 mt-0.5">{{ number_format($candidature->pretention_salariale, 2, ',', ' ') }} XOF</p>
                        </div>
                        @endif
                    </div>

                    <div class="mt-6 space-y-3">
                        <button type="button"
                                onclick="openPreview('cv')"
                                class="flex items-center justify-center gap-2 w-full bg-candidat-600 hover:bg-candidat-700 text-white py-2.5 rounded-xl transition-all shadow-lg shadow-candidat-500/20 font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Aperçu CV
                        </button>

                        @if ($candidature->lettre_motivation_path)
                        <button type="button"
                                onclick="openPreview('lettre')"
                                class="flex items-center justify-center gap-2 w-full bg-slate-700 hover:bg-slate-800 text-white py-2.5 rounded-xl transition-all font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Aperçu lettre
                        </button>
                        @endif
                    </div>

                    <!-- Modal preview (iframe) -->
                    <div id="previewModal" class="fixed inset-0 z-50 hidden">
                        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closePreview()"></div>
                        <div class="relative bg-white dark:bg-slate-950 rounded-2xl shadow-2xl w-[95vw] max-w-4xl mx-auto mt-10 overflow-hidden">
                            <div class="flex items-center justify-between px-5 py-3 border-b border-slate-200/80 dark:border-slate-800">
                                <div class="flex items-center gap-2">
                                    <div class="w-9 h-9 rounded-xl bg-candidat-50 dark:bg-candidat-900/30 flex items-center justify-center">
                                        <svg id="previewIcon" class="w-5 h-5 text-candidat-700 dark:text-candidat-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </div>
                                    <h4 id="previewTitle" class="font-semibold text-slate-900 dark:text-white">Aperçu</h4>
                                </div>
                                <button type="button" class="text-slate-500 hover:text-slate-800 dark:hover:text-slate-200" onclick="closePreview()">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>

                            <div class="h-[70vh]">
                                <iframe id="previewFrame" class="w-full h-full" src="" frameborder="0"></iframe>
                            </div>
                        </div>
                    </div>

                    <script>
                        const CV_PREVIEW_URL = @json(route('recruteur.candidatures.cv.preview', $candidature));
                        const LETTRE_PREVIEW_URL = @json(route('recruteur.candidatures.lettre.preview', $candidature));

                        function openPreview(kind) {
                            const modal = document.getElementById('previewModal');
                            const frame = document.getElementById('previewFrame');
                            const title = document.getElementById('previewTitle');
                            const icon = document.getElementById('previewIcon');

                            if (kind === 'cv') {
                                title.textContent = 'Aperçu - CV';
                                icon.classList.remove('text-slate-500');
                                frame.src = CV_PREVIEW_URL;
                            } else {
                                title.textContent = 'Aperçu - Lettre';
                                frame.src = LETTRE_PREVIEW_URL;
                            }

                            modal.classList.remove('hidden');
                            modal.classList.add('block');
                        }

                        function closePreview() {
                            const modal = document.getElementById('previewModal');
                            const frame = document.getElementById('previewFrame');
                            frame.src = '';
                            modal.classList.add('hidden');
                            modal.classList.remove('block');
                        }
                    </script>

                </div>

                <!-- Offre et statut -->
                <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200/80 dark:border-slate-700/70 shadow-soft p-6 animate-fade-in-up">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 bg-recruteur-50 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-recruteur-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Offre</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400">Poste et statut</p>
                        </div>
                    </div>
                    <p class="font-medium text-slate-900 dark:text-slate-100 mb-1">{{ $candidature->offre->titre }}</p>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mb-6">{{ $candidature->offre->type_contrat }} - {{ $candidature->offre->localisation ?? 'Non precise' }}</p>

                    <div class="mb-6">
                        <span class="text-slate-500 dark:text-slate-400 text-xs font-medium uppercase tracking-wider">Statut actuel</span>
                        <div class="mt-2">
                            <span class="px-3 py-1.5 text-sm font-semibold rounded-full
                                {{ $candidature->statut === 'convoque' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-800/60 dark:text-emerald-200' : '' }}
                                {{ $candidature->statut === 'refuse' ? 'bg-rose-100 text-rose-700 dark:bg-rose-800/60 dark:text-rose-200' : '' }}
                                {{ $candidature->statut === 'recu' ? 'bg-candidat-100 text-candidat-700 dark:bg-candidat-800/60 dark:text-candidat-200' : '' }}
                                {{ $candidature->statut === 'en_examen' ? 'bg-amber-100 text-amber-700 dark:bg-amber-800/60 dark:text-amber-200' : '' }}
                                {{ $candidature->statut === 'preselectionne' ? 'bg-purple-100 text-purple-700 dark:bg-purple-800/60 dark:text-purple-200' : '' }}
                                {{ $candidature->statut === 'archive' ? 'bg-slate-100 text-slate-700 dark:bg-slate-700/60 dark:text-slate-100' : '' }}">
                                {{ $candidature->statutLabel }}
                            </span>
                        </div>
                    </div>

@if ($candidature->score !== null)
                    <div class="mb-6 p-4 bg-slate-50 dark:bg-slate-900 rounded-xl border border-slate-100 dark:border-slate-800">
                        <span class="text-slate-700 dark:text-slate-300 text-xs font-medium uppercase tracking-wider">Score IA</span>
                        <div class="flex items-center mt-2 gap-3">
                            <span class="text-2xl font-bold {{ $candidature->score >= 70 ? 'text-emerald-600 dark:text-emerald-300' : ($candidature->score >= 40 ? 'text-amber-600 dark:text-amber-300' : 'text-rose-600 dark:text-rose-300') }}">
                                {{ $candidature->score }}/100
                            </span>
                            <div class="flex-1 bg-slate-200 dark:bg-slate-700 rounded-full h-2.5 overflow-hidden">
                                <div class="h-2.5 rounded-full animate-progress {{ $candidature->score >= 70 ? 'bg-emerald-500' : ($candidature->score >= 40 ? 'bg-amber-500' : 'bg-rose-500') }}"
                                     style="width: {{ $candidature->score }}%"></div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div>
                        <span class="text-slate-500 dark:text-slate-400 text-xs font-medium uppercase tracking-wider">Changer le statut</span>
                        <form action="{{ route('recruteur.candidatures.statut', $candidature) }}" method="POST" id="statutForm" class="mt-2">
                            @csrf
                            @method('PATCH')
<select name="statut" id="statut" onchange="document.getElementById('statutForm').submit()"
                                    class="w-full py-2.5 px-3 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 bg-white dark:bg-slate-900">
                                <option value="recu" {{ $candidature->statut == 'recu' ? 'selected' : '' }}
                                    class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">Recu</option>
                                <option value="en_examen" {{ $candidature->statut == 'en_examen' ? 'selected' : '' }}
                                    class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">En cours d'examen</option>
                                <option value="preselectionne" {{ $candidature->statut == 'preselectionne' ? 'selected' : '' }}
                                    class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">Preselectionne</option>
                                <option value="convoque" {{ $candidature->statut == 'convoque' ? 'selected' : '' }}
                                    class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">Convoque</option>
                                <option value="accepte" {{ $candidature->statut == 'accepte' ? 'selected' : '' }}
                                    class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">Accepte</option>
                                <option value="refuse" {{ $candidature->statut == 'refuse' ? 'selected' : '' }}
                                    class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">Refuse</option>
                                <option value="archive" {{ $candidature->statut == 'archive' ? 'selected' : '' }}
                                    class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">Archive</option>
                            </select>
                            <style>
                                /* Certains navigateurs (surtout en dark) ignorent partiellement les styles sur <option>. */
                                #statut option { color: #0f172a !important; background: #ffffff !important; }
                                .dark select#statut option { color: #e2e8f0 !important; background: #0b1220 !important; }
                                #statut { color: inherit; }
                                .dark #statut { color: #e2e8f0; background: #0f172a; }
                            </style>
                        </form>
                    </div>
                </div>

                <!-- Commentaire -->
                <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200/80 dark:border-slate-700/70 shadow-soft p-6 animate-fade-in-up">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Commentaire</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400">Notes du recruteur</p>
                        </div>
                    </div>
                    @if ($candidature->commentaire_recruteur)
                        <div class="p-4 bg-slate-50 dark:bg-slate-900 rounded-xl">
                            <p class="text-slate-700 dark:text-slate-200 whitespace-pre-line leading-relaxed">{{ $candidature->commentaire_recruteur }}</p>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-10 h-10 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            <p class="text-slate-400 text-sm">Aucun commentaire.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Messages IA -->
            <div class="mt-8 animate-fade-in-up">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Messages generes par l'IA
                </h3>
                @forelse ($candidature->messages as $message)
                    <livewire:message-ia :message="$message" :key="$message->id" />
                @empty
                    <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200/80 dark:border-slate-700/70 shadow-soft p-10 text-center text-slate-500 dark:text-slate-300">
                        <div class="w-16 h-16 bg-purple-50 dark:bg-purple-900 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <p class="text-lg font-medium text-slate-700 dark:text-slate-100 mb-1">Aucun message genere</p>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Changez le statut en "Convoque" ou "Refuse" pour generer un message automatique.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

