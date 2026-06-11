<x-guest-layout>
    <div class="relative min-h-screen overflow-hidden">
        {{-- Background gradient (SmartRecruit style) --}}
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-900 via-indigo-800 to-slate-950"></div>
        <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-indigo-500/25 blur-3xl"></div>
        <div class="absolute top-24 -right-24 w-96 h-96 rounded-full bg-violet-500/20 blur-3xl"></div>
        <div class="absolute inset-0 opacity-20" style="background:
            radial-gradient(circle at 20% 20%, rgba(99,102,241,0.35), transparent 40%),
            radial-gradient(circle at 80% 60%, rgba(139,92,246,0.25), transparent 45%),
            radial-gradient(circle at 50% 80%, rgba(236,72,153,0.15), transparent 50%);"></div>


        <div class="relative z-10 flex min-h-screen items-center justify-center px-4 py-10">
            <div class="w-full max-w-sm mx-auto sm:px-0">

                {{-- Mini brand header --}}
                <div class="flex items-center justify-center mb-8">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 shadow-lg shadow-indigo-500/25 flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-extrabold tracking-tight text-white">
Smart<span class="text-indigo-300">Recruit</span>
                        </span>
                    </div>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl shadow-2xl shadow-black/30 overflow-hidden">
                    <div class="px-6 pt-8 pb-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h1 class="text-2xl font-bold text-slate-50">Connexion</h1>
                                <p class="text-sm text-indigo-100/80 mt-1">Accédez à votre espace SmartRecruit.</p>
                            </div>
                            <div class="hidden sm:flex items-center justify-center w-10 h-10 rounded-2xl bg-indigo-500/15 border border-indigo-400/20">
                                <svg class="w-5 h-5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </div>
                        </div>

<x-validation-errors class="mb-4 text-sm text-rose-300" />


                        @session('status')
                            <div class="mt-4 mb-4 rounded-xl bg-emerald-500/15 border border-emerald-400/20 text-emerald-100 px-4 py-3 text-sm font-medium">
                                {{ $value }}
                            </div>
                        @endsession

                        <form method="POST" action="{{ route('login') }}" class="mt-4">
                            @csrf

                            <div>
                                <x-label for="email" value="{{ __('Email') }}" />
<x-input
                                    id="email"
                                    class="block mt-1 w-full rounded-xl border-white/10 bg-white/5 text-white placeholder:text-white/40 focus:border-indigo-300/60 focus:ring-indigo-300/40"
                                    type="email"
                                    name="email"
                                    :value="old('email')"
                                    required
                                    autofocus
                                    autocomplete="username"
                                />
                            </div>

                            <div class="mt-4">
                                <x-label for="password" value="{{ __('Password') }}" />
<x-input
                                    id="password"
                                    class="block mt-1 w-full rounded-xl border-white/10 bg-white/5 text-white placeholder:text-white/40 focus:border-indigo-300/60 focus:ring-indigo-300/40"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                />
                            </div>

                            <div class="mt-4">
                                <label for="remember_me" class="flex items-center gap-2 text-sm text-indigo-100/90">
                                    <x-checkbox id="remember_me" name="remember" />
                                    <span class="">{{ __('Remember me') }}</span>
                                </label>
                            </div>

                            <div class="flex items-center justify-end mt-5">
                                @if (Route::has('password.request'))
                                    <a class="text-sm text-indigo-100/80 hover:text-white underline decoration-indigo-300/40 underline-offset-4 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-300/40" href="{{ route('password.request') }}">
                                        {{ __('Forgot your password?') }}
                                    </a>
                                @endif

                                <x-button class="ms-4 inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-5 py-3 text-white font-semibold shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/30 transition-all duration-300">
                                    {{ __('Log in') }}
                                </x-button>
                            </div>


                            <div class="mt-6 text-center text-xs text-indigo-100/70">
                                En vous connectant, vous acceptez nos <a class="text-indigo-200 underline underline-offset-2 hover:text-white" href="/terms">Conditions</a>.


                            </div>
                        </form>
                    </div>

                    {{-- Bottom accent --}}
                    <div class="h-1.5 bg-gradient-to-r from-indigo-500 via-violet-500 to-pink-500"></div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
