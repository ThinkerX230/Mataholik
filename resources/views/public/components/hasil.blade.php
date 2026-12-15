<main class="max-w-325 w-full mx-auto px-4 sm:px-8 py-8 lg:py-12 flex-1 flex flex-col justify-center">
    <div class="flex justify-center gap-20 mb-15">
        <div>
            <div class="flex">
                <h1 class="text-4xl sm:text-5xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                    Dari Hasil Analisis Kami,<br>Kamu Di Diagnosa Penyakit
                </h1>
                <div class="flex items-center justify-center text-center p-3 shadow-sm">
                    <svg width="45" height="45" viewBox="0 0 45 45" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-25 h-25">
                        <path fill="currentColor" d="M31.59 6.96C31.77 6.45 31.98 5.94 32.19 5.4C32.52 4.71 32.94 3.87 33.48 2.85C30.21 1.05 26.46 0 22.47 0C10.56 0 0.81 9.24 0 20.94C1.11 19.32 2.94 18.21 5.01 18.03C7.02 10.26 14.07 4.5 22.47 4.5C25.8 4.5 28.92 5.4 31.59 6.96ZM33.78 17.91C32.8943 17.1519 32.1699 16.2235 31.65 15.18C31.11 15.39 30.54 15.42 29.97 15.27C29.3043 15.0758 28.7298 14.6503 28.35 14.07C27.93 13.47 27.72 12.81 27.66 12.45L24.33 13.11C24.48 13.89 24.87 14.97 25.59 16.02C26.34 17.04 27.45 18.09 29.1 18.54C30.75 18.99 32.28 18.63 33.42 18.09L33.78 17.91ZM1.2 29.88C2.73409 34.2984 5.60694 38.1288 9.41902 40.8387C13.2311 43.5485 17.7929 45.0031 22.47 45C34.92 45 45 34.92 45 22.5C45 20.37 44.7 18.3 44.13 16.35C43.95 16.62 43.74 16.89 43.5 17.16C42.54 18.21 41.43 18.93 40.2 19.29C40.41 20.34 40.5 21.42 40.5 22.5C40.5 32.43 32.43 40.5 22.47 40.5C15.75 40.5 9.9 36.84 6.81 31.38C5.82243 31.5743 4.80351 31.5401 3.83116 31.2801C2.85882 31.0202 1.95882 30.5412 1.2 29.88ZM16.59 14.07C17.01 13.47 17.22 12.81 17.31 12.45L20.61 13.11C20.46 13.89 20.07 14.97 19.35 16.02C18.63 17.04 17.49 18.09 15.84 18.54C14.19 18.99 12.69 18.63 11.52 18.09C10.38 17.58 9.51 16.83 8.97 16.23L11.52 14.01C11.76 14.28 12.27 14.73 12.96 15.03C13.62 15.36 14.28 15.45 14.97 15.27C15.63 15.09 16.17 14.67 16.59 14.07ZM38.25 15.75C36.99 15.75 35.94 15.3 35.07 14.43C34.17 13.56 33.75 12.48 33.75 11.25C33.75 10.23 34.02 9.15 34.59 8.01C35.13 6.87 36.36 4.95 38.25 2.25C40.11 4.95 41.34 6.87 41.91 8.01C42.48 9.15 42.75 10.23 42.75 11.25C42.75 12.48 42.3 13.56 41.43 14.43C40.53 15.3 39.48 15.75 38.25 15.75ZM7.83 28.65C7.17 29.04 6.39 29.25 5.58 29.25C3.09 29.25 1.08 27.24 1.08 24.75C1.08 22.26 3.09 20.25 5.58 20.25C8.04 20.25 10.05 22.23 10.08 24.72L21.12 29.43C22.26 29.91 22.77 31.23 22.29 32.4C21.81 33.54 20.49 34.05 19.32 33.57L7.83 28.65ZM12.78 34.2C12.78 29.85 13.47 28.14 15.72 25.89C17.97 23.64 20.82 22.95 22.47 22.95C24.12 22.95 26.97 23.64 29.22 25.89C31.47 28.14 32.16 29.94 32.16 34.2H12.78Z" fill="black"/>
                    </svg>
                </div>
            </div>

            @if ($hasilTeratas && $hasilTeratas['cf'] > 0)
                <p class="text-base sm:text-xl text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
                    {{ $hasilTeratas['nama_penyakit'] }}
                </p>

                <p class="text-base sm:text-xl text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
                    Dengan Tingkat Keyakinan:
                    {{ number_format($hasilTeratas['persentase'], 2) }}%
                </p>
            @else
                <p class="text-base sm:text-xl text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
                    Sistem belum memperoleh bukti gejala positif
                    yang cukup untuk menghasilkan tingkat keyakinan.
                </p>
            @endif

            @if ($konsultasi)
                <p>
                    Waktu Konsultasi:
                    {{ $konsultasi->waktu->format('d-m-Y H:i:s') }}
                </p>
            @endif
        </div>
        <div>
            <h2>Seluruh Hasil Perhitungan</h2>
            <div class="max-h-70 overflow-y-auto">
                <table class="w-full border-collapse border border-slate-400 dark:border-slate-600 text-left text-slate-900 dark:text-slate-100">
                    <thead class="sticky top-0 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-800">
                        <tr>
                            <th class="border border-slate-300 dark:border-slate-600 p-2">Kode Penyakit</th>
                            <th class="border border-slate-300 dark:border-slate-600 p-2">Nama Penyakit</th>
                            <th class="border border-slate-300 dark:border-slate-600 p-2">CF</th>
                            <th class="border border-slate-300 dark:border-slate-600 p-2">Persentase</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($results as $result)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                                <td class="border border-slate-300 dark:border-slate-700 p-2">{{ $result['penyakit_kode'] }}</td>
                                <td class="border border-slate-300 dark:border-slate-700 p-2">
                                    {{ $result['nama_penyakit'] }}
                                    @if (!empty($result['ditolak']))
                                        <span class="block text-xs text-red-600 dark:text-red-400">
                                            Ditolak oleh gejala {{ implode(', ', $result['gejala_penolak'] ?? []) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="border border-slate-300 dark:border-slate-700 p-2">{{ $result['cf'] }}</td>
                                <td class="border border-slate-300 dark:border-slate-700 p-2">{{ number_format($result['persentase'], 2) }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="flex justify-center">
        <div class="grid gap-4">
            <div class="flex justify-center">
                <button
                    type="button" @click="activeBody = 'konsultasi'"
                    class="flex justify-center items-center text-center rounded-full bg-[#60A5FA] hover:bg-blue-500 active:scale-[0.99] text-[#1b1b18] dark:text-slate-950 font-bold text-xl sm:text-2xl lg:text-3xl px-8 sm:px-10 py-3.5 sm:py-4 border border-blue-500/40 dark:border-white/30 shadow-md transition cursor-pointer"
                >
                    Konsultasi Kembali
                </button>
            </div>

            <div class="flex justify-center">
                <button type="button" @click="activeBody = 'body'">
                    <a
                        href="{{ route('index') }}"
                        class="flex justify-center items-center text-center rounded-full bg-[#60A5FA] hover:bg-blue-500 active:scale-[0.99] text-[#1b1b18] dark:text-slate-950 font-bold text-sm sm:text-md lg:text-xl px-3 sm:px-4 py-0.5 sm:py-1 border border-blue-500/40 dark:border-white/30 shadow-md transition"
                    >
                        Beranda
                    </a>
                </button>
            </div>

            <p>
                Hasil ini merupakan estimasi berdasarkan basis pengetahuan sistem
                dan bukan diagnosis medis definitif.
            </p>
        </div>
    </div>
</main>
