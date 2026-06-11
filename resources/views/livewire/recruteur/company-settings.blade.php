<div class="space-y-6 max-w-3xl mx-auto">
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl animate-scale-in flex items-center gap-2">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-soft p-6 md:p-8 animate-fade-in-up dark:bg-slate-900 dark:border-slate-700/80">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-recruteur-50 rounded-xl flex items-center justify-center dark:bg-recruteur-900/40">
                <svg class="w-5 h-5 text-recruteur-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5M9 11h.01M15 11h.01"/></svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Profil de l'entreprise</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Ces informations seront visibles par les candidats sur vos offres.</p>
            </div>
        </div>

        <form wire:submit="save" class="space-y-6">
            {{-- Logo upload --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-2">Logo de l'entreprise</label>
                <div class="flex items-start gap-5">
                    <div class="shrink-0">
                        @if ($logo)
                            <img src="{{ $logo->temporaryUrl() }}" alt="Preview" class="w-20 h-20 rounded-xl object-cover border border-slate-200 shadow-sm dark:border-slate-700/60">
                        @elseif ($existingLogo)
                            <img src="{{ asset('storage/' . $existingLogo) }}" alt="Logo actuel" class="w-20 h-20 rounded-xl object-cover border border-slate-200 shadow-sm dark:border-slate-700/60">
                        @else
                            <div class="w-20 h-20 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center dark:bg-slate-800 dark:border-slate-700">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <label class="flex flex-col items-center justify-center w-full h-28 border-2 border-slate-200 border-dashed rounded-xl cursor-pointer hover:bg-slate-50 hover:border-recruteur-300 transition-colors bg-slate-50/30 dark:bg-slate-800/60 dark:border-slate-700/50 dark:hover:bg-slate-700">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <svg class="w-6 h-6 text-slate-400 mb-2 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                <p class="text-xs text-slate-500 dark:text-slate-300">Cliquez pour uploader un logo</p>
                                <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">PNG, JPG, GIF (max 2 Mo)</p>
                            </div>
                            <input type="file" wire:model="logo" class="hidden" accept="image/*">
                        </label>
                        <div wire:loading wire:target="logo" class="text-xs text-recruteur-600 mt-1">Chargement...</div>
                        @error('logo') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Nom --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Nom de l'entreprise <span class="text-rose-500">*</span></label>
                    <input type="text" wire:model="nom"
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/70 dark:border-slate-700 dark:text-slate-100 dark:placeholder:text-slate-500">
                    @error('nom') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Adresse --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Adresse</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-slate-400 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <input type="text" wire:model="adresse"
                               class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/70 dark:border-slate-700 dark:text-slate-100 dark:placeholder:text-slate-300"
                               placeholder="Ex: 123 Avenue de la Republique, Dakar">
                    </div>
                    @error('adresse') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Site web --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Site web</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-slate-400 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        </div>
                        <input type="url" wire:model="site_web"
                               class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/70 dark:border-slate-700 dark:text-slate-100 dark:placeholder:text-slate-300"
                               placeholder="https://www.exemple.com">
                    </div>
                    @error('site_web') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Objectifs / Description --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Objectifs de l'entreprise</label>
                    <textarea wire:model="description" rows="4"
                              class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/70 dark:border-slate-700 dark:text-slate-100 dark:placeholder:text-slate-300 resize-none"
                              placeholder="Decrivez la mission et les objectifs de votre entreprise..."></textarea>
                    @error('description') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Ambitions --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Nos ambitions</label>
                    <textarea wire:model="ambitions" rows="3"
                              class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-recruteur-500 focus:border-recruteur-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/70 dark:border-slate-700 dark:text-slate-100 dark:placeholder:text-slate-300 resize-none"
                              placeholder="Quelles sont les ambitions et la vision a long terme ?"></textarea>
                    @error('ambitions') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" wire:loading.attr="disabled"
                        class="px-6 py-2.5 bg-recruteur-600 text-white rounded-xl text-sm font-semibold hover:bg-recruteur-700 transition-all shadow-lg shadow-recruteur-500/20 hover:shadow-recruteur-500/30 disabled:opacity-60 disabled:cursor-not-allowed flex items-center gap-2">
                    <svg wire:loading wire:target="save" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span>Enregistrer les modifications</span>
                </button>
            </div>
        </form>
    </div>
