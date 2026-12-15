<header class="sticky top-0 z-30 w-full bg-[#60A5FA] dark:bg-blue-950 border-b border-blue-400/40 px-4 sm:px-8 py-3">
    <div class="mx-auto flex items-center justify-between gap-4">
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
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/90 hover:bg-white dark:bg-slate-900 dark:hover:bg-slate-800 text-[#1b1b18] dark:text-white border border-blue-700/25 dark:border-blue-400/40 text-sm font-semibold transition cursor-pointer"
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
