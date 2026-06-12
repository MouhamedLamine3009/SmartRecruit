<x-app-layout>
    <x-slot name="header">
        <div class="animate-fade-in">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">À propos</h2>
            <p class="text-slate-500 dark:text-slate-300 text-sm mt-1">SmartRecruit : matching IA pour connecter entreprises et talents.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200/70 dark:border-slate-700/60 bg-white dark:bg-slate-950 shadow-sm overflow-hidden">

                <div class="p-8 border-b border-slate-100 dark:border-slate-800">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Qu’est-ce que SmartRecruit ?</h3>
                    <p class="mt-3 text-slate-600 dark:text-slate-300 leading-relaxed">
                        SmartRecruit est une plateforme de recrutement qui utilise l’IA pour analyser les CV et les offres.
                        Elle vous aide à trouver des correspondances plus pertinentes, à accélérer le processus de sélection,
                        et à améliorer la qualité des échanges.
                    </p>
                </div>

                <div class="p-8">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Comment ça marche ?</h3>

                    <ol class="mt-4 space-y-3 text-slate-600 dark:text-slate-300">
                        <li class="flex gap-3">
                            <span class="shrink-0 w-7 h-7 rounded-full bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-200 flex items-center justify-center font-bold">1</span>
                            <span>Les entreprises publient des offres avec des compétences et un profil de recherche.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="shrink-0 w-7 h-7 rounded-full bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-200 flex items-center justify-center font-bold">2</span>
                            <span>SmartRecruit analyse les CV pour extraire les informations utiles.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="shrink-0 w-7 h-7 rounded-full bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-200 flex items-center justify-center font-bold">3</span>
                            <span>Le matching aide à prioriser les candidatures et à faciliter la communication.</span>
                        </li>
                    </ol>

                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Confidentialité (RGPD)</h3>
                        <p class="mt-3 text-slate-600 dark:text-slate-300 leading-relaxed">
                            Pour comprendre comment SmartRecruit traite les données, consultez notre politique :
                            <a class="text-indigo-600 hover:text-indigo-700 dark:text-indigo-300 dark:hover:text-indigo-200 underline" href="{{ asset('markdown/policy.md') }}" target="_blank" rel="noopener noreferrer">Policy</a>.
                        </p>
                    </div>

                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Contact</h3>
                        <p class="mt-3 text-slate-600 dark:text-slate-300 leading-relaxed">
                            Pour toute question, vous pouvez nous écrire à <span class="font-semibold">contact@smartrecruit.com</span>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

