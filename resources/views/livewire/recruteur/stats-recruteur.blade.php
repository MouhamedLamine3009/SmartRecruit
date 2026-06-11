<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 stagger-children">
    <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200 dark:border-slate-700/80 p-6 shadow-soft hover:shadow-2xl hover-lift animate-fade-in-up transition-all duration-300 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 bg-recruteur-100/50 rounded-full -mr-8 -mt-8 blur-xl"></div>
        <div class="flex items-center justify-between relative">
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400 uppercase font-semibold tracking-wider">CV Analysés (IA)</p>
                <p class="text-4xl font-bold text-slate-900 dark:text-slate-100 mt-2">{{ $totalCvAnalyses }}</p>
            </div>
            <div class="w-12 h-12 bg-recruteur-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-recruteur-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200 dark:border-slate-700/80 p-6 shadow-soft hover:shadow-2xl hover-lift animate-fade-in-up transition-all duration-300 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 bg-purple-100/50 rounded-full -mr-8 -mt-8 blur-xl"></div>
        <div class="flex items-center justify-between relative">
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400 uppercase font-semibold tracking-wider">Taux de Conversion</p>
                <p class="text-4xl font-bold text-slate-900 dark:text-slate-100 mt-2">{{ $tauxConversion }}%</p>
            </div>
            <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
        </div>
        <div class="mt-3 relative">
            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                <div class="h-2 rounded-full bg-gradient-to-r from-purple-500 to-indigo-500 animate-progress" style="width: {{ min($tauxConversion, 100) }}%"></div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200 dark:border-slate-700/80 p-6 shadow-soft hover:shadow-2xl hover-lift animate-fade-in-up transition-all duration-300 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 bg-amber-100/50 rounded-full -mr-8 -mt-8 blur-xl"></div>
        <div class="flex items-center justify-between relative">
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400 uppercase font-semibold tracking-wider">Messages IA</p>
                <p class="text-4xl font-bold text-slate-900 dark:text-slate-100 mt-2">{{ $messagesIa }}</p>
            </div>
            <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200 dark:border-slate-700/80 p-6 shadow-soft hover:shadow-2xl hover-lift animate-fade-in-up transition-all duration-300 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 bg-cyan-100/50 rounded-full -mr-8 -mt-8 blur-xl"></div>
        <div class="flex items-center justify-between relative">
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400 uppercase font-semibold tracking-wider">Candidatures</p>
                <p class="text-4xl font-bold text-slate-900 dark:text-slate-100 mt-2">{{ $totalCandidatures }}</p>
            </div>
            <div class="w-12 h-12 bg-cyan-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>
    </div>
</div>

