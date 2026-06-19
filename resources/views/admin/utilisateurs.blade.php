<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Gestion des Utilisateurs</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">RBAC - Contrôle des accès par rôle</p>
            </div>
            <span class="px-3 py-1 bg-purple-100 text-purple-700 dark:bg-purple-900/25 dark:text-purple-200 rounded-full text-xs font-semibold uppercase tracking-wider">Sécurité</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-6">
                    {{ session('error') }}
                </div>
            @endif

            <livewire:admin.gestion-utilisateurs />
        </div>
</x-app-layout>
