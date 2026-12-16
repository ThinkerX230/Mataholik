<header class="sticky top-0 z-30 w-full border-b border-blue-500/40 bg-[#60A5FA] px-4 py-3 shadow-sm dark:border-blue-800 dark:bg-blue-950 sm:px-8">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Mataholic" class="w-11 h-11 sm:w-12 sm:h-12 object-contain rounded-xl bg-white/90 p-1">
            <div class="leading-tight text-[#1b1b18] dark:text-white">
                <div class="text-lg sm:text-xl font-extrabold tracking-tight">MATAHOLIC</div>
                <div class="text-xs font-semibold tracking-widest uppercase opacity-85">Eye Expert</div>
            </div>
        </a>

        {{-- Tombol Logout Admin --}}
        <form action="{{ route('admin.logout') }}" method="POST"
              onsubmit="return confirm('Apakah Anda yakin ingin keluar dari panel admin?')">
            @csrf

            <button
                type="submit"
                class="inline-flex items-center gap-2 rounded-full border border-blue-900/10 bg-white px-4 py-2 text-sm font-semibold text-slate-800 shadow-sm transition hover:bg-blue-50 dark:border-blue-300/20 dark:bg-slate-900 dark:text-white dark:hover:bg-slate-800"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>
    </div>
</header>
