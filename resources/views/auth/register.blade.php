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
        <div class="w-full max-w-sm rounded-2xl border border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900/50 backdrop-blur px-4 py-3.5 shadow-xl">


            {{-- En-tête du formulaire --}}
            <div class="mb-2 text-center">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Inscription</h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Créez votre compte SmartRecruit en quelques minutes.
                </p>
            </div>

            {{-- Messages d'erreur --}}
            <x-validation-errors class="mb-4 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 px-4 py-3 text-sm" />


            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf


                {{-- Nom complet --}}
                <div>
                    <x-label for="name" value="{{ __('Nom complet') }}"
                             class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5" />

                    <div class="relative">
                        <span class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4.5 h-4.5" style="width:18px;height:18px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                        </span>

                        <x-input
                            id="name"
                            class="block w-full rounded-xl border border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-gray-900 dark:text-white placeholder-gray-400 focus:border-blue-500 dark:focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all text-sm py-3 pl-10 pr-4"
                            type="text"
                            name="name"
                            :value="old('name')"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Votre nom"
                        />
                    </div>
                </div>

                {{-- Email --}}
                <div>
                    <x-label for="email" value="{{ __('Email') }}"
                             class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5" />

                    <div class="relative">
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
                            autocomplete="username"
                            placeholder="ton.email@exemple.com"
                        />
                    </div>
                </div>

                {{-- Mot de passe --}}
                <div>
                    <x-label for="password" value="{{ __('Mot de passe') }}"
                             class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5" />

                    <div class="relative">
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
                            autocomplete="new-password"
                            placeholder="••••••••"
                        />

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

                {{-- Confirmation mot de passe --}}
                <div>
                    <x-label for="password_confirmation" value="{{ __('Confirmer le mot de passe') }}"
                             class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5" />

                    <div class="relative">
                        <x-input
                            id="password_confirmation"
                            class="block w-full rounded-xl border border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-gray-900 dark:text-white placeholder-gray-400 focus:border-blue-500 dark:focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all text-sm py-3 pl-10 pr-4"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••"
                        />
                    </div>
                </div>

                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <div class="text-xs">
                        <label class="flex items-start gap-2">
                            <x-checkbox name="terms" id="terms" class="rounded border-gray-300 text-cyan-600 shadow-sm focus:ring-cyan-500 mt-0.5" required />
                            <span class="text-gray-600">
                                J'accepte les
                                <a target="_blank" href="{{ url('/terms') }}" class="text-cyan-600 hover:text-cyan-700 underline">conditions</a>
                                et
                                <a target="_blank" href="{{ url('/policy') }}" class="text-cyan-600 hover:text-cyan-700 underline">politique</a>
                            </span>
                        </label>
                    </div>
                @endif

                {{-- CTA --}}
                <button type="submit"
                        class="w-full py-3.5 px-4 rounded-xl font-semibold text-white text-sm transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 bg-slate-900 hover:bg-slate-800 dark:bg-blue-600 dark:hover:bg-blue-500">
                    <span class="flex items-center justify-center gap-2">
                        {{ __('S\'inscrire') }}
                        <svg style="width:16px;height:16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </span>
                </button>

                {{-- Inscription --}}
                <p class="text-center text-sm text-gray-600 dark:text-gray-400 pt-1">
                    Déjà inscrit ?
                    <a href="{{ route('login') }}"
                       class="ml-1 font-semibold text-blue-600 dark:text-blue-400 hover:text-cyan-600 dark:hover:text-cyan-400 transition-colors">
                        Connexion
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

