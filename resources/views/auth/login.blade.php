<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-start bg-gray-100 dark:bg-slate-950 px-6 py-10">


            {{-- Logo + titre (hors de la bordure) --}}
            <div class="mb-6 flex flex-col items-center justify-center text-center w-full">
                <div class="w-9 h-9 mb-2 rounded-xl flex items-center justify-center" style="background: #1d4ed8;">
                    <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <span class="text-xl font-bold text-gray-900 dark:text-white">SmartRecruit</span>
            </div>

            {{-- Carre / Card formulaire avec bordure et centrage --}}
            <div class="w-full max-w-sm rounded-2xl border border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900/50 backdrop-blur px-4 py-4 shadow-xl">


                {{-- En-tête du formulaire --}}
                <div class="mb-2 text-center">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Connexion</h2>

                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Bienvenue ! Connectez-vous à votre compte.
                    </p>
                </div>




                {{-- Séparateur "ou par email" --}}

                <div class="flex items-center gap-3 mb-6">
                    <div class="flex-1 h-px bg-gray-200 dark:bg-gray-800"></div>
                    <span class="text-xs text-gray-400 dark:text-gray-500">ou par email</span>
                    <div class="flex-1 h-px bg-gray-200 dark:bg-gray-800"></div>
                </div>

                {{-- Messages d'erreur / succès --}}
                <x-validation-errors class="mb-4 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 px-4 py-3 text-sm" />

                @session('status')
                    <div class="mb-4 rounded-xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-400 px-4 py-3 text-sm">
                        {{ $value }}
                    </div>
                @endsession

                {{-- Formulaire --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Champ Email --}}
                    <div>
                        <x-label for="email" value="{{ __('Email') }}"
                                 class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5" />

                        <div class="relative">
                            {{-- Icône email --}}
                            <span class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4.5 h-4.5" style="width:18px;height:18px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                    <polyline points="22,6 12,13 2,6"/>
                                </svg>
                            </span>

                            <x-input
                                id="email"
                                class="block w-full rounded-xl border border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-gray-900 dark:text-white placeholder-gray-400 focus:border-blue-500 dark:focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all text-sm py-3 pl-10 pr-4"
                                type="email"
                                name="email"
                                :value="old('email')"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="ton.email@exemple.com"
                            />
                        </div>
                    </div>

                    {{-- Champ Mot de passe --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <x-label for="password" value="{{ __('Mot de passe') }}"
                                     class="block text-sm font-medium text-gray-700 dark:text-gray-300" />

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                   class="text-sm font-semibold text-blue-600 dark:text-blue-400 hover:text-cyan-600 dark:hover:text-cyan-400 transition-colors">
                                    Oublié ?
                                </a>
                            @endif
                        </div>

                        <div class="relative">
                            {{-- Icône cadenas --}}
                            <span class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg style="width:18px;height:18px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0110 0v4"/>
                                </svg>
                            </span>

                            <x-input
                                id="password"
                                class="block w-full rounded-xl border border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-gray-900 dark:text-white placeholder-gray-400 focus:border-blue-500 dark:focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all text-sm py-3 pl-10 pr-12"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                            />

                            {{-- Bouton afficher/masquer --}}
                            <button type="button" id="togglePassword"
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-slate-300 transition-colors"
                                    aria-label="Afficher ou masquer le mot de passe">
                                <svg id="toggleIcon" style="width:20px;height:20px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Se souvenir de moi --}}
                    <div class="flex items-center gap-2">
                        <x-checkbox id="remember_me" name="remember"
                                    class="rounded border-gray-300 dark:border-gray-700 text-blue-600 focus:ring-blue-500 focus:ring-offset-0" />
                        <label for="remember_me" class="text-sm text-gray-600 dark:text-gray-400 select-none cursor-pointer">
                            Se souvenir de moi
                        </label>
                    </div>

                    {{-- Bouton Se connecter --}}
                    <button type="submit"
                            class="w-full py-3.5 px-4 rounded-xl font-semibold text-white text-sm transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 bg-slate-900 hover:bg-slate-800 dark:bg-blue-600 dark:hover:bg-blue-500"
                            >
                        <span class="flex items-center justify-center gap-2">
                            Se connecter
                            {{-- Icône flèche --}}
                            <svg style="width:16px;height:16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </span>
                    </button>

                    {{-- Inscription --}}
                    <p class="text-center text-sm text-gray-600 dark:text-gray-400 pt-1">
                        Pas encore inscrit ?
                        <a href="{{ route('register') }}"
                           class="ml-1 font-semibold text-blue-600 dark:text-blue-400 hover:text-cyan-600 dark:hover:text-cyan-400 transition-colors">
                            S'inscrire
                        </a>
                    </p>

                    {{-- Retour accueil --}}
                    <p class="text-center">
                        <a href="{{ url('/') }}"
                           class="inline-flex items-center gap-1.5 text-sm text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                            <svg style="width:14px;height:14px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="19" y1="12" x2="5" y2="12"/>
                                <polyline points="12 19 5 12 12 5"/>
                            </svg>
                            Retour à l'accueil
                        </a>
                    </p>

                </form>
            </div>
            {{-- fin carte --}}
        </div>

    </div>

    {{-- Script : toggle mot de passe --}}
    <script>
        (function () {
            const btn   = document.getElementById('togglePassword');
            const input = document.getElementById('password');
            const icon  = document.getElementById('toggleIcon');
            if (!btn || !input || !icon) return;

            btn.addEventListener('click', function () {
                const isPassword = input.type === 'password';
                input.type  = isPassword ? 'text' : 'password';
                
                icon.innerHTML = isPassword
                    ? '<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>'
                    : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
            });
        })();
    </script>
</x-guest-layout>

