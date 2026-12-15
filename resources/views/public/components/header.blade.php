<header class="sticky top-0 z-30 w-full bg-[#60A5FA] dark:bg-blue-950 border-b border-blue-400/40 px-4 sm:px-8 py-3">
    <div class="mx-auto flex items-center justify-between gap-4">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Mataholic" class="w-11 h-11 sm:w-12 sm:h-12 object-contain rounded-xl bg-white/90 p-1">
            <div class="leading-tight text-[#1b1b18] dark:text-white">
                <div class="text-lg sm:text-xl font-extrabold tracking-tight">MATAHOLIC</div>
                <div class="text-xs font-semibold tracking-widest uppercase opacity-85">Eye Expert</div>
            </div>
        </a>

        @if (Route::has('login'))
            <nav class="flex items-center gap-2 text-sm font-semibold">
                @auth
                    <a
                        href="{{ url('/dashboard') }}"
                        class="px-4 py-2 rounded-full bg-white dark:bg-slate-900 text-[#1b1b18] dark:text-white border border-blue-700/25 dark:border-blue-400/40 hover:bg-blue-50 dark:hover:bg-slate-800 transition"
                    >
                        Panel Admin
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="px-3.5 py-1.5 rounded-full bg-white/80 hover:bg-white dark:bg-slate-900/80 dark:hover:bg-slate-900 text-[#1b1b18] dark:text-slate-100 border border-blue-900/15 dark:border-blue-400/30 text-xs sm:text-sm transition"
                    >
                        Login Admin
                    </a>
                @endauth
            </nav>
        @endif
    </div>
</header>
