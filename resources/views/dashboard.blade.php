<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between animate-fade-in">
            <div>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ __('Dashboard') }}</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Tableau de bord de SmartRecruit</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200 dark:border-slate-700/80 shadow-soft p-8 text-center animate-fade-in-up">
                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <p class="text-lg font-medium text-slate-700 dark:text-slate-100 mb-1">Redirection en cours...</p>
                <p class="text-sm text-slate-500 dark:text-slate-400">Vous allez etre redirige vers votre tableau de bord.</p>
            </div>
        </div>
    </div>
</x-app-layout>
