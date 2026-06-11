<div>
    @if (session('config_saved'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-3 py-2 rounded-lg mb-4 text-sm flex items-center gap-2 animate-scale-in">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('config_saved') }}
        </div>
    @endif

    <div class="space-y-4">
        <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-100 uppercase tracking-wider mb-1.5">Modèle LLM</label>
            <input type="text" wire:model="model"
                   class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-admin-500 focus:border-admin-500 bg-slate-50/50 font-mono">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-100 uppercase tracking-wider mb-1.5">Prompt Système</label>
            <textarea wire:model="promptSysteme" rows="4"
                      class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-admin-500 focus:border-admin-500 bg-slate-50/50 resize-none"></textarea>
            <p class="text-[10px] text-slate-400 mt-1">Ce prompt guide le comportement de l'IA lors de la génération de messages.</p>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-100 uppercase tracking-wider mb-1.5">Clé API (masquée)</label>
            <input type="password" wire:model="apiKey"
                   class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-admin-500 focus:border-admin-500 bg-slate-50/50 font-mono"
                   placeholder="gsk_xxxxxxxxxxxxxxxxxxxxxxxx">
        </div>

        <button wire:click="sauvegarder"
                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-admin-600 text-white rounded-xl text-sm font-semibold hover:bg-admin-700 transition-all shadow-lg shadow-admin-500/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Sauvegarder la configuration
        </button>
    </div>
</div>

