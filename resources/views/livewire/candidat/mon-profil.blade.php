<div class="space-y-6 max-w-2xl mx-auto">
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl animate-scale-in flex items-center gap-2">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Informations personnelles --}}
    <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200 dark:border-slate-700/80 shadow-soft p-6 animate-fade-in-up">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-candidat-50 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-candidat-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Informations personnelles</h3>
        </div>
        <form wire:submit="updateProfile" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1.5">Nom complet</label>
                <input type="text" wire:model="name"
                       class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-candidat-500 focus:border-candidat-500 transition-shadow bg-slate-50/50">
                @error('name') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1.5">Email</label>
                <input type="email" wire:model="email"
                       class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-candidat-500 focus:border-candidat-500 transition-shadow bg-slate-50/50">
                @error('email') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit"
                    class="px-5 py-2.5 bg-candidat-600 text-white rounded-xl text-sm font-medium hover:bg-candidat-700 transition-all shadow-lg shadow-candidat-500/20 hover:shadow-candidat-500/30">
                Mettre a jour le profil
            </button>
        </form>
    </div>

    {{-- Mot de passe --}}
    <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200 dark:border-slate-700/80 shadow-soft p-6 animate-fade-in-up">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Changer le mot de passe</h3>
        </div>
        @if (session('success_password'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-4 animate-scale-in flex items-center gap-2">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success_password') }}
            </div>
        @endif
        <form wire:submit="updatePassword" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1.5">Mot de passe actuel</label>
                <input type="password" wire:model="current_password"
                       class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-shadow bg-slate-50/50">
                @error('current_password') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1.5">Nouveau mot de passe</label>
                <input type="password" wire:model="password"
                       class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-shadow bg-slate-50/50">
                @error('password') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1.5">Confirmer le nouveau mot de passe</label>
                <input type="password" wire:model="password_confirmation"
                       class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-shadow bg-slate-50/50">
            </div>
            <button type="submit"
                    class="px-5 py-2.5 bg-amber-500 text-white rounded-xl text-sm font-medium hover:bg-amber-600 transition-all shadow-lg shadow-amber-500/20 hover:shadow-amber-500/30">
                Changer le mot de passe
            </button>
        </form>
    </div>

    {{-- RGPD - Droit a l'effacement --}}
    <div class="bg-white dark:bg-slate-950 rounded-2xl border border-rose-200 shadow-soft p-6 animate-fade-in-up overflow-hidden relative">
        <div class="absolute top-0 right-0 w-32 h-32 bg-rose-100/30 rounded-full -mr-10 -mt-10 blur-2xl"></div>
        <div class="flex items-start gap-4 relative">
            <div class="w-12 h-12 bg-rose-50 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-lg font-semibold text-rose-800">Supprimer mon compte</h3>
                <p class="text-sm text-rose-600 mt-1 mb-5">
                    Cette action est irreversible. Toutes vos donnees personnelles, candidatures et messages seront definitivement supprimes conformement au RGPD.
                </p>

                @if (!$showDeleteConfirm)
                    <button wire:click="$set('showDeleteConfirm', true)"
                            class="px-5 py-2.5 bg-rose-600 text-white rounded-xl text-sm font-medium hover:bg-rose-700 transition-all shadow-lg shadow-rose-500/20">
                        Demander la suppression
                    </button>
                @else
                    <div class="bg-rose-50 rounded-xl p-5 border border-rose-200 animate-scale-in">
                        <p class="text-sm text-rose-800 font-medium mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            Etes-vous absolument sur ? Cette action ne peut pas etre annulee.
                        </p>
                        <div class="flex gap-3">
                            <form action="{{ route('candidat.supprimer-compte') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-5 py-2.5 bg-rose-600 text-white rounded-xl text-sm font-medium hover:bg-rose-700 transition-all shadow-lg shadow-rose-500/20">
                                    Oui, supprimer definitivement
                                </button>
                            </form>
                            <button wire:click="$set('showDeleteConfirm', false)"
                                    class="px-5 py-2.5 bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-100 rounded-xl text-sm font-medium hover:bg-slate-50 transition-colors">
                                Annuler
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

