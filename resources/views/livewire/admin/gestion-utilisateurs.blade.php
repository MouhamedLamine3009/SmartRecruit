<div>
    {{-- Filtres --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700/80 shadow-soft p-6 mb-6 animate-fade-in-up">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Rechercher</label>
                <div class="relative">
                    <input wire:model.live="recherche" type="text" placeholder="Nom ou email..."
                           class="w-full pl-10 pr-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-500 dark:placeholder:text-slate-400 focus:ring-2 focus:ring-admin-500 focus:border-admin-500 transition-shadow bg-slate-50/50 dark:bg-slate-800/70">
                    <svg class="w-5 h-5 text-slate-400 dark:text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Role</label>
                <select wire:model.live="filtreRole"
                        class="w-full py-2.5 px-3 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-admin-500 focus:border-admin-500 bg-slate-50/50 dark:bg-slate-800/70">
                    <option value="">Tous les roles</option>
                    <option value="admin">Administrateur</option>
                    <option value="recruteur">Recruteur</option>
                    <option value="candidat">Candidat</option>
                </select>
            </div>

            <div class="flex items-end">
                <span wire:loading class="inline-flex items-center text-admin-600 text-sm bg-admin-50 px-3 py-2 rounded-lg">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    Chargement...
                </span>
            </div>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700/80 shadow-soft overflow-hidden animate-fade-in-up">
        <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-700/80">
            <thead class="bg-slate-50/80 dark:bg-slate-800/80">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Utilisateur</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Activite</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Inscription</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-slate-900 divide-y divide-slate-100 dark:divide-slate-700/80">
                @forelse ($utilisateurs as $user)
                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/70 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-admin-400 to-purple-600 flex items-center justify-center text-white font-bold text-sm mr-3 shadow-md">
                                {{ substr($user->name, 0, 2) }}
                            </div>
                            <div>
                                <div class="text-sm font-medium text-slate-900 dark:text-slate-100">{{ $user->name }}</div>
                                <div class="text-sm text-slate-500 dark:text-slate-400">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <form action="{{ route('admin.utilisateurs.role', $user) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <select name="role" onchange="this.form.submit()"
                                    class="text-xs rounded-full px-3 py-1.5 font-medium border-0 cursor-pointer transition-all hover:scale-105
                                        {{ $user->role === 'admin' ? 'bg-admin-100 text-admin-700 dark:bg-admin-700/25 dark:text-admin-100' : '' }}
                                        {{ $user->role === 'recruteur' ? 'bg-recruteur-100 text-recruteur-700 dark:bg-recruteur-700/25 dark:text-recruteur-100' : '' }}
                                        {{ $user->role === 'candidat' ? 'bg-candidat-100 text-candidat-700 dark:bg-candidat-700/25 dark:text-candidat-100' : '' }}">
                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="recruteur" {{ $user->role === 'recruteur' ? 'selected' : '' }}>Recruteur</option>
                                <option value="candidat" {{ $user->role === 'candidat' ? 'selected' : '' }}>Candidat</option>
                            </select>
                        </form>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">
                        <span class="inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            {{ $user->candidatures_count ?? 0 }} candidatures
                        </span>
                        @if($user->offres_count)
                            <br><span class="inline-flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                {{ $user->offres_count }} offres
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400">
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        {{-- Bouton suppression -> modal Livewire centrée (Tailwind dark/light) --}}
                        <button
                            type="button"
                            wire:click="confirmDelete({{ $user->id }})"
                            class="text-rose-600 hover:text-rose-800 dark:text-rose-300 dark:hover:text-rose-100 text-sm font-medium transition-colors flex items-center gap-1 ml-auto hover:bg-rose-50 dark:hover:bg-rose-500/10 px-3 py-1.5 rounded-lg"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Supprimer
                        </button>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400 text-sm">
                        <div class="w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        Aucun utilisateur trouve.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700/80">
            {{ $utilisateurs->links() }}
        </div>
</div>

    {{-- Modal confirmation suppression Livewire --}}
    @if($confirmingDeleteId)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center"
            role="dialog"
            aria-modal="true"
            aria-labelledby="delete-user-modal-title"
        >
            {{-- Fond sombre cliquable + blur --}}
            <div
                class="absolute inset-0 bg-black/50 dark:bg-black/60 backdrop-blur-sm"
                wire:click="cancelDelete"
            ></div>

            {{-- Conteneur modal centré et limité en largeur (plus petit) --}}
            <div class="relative max-w-sm mx-auto">
                <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700/80 rounded-2xl shadow-xl overflow-hidden">
                    <div class="p-6 border-b border-slate-100 dark:border-slate-700/70">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center">
                                <svg class="w-5 h-5 text-rose-600 dark:text-rose-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                                </svg>
                            </div>
                            <h3 id="delete-user-modal-title" class="text-base font-semibold text-slate-900 dark:text-slate-100">
                                Confirmer la suppression
                            </h3>
                        </div>

                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
Êtes-vous sûr de vouloir supprimer <span class="font-semibold">{{ $userNameToDelete ?? 'cet utilisateur' }}</span> ? Cette action est irréversible et supprimera toutes les données associées à cet utilisateur (candidatures, offres, etc.).
                        </p>
                    </div>

                    <div class="p-6 flex items-center justify-end gap-3">
                        <button
                            type="button"
                            wire:click="cancelDelete"
                            class="px-4 py-2.5 rounded-xl text-sm font-medium bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-100 transition-colors"
                        >
                            Annuler
                        </button>

                        <button
                            type="button"
                            wire:click="deleteUser"
                            wire:loading.attr="disabled"
                            class="px-4 py-2.5 rounded-xl text-sm font-medium bg-rose-600 hover:bg-rose-700 dark:bg-rose-500/90 dark:hover:bg-rose-500 text-white transition-colors flex items-center gap-2"
                        >
                            <svg wire:loading.remove class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 4h.01m-6 0a9 9 0 1 1 12 0"/>
                            </svg>
                            <span>Supprimer</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>



