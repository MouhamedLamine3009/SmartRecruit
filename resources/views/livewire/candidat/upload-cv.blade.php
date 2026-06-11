<div>
    @if (!$scanning && !$scanComplete)
        <div
            x-data="{ dragging: false }"
            x-on:dragover.prevent="dragging = true"
            x-on:dragleave.prevent="dragging = false"
            x-on:drop.prevent="dragging = false"
            class="relative bg-white dark:bg-slate-900 rounded-2xl border-2 border-dashed border-slate-300 dark:border-slate-700 p-8 text-center transition-all duration-300 hover:border-candidat-400 hover:bg-candidat-50/30 dark:hover:border-candidat-400/70 dark:hover:bg-slate-800/70"
            :class="{ 'border-candidat-500 bg-candidat-50/50 dark:bg-candidat-500/15': dragging }"
        >
            <input type="file" wire:model="cv" accept=".pdf,.doc,.docx" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" />

            <!-- Support lettre de motivation (optionnel) -->
            <input type="file" wire:model="lettre_motivation" accept=".pdf,.doc,.docx" class="hidden" />

            <div class="relative z-0">
                <div class="w-16 h-16 bg-candidat-100 rounded-2xl flex items-center justify-center mx-auto mb-4 transition-transform" :class="{ 'scale-110': dragging }">
                    <svg class="w-8 h-8 text-candidat-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-1">Déposez votre CV</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-2">PDF, DOC ou DOCX (max 5 Mo)</p>
                <p class="text-xs text-candidat-600 dark:text-candidat-300 font-medium">ou cliquez pour parcourir</p>
            </div>
        </div>
    @endif

    @if ($scanning)
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-8 text-center shadow-soft animate-fade-in-up">
            <div class="relative w-20 h-20 mx-auto mb-5">
                <div class="absolute inset-0 rounded-full border-4 border-slate-100 dark:border-slate-700"></div>
                <div class="absolute inset-0 rounded-full border-4 border-t-candidat-500 animate-spin"></div>
                <svg class="absolute inset-0 m-auto w-8 h-8 text-candidat-600 dark:text-candidat-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-1">Scanning en cours...</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400">Notre IA analyse votre CV pour extraire les compétences clés</p>
            <div class="mt-4 max-w-xs mx-auto">
                <div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-2 overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-candidat-500 to-indigo-500 animate-progress"></div>
                </div>
            </div>
            <button wire:click="finishScan" class="mt-4 text-xs text-candidat-600 dark:text-candidat-300 hover:text-candidat-700 underline">Simuler fin d'analyse</button>
        </div>
    @endif

    @if ($scanComplete)
        <div class="bg-emerald-50 dark:bg-emerald-900/20 rounded-2xl border border-emerald-200 dark:border-emerald-600/40 p-6 text-center animate-scale-in">
            <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/40 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-1">Analyse terminée</h3>
            <p class="text-sm text-emerald-700 dark:text-emerald-200 font-medium">{{ $scanResult }}</p>
            <button wire:click="$set('scanComplete', false)" class="mt-3 text-xs text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 underline">Analyser un autre CV</button>
        </div>
    @endif

    @error('cv')
        <p class="text-rose-500 text-sm mt-2 text-center">{{ $message }}</p>
    @enderror
</div>

