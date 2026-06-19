<x-app-layout>
    <x-slot name="header">
        <div class="animate-fade-in">
            <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Paramètres de l'entreprise</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Gerez les informations publiques de votre entreprise</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <livewire:recruteur.company-settings />
        </div>
</x-app-layout>
