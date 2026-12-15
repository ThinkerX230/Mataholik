{{--
    Kartu satu pertanyaan.
    Dipakai di dalam x-data yang menyediakan `item` dan `label`.
--}}
<div class="rounded-2xl bg-slate-100/90 dark:bg-slate-900/80
            border border-slate-200 dark:border-slate-800
            p-5 sm:p-6 shadow-xs space-y-4">
    <div class="flex items-start gap-3.5">
        <span
            class="shrink-0 inline-flex items-center justify-center min-w-9 h-9 px-2 rounded-xl
                   bg-blue-600 text-white font-bold text-sm"
            x-text="label"
        ></span>

        <div class="space-y-1 flex-1">
            <div class="text-xs font-semibold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                Pertanyaan <span x-text="label"></span>
            </div>
            <p
                x-text="item.teks"
                class="text-base sm:text-xl font-semibold text-[#1b1b18] dark:text-white leading-snug"
            ></p>
        </div>

        <button
            type="button"
            x-show="jawaban[item.gejala_kode] !== undefined"
            @click="hapusJawaban(item.gejala_kode)"
            class="shrink-0 text-xs font-semibold text-slate-500 hover:text-red-600 dark:text-slate-400 dark:hover:text-red-400 transition cursor-pointer"
        >
            Kosongkan
        </button>
    </div>

    {{-- 6 pilihan keyakinan --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 sm:gap-3 pt-1">
        @foreach ($opsiNilai as $opsi)
            <label
                class="flex flex-col items-center justify-center text-center gap-1.5
                       cursor-pointer rounded-xl border border-slate-300
                       dark:border-slate-700 bg-white dark:bg-slate-800
                       px-3 py-3 transition hover:border-blue-500"
                :class="jawaban[item.gejala_kode] !== undefined && Number(jawaban[item.gejala_kode]) === {{ $opsi['value'] }}
                    ? 'border-blue-500! bg-blue-50! dark:bg-blue-950! ring-1 ring-blue-500'
                    : ''"
            >
                <input
                    type="radio"
                    :name="'gejala_' + item.gejala_kode"
                    value="{{ $opsi['value'] }}"
                    x-model.number="jawaban[item.gejala_kode]"
                    class="sr-only"
                >

                <span class="text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 leading-tight">
                    {{ $opsi['label'] }}
                </span>
            </label>
        @endforeach
    </div>
</div>
