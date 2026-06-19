<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between animate-fade-in">
            <div>
                <h2 class="text-2xl font-bold gradient-text-admin">Paramètres système</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Configuration API IA et paramètres globaux</p>
            </div>
            <span class="px-3 py-1.5 bg-amber-100 text-amber-700 rounded-full text-xs font-semibold uppercase tracking-wider">
                Configuration
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 animate-scale-in flex items-center gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700/80 shadow-soft p-6 mb-6 animate-fade-in-up">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-purple-50 dark:bg-purple-900/20 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600 dark:text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Configuration API Groq (IA)</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Paramètres du service d'intelligence artificielle</p>
                    </div>
                </div>
                <form action="{{ route('admin.parametres.api') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Clé API Groq</label>
                        <input type="text" name="groq_api_key" value="{{ $groqApiKey }}"
                               class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-500 dark:placeholder:text-slate-400 focus:ring-2 focus:ring-admin-500 focus:border-admin-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/70 font-mono"
                               placeholder="gsk_xxxxxxxxxxxxxxxxxxxxxxxx">
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5">Votre clé d'API pour le service Groq (LLM)</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Modèle</label>
                        <input type="text" name="groq_model" value="{{ $groqModel }}"
                               class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-500 dark:placeholder:text-slate-400 focus:ring-2 focus:ring-admin-500 focus:border-admin-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/70 font-mono"
                               placeholder="llama-3.3-70b-versatile">
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5">Ex: llama-3.3-70b-versatile, mixtral-8x7b-32768</p>
                    </div>
                    <div class="pt-2">
                        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-admin-600 text-white rounded-xl text-sm font-semibold hover:bg-admin-700 transition-all shadow-lg shadow-admin-500/20 hover:shadow-admin-500/30">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Sauvegarder la configuration
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-soft p-6 animate-fade-in-up">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-slate-100 dark:bg-slate-800 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-slate-600 dark:text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Informations système</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Détails techniques de l'application</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="flex justify-between items-center py-3 px-4 bg-slate-50 dark:bg-slate-800/70 rounded-xl">
                        <span class="text-sm text-slate-600 dark:text-slate-300">Version Laravel</span>
                        <span class="font-mono text-sm text-slate-900 dark:text-slate-100 bg-white dark:bg-slate-900 px-3 py-1 rounded-lg border border-slate-100 dark:border-slate-700">{{ app()->version() }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3 px-4 bg-slate-50 dark:bg-slate-800/70 rounded-xl">
                        <span class="text-sm text-slate-600 dark:text-slate-300">Environnement</span>
                        <span class="font-mono text-sm text-slate-900 dark:text-slate-100 bg-white dark:bg-slate-900 px-3 py-1 rounded-lg border border-slate-100 dark:border-slate-700">{{ config('app.env') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3 px-4 bg-slate-50 dark:bg-slate-800/70 rounded-xl">
                        <span class="text-sm text-slate-600 dark:text-slate-300">PHP</span>
                        <span class="font-mono text-sm text-slate-900 dark:text-slate-100 bg-white dark:bg-slate-900 px-3 py-1 rounded-lg border border-slate-100 dark:border-slate-700">{{ PHP_VERSION }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

