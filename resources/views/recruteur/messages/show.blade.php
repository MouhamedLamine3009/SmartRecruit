<x-app-layout>
    <x-slot name="header">
        <div class="animate-fade-in">
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ url()->previous() }}" class="text-sm text-slate-500 hover:text-slate-700 dark:text-slate-100 flex items-center gap-1 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour
                </a>
            </div>
            <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Message IA</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200 dark:border-slate-700/80 shadow-soft overflow-hidden animate-fade-in-up">
                <div class="p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-purple-500/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Message genere par l'IA</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400">Pour {{ $message->candidature->candidat->name }} - {{ $message->candidature->offre->titre }}</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-xl p-6 mb-6 border border-slate-100">
                        <p class="text-slate-700 dark:text-slate-100 whitespace-pre-line leading-relaxed">{{ $message->contenu }}</p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <form action="{{ route('recruteur.messages.valider', $message) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Valider
                            </button>
                        </form>
                        <form action="{{ route('recruteur.messages.envoyer', $message) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 bg-candidat-600 hover:bg-candidat-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all shadow-lg shadow-candidat-500/20 hover:shadow-candidat-500/30">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                Envoyer
                            </button>
                        </form>
                        <a href="{{ url()->previous() }}" class="flex items-center gap-2 bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 text-slate-700 dark:text-slate-100 px-5 py-2.5 rounded-xl text-sm font-medium transition-all">
                            Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

