<x-app-layout>
    <x-slot name="header">
        <div class="animate-fade-in">
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('offres.show', $offre) }}" class="text-sm text-slate-500 hover:text-slate-700 dark:text-slate-100 flex items-center gap-1 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour a l'offre
                </a>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Postuler : {{ $offre->titre }}</h2>
            @php $entreprise = $offre->recruteur?->entreprise; @endphp
            @if($entreprise)
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                    Entreprise : <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $entreprise->nom }}</span>
                </p>
            @endif
            @if(isset($annulationsCount) && $annulationsCount > 0)
                <p class="text-sm text-amber-700 dark:text-amber-300 mt-2">
                    Vous avez déjà annulé cette offre {{ $annulationsCount }} fois.
                    Vous pouvez encore annuler jusqu'à {{ max(0, 3 - $annulationsCount) }} fois.
                </p>
            @endif
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200/80 dark:border-slate-700/70 shadow-soft overflow-hidden animate-fade-in-up">
                <div class="p-8">
                    @if (session('error'))
                        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-6 animate-scale-in flex items-center gap-2">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('candidatures.store', $offre) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <div>
                            <label for="cv" class="block text-sm font-semibold text-slate-700 dark:text-slate-100 mb-2">
                                Votre CV (PDF, DOC, DOCX) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-xl p-8 text-center hover:border-candidat-400 hover:bg-candidat-50/30 dark:hover:bg-slate-900/50 transition-all group">
                                <input type="file" name="cv" id="cv" accept=".pdf,.doc,.docx" required
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                       onchange="document.getElementById('cv-filename').textContent = this.files[0]?.name || 'Cliquez ou glissez votre fichier ici'">
                                <svg class="w-10 h-10 text-slate-300 mx-auto mb-3 group-hover:text-candidat-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <p id="cv-filename" class="text-sm text-slate-500 dark:text-slate-300 font-medium">Cliquez ou glissez votre fichier ici</p>
                                <p class="text-xs text-slate-400 dark:text-slate-400 mt-1">PDF, DOC, DOCX - Max 5 Mo</p>
                            </div>
                            @error('cv')
                                <p class="text-rose-500 text-sm mt-2 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="lettre_motivation" class="block text-sm font-semibold text-slate-700 dark:text-slate-100 mb-2">
                                Lettre de motivation (optionnel)
                            </label>
                            <div class="relative border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-xl p-8 text-center hover:border-amber-400 hover:bg-amber-50/30 dark:hover:bg-slate-900/50 transition-all group">
                                <input type="file" name="lettre_motivation" id="lettre_motivation" accept=".pdf,.doc,.docx"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                       onchange="document.getElementById('lm-filename').textContent = this.files[0]?.name || 'Cliquez ou glissez votre fichier ici'">
                                <svg class="w-10 h-10 text-slate-300 mx-auto mb-3 group-hover:text-amber-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p id="lm-filename" class="text-sm text-slate-500 dark:text-slate-300 font-medium">Cliquez ou glissez votre fichier ici</p>
                                <p class="text-xs text-slate-400 dark:text-slate-400 mt-1">PDF, DOC, DOCX - Max 5 Mo</p>
                            </div>
                            @error('lettre_motivation')
                                <p class="text-rose-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="pretention_salariale" class="block text-sm font-semibold text-slate-700 dark:text-slate-100 mb-2">
                                Prétention salariale annuelle brute (optionnel)
                            </label>
                            <div class="relative">
                                <input type="number" name="pretention_salariale" id="pretention_salariale" min="0" step="1000"
                                       class="w-full pl-4 pr-12 py-3 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-candidat-500 focus:border-candidat-500 transition-shadow bg-slate-50/50 dark:bg-slate-900/70"
                                       placeholder="Ex: 45000">
                                <span class="absolute right-4 top-3 text-slate-400 text-sm font-medium">XOF</span>
                            </div>
                            @error('pretention_salariale')
                                <p class="text-rose-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 pt-4">
                            <button type="submit"
                                    class="flex items-center justify-center gap-2 bg-candidat-600 hover:bg-candidat-700 text-white px-8 py-3.5 rounded-xl font-semibold transition-all shadow-lg shadow-candidat-500/20 hover:shadow-candidat-500/30 hover:-translate-y-0.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Soumettre ma candidature
                            </button>
                            <a href="{{ route('offres.show', $offre) }}"
                               class="flex items-center justify-center gap-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 dark:text-slate-100 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 px-8 py-3.5 rounded-xl font-medium transition-all">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

