<div class="bg-white dark:bg-slate-950 rounded-lg shadow p-6 mb-4">
    <div class="flex justify-between items-start mb-4">
        <div>
            <span class="px-2 py-1 text-xs font-semibold rounded-full
                {{ $message->type === 'accuse_reception' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/60 dark:text-blue-200' : '' }}
                {{ $message->type === 'convocation'      ? 'bg-green-100 text-green-700 dark:bg-emerald-800/60 dark:text-emerald-200' : '' }}
                {{ $message->type === 'refus'            ? 'bg-red-100 text-red-700 dark:bg-rose-800/60 dark:text-rose-200' : '' }}">
                {{ $message->typeLabel }}
            </span>
            <span class="ml-2 text-xs text-gray-500 dark:text-slate-400">
                {{ $message->statut_envoi === 'genere'  ? 'Généré par l\'IA' : '' }}
                {{ $message->statut_envoi === 'valide'  ? 'Validé' : '' }}
                {{ $message->statut_envoi === 'envoye'  ? 'Envoyé le ' . $message->date_envoi?->format('d/m/Y H:i') : '' }}
            </span>
        </div>
        <div class="flex gap-2">
            @if (!$modificationMode && $message->statut_envoi !== 'envoye')
                <button wire:click="activerEdition"
                        class="text-blue-600 dark:text-blue-300 hover:text-blue-800 dark:hover:text-blue-100 text-sm font-medium">
                    Modifier
                </button>
            @endif
        </div>
    </div>

    @if ($modificationMode)
        <textarea wire:model="contenuEdite" rows="8"
                  class="w-full bg-white dark:bg-slate-900 border border-gray-300 dark:border-slate-700 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:focus:border-blue-400 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 mb-3"></textarea>
        @error('contenuEdite')
            <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
        @enderror
        <div class="flex gap-2">
            <button wire:click="sauvegarder"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Sauvegarder
            </button>
            <button wire:click="$set('modificationMode', false)"
                    class="bg-gray-200 hover:bg-gray-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-gray-800 dark:text-slate-100 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Annuler
            </button>
        </div>
    @else
        <div class="bg-gray-50 dark:bg-slate-900 rounded-lg p-4 whitespace-pre-line text-gray-700 dark:text-slate-100 text-sm border border-slate-200 dark:border-slate-700">
            {{ $message->contenu }}
        </div>

        @if ($message->statut_envoi !== 'envoye')
            <div class="flex gap-2 mt-4">
                @if ($message->statut_envoi === 'genere')
                    <form action="{{ route('recruteur.messages.valider', $message) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            Valider
                        </button>
                    </form>
                @endif

                @if (in_array($message->statut_envoi, ['genere', 'valide']))
                    <button wire:click="envoyer"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Envoyer l'email
                    </button>
                @endif
            </div>
        @else
            <div class="mt-4 text-green-600 text-sm font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Email envoyé au candidat
            </div>
        @endif
    @endif
</div>

