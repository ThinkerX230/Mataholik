<header class="sticky top-0 z-30 w-full border-b border-slate-200/80 bg-white/90 px-4 py-3 backdrop-blur-xl dark:border-slate-800 dark:bg-slate-950/90 sm:px-8">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="" class="h-10 w-10 rounded-2xl bg-blue-50 object-contain p-1.5 dark:bg-slate-800 sm:h-11 sm:w-11">
            <div class="leading-tight text-slate-950 dark:text-white">
                <div class="text-base font-black tracking-tight sm:text-lg">MATAHOLIC</div>
                <div class="mt-0.5 text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-500 dark:text-slate-400">Eye Expert</div>
            </div>
        </a>

        @if (Route::has('login'))
            <nav class="flex items-center gap-2 text-sm font-semibold">
                @auth
                    <a
                        href="{{ url('/dashboard') }}"
                        class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800"
                    >
                        Panel Admin
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 sm:text-sm"
                    >
                        Login Admin
                    </a>
                @endauth
            </nav>
        @endif
    </div>
</header>
