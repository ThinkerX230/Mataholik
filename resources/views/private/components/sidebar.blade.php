@php
    $activeClass = 'bg-blue-50 dark:bg-blue-950/60 text-blue-800 dark:text-blue-200 border border-blue-200 dark:border-blue-900 font-semibold shadow-sm';
    $inactiveClass = 'text-slate-600 dark:text-slate-300 border border-transparent hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-blue-700 dark:hover:text-blue-300 font-medium';
@endphp

<aside class="w-full shrink-0 border-b border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900 lg:min-h-full lg:w-64 lg:border-b-0 lg:border-r lg:shadow-[1px_0_0_rgba(15,23,42,0.03)]">

    <div class="p-4 sm:p-5 lg:sticky lg:top-24">

        <div class="mb-6">
            <p class="px-3 mb-3 text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                Menu Utama
            </p>

            <nav class="space-y-1.5">

                <a href="{{ route('admin.dashboard') }}"
                    @class([
                        'flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm',
                        $activeClass => request()->routeIs('admin.dashboard'),
                        $inactiveClass => !request()->routeIs('admin.dashboard'),
                    ])>

                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 13.5H10V3H3V13.5Z"
                            stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M14 21H21V10.5H14V21Z"
                            stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M14 3H21V6.5H14V3Z"
                            stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M3 21H10V17.5H3V21Z"
                            stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                    </svg>

                    <span>Dashboard</span>
                </a>

            </nav>
        </div>

        <div class="mb-6">

            <p class="px-3 mb-3 text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                Data Master
            </p>

            <nav class="space-y-1.5">

                <a href="{{ route('admin.penyakit.index') }}"
                    @class([
                        'flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm',
                        $activeClass => request()->routeIs('admin.penyakit.*'),
                        $inactiveClass => !request()->routeIs('admin.penyakit.*'),
                    ])>

                    <span class="w-5 text-center text-base">✚</span>
                    <span>Data Penyakit</span>
                </a>

                <a href="{{ route('admin.gejala.index') }}"
                    @class([
                        'flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm',
                        $activeClass => request()->routeIs('admin.gejala.*'),
                        $inactiveClass => !request()->routeIs('admin.gejala.*'),
                    ])>

                    <span class="w-5 text-center text-base">◉</span>
                    <span>Data Gejala</span>
                </a>

                <a href="{{ route('admin.pertanyaan.index') }}"
                    @class([
                        'flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm',
                        $activeClass => request()->routeIs('admin.pertanyaan.*'),
                        $inactiveClass => !request()->routeIs('admin.pertanyaan.*'),
                    ])>

                    <span class="w-5 text-center text-base">☷</span>
                    <span>Data Pertanyaan</span>
                </a>

            </nav>
        </div>

        <div class="mb-6">

            <p class="px-3 mb-3 text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                Basis Pengetahuan
            </p>

            <nav class="space-y-1.5">

                <a href="{{ route('admin.cf-pakar.index') }}"
                    @class([
                        'flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm',
                        $activeClass => request()->routeIs('admin.cf-pakar.*'),
                        $inactiveClass => !request()->routeIs('admin.cf-pakar.*'),
                    ])>

                    <span class="w-5 text-center text-base">⌘</span>
                    <span>Basis Aturan (CF Pakar)</span>
                </a>

            </nav>
        </div>

        <div>

            <p class="px-3 mb-3 text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                Laporan
            </p>

            <nav class="space-y-1.5">

                <a href="{{ route('admin.statistik.index') }}"
                    @class([
                        'flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm',
                        $activeClass => request()->routeIs('admin.statistik.*'),
                        $inactiveClass => !request()->routeIs('admin.statistik.*'),
                    ])>

                    <span class="w-5 text-center text-base">▥</span>
                    <span>Statistik Penyakit</span>
                </a>

            </nav>
        </div>

        <div class="mt-6 pt-5 border-t border-slate-200 dark:border-slate-800">
            <form action="{{ route('admin.logout') }}" method="POST"
                  onsubmit="return confirm('Apakah Anda yakin ingin keluar dari panel admin?')">
                @csrf

                <button type="submit"
                    class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm font-medium text-red-600 dark:text-red-400 border border-transparent hover:bg-red-50 dark:hover:bg-red-950/40 cursor-pointer">
                    <span class="w-5 text-center text-base">⎋</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>

    </div>

</aside>
