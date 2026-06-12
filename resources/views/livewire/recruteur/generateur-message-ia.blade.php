<div>
    @if (session('success_ia'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-3 py-2 rounded-lg mb-4 text-sm flex items-center gap-2 animate-scale-in">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success_ia') }}
        </div>
    @endif
    @if (session('error_ia'))
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-3 py-2 rounded-lg mb-4 text-sm flex items-center gap-2 animate-scale-in">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('error_ia') }}
        </div>
    @endif

    {{-- Selection du type --}}
    @if (!$generationEnCours && !$messageGenere)
        <div class="space-y-3">
            @if($candidature)
                <p class="text-sm text-slate-500 dark:text-slate-300 mb-3">Candidature sélectionnée : <span class="font-semibold text-slate-800 dark:text-slate-100">{{ $candidature->candidat->name ?? '—' }}</span></p>
            @else
                <p class="text-sm text-amber-600 dark:text-amber-300 mb-3 flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Sélectionnez une candidature dans le pipeline pour générer un message
                </p>
            @endif

            <div class="grid grid-cols-1 gap-3">

                <button wire:click="genererMessage('convocation')" @if(!$candidature) disabled @endif
                        class="flex items-center gap-3 p-4 border-2 border-emerald-200 rounded-xl hover:bg-emerald-50 hover:border-emerald-400 transition-all group disabled:opacity-50 disabled:cursor-not-allowed text-left dark:border-emerald-500/30 dark:bg-slate-800/70 dark:hover:bg-emerald-500/10">


                    <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center flex-shrink-0 group-hover:bg-emerald-200 dark:bg-emerald-900/40 dark:group-hover:bg-emerald-900/60">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 block">Convocation entretien</span>
                        <span class="text-xs text-slate-500 dark:text-slate-300">Générer un email d'invitation</span>
                    </div>
                </button>

                <button wire:click="genererMessage('refus')" @if(!$candidature) disabled @endif
                        class="flex items-center gap-3 p-4 border-2 border-rose-200 rounded-xl hover:bg-rose-50 hover:border-rose-400 transition-all group disabled:opacity-50 disabled:cursor-not-allowed text-left dark:border-rose-500/30 dark:bg-slate-800/70 dark:hover:bg-rose-500/10">
                    <div class="w-10 h-10 bg-rose-100 rounded-full flex items-center justify-center flex-shrink-0 group-hover:bg-rose-200 dark:bg-rose-900/40 dark:group-hover:bg-rose-900/60">
                        <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 block">Refus de candidature</span>
                        <span class="text-xs text-slate-500 dark:text-slate-300">Email de refus empathique</span>
                    </div>
                </button>

                <button wire:click="genererMessage('accuse_reception')" @if(!$candidature) disabled @endif
                        class="flex items-center gap-3 p-4 border-2 border-blue-200 rounded-xl hover:bg-blue-50 hover:border-blue-400 transition-all group disabled:opacity-50 disabled:cursor-not-allowed text-left dark:border-blue-500/30 dark:bg-slate-800/70 dark:hover:bg-blue-500/10">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0 group-hover:bg-blue-200 dark:bg-blue-900/40 dark:group-hover:bg-blue-900/60">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 block">Accusé de réception</span>
                        <span class="text-xs text-slate-500 dark:text-slate-300">Email de confirmation</span>
                    </div>
                </button>
            </div>
        </div>
    @endif

    {{-- SKELETON LOADER --}}
    @if ($generationEnCours)
        <div class="py-8 text-center animate-fade-in">
            <svg class="animate-spin h-10 w-10 text-indigo-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">L'IA génère votre message...</p>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Cela peut prendre quelques secondes</p>
            <div class="mt-6 space-y-3 max-w-xs mx-auto">
                <div class="h-3 bg-slate-200 dark:bg-slate-700 rounded-full animate-shimmer w-full"></div>
                <div class="h-3 bg-slate-200 dark:bg-slate-700 rounded-full animate-shimmer w-5/6"></div>
                <div class="h-3 bg-slate-200 dark:bg-slate-700 rounded-full animate-shimmer w-4/5"></div>
            </div>
        </div>
    @endif

    {{-- Message généré --}}
    @if ($messageGenere && !$generationEnCours)
        <div class="space-y-4 animate-fade-in-up">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 text-xs font-medium rounded-full
                        {{ $messageGenere->type === 'convocation' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-800/60 dark:text-emerald-200' : '' }}
                        {{ $messageGenere->type === 'refus' ? 'bg-rose-100 text-rose-700 dark:bg-rose-800/60 dark:text-rose-200' : '' }}
                        {{ $messageGenere->type === 'accuse_reception' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/60 dark:text-blue-200' : '' }}">
                        {{ $messageGenere->typeLabel }}
                    </span>
                    <span class="text-xs text-slate-400">Généré par IA</span>
                </div>
            </div>

            @if ($modeEdition)
                <textarea wire:model="contenuEdite" rows="10"
                          class="w-full border-slate-200 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm font-mono leading-relaxed bg-slate-50 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-100 p-3"></textarea>
                @error('contenuEdite')
                    <p class="text-rose-500 text-sm">{{ $message }}</p>
                @enderror
                <div class="flex gap-3">
                    <button wire:click="sauvegarder"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 transition-colors">
                        Sauvegarder
                    </button>
                    <button wire:click="$set('modeEdition', false)"
                            class="px-4 py-2 bg-slate-200 text-slate-800 dark:text-slate-100 rounded-lg text-sm font-medium hover:bg-slate-300 transition-colors">
                        Annuler
                    </button>
                </div>
            @else
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 max-h-64 overflow-y-auto dark:bg-slate-800 dark:border-slate-700">
                    <pre class="whitespace-pre-wrap text-sm text-slate-700 dark:text-slate-100 font-sans leading-relaxed">{{ $messageGenere->contenu }}</pre>
                </div>

                @if (!$envoye)
                    <div class="flex gap-3 pt-2">
                        <button wire:click="envoyer"
                                class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700 transition-colors shadow-lg shadow-emerald-500/20">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            Approuver & Envoyer
                        </button>
                        <button wire:click="activerEdition"
                                class="px-4 py-2 bg-white dark:bg-slate-950 border border-slate-300 text-slate-700 dark:text-slate-100 rounded-lg text-sm font-medium hover:bg-slate-50 transition-colors">
                            Modifier avant envoi
                        </button>
                    </div>
                @else
                    <div class="flex items-center gap-2 text-emerald-600 text-sm font-medium bg-emerald-50 px-4 py-2 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Email envoyé au candidat
                    </div>
                @endif
            @endif
        </div>
    @endif
</div>

