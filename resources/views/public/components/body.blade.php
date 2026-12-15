@props(['totalGejala' => 0, 'totalPenyakit' => 0])

<main class="max-w-6xl w-full mx-auto px-4 sm:px-8 py-8 lg:py-12 flex-1 flex flex-col justify-center">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <section class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-blue-100 dark:bg-blue-950 text-blue-800 dark:text-blue-200 text-xs font-semibold">
                <span>Metode Certainty Factor (CF)</span>
                <span>•</span>
                <span>Sistem Pakar Mata</span>
            </div>

            <div class="space-y-3">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-[#1b1b18] dark:text-white leading-tight">
                    Kenali Kesehatan Matamu
                </h1>
                <p class="text-base sm:text-xl text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
                    Identifikasi kemungkinan penyakit mata beserta tingkat keyakinan (Certainty Factor) berdasarkan gejala yang kamu alami.
                </p>
            </div>

            <div class="rounded-2xl bg-slate-100/90 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 p-5 space-y-2">
                <h2 class="text-lg font-bold text-[#1b1b18] dark:text-white">
                    Pernyataan Penggunaan
                </h2>
                <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                    Sistem Pakar Penyakit Mata ini dibuat semata-mata untuk memenuhi keperluan tugas akademik. Seluruh konten, gambar, dan aset yang digunakan dalam sistem ini hanya dipersembahkan bagi kepentingan pembelajaran dan pengembangan tugas, serta tidak ditujukan untuk konsumsi publik, penggunaan komersial, maupun tujuan di luar kepentingan akademik. Hasil diagnosis tidak menggantikan pemeriksaan oleh dokter.
                </p>
            </div>
        </section>

        <aside class="lg:col-span-5 flex flex-col gap-5">
            <div class="flex items-center justify-center text-center bg-[#A5B4FC] dark:bg-indigo-950/90 text-[#1b1b18] dark:text-indigo-100 border border-indigo-300/70 dark:border-indigo-700 rounded-3xl p-6 shadow-sm">
                <div class="space-y-1">
                    <div class="flex justify-center mb-1">
                        <svg width="26" height="26" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-slate-900 dark:text-indigo-200">
                            <path opacity="0.2" d="M8.625 16.71C5.7975 16.71 4.3875 16.71 3.51 15.8325C2.6325 14.955 2.625 13.5375 2.625 10.71V4.31249C2.625 3.44999 3.33 2.73749 4.2 2.73749H4.53C4.9125 2.73749 5.265 2.95499 5.4375 3.29249C5.58 3.56249 5.835 3.75749 6.1275 3.81749L8.3625 4.29749C8.5125 4.32749 8.5875 4.34999 8.67 4.35749C8.98793 4.40902 9.31207 4.40902 9.63 4.35749L11.52 4.15499C11.9175 4.10999 12.255 3.83249 12.3825 3.44999C12.525 3.02999 12.915 2.74499 13.3575 2.74499H13.77C14.6475 2.74499 15.36 3.45749 15.36 4.33499V10.71C15.36 13.5375 15.36 14.955 14.4825 15.8325C13.605 16.71 12.195 16.71 9.36 16.71H8.625Z" fill="currentColor"/>
                            <path d="M13.05 2.745C13.6666 2.745 14.258 2.98995 14.694 3.42597C15.13 3.86199 15.375 4.45337 15.375 5.07V10.71C15.375 13.5375 15.375 14.955 14.49 15.8325C13.6125 16.71 12.2025 16.71 9.3675 16.71H8.6325C5.7975 16.71 4.3875 16.71 3.51 15.8325C2.6325 14.955 2.625 13.5375 2.625 10.71V5.205C2.62893 4.55378 2.88938 3.93035 3.34987 3.46986C3.81035 3.00937 4.43378 2.74893 5.085 2.745" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M12.5026 7.16998H8.76756M12.5026 10.3725H8.76756M12.5026 13.575H8.76756M12.5026 2.74498C12.5026 1.94248 11.8501 1.28998 11.0476 1.28998H6.95256C6.15006 1.28998 5.49756 1.94248 5.49756 2.74498C5.49756 3.53998 6.15006 4.19248 6.95256 4.19248H11.0476C11.8501 4.19248 12.5026 3.53998 12.5026 2.74498Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="text-3xl font-extrabold">{{ $totalGejala }}</div>
                    <div class="text-base sm:text-lg font-semibold">Daftar Gejala</div>
                </div>
            </div>

            <div class="flex items-center justify-center text-center bg-[#A5B4FC] dark:bg-indigo-950/90 text-[#1b1b18] dark:text-indigo-100 border border-indigo-300/70 dark:border-indigo-700 rounded-3xl p-6 shadow-sm">
                <div class="space-y-1">
                    <div class="flex justify-center mb-1">
                        <svg width="26" height="26" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-slate-900 dark:text-indigo-200">
                            <path d="M5.3125 3.46051C3.8305 3.46051 2.625 4.66601 2.625 6.14801C2.625 7.63001 3.8305 8.83551 5.3125 8.83551C6.7945 8.83551 8 7.63001 8 6.14801C8 4.66601 6.7945 3.46051 5.3125 3.46051ZM5.3125 8.46051C4.03725 8.46051 3 7.42326 3 6.14801C3 4.87276 4.03725 3.83551 5.3125 3.83551C6.5875 3.83551 7.625 4.87276 7.625 6.14801C7.625 7.42326 6.5875 8.46051 5.3125 8.46051Z" fill="currentColor"/>
                            <path d="M5.3125 7.27301C5.93382 7.27301 6.4375 6.76933 6.4375 6.14801C6.4375 5.52669 5.93382 5.02301 5.3125 5.02301C4.69118 5.02301 4.1875 5.52669 4.1875 6.14801C4.1875 6.76933 4.69118 7.27301 5.3125 7.27301Z" fill="currentColor"/>
                            <path d="M10.8749 5.75C10.1731 5.75 9.47165 6.26125 9.00565 7.28325C8.95915 7.38625 9.1994 7.57175 9.31965 7.47075C9.7714 7.09075 10.3109 6.93925 10.8749 6.93925C11.4384 6.93925 11.9779 7.09075 12.4301 7.47075C12.5499 7.57175 12.7899 7.38625 12.7441 7.28325C12.2781 6.26125 11.5766 5.75 10.8749 5.75Z" fill="currentColor"/>
                            <path d="M8 0.5C3.85775 0.5 0.5 3.858 0.5 8C0.5 12.142 3.85775 15.5 8 15.5C12.142 15.5 15.5 12.142 15.5 8C15.5 3.858 12.142 0.5 8 0.5ZM8.0005 15C6.62025 14.999 5.5005 13.9005 5.5005 11.711V10.7122C5.5005 10.5795 5.52875 10.5 5.706 10.5H7.625L8.0005 13.9473L8.375 10.5H10.295C10.472 10.5 10.5005 10.5792 10.5005 10.7122V11.711C10.5005 13.9005 9.38075 14.999 8.0005 15ZM10.122 14.536C10.5337 14.0623 10.8423 13.3928 10.954 12.4853C11.8025 11.7585 12.2507 10.74 12.2507 9.75025C12.2507 9.627 12.1528 9.50025 11.9695 9.50025H4.03125C3.848 9.5 3.75 9.62675 3.75 9.75C3.75 10.7393 4.198 11.7572 5.04575 12.4843C5.15725 13.3938 5.46825 14.0625 5.88125 14.537C3.1245 13.641 1.125 11.0513 1.125 8C1.125 4.209 4.209 1.125 8 1.125C11.791 1.125 14.875 4.209 14.875 8C14.875 11.0503 12.877 13.6392 10.122 14.536Z" fill="currentColor"/>
                        </svg>
                    </div>
                    <div class="text-3xl font-extrabold">{{ $totalPenyakit }}</div>
                    <div class="text-base sm:text-lg font-semibold">Jenis Penyakit</div>
                </div>
            </div>
        </aside>
    </div>

    <div class="mt-10 flex justify-center">
        <button
            type="button" @click="activeBody = 'konsultasi'"
            class="inline-flex items-center justify-center rounded-full bg-[#60A5FA] hover:bg-blue-500 active:scale-[0.99] text-[#1b1b18] dark:text-slate-950 font-bold text-xl sm:text-2xl lg:text-3xl px-8 sm:px-10 py-3.5 sm:py-4 border border-blue-500/40 dark:border-white/30 shadow-md transition cursor-pointer"
        >
            Ayo Konsultasi Sekarang
        </button>
    </div>
</main>
