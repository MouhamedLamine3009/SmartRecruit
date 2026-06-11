<x-guest-layout>
    <div class="pt-4 bg-slate-100 dark:bg-slate-950">
        <div class="min-h-screen flex flex-col items-center pt-6 sm:pt-0">
            <div>
                <x-authentication-card-logo />
            </div>

            <div class="w-full sm:max-w-2xl mt-6 p-6 bg-white dark:bg-slate-900 shadow-md dark:shadow-slate-900/40 overflow-hidden sm:rounded-lg prose text-slate-900 dark:text-slate-100">
                {!! $terms !!}
            </div>
        </div>
    </div>
</x-guest-layout>
