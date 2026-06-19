<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between animate-fade-in">
            <div>
                <h2 class="text-2xl font-bold gradient-text-admin">Logs de sécurité</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Journal des actions administratives et changements</p>
            </div>
            <span class="px-3 py-1.5 bg-rose-100 text-rose-700 rounded-full text-xs font-semibold uppercase tracking-wider">
                Audit
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-soft overflow-hidden animate-fade-in-up">
                <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700/80 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100 uppercase tracking-wider flex items-center gap-2">
                        <svg class="w-4 h-4 text-admin-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Historique des actions
                    </h3>
                    <form method="GET" class="flex gap-2">
                        <select name="action" onchange="this.form.submit()"
                                class="text-sm border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2 focus:ring-2 focus:ring-admin-500 focus:border-admin-500 bg-slate-50/50 dark:bg-slate-800/70 text-slate-700 dark:text-slate-100">
                            <option value="">Toutes les actions</option>
                            @foreach($actions as $action)
                                <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                    {{ $action }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-700/80">
                    <thead class="bg-slate-50/80 dark:bg-slate-800/80">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Utilisateur</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Action</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">IP</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-slate-950 divide-y divide-slate-100 dark:divide-slate-700/80">
                        @forelse ($logs as $log)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/70 transition-colors">
                            <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                {{ $log->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-slate-900 dark:text-slate-100">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-admin-400 to-purple-500 flex items-center justify-center text-white text-xs font-bold">
                                        {{ substr($log->user?->name ?? 'S', 0, 1) }}
                                    </div>
                                    <span class="text-slate-900 dark:text-slate-100">{{ $log->user?->name ?? 'Système' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                                    {{ $log->action === 'user_delete' ? 'bg-rose-100 dark:bg-rose-900/20 text-rose-700 dark:text-rose-200' : '' }}
                                    {{ $log->action === 'role_update' ? 'bg-admin-100 dark:bg-admin-900/20 text-admin-700 dark:text-admin-200' : '' }}
                                    {{ $log->action === 'config_update' ? 'bg-amber-100 dark:bg-amber-900/20 text-amber-700 dark:text-amber-200' : '' }}
                                    {{ !in_array($log->action, ['user_delete', 'role_update', 'config_update']) ? 'bg-slate-100 dark:bg-slate-700/70 text-slate-700 dark:text-slate-200' : '' }}">
                                    {{ $log->action_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300 max-w-xs truncate">
                                {{ $log->description }}
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-400 dark:text-slate-500 font-mono">
                                {{ $log->ip_address }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400 text-sm">
                                <div class="w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                Aucun log disponible.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

