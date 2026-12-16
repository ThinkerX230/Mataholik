@props([
    'konsultasi' => null,
    'results' => collect(),
    'hasilTeratas' => null,
    'hasilPenyakit' => null,
    'hasilKedua' => null,
    'hasilPenyakitKedua' => null,
])

<main class="max-w-5xl w-full mx-auto px-4 sm:px-8 py-8 lg:py-12 flex-1 flex flex-col justify-center">
    @php
        $adaHasil = $hasilTeratas && (float) ($hasilTeratas['cf'] ?? 0) > 0;
        $persentase = $adaHasil ? (float) $hasilTeratas['persentase'] : 0;
    @endphp

    <div class="mb-6 text-center">
        <span class="inline-flex items-center rounded-full bg-blue-50 px-4 py-2 text-sm font-bold text-blue-700 ring-1 ring-blue-200 dark:bg-slate-800 dark:text-blue-300 dark:ring-slate-700">
            Hasil Konsultasi
        </span>
        <h1 class="mt-4 text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-950 dark:text-white">
            Kemungkinan Kondisi Mata
        </h1>
        @if ($konsultasi)
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                Diperbarui {{ $konsultasi->waktu->format('d-m-Y, H:i') }} WIB
            </p>
        @endif
    </div>

    @if ($adaHasil)
        <section class="relative overflow-hidden rounded-[2rem] border border-blue-100 bg-white shadow-[0_20px_60px_rgba(37,99,235,0.12)] dark:border-slate-700 dark:bg-slate-900">
            <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-blue-400 via-cyan-400 to-indigo-500"></div>

            <div class="grid gap-8 p-6 sm:p-8 lg:grid-cols-[220px_minmax(0,1fr)] lg:items-center lg:p-10">
                <div class="flex justify-center">
                    <div
                        class="relative flex h-44 w-44 items-center justify-center rounded-full shadow-inner"
                        style="background: conic-gradient(#2563eb 0deg {{ $persentase * 3.6 }}deg, #e2e8f0 {{ $persentase * 3.6 }}deg 360deg);"
                        aria-label="Tingkat keyakinan {{ number_format($persentase, 2) }} persen"
                    >
                        <div class="absolute inset-3 rounded-full bg-white dark:bg-slate-900"></div>
                        <div class="relative text-center">
                            <p class="text-4xl font-black text-slate-950 dark:text-white">{{ number_format($persentase, 1) }}%</p>
                            <p class="mt-1 text-xs font-bold uppercase tracking-[0.18em] text-blue-600">Keyakinan</p>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.2em] text-blue-600 dark:text-blue-400">
                        Hasil Paling Mungkin
                    </p>
                    <h2 class="mt-2 text-3xl sm:text-4xl font-black leading-tight text-slate-950 dark:text-white">
                        {{ $hasilTeratas['nama_penyakit'] }}
                    </h2>

                    @if ($hasilPenyakit)
                        <p class="mt-4 text-base leading-7 text-slate-600 dark:text-slate-300">
                            {{ $hasilPenyakit->deskripsi }}
                        </p>

                        @if ($hasilPenyakit->darurat)
                            <div class="mt-5 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-900 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-200">
                                <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.168 2.625-1.516 2.625H3.72c-1.347 0-2.188-1.458-1.515-2.625L8.485 2.495ZM10 6a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 6Zm0 8.25a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" clip-rule="evenodd"/>
                                </svg>
                                <p class="text-sm font-semibold">Kondisi ini membutuhkan penanganan medis segera.</p>
                            </div>
                        @endif
                    @endif

                    @if ($hasilPenyakit && $hasilPenyakit->penanganan)
                        <div class="mt-6 rounded-2xl bg-slate-50 p-5 dark:bg-slate-800/70">
                            <p class="text-sm font-bold text-slate-950 dark:text-white">Langkah yang disarankan</p>
                            <p class="mt-1.5 text-sm leading-6 text-slate-600 dark:text-slate-300">
                                {{ $hasilPenyakit->penanganan }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        @if ($hasilKedua)
            @php
                $persentaseKedua = (float) ($hasilKedua['persentase'] ?? 0);
            @endphp
            <section class="mt-4 flex items-center justify-between gap-5 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-900 sm:p-6">
                <div class="min-w-0">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-slate-500 dark:text-slate-400">
                        Kemungkinan Kedua
                    </p>
                    <h3 class="mt-1 text-xl font-extrabold text-slate-950 dark:text-white sm:text-2xl">
                        {{ $hasilKedua['nama_penyakit'] }}
                    </h3>
                    @if ($hasilPenyakitKedua)
                        <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-600 dark:text-slate-300">
                            {{ $hasilPenyakitKedua->deskripsi }}
                        </p>
                    @endif
                </div>

                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full border-[7px] border-blue-100 bg-blue-50 dark:border-slate-700 dark:bg-slate-800">
                    <span class="text-lg font-black text-blue-700 dark:text-blue-300">
                        {{ number_format($persentaseKedua, 1) }}%
                    </span>
                </div>
            </section>
        @endif
    @else
        <section class="rounded-[2rem] border border-slate-200 bg-white p-8 text-center shadow-lg dark:border-slate-700 dark:bg-slate-900 sm:p-12">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-blue-100 text-blue-600 dark:bg-blue-950 dark:text-blue-300">
                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                </svg>
            </div>
            <h2 class="mt-5 text-2xl font-black text-slate-950 dark:text-white">Belum ada bukti yang cukup</h2>
            <p class="mx-auto mt-2 max-w-xl text-slate-600 dark:text-slate-300">
                Sistem belum memperoleh jawaban gejala positif yang cukup untuk menentukan kemungkinan kondisi mata.
            </p>
        </section>
    @endif

    <div class="mt-7 grid gap-3 sm:grid-cols-2">
        <button
            type="button"
            @click="activeBody = 'konsultasi'"
            class="flex min-h-14 items-center justify-center rounded-full bg-[#60A5FA] px-6 text-lg font-extrabold text-slate-950 shadow-md transition hover:bg-blue-500 active:scale-[0.99] dark:text-slate-950"
        >
            Konsultasi Kembali
        </button>

        <a
            href="{{ route('index') }}"
            class="flex min-h-14 items-center justify-center rounded-full border border-slate-300 bg-white px-6 text-lg font-extrabold text-slate-800 shadow-sm transition hover:border-blue-400 hover:text-blue-700 active:scale-[0.99] dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100"
        >
            Kembali ke Beranda
        </a>
    </div>

    <p class="mx-auto mt-5 max-w-2xl text-center text-sm leading-6 text-slate-500 dark:text-slate-400">
        Hasil ini merupakan estimasi berdasarkan basis pengetahuan sistem dan bukan diagnosis medis definitif.
        Untuk kepastian, konsultasikan dengan tenaga medis profesional.
    </p>
</main>
