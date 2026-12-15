@props([
    'totalPenyakit' => 0,
    'totalGejala' => 0,
    'totalPertanyaan' => 0,
    'totalAturan' => 0,
])

<main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1">

    {{-- Header Dashboard --}}
    <section class="mb-8 space-y-2">

        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-blue-100 dark:bg-blue-950 text-blue-800 dark:text-blue-200 text-xs font-semibold">
            <span>Panel Administrasi</span>
            <span>•</span>
            <span>MATAHOLIC</span>
        </div>

        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#1b1b18] dark:text-white">
            Dashboard
        </h1>

        <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
            Selamat datang di panel administrasi Sistem Pakar Diagnosa Penyakit Mata.
            Kelola data dan basis pengetahuan sistem melalui halaman ini.
        </p>

    </section>


    {{-- Ringkasan Data --}}
    <section class="mb-8">

        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-[#1b1b18] dark:text-white">
                Ringkasan Data
            </h2>

            <span class="text-xs font-medium text-slate-500 dark:text-slate-400">
                Data Sistem
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            {{-- Total Penyakit --}}
            <div class="rounded-2xl bg-[#A5B4FC] dark:bg-indigo-950/90 border border-indigo-300/70 dark:border-indigo-700 p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div class="space-y-1">
                        <p class="text-sm font-semibold text-slate-800 dark:text-indigo-200">
                            Total Penyakit
                        </p>

                        <h3 class="text-3xl font-extrabold text-[#1b1b18] dark:text-white">
                            {{ $totalPenyakit ?? 0 }}
                        </h3>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-white/50 dark:bg-indigo-900/70 flex items-center justify-center">

                        <svg class="w-7 h-7 text-slate-900 dark:text-indigo-200"
                            viewBox="0 0 24 24" fill="none">
                            <path d="M12 3C7 3 3 7 3 12C3 17 7 21 12 21C17 21 21 17 21 12C21 7 17 3 12 3Z"
                                stroke="currentColor" stroke-width="1.7"/>
                            <path d="M3.5 12H20.5M12 3.5C14.2 5.8 15.3 8.6 15.3 12C15.3 15.4 14.2 18.2 12 20.5C9.8 18.2 8.7 15.4 8.7 12C8.7 8.6 9.8 5.8 12 3.5Z"
                                stroke="currentColor" stroke-width="1.7"/>
                        </svg>

                    </div>
                </div>
            </div>


            {{-- Total Gejala --}}
            <div class="rounded-2xl bg-[#A5B4FC] dark:bg-indigo-950/90 border border-indigo-300/70 dark:border-indigo-700 p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div class="space-y-1">
                        <p class="text-sm font-semibold text-slate-800 dark:text-indigo-200">
                            Total Gejala
                        </p>

                        <h3 class="text-3xl font-extrabold text-[#1b1b18] dark:text-white">
                            {{ $totalGejala ?? 0 }}
                        </h3>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-white/50 dark:bg-indigo-900/70 flex items-center justify-center">

                        <svg class="w-7 h-7 text-slate-900 dark:text-indigo-200"
                            viewBox="0 0 24 24" fill="none">
                            <path d="M12 3L14.5 9.5L21 12L14.5 14.5L12 21L9.5 14.5L3 12L9.5 9.5L12 3Z"
                                stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        </svg>

                    </div>
                </div>
            </div>


            {{-- Total Pertanyaan --}}
            <div class="rounded-2xl bg-[#A5B4FC] dark:bg-indigo-950/90 border border-indigo-300/70 dark:border-indigo-700 p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div class="space-y-1">
                        <p class="text-sm font-semibold text-slate-800 dark:text-indigo-200">
                            Total Pertanyaan
                        </p>

                        <h3 class="text-3xl font-extrabold text-[#1b1b18] dark:text-white">
                            {{ $totalPertanyaan ?? 0 }}
                        </h3>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-white/50 dark:bg-indigo-900/70 flex items-center justify-center">

                        <svg class="w-7 h-7 text-slate-900 dark:text-indigo-200"
                            viewBox="0 0 24 24" fill="none">
                            <path d="M8 4H16M8 8H16M8 12H13M5 3H19V21H5V3Z"
                                stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>

                    </div>
                </div>
            </div>


            {{-- Total Aturan --}}
            <div class="rounded-2xl bg-[#A5B4FC] dark:bg-indigo-950/90 border border-indigo-300/70 dark:border-indigo-700 p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div class="space-y-1">
                        <p class="text-sm font-semibold text-slate-800 dark:text-indigo-200">
                            Total Basis Aturan
                        </p>

                        <h3 class="text-3xl font-extrabold text-[#1b1b18] dark:text-white">
                            {{ $totalAturan ?? 0 }}
                        </h3>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-white/50 dark:bg-indigo-900/70 flex items-center justify-center">

                        <svg class="w-7 h-7 text-slate-900 dark:text-indigo-200"
                            viewBox="0 0 24 24" fill="none">
                            <path d="M4 5H20M4 12H20M4 19H20M8 3V7M16 10V14M10 17V21"
                                stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>

                    </div>
                </div>
            </div>

        </div>

    </section>


    {{-- Informasi Sistem --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-8">

        <div class="lg:col-span-7 rounded-2xl bg-slate-100/90 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 p-6 space-y-3">

            <h2 class="text-lg font-bold text-[#1b1b18] dark:text-white">
                Informasi Sistem
            </h2>

            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                MATAHOLIC merupakan Sistem Pakar Diagnosa Penyakit Mata berbasis web
                yang membantu pengguna mengidentifikasi kemungkinan penyakit mata
                berdasarkan gejala yang dialami.
            </p>

            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                Sistem menggunakan metode Certainty Factor untuk melakukan
                perhitungan tingkat keyakinan berdasarkan bobot pengetahuan
                pakar dan tingkat keyakinan pengguna.
            </p>

        </div>


        {{-- Informasi Metode --}}
        <div class="lg:col-span-5 rounded-2xl bg-[#60A5FA] dark:bg-blue-950/90 border border-blue-400/40 dark:border-blue-800 p-6 shadow-sm">

            <div class="flex items-center gap-2 mb-4">

                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white/50 dark:bg-blue-900">
                    <svg class="w-6 h-6 text-slate-900 dark:text-blue-200"
                        viewBox="0 0 24 24" fill="none">
                        <path d="M12 3V21M3 12H21M5.6 5.6L18.4 18.4M18.4 5.6L5.6 18.4"
                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                </span>

                <h2 class="text-lg font-bold text-[#1b1b18] dark:text-white">
                    Metode Diagnosa
                </h2>

            </div>

            <h3 class="text-2xl font-extrabold text-[#1b1b18] dark:text-white mb-2">
                Certainty Factor
            </h3>

            <p class="text-sm text-slate-800 dark:text-blue-100 leading-relaxed">
                Metode yang digunakan untuk merepresentasikan tingkat keyakinan
                terhadap suatu hipotesis berdasarkan bukti atau gejala yang
                diperoleh dari pengguna.
            </p>

        </div>

    </section>


    {{-- Akses Cepat --}}
    <section>

        <h2 class="text-lg font-bold text-[#1b1b18] dark:text-white mb-4">
            Akses Cepat
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

            <a href="#"
                class="group rounded-2xl bg-white/80 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 p-5 hover:border-blue-400 dark:hover:border-blue-700 hover:shadow-md transition">

                <h3 class="font-bold text-[#1b1b18] dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition">
                    Kelola Data Penyakit
                </h3>

                <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 leading-relaxed">
                    Tambah, lihat, ubah, dan hapus informasi penyakit mata.
                </p>

            </a>


            <a href="#"
                class="group rounded-2xl bg-white/80 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 p-5 hover:border-blue-400 dark:hover:border-blue-700 hover:shadow-md transition">

                <h3 class="font-bold text-[#1b1b18] dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition">
                    Kelola Data Gejala
                </h3>

                <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 leading-relaxed">
                    Kelola daftar gejala yang digunakan dalam proses konsultasi.
                </p>

            </a>


            <a href="#"
                class="group rounded-2xl bg-white/80 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 p-5 hover:border-blue-400 dark:hover:border-blue-700 hover:shadow-md transition">

                <h3 class="font-bold text-[#1b1b18] dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition">
                    Kelola Basis Aturan
                </h3>

                <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 leading-relaxed">
                    Atur hubungan penyakit dan gejala beserta bobot CF Pakar.
                </p>

            </a>

        </div>

    </section>

</main>
