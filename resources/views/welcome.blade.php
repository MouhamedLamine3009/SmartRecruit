{{-- <!DOCTYPE html> --}}
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SmartRecruit') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', 'Figtree', sans-serif; scroll-behavior: smooth; }
        .gradient-text {
            background-image: linear-gradient(to right, #6C63FF, #00D4FF);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .gradient-text-animated {
            background-image: linear-gradient(to right, #6C63FF, #00D4FF, #6C63FF);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: gradient-x 5s ease infinite;
        }

        @keyframes gradient-x {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .animate-gradient-x { animation: gradient-x 5s ease infinite; }

        .reveal { opacity: 0; transform: translateY(30px); transition: all 0.8s ease-out; }
        .reveal.active { opacity: 1; transform: translateY(0); }

        .glass-card {
            background-color: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px -20px rgba(148, 163, 184, 0.25);
        }

        .dark .glass-card {
            background-color: rgba(15, 23, 42, 0.44);
            border-color: rgba(148, 163, 184, 0.18);
            box-shadow: none;
        }

        .navbar-scrolled {
            background-color: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            box-shadow: 0 10px 30px -20px rgba(15, 23, 42, 0.2);
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }

        .dark .navbar-scrolled {
            background-color: rgba(15, 23, 42, 0.88);
        }
    </style>
</head>

<body class="font-sans antialiased bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 transition-colors duration-300">
    {{-- NAVIGATION (landing) --}}
    <nav x-data="{ scrolled: false }" 
         @scroll.window="scrolled = (window.pageYOffset > 20)"
         :class="scrolled ? 'navbar-scrolled' : 'bg-transparent py-5'"
         class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 px-6">

        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="{{ route('accueil') }}" class="flex items-center gap-2 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#6C63FF] to-[#00D4FF] flex items-center justify-center shadow-lg">
                    <div class="absolute"></div>
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <span class="text-2xl font-extrabold font-display dark:text-white">Smart<span class="gradient-text">Recruit</span></span>
            </a>

            <div class="hidden md:flex items-center gap-8 font-medium">
                <button id="landing-theme-toggle" type="button"
                        class="w-10 h-10 rounded-xl glass border border-white/10 flex items-center justify-center hover:scale-[1.03] transition-transform"
                        aria-label="Basculer le mode sombre">
                    <svg id="landing-theme-icon-moon" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.354 15.354A9 9 0 0 1 8.646 3.646 9.003 9.003 0 0 0 20.354 15.354z"/>
                    </svg>
                    <svg id="landing-theme-icon-sun" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2"/>
                        <path d="M12 20v2"/>
                        <path d="M4.93 4.93l1.41 1.41"/>
                        <path d="M17.66 17.66l1.41 1.41"/>
                        <path d="M2 12h2"/>
                        <path d="M20 12h2"/>
                        <path d="M4.93 19.07l1.41-1.41"/>
                        <path d="M17.66 6.34l1.41-1.41"/>
                    </svg>
                </button>
<a href="#features" class="text-gray-800 dark:text-gray-100 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Solutions</a>
                <a href="#how" class="text-gray-800 dark:text-gray-100 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Comment ça marche</a>
                <a href="{{ route('offres.index') }}" class="text-gray-800 dark:text-gray-100 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Offres</a>


@guest
                    <a href="{{ route('login') }}" class="px-5 py-2 rounded-full border border-gray-800 text-gray-800 hover:bg-gray-100 dark:border-white dark:text-white dark:hover:bg-white/10 transition-all">Connexion</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white hover:bg-blue-700 dark:bg-sky-500 dark:hover:bg-sky-600 px-6 py-2 rounded-full shadow-lg shadow-blue-600/20 transition-transform">Démarrer</a>

@else
                    <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white hover:bg-blue-700 px-6 py-2 rounded-full transition-transform">Mon Dashboard</a>
                @endguest

            </div>
        </div>
    </nav>

<div class="min-h-screen pt-16">
        {{-- ====== HERO ====== --}}
        <section class="relative min-h-screen flex items-center overflow-hidden">

            <div class="absolute inset-0">
                <div class="grid-pattern opacity-20"></div>
                <div class="blob w-[560px] h-[560px] bg-[#6C63FF]/10 dark:bg-[#6C63FF]/20 -top-28 -left-24 animate-pulse-blob"></div>
                <div class="blob w-[420px] h-[420px] bg-[#00D4FF]/10 dark:bg-[#00D4FF]/12 bottom-0 right-0 animate-float-delayed"></div>
            </div>

            <div class="max-w-7xl mx-auto px-6 pt-24 pb-16 relative z-10 reveal">
                <div class="grid lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-7">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full glass border-[#6C63FF]/20 text-sm mb-6">
                            <span class="flex h-2 w-2 rounded-full bg-[#6C63FF] animate-ping"></span>
                            <span class="font-medium">Propulsé par une IA de matching</span>
                        </div>

                        <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold font-display leading-tight mb-6 text-gray-900 dark:text-white animate-hero" style="animation-delay: 0.1s">
                            Recrutez avec une <span class="gradient-text-animated">précision</span> inégalée.
                        </h1>

<p class="text-lg md:text-xl text-gray-600 dark:text-gray-300 mb-10 leading-relaxed max-w-2xl animate-hero" style="animation-delay: 0.3s">

                            SmartRecruit analyse CV, offres et profils pour connecter talents et entreprises.
                            Résultat : des candidatures mieux ciblées, plus rapides et plus justes.
                        </p>

                        <div class="flex flex-wrap gap-4 animate-hero" style="animation-delay: 0.5s">
                            <a href="{{ route('offres.index') }}" class="bg-blue-600 text-white hover:bg-blue-700 px-8 py-4 rounded-2xl font-bold text-lg flex items-center gap-2 hover:scale-[1.02] transition-transform">

                                <span>Explorer les offres</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>

                            <a href="#how" class="px-8 py-4 rounded-2xl border border-gray-800 text-gray-800 hover:bg-gray-100 dark:border-white dark:text-white dark:hover:bg-white/10 font-bold text-lg transition-all hover:scale-[1.01]">
                                Voir la techno
                            </a>

                        </div>

                        <div class="mt-12 flex flex-wrap items-center gap-8 opacity-70">
                            <div class="flex -space-x-3">
                                <img class="w-10 h-10 rounded-full border-2 border-white dark:border-slate-900" src="https://i.pravatar.cc/100?u=1" alt="User 1">
                                <img class="w-10 h-10 rounded-full border-2 border-white dark:border-slate-900" src="https://i.pravatar.cc/100?u=2" alt="User 2">
                                <img class="w-10 h-10 rounded-full border-2 border-white dark:border-slate-900" src="https://i.pravatar.cc/100?u=3" alt="User 3">
                            </div>
                            <p class="text-sm font-medium">+2,000 recrutements réussis</p>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="glass-card rounded-[28px] p-6 md:p-8 shadow-2xl">
                            <div class="flex items-start justify-between">
                                <div>
                                <div class="text-gray-500 dark:text-gray-400 uppercase tracking-widest text-xs font-semibold">Aperçu IA</div>

                                    <div class="mt-2 text-2xl font-bold font-display">Matching en temps réel</div>
                                </div>
                                <div class="badge-glow inline-flex items-center gap-2 px-3 py-2 rounded-full text-sm font-semibold bg-white/5 border border-white/10">
                                    <span class="w-2 h-2 rounded-full bg-[#00D4FF] animate-pulse"></span>
                                    Live
                                </div>
                            </div>

                            <div class="mt-6 space-y-3">
                                <div class="p-4 rounded-2xl bg-slate-100/50 dark:bg-white/5 border border-slate-200/50 dark:border-white/10">
                                    <div class="flex items-center justify-between">
                                    <div class="font-semibold text-gray-800 dark:text-gray-100">Offre → Profil candidat</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">Score</div>

                                    </div>
                                    <div class="mt-3 h-2 rounded-full bg-slate-200 dark:bg-white/10 overflow-hidden">
                                        <div class="h-full w-[84%] bg-gradient-to-r from-[#6C63FF] to-[#00D4FF] rounded-full animate-progress"></div>
                                    </div>
                                    <div class="mt-2 flex justify-between text-xs opacity-70">
                                        <span>Qualité CV</span>
                                        <span class="text-slate-700 dark:text-slate-200 font-semibold">84%</span>
                                    </div>
                                </div>

                                <div class="p-4 rounded-2xl bg-slate-100/50 dark:bg-white/5 border border-slate-200/50 dark:border-white/10">
                                    <div class="flex items-center justify-between">
                                        <div class="font-semibold text-slate-800 dark:text-slate-50">Compétences ↔ exigences</div>
                                        <div class="text-sm opacity-70">Matching</div>
                                    </div>
                                    <div class="mt-3 h-2 rounded-full bg-slate-200 dark:bg-white/10 overflow-hidden">
                                        <div class="h-full w-[93%] bg-gradient-to-r from-[#6C63FF] to-[#FF6584] rounded-full animate-progress"></div>
                                    </div>
                                    <div class="mt-2 flex justify-between text-xs opacity-70">
                                        <span>Fit culturel</span>
                                        <span class="text-slate-700 dark:text-slate-200 font-semibold">93%</span>
                                    </div>
                                </div>

                                <div class="p-4 rounded-2xl bg-slate-100/50 dark:bg-white/5 border border-slate-200/50 dark:border-white/10 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-2xl bg-[#6C63FF]/15 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-[#6C63FF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        </div>
                                        <div>
                                            <div class="font-semibold">Proposition IA</div>
                                            <div class="text-xs opacity-70">Candidats les plus pertinents</div>
                                        </div>
                                    </div>

                                    <a href="{{ route('register') }}" class="btn-gradient px-4 py-2 rounded-xl text-white font-bold text-sm">Essayer</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ====== STATS ====== --}}
        <section id="stats" class="py-16 md:py-24 relative z-10 bg-white/50 dark:bg-slate-900/50 backdrop-blur-md animate-on-scroll" >

            <div class="max-w-7xl mx-auto px-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 lg:gap-12 reveal">
                    <div class="text-center animate-on-scroll">
                        <div class="text-5xl font-bold text-gray-900 dark:text-white" data-target="94" data-suffix="%">0%</div>
                        <div class="text-xs uppercase tracking-widest font-semibold text-gray-500 dark:text-gray-400 mt-2">Matching Rate</div>
                    </div>
                    <div class="text-center animate-on-scroll" style="transition-delay: 0.15s">
                        <div class="text-5xl font-bold text-gray-900 dark:text-white" data-target="2.5" data-suffix="s">0.0s</div>
                        <div class="text-xs uppercase tracking-widest font-semibold text-gray-500 dark:text-gray-400 mt-2">Analyse CV</div>
                    </div>
                    <div class="text-center animate-on-scroll" style="transition-delay: 0.3s">
                        <div class="text-5xl font-bold text-gray-900 dark:text-white" data-target="150" data-suffix="+">0+</div>
                        <div class="text-xs uppercase tracking-widest font-semibold text-gray-500 dark:text-gray-400 mt-2">Entreprises</div>
                    </div>
                    <div class="text-center animate-on-scroll" style="transition-delay: 0.45s">
                        <div class="text-5xl font-bold text-gray-900 dark:text-white">∞</div>
                        <div class="text-xs uppercase tracking-widest font-semibold text-gray-500 dark:text-gray-400 mt-2">Opportunités</div>
                    </div>

                </div>
            </div>
        </section>

        {{-- ====== FEATURES ====== --}}
        <section id="features" class="py-24">
            <div class="max-w-7xl mx-auto px-6 text-center mb-16 reveal animate-on-scroll">
                <h2 class="text-4xl md:text-5xl font-bold font-display mb-6 text-gray-900 dark:text-white">L’IA au service du recrutement</h2>
                <p class="text-lg text-gray-600 dark:text-gray-300 opacity-100 max-w-2xl mx-auto">Des fonctionnalités pensées pour accélérer le sourcing et améliorer la qualité du matching.</p>
            </div>

            <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-8 reveal animate-on-scroll" style="transition-delay: 0s">
                <div class="p-10 rounded-3xl glass-card transition-transform duration-300 card-glow hover:-translate-y-1 hover:shadow-lg animate-on-scroll" style="transition-delay: 0s">

                    <div class="w-14 h-14 rounded-2xl bg-[#6C63FF]/10 flex items-center justify-center mb-8">
                        <svg class="w-8 h-8 text-[#6C63FF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9l-.707.707M12 18a6 6 0 100-12 6 6 0 000 12z"/></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 font-display">Parsing de CV IA</h3>
                    <p class="opacity-60 leading-relaxed mb-6">Extraction automatique des compétences, expériences et signaux clés.</p>
                    <div class="text-[#6C63FF] font-bold">En savoir plus →</div>
                </div>

                <div class="p-10 rounded-3xl glass-card hover:scale-[1.02] transition-transform duration-300 card-glow">
                    <div class="w-14 h-14 rounded-2xl bg-[#00D4FF]/10 flex items-center justify-center mb-8">
                        <svg class="w-8 h-8 text-[#00D4FF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 font-display">Matching Prédictif</h3>
                    <p class="opacity-60 leading-relaxed mb-6">Compatibilité basée sur l’adéquation technique et culturelle.</p>
                    <div class="text-[#00D4FF] font-bold">En savoir plus →</div>
                </div>

                <div class="p-10 rounded-3xl glass-card hover:scale-[1.02] transition-transform duration-300 card-glow">
                    <div class="w-14 h-14 rounded-2xl bg-[#FF6584]/10 flex items-center justify-center mb-8">
                        <svg class="w-8 h-8 text-[#FF6584]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 font-display">Communication IA</h3>
                    <p class="opacity-60 leading-relaxed mb-6">Réponses personnalisées, cohérentes et bienveillantes.</p>
                    <div class="text-[#FF6584] font-bold">En savoir plus →</div>
                </div>
            </div>
        </section>

        {{-- ====== HOW IT WORKS ====== --}}
        <section id="how" class="py-24 relative">
            <div class="max-w-7xl mx-auto px-6 text-center mb-16 reveal">
                <h2 class="text-4xl md:text-5xl font-bold font-display mb-6">Comment ça marche</h2>
                <p class="text-lg opacity-60 max-w-2xl mx-auto">Un parcours simple : vous publiez, l’IA analyse, vous recrutez.</p>
            </div>

            <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-6 reveal">
                <div class="glass-card rounded-[28px] p-8 hover:scale-[1.02] transition-transform duration-300">
                    <div class="text-sm uppercase tracking-widest opacity-60 font-semibold">Étape 01</div>
                    <div class="mt-3 text-2xl font-bold font-display">Publiez une offre</div>
                    <p class="mt-4 opacity-65 leading-relaxed">Les exigences sont structurées pour une analyse IA plus précise.</p>
                </div>
                <div class="glass-card rounded-[28px] p-8 hover:scale-[1.02] transition-transform duration-300">
                    <div class="text-sm uppercase tracking-widest opacity-60 font-semibold">Étape 02</div>
                    <div class="mt-3 text-2xl font-bold font-display">Analysez les CV</div>
                    <p class="mt-4 opacity-65 leading-relaxed">SmartRecruit extrait compétences et expériences en quelques secondes.</p>
                </div>
                <div class="glass-card rounded-[28px] p-8 hover:scale-[1.02] transition-transform duration-300">
                    <div class="text-sm uppercase tracking-widest opacity-60 font-semibold">Étape 03</div>
                    <div class="mt-3 text-2xl font-bold font-display">Recrutez avec l’IA</div>
                    <p class="mt-4 opacity-65 leading-relaxed">Matching, scoring et communication IA pour avancer plus vite.</p>
                </div>
            </div>
        </section>

        {{-- ====== OFFRES (preview) ====== --}}
        <section id="offres" class="py-24 bg-white/40 dark:bg-slate-900/30 backdrop-blur-md">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12 reveal">
                    <div>
                        <h2 class="text-4xl md:text-5xl font-bold font-display">Offres à la une</h2>
                        <p class="mt-3 text-lg opacity-60">Trouvez rapidement une opportunité alignée à votre profil.</p>
                    </div>
                    <a href="{{ route('offres.index') }}" class="btn-gradient px-7 py-3 rounded-2xl text-white font-bold hover:scale-[1.02] transition-transform">
                        Voir toutes les offres
                    </a>
                </div>

                <div class="grid md:grid-cols-3 gap-6 reveal">
                    @for($i = 1; $i <= 3; $i++)
                        <div class="glass-card rounded-[24px] p-7 hover:scale-[1.02] transition-transform duration-300">
                            <div class="flex items-center justify-between">
                                <div class="text-sm uppercase tracking-widest opacity-60 font-semibold">Recommandé</div>
                                <div class="w-10 h-10 rounded-2xl bg-[#6C63FF]/10 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-[#6C63FF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9l-.707.707M12 18a6 6 0 100-12 6 6 0 000 12z"/></svg>
                                </div>
                            </div>
                            <h3 class="mt-4 text-xl font-bold font-display">Poste #{{ $i }}</h3>
                            <p class="mt-2 opacity-65">Analyse IA + matching pour un fit optimal.</p>
                            <div class="mt-5 flex items-center justify-between">
                                <span class="text-xs px-3 py-1 rounded-full glass border border-white/10 opacity-90">Temps plein</span>
                                <a href="{{ route('offres.index') }}" class="text-[#6C63FF] font-bold hover:underline">Détails →</a>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </section>

        {{-- ====== CTA FINAL ====== --}}
        <section class="py-24 relative overflow-hidden">
            <div class="max-w-5xl mx-auto px-6">
                <div class="bg-slate-900 dark:bg-gradient-to-br dark:from-[#0A0F1E] dark:to-[#1E293B] rounded-[40px] p-12 md:p-20 text-center relative overflow-hidden border border-white/10 shadow-2xl reveal">
                    <div class="blob w-[360px] h-[360px] bg-[#6C63FF]/30 -top-24 -right-24 blur-[100px]"></div>

                    <h2 class="text-4xl md:text-5xl font-bold font-display text-white mb-8">Prêt à transformer votre recrutement ?</h2>
                    <p class="text-xl text-slate-400 dark:text-slate-300 mb-10 max-w-2xl mx-auto">
                        Lancez SmartRecruit et laissez l’intelligence artificielle trouver les meilleurs profils.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        @guest
                            <a href="{{ route('register') }}" class="btn-gradient px-10 py-4 rounded-2xl text-white font-bold text-lg hover:scale-105 transition-transform">Commencer gratuitement</a>
                            <a href="{{ route('login') }}" class="px-10 py-4 rounded-2xl bg-white/10 backdrop-blur-md text-white font-bold text-lg border border-white/15 hover:border-[#6C63FF]/40 transition-all">Se connecter</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn-gradient px-10 py-4 rounded-2xl text-white font-bold text-lg">Aller au dashboard</a>
                        @endguest
                    </div>

                    <div class="mt-10 text-xs opacity-70 flex flex-wrap items-center justify-center gap-3">
                        <span class="inline-flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#00D4FF] animate-pulse"></span>
                            RGPD-friendly
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#6C63FF] animate-pulse"></span>
                            Matching précis
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#FF6584] animate-pulse"></span>
                            Communication IA
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Footer simple (landing) --}}
        <footer class="py-10 border-t border-slate-200/60 dark:border-slate-700/60">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <p class="text-sm text-slate-500 dark:text-slate-400">&copy; {{ date('Y') }} SmartRecruit. Tous droits réservés.</p>
                    <div class="text-sm text-slate-400 dark:text-slate-500 flex items-center gap-3">
                        <span class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Système opérationnel
                        </span>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    @livewireScripts

    <script>
        // Reveal Animation Logic (legacy .reveal)
        const observerOptions = { threshold: 0.1 };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));

        // Appear on scroll (IntersectionObserver) - .animate-on-scroll
        const animateObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    animateObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.animate-on-scroll').forEach(el => animateObserver.observe(el));

        // Progress bars (Matching en temps réel)
        const progressObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const bar = entry.target;
                    const target = bar.getAttribute('data-target');
                    bar.style.transition = 'width 1.2s ease';
                    bar.style.width = target + '%';
                    progressObserver.unobserve(bar);
                }
            });
        }, { threshold: 0.5 });

        document.querySelectorAll('.progress-bar').forEach(bar => progressObserver.observe(bar));

        // Animated counters (Stats)
        function animateCounter(el) {
            const rawTarget = el.getAttribute('data-target');
            const target = parseFloat(rawTarget);
            const suffix = el.getAttribute('data-suffix') || '';
            const duration = 1500;
            const steps = Math.max(1, Math.floor(duration / 16));
            const stepValue = target / steps;
            let current = 0;
            let i = 0;

            const timer = setInterval(() => {
                i++;
                current += stepValue;
                if (i >= steps) {
                    current = target;
                    clearInterval(timer);
                }

                if (Number.isInteger(target)) {
                    el.textContent = Math.floor(current) + suffix;
                } else {
                    el.textContent = (Math.round(current * 10) / 10).toFixed(1).replace(/\.0$/, '') + suffix;
                }
            }, 16);
        }

        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        document.querySelectorAll('[data-target]').forEach(el => counterObserver.observe(el));


        (function () {
            const btn = document.getElementById('landing-theme-toggle');
            if (!btn) return;
            const iconMoon = document.getElementById('landing-theme-icon-moon');
            const iconSun = document.getElementById('landing-theme-icon-sun');

            function setIcons(isDark) {
                if (iconMoon) iconMoon.classList.toggle('hidden', !isDark);
                if (iconSun) iconSun.classList.toggle('hidden', isDark);
            }

            function applyTheme(mode) {
                if (mode === 'dark') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                    setIcons(true);
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                    setIcons(false);
                }
            }

            const saved = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const initialTheme = saved === 'dark' || (!saved && prefersDark) ? 'dark' : 'light';
            applyTheme(initialTheme);
            setIcons(initialTheme === 'dark');

            btn.addEventListener('click', function () {
                const nowIsDark = document.documentElement.classList.contains('dark');
                applyTheme(nowIsDark ? 'light' : 'dark');
            });
        })();
    </script>

</body>
</html>
