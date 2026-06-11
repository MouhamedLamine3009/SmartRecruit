<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-soft p-6 animate-fade-in-up">
    <div class="flex items-center justify-between mb-5">
        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100 flex items-center gap-2">
            <svg class="w-5 h-5 text-candidat-500 dark:text-candidat-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            Historique des réponses
        </h3>
    </div>

    @if($messages->count())
        <div class="space-y-3">
            @foreach($messages as $message)
                <div class="flex items-start gap-3 p-3 rounded-xl bg-white dark:bg-slate-950 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors border border-transparent hover:border-slate-100 dark:hover:border-slate-700">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0
                        {{ $message->type === 'convocation' ? 'bg-emerald-100 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-200' : '' }}
                        {{ $message->type === 'refus' ? 'bg-rose-100 dark:bg-rose-900/20 text-rose-600 dark:text-rose-200' : '' }}
                        {{ $message->type === 'accuse_reception' ? 'bg-blue-100 dark:bg-blue-900/20 text-blue-600 dark:text-blue-200' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if($message->type === 'convocation')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            @elseif($message->type === 'refus')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            @endif
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-800 dark:text-slate-100">{{ $message->candidature->offre->titre ?? 'Offre' }}</p>
                            <time class="text-xs text-slate-400 dark:text-slate-500 whitespace-nowrap">{{ $message->date_envoi?->diffForHumans() ?? $message->created_at->diffForHumans() }}</time>
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $message->typeLabel }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-8">
            <div class="w-14 h-14 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            </div>
            <p class="text-sm text-slate-500 dark:text-slate-400">Aucune réponse reçue pour le moment</p>
        </div>
    @endif
</div>

