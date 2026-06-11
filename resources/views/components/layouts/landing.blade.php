<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'SmartRecruit — Recrutement Intelligent par IA' }}</title>
        <meta name="description" content="SmartRecruit connecte les meilleurs talents aux entreprises innovantes grâce à l'analyse prédictive et au matching IA en temps réel.">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

        <!-- Alpine.js -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles

        <style>
            :root {
                --accent: #6C63FF;
                --accent2: #00D4FF;
                --accent3: #FF6584;
            }

            * { box-sizing: border-box; }

            body {
                font-family: 'Inter', sans-serif;
                transition: background-color 0.3s, color 0.3s;
            }

            h1, h2, h3, h4, .font-display {
                font-family: 'Syne', sans-serif;
            }

            /* ===== DARK MODE COLORS ===== */
            .dark body, .dark {
                background-color: #0A0F1E;
                color: #F1F5F9;
            }

            /* ===== SCROLLBAR ===== */
            ::-webkit-scrollbar { width: 6px; }
            ::-webkit-scrollbar-track { background: #0A0F1E; }
            ::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 3px; }

            /* ===== GRADIENT TEXT ===== */
            .gradient-text {
                background: linear-gradient(135deg, var(--accent), var(--accent2));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .gradient-text-animated {
                background: linear-gradient(270deg, var(--accent), var(--accent2), var(--accent3), var(--accent));
                background-size: 300% 300%;
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                animation: shimmer 4s ease infinite;
            }

            /* ===== ANIMATIONS ===== */
            @keyframes shimmer {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }

            @keyframes float {
                0%, 100% { transform: translateY(0px) rotate(0deg); }
                33% { transform: translateY(-12px) rotate(0.5deg); }
                66% { transform: translateY(-6px) rotate(-0.5deg); }
            }

            @keyframes float-delayed {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-18px); }
            }

            @keyframes pulse-blob {
                0%, 100% { transform: scale(1); opacity: 0.3; }
                50% { transform: scale(1.15); opacity: 0.5; }
            }

            @keyframes blink {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.2; }
            }

            @keyframes spin-border {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }

            @keyframes slide-in-up {
                from { opacity: 0; transform: translateY(30px); }
                to { opacity: 1; transform: translateY(0); }
            }

            @keyframes fade-in {
                from { opacity: 0; }
                to { opacity: 1; }
            }

            @keyframes progress-fill {
                from { width: 0%; }
                to { width: 94%; }
            }

            @keyframes grid-move {
                0% { transform: translateY(0); }
                100% { transform: translateY(40px); }
            }

            @keyframes particle-float {
                0%, 100% { transform: translateY(0) translateX(0); opacity: 0.4; }
                25% { transform: translateY(-20px) translateX(10px); opacity: 0.8; }
                50% { transform: translateY(-40px) translateX(-5px); opacity: 0.3; }
                75% { transform: translateY(-20px) translateX(-15px); opacity: 0.7; }
            }

            @keyframes count-up-reveal {
                from { opacity: 0; transform: scale(0.8); }
                to { opacity: 1; transform: scale(1); }
            }

            @keyframes border-rotate {
                0% { background-position: 0% center; }
                100% { background-position: 200% center; }
            }

            .animate-float { animation: float 6s ease-in-out infinite; }
            .animate-float-delayed { animation: float-delayed 8s ease-in-out infinite; }
            .animate-pulse-blob { animation: pulse-blob 4s ease-in-out infinite; }
            .animate-blink { animation: blink 2s ease-in-out infinite; }
            .animate-slide-up { animation: slide-in-up 0.7s ease-out forwards; }
            .animate-fade-in { animation: fade-in 1s ease-out forwards; }

            /* ===== GLASSMORPHISM ===== */
            .glass {
                background: rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.08);
            }

            .glass-light {
                background: rgba(255, 255, 255, 0.85);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(108, 99, 255, 0.15);
            }

            /* ===== GRADIENT BUTTON ===== */
            .btn-gradient {
                background: linear-gradient(135deg, var(--accent), var(--accent2));
                position: relative;
                overflow: hidden;
                transition: all 0.3s ease;
            }

            .btn-gradient::before {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(135deg, var(--accent2), var(--accent));
                opacity: 0;
                transition: opacity 0.3s ease;
            }

            .btn-gradient:hover::before { opacity: 1; }
            .btn-gradient:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(108, 99, 255, 0.4); }
            .btn-gradient span { position: relative; z-index: 1; }

            /* ===== GLOW EFFECTS ===== */
            .glow-violet { box-shadow: 0 0 30px rgba(108, 99, 255, 0.3); }
            .glow-violet-intense { box-shadow: 0 0 60px rgba(108, 99, 255, 0.5); }
            .glow-cyan { box-shadow: 0 0 30px rgba(0, 212, 255, 0.3); }

            /* ===== GRID PATTERN ===== */
            .grid-pattern {
                background-image:
                    linear-gradient(rgba(108, 99, 255, 0.05) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(108, 99, 255, 0.05) 1px, transparent 1px);
                background-size: 50px 50px;
                animation: grid-move 10s linear infinite;
            }

            /* ===== HERO BLOBS ===== */
            .blob {
                position: absolute;
                border-radius: 50%;
                filter: blur(80px);
                pointer-events: none;
            }

            /* ===== NAVBAR SCROLL EFFECT ===== */
            .navbar-scrolled {
                backdrop-filter: blur(20px);
                background: rgba(10, 15, 30, 0.9) !important;
                border-bottom: 1px solid rgba(108, 99, 255, 0.2);
            }

            .navbar-scrolled-light {
                backdrop-filter: blur(20px);
                background: rgba(248, 250, 255, 0.9) !important;
                border-bottom: 1px solid rgba(108, 99, 255, 0.15);
            }

            /* ===== CARD HOVER ===== */
            .feature-card {
                transition: all 0.35s cubic-bezier(0.23, 1, 0.32, 1);
                position: relative;
                overflow: hidden;
            }

            .feature-card::before {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(135deg, rgba(108,99,255,0.08), rgba(0,212,255,0.04));
                opacity: 0;
                transition: opacity 0.35s ease;
            }

            .feature-card:hover::before { opacity: 1; }

            .feature-card:hover {
                transform: translateY(-6px);
                border-color: rgba(108, 99, 255, 0.4) !important;
                box-shadow: 0 20px 40px rgba(108, 99, 255, 0.15);
            }

            .feature-card .arrow-icon {
                transform: translateX(-8px);
                opacity: 0;
                transition: all 0.3s ease;
            }

            .feature-card:hover .arrow-icon {
                transform: translateX(0);
                opacity: 1;
            }

            /* ===== OFFER CARD ===== */
            .offer-card {
                transition: all 0.35s cubic-bezier(0.23, 1, 0.32, 1);
            }

            .offer-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 25px 50px rgba(108, 99, 255, 0.2);
                border-color: rgba(108, 99, 255, 0.5) !important;
            }

            /* ===== STEP LINE ===== */
            .step-line {
                background: linear-gradient(90deg, var(--accent), var(--accent2));
                height: 2px;
                position: relative;
            }

            .step-line::after {
                content: '';
                position: absolute;
                top: 50%;
                right: -6px;
                transform: translateY(-50%);
                width: 12px;
                height: 12px;
                background: var(--accent2);
                border-radius: 50%;
            }

            /* ===== MOBILE MENU ===== */
            .mobile-menu {
                transition: all 0.3s cubic-bezier(0.23, 1, 0.32, 1);
            }

            /* ===== BADGE ANIMATED BORDER ===== */
            .badge-glow {
                position: relative;
            }

            .badge-glow::after {
                content: '';
                position: absolute;
                inset: -1px;
                border-radius: 9999px;
                background: linear-gradient(90deg, var(--accent), var(--accent2), var(--accent3), var(--accent));
                background-size: 200% 100%;
                animation: border-rotate 3s linear infinite;
                z-index: -1;
                opacity: 0.7;
            }

            /* ===== STATS COUNTER ===== */
            .stat-number {
                font-family: 'Syne', sans-serif;
                font-weight: 800;
            }

            /* ===== TESTIMONIAL ===== */
            .testimonial-card {
                transition: all 0.3s ease;
            }

            .testimonial-card:hover {
                transform: translateY(-4px);
            }

            /* ===== PROGRESS BAR ===== */
            .progress-bar-inner {
                width: 0%;
                animation: progress-fill 2s ease-out 0.5s forwards;
            }

            /* ===== PARTICLES ===== */
            .particle {
                position: absolute;
                width: 4px;
                height: 4px;
                border-radius: 50%;
                background: var(--accent);
                animation: particle-float linear infinite;
            }

            /* ===== REDUCED MOTION ===== */
            @media (prefers-reduced-motion: reduce) {
                *, *::before, *::after {
                    animation-duration: 0.01ms !important;
                    transition-duration: 0.01ms !important;
                }
            }

            /* ===== RESPONSIVE ===== */
            @media (max-width: 768px) {
                .hero-title { font-size: 2.5rem; }
                .blob { filter: blur(50px); }
            }
        </style>

        @stack('styles')
    </head>

    <body class="font-sans antialiased bg-[#F8FAFF] dark:bg-[#0A0F1E] text-slate-900 dark:text-slate-100 transition-colors duration-300">
        <x-banner />

        {{ $slot }}

        @livewireScripts
    </body>
</html>
