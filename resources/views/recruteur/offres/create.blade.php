<x-app-layout>
    <x-slot name="header">
        <div class="animate-fade-in">
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('recruteur.offres.index') }}" class="text-sm text-slate-500 hover:text-slate-700 dark:text-slate-100 flex items-center gap-1 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour aux offres
                </a>
            </div>
            <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Nouvelle offre d'emploi</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-soft overflow-hidden animate-fade-in-up">
                <div class="p-8">
                    <form action="{{ route('recruteur.offres.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div>
                            <label for="titre" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">Titre du poste <span class="text-rose-500">*</span></label>
                            <input type="text" name="titre" id="titre" value="{{ old('titre') }}" required
                                   class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/80 dark:placeholder-slate-500"
                                   placeholder="Ex: Developpeur Full Stack Laravel">
                            @error('titre') <p class="text-rose-500 text-sm mt-2">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">Description <span class="text-rose-500">*</span></label>
                            <textarea name="description" id="description" rows="4" required
                                      class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/80 dark:placeholder-slate-500"
                                      placeholder="Decrivez le poste, les missions, l'equipe...">{{ old('description') }}</textarea>
                            @error('description') <p class="text-rose-500 text-sm mt-2">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="profil_recherche" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">Profil recherche <span class="text-rose-500">*</span></label>
                            <textarea name="profil_recherche" id="profil_recherche" rows="3" required
                                      class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/80 dark:placeholder-slate-500"
                                      placeholder="Qualites et experience attendues...">{{ old('profil_recherche') }}</textarea>
                            @error('profil_recherche') <p class="text-rose-500 text-sm mt-2">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="competences_requises" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">Competences requises <span class="text-rose-500">*</span></label>
                            <input type="text" name="competences_requises" id="competences_requises" value="{{ old('competences_requises') }}" required
                                   class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/80 dark:placeholder-slate-500"
                                   placeholder="PHP, Laravel, MySQL, JavaScript, separees par des virgules">
                            @error('competences_requises') <p class="text-rose-500 text-sm mt-2">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="niveau_experience" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">Niveau d'experience <span class="text-rose-500">*</span></label>
                                <select name="niveau_experience" id="niveau_experience" required
                                        class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/80 dark:placeholder-slate-500">
                                    <option value="">Choisir...</option>
                                    <option value="Debutant" {{ old('niveau_experience') == 'Debutant' ? 'selected' : '' }}>Debutant</option>
                                    <option value="Junior" {{ old('niveau_experience') == 'Junior' ? 'selected' : '' }}>Junior</option>
                                    <option value="Intermediaire" {{ old('niveau_experience') == 'Intermediaire' ? 'selected' : '' }}>Intermediaire</option>
                                    <option value="Senior" {{ old('niveau_experience') == 'Senior' ? 'selected' : '' }}>Senior</option>
                                    <option value="Confirme" {{ old('niveau_experience') == 'Confirme' ? 'selected' : '' }}>Confirme</option>
                                </select>
                                @error('niveau_experience') <p class="text-rose-500 text-sm mt-2">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="type_contrat" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">Type de contrat <span class="text-rose-500">*</span></label>
                                <select name="type_contrat" id="type_contrat" required
                                        class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/80 dark:placeholder-slate-500">
                                    <option value="">Choisir...</option>
                                    <option value="CDI" {{ old('type_contrat') == 'CDI' ? 'selected' : '' }}>CDI</option>
                                    <option value="CDD" {{ old('type_contrat') == 'CDD' ? 'selected' : '' }}>CDD</option>
                                    <option value="Stage" {{ old('type_contrat') == 'Stage' ? 'selected' : '' }}>Stage</option>
                                    <option value="Alternance" {{ old('type_contrat') == 'Alternance' ? 'selected' : '' }}>Alternance</option>
                                    <option value="Freelance" {{ old('type_contrat') == 'Freelance' ? 'selected' : '' }}>Freelance</option>
                                </select>
                                @error('type_contrat') <p class="text-rose-500 text-sm mt-2">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="localisation" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">Localisation</label>
                                <input type="text" name="localisation" id="localisation" value="{{ old('localisation') }}"
                                       class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/80 dark:placeholder-slate-500"
                                       placeholder="Dakar, Thies, Rufisque...">
                                @error('localisation') <p class="text-rose-500 text-sm mt-2">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="date_cloture" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">Date de clôture</label>
                                <input type="date" name="date_cloture" id="date_cloture" value="{{ old('date_cloture') }}"
                                       class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/80 dark:placeholder-slate-500">
                                @error('date_cloture') <p class="text-rose-500 text-sm mt-2">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="statut" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">Statut <span class="text-rose-500">*</span></label>
                            <select name="statut" id="statut" required
                                    class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/80 dark:placeholder-slate-500">
                                <option value="brouillon" {{ old('statut') == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                                <option value="publiee" {{ old('statut') == 'publiee' ? 'selected' : '' }}>Publiee</option>
                            </select>
                            @error('statut') <p class="text-rose-500 text-sm mt-2">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-slate-100 dark:border-slate-700">
                            <button type="submit"
                                    class="flex items-center justify-center gap-2 bg-recruteur-600 hover:bg-recruteur-700 text-white px-8 py-3 rounded-xl font-semibold transition-all shadow-lg shadow-recruteur-500/20 hover:shadow-recruteur-500/30 hover:-translate-y-0.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Creer l'offre
                            </button>
                            <a href="{{ route('recruteur.offres.index') }}"
                               class="flex items-center justify-center gap-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-100 px-8 py-3 rounded-xl font-medium transition-all">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

