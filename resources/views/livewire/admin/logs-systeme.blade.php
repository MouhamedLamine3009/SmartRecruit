<div>
    @if($logs->count())
        <div class="space-y-3">
            @foreach($logs as $log)
                <div class="flex items-start gap-3 py-3 px-4 rounded-xl hover:bg-slate-50 transition-colors group">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5
                        {{ $log->action === 'user_delete' ? 'bg-rose-100 text-rose-600' : '' }}
                        {{ $log->action === 'role_update' ? 'bg-admin-100 text-admin-600 dark:bg-admin-900/20 dark:text-admin-200' : '' }}
                        {{ $log->action === 'config_update' ? 'bg-amber-100 text-amber-600' : '' }}
                        {{ !in_array($log->action, ['user_delete', 'role_update', 'config_update']) ? 'bg-slate-100 text-slate-500 dark:text-slate-400' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if($log->action === 'user_delete')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            @elseif($log->action === 'role_update')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            @elseif($log->action === 'config_update')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            @endif
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-100 truncate">{{ $log->action }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-1">{{ $log->description }}</p>
                    </div>
                    <time class="text-xs text-slate-400 whitespace-nowrap flex-shrink-0 mt-0.5">{{ $log->created_at->diffForHumans() }}</time>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-8 text-slate-400 text-sm">
            Aucune activité récente
        </div>
    @endif
</div>

