<x-app-layout>
    <x-slot name="header">
        <div class="animate-fade-in">
            <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Mon Profil</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Gerez vos informations personnelles et vos preferences</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <livewire:candidat.mon-profil />
        </div>
    </div>
</x-app-layout>

