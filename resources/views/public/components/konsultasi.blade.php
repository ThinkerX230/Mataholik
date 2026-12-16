@props(['pertanyaanList' => []])

@php
    $opsiNilai = [
        ['label' => 'Tidak', 'value' => 0],
        ['label' => 'Tidak Yakin', 'value' => 0.2],
        ['label' => 'Cukup Yakin', 'value' => 0.4],
        ['label' => 'Yakin', 'value' => 0.6],
        ['label' => 'Sangat Yakin', 'value' => 0.8],
        ['label' => 'Yakin Sekali', 'value' => 1],
    ];
@endphp

<style>
    @keyframes pertanyaanLanjutanMuncul {
        from { opacity: 0; transform: translateY(-6px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .pertanyaan-lanjutan-muncul { animation: pertanyaanLanjutanMuncul .25s ease-out; }
</style>

<script>
    /**
     * Konsultasi dengan progressive disclosure (pohon keputusan).
     *
     * - Pertanyaan utama (is_utama) selalu tampil.
     * - Pertanyaan lanjutan tampil bila salah satu induknya dijawab >= AMBANG.
     * - Pengguna tidak wajib mengisi semua pertanyaan.
     */
    function konsultasiForm(daftarPertanyaan, kembaliKeBeranda) {
        const AMBANG = 0.4;

        return {
            pertanyaan: daftarPertanyaan,
            jawaban: {},
            sedangMengirim: false,
            modal: { show: false, type: null }, // 'kosong' | 'reset'

            sudahYakin(kode) {
                const nilai = this.jawaban[kode];
                return nilai !== undefined && Number(nilai) >= AMBANG - 1e-9;
            },

            // Kode gejala yang sedang tampil.
            get terlihat() {
                const set = new Set(
                    this.pertanyaan.filter((p) => p.is_utama).map((p) => p.gejala_kode)
                );

                let berubah = true;
                while (berubah) {
                    berubah = false;
                    for (const p of this.pertanyaan) {
                        if (set.has(p.gejala_kode)) continue;
                        if (p.induk.some((k) => set.has(k) && this.sudahYakin(k))) {
                            set.add(p.gejala_kode);
                            berubah = true;
                        }
                    }
                }

                return set;
            },

            // Pertanyaan utama yang menaungi sebuah pertanyaan lanjutan
            // (induk pertama yang sedang aktif), agar tiap pertanyaan tampil sekali.
            akarDari(kode, terlihat, sudah = []) {
                const item = this.pertanyaan.find((p) => p.gejala_kode === kode);
                if (!item) return null;
                if (item.is_utama) return kode;

                const urutan = this.pertanyaan.map((p) => p.gejala_kode);
                const induk = [...item.induk].sort((a, b) => urutan.indexOf(a) - urutan.indexOf(b));

                for (const k of induk) {
                    if (sudah.includes(k) || !terlihat.has(k) || !this.sudahYakin(k)) continue;
                    const akar = this.akarDari(k, terlihat, [...sudah, kode]);
                    if (akar) return akar;
                }

                return null;
            },

            // Pertanyaan utama beserta pertanyaan lanjutannya yang sedang terbuka.
            get grup() {
                const terlihat = this.terlihat;
                const akar = this.pertanyaan.filter((p) => p.is_utama);
                const hasil = akar.map((p) => ({ utama: p, anak: [] }));
                const posisi = {};
                akar.forEach((p, i) => { posisi[p.gejala_kode] = i; });

                this.pertanyaan
                    .filter((p) => !p.is_utama && terlihat.has(p.gejala_kode))
                    .forEach((p) => {
                        const k = this.akarDari(p.gejala_kode, terlihat);
                        if (k !== null && posisi[k] !== undefined) {
                            hasil[posisi[k]].anak.push(p);
                        }
                    });

                return hasil;
            },

            // Seluruh pertanyaan utama (beserta lanjutannya) ditampilkan bergulir ke bawah.
            get grupTampil() {
                return this.grup.map((g, i) => ({ ...g, nomor: i + 1 }));
            },

            // Hanya jawaban pada pertanyaan yang tampil yang dikirim.
            get jawabanKirim() {
                const terlihat = this.terlihat;
                const hasil = {};
                for (const kode of terlihat) {
                    if (this.jawaban[kode] !== undefined) {
                        hasil[kode] = this.jawaban[kode];
                    }
                }
                return hasil;
            },

            get terjawabCount() {
                return Object.keys(this.jawabanKirim).length;
            },

            hapusJawaban(kode) {
                delete this.jawaban[kode];
            },

            tutupModal() {
                this.modal.show = false;
                this.modal.type = null;
            },

            bukaModalReset() {
                if (this.terjawabCount > 0) {
                    this.modal = { show: true, type: 'reset' };
                    return;
                }
                this.konfirmasiReset();
            },

            konfirmasiReset() {
                this.jawaban = {};
                this.tutupModal();
                kembaliKeBeranda('body');
            },

            submitForm() {
                if (this.sedangMengirim) return;

                // Tidak wajib menjawab semua, tetapi minimal satu pertanyaan.
                if (this.terjawabCount === 0) {
                    this.modal = { show: true, type: 'kosong' };
                    return;
                }

                this.sedangMengirim = true;
                this.$refs.form.submit();
            },
        };
    }
</script>

<main
    x-data="konsultasiForm(@js($pertanyaanList), (v) => activeBody = v)"
    class="mx-auto w-full max-w-4xl flex-1 px-4 py-8 sm:px-8 lg:py-12"
>
    <div class="mb-7">
        <span class="inline-flex rounded-full border border-blue-100 bg-white px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-blue-700 shadow-sm dark:border-slate-800 dark:bg-slate-900 dark:text-blue-300">Konsultasi</span>
        <h1 class="mt-4 text-3xl font-black tracking-tight text-slate-950 dark:text-white sm:text-4xl">Ceritakan keluhan matamu</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600 dark:text-slate-400 sm:text-base">Pilih tingkat keyakinan yang paling sesuai. Pertanyaan lanjutan akan muncul sesuai jawabanmu.</p>
    </div>

    <form
        x-ref="form"
        action="{{ route('konsultasi.store') }}"
        method="POST"
    >
        @csrf

        {{-- Hanya jawaban pada pertanyaan yang tampil yang dikirim --}}
        <template x-for="(nilai, kode) in jawabanKirim" :key="kode">
            <input
                type="hidden"
                :name="'answers[' + kode + ']'"
                :value="nilai"
            >
        </template>

        {{-- Baris atas: Kembali ke menu utama & info bagian --}}
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <button
                type="button"
                @click="bukaModalReset()"
                class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 shadow-sm transition hover:border-blue-200 hover:text-blue-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:text-blue-300"
            >
                &larr; Kembali ke Beranda
            </button>
        </div>

        <template x-if="pertanyaan.length > 0">
            <div class="space-y-6">

                {{-- Petunjuk pengisian --}}
                <div class="rounded-2xl border border-blue-100 bg-blue-50/70 p-4 text-sm leading-relaxed text-blue-900 dark:border-blue-900/60 dark:bg-blue-950/30 dark:text-blue-100">
                    Anda <strong>tidak perlu menjawab semua pertanyaan</strong>. Jawab yang sesuai dengan keluhan Anda saja.
                    Bila Anda memilih <strong>Cukup Yakin</strong> atau lebih pada suatu pertanyaan,
                    pertanyaan lanjutan yang berkaitan akan muncul di bawahnya.
                </div>

                {{-- Pertanyaan utama + pertanyaan lanjutan yang terbuka --}}
                <div class="space-y-6">
                    <template x-for="g in grupTampil" :key="g.utama.gejala_kode">
                        <div class="space-y-4">

                            {{-- Pertanyaan utama --}}
                            <div x-data="{ get item() { return g.utama }, get label() { return g.nomor } }">
                                @include('public.components.partials.kartu-pertanyaan')
                            </div>

                            {{-- Pertanyaan lanjutan --}}
                            <template x-if="g.anak.length > 0">
                                <div class="ml-3 space-y-4 border-l-2 border-blue-200 pl-4 dark:border-blue-900 sm:ml-8 sm:pl-6 pertanyaan-lanjutan-muncul">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                                        Pertanyaan lanjutan
                                    </p>

                                    <template x-for="(anak, j) in g.anak" :key="anak.gejala_kode">
                                        <div class="pertanyaan-lanjutan-muncul" x-data="{ get item() { return anak }, get label() { return g.nomor + '.' + (j + 1) } }">
                                            @include('public.components.partials.kartu-pertanyaan')
                                        </div>
                                    </template>
                                </div>
                            </template>

                        </div>
                    </template>
                </div>

                {{-- Tombol proses hasil --}}
                <div class="pt-4 flex justify-center sm:justify-end">
                    <button
                        type="button"
                        @click="submitForm()"
                        :disabled="sedangMengirim"
                        class="w-full sm:w-auto inline-flex items-center justify-center
                               rounded-full bg-[#60A5FA] hover:bg-blue-500 active:scale-[0.99]
                               text-[#1b1b18] dark:text-slate-950
                               font-bold text-lg sm:text-xl px-8 py-3.5
                               border border-blue-500/40 dark:border-white/30 shadow-md transition
                               disabled:opacity-50 disabled:cursor-wait cursor-pointer"
                    >
                        <span x-text="sedangMengirim ? 'Memproses...' : 'Selesai & Proses Hasil'"></span>
                    </button>
                </div>
            </div>
        </template>

        {{-- Jika tidak ada pertanyaan --}}
        <template x-if="pertanyaan.length === 0">
            <div class="text-center rounded-2xl border border-slate-200 dark:border-slate-800 p-8">
                <h2 class="text-2xl font-bold text-slate-800 dark:text-white">
                    Belum Ada Pertanyaan
                </h2>

                <p class="mt-2 text-slate-600 dark:text-slate-300">
                    Pertanyaan konsultasi belum tersedia.
                </p>
            </div>
        </template>
    </form>

    <div
        x-show="modal.show"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-[2px] p-4"
    >
        <div
            @click.outside="tutupModal()"
            @keydown.escape.window="tutupModal()"
            class="max-w-md w-full space-y-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-2xl dark:border-slate-800 dark:bg-slate-900"
        >
            {{-- Mode 1: Belum ada jawaban sama sekali --}}
            <template x-if="modal.type === 'kosong'">
                <div class="space-y-4">
                    <div class="space-y-1.5">
                        <h3 class="text-lg font-bold text-[#1b1b18] dark:text-white">
                            Belum Ada Jawaban
                        </h3>
                        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                            Anda tidak perlu mengisi semua pertanyaan, tetapi jawab
                            minimal satu pertanyaan sebelum memproses hasil.
                        </p>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button
                            type="button"
                            @click="tutupModal()"
                            class="px-5 py-2 rounded-full text-sm font-semibold
                                bg-[#60A5FA] hover:bg-blue-500
                                text-[#1b1b18] dark:text-slate-950 transition cursor-pointer"
                        >
                            Mengerti
                        </button>
                    </div>
                </div>
            </template>

            {{-- Mode 2: Peringatan Kembali ke Beranda (Reset Jawaban) --}}
            <template x-if="modal.type === 'reset'">
                <div class="space-y-4">
                    <div class="space-y-1.5">
                        <h3 class="text-lg font-bold text-[#1b1b18] dark:text-white">
                            Reset Jawaban Konsultasi?
                        </h3>
                        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                            Anda sudah menjawab <strong x-text="terjawabCount"></strong> pertanyaan. Jika kembali ke beranda, semua jawaban yang sudah dipilih akan direset.
                        </p>
                    </div>

                    <div class="flex justify-end gap-2.5 pt-2">
                        <button
                            type="button"
                            @click="tutupModal()"
                            class="px-4 py-2 rounded-full text-sm font-semibold
                                border border-slate-300 dark:border-slate-700
                                text-slate-700 dark:text-slate-200
                                hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="button"
                            @click="konfirmasiReset()"
                            class="px-4 py-2 rounded-full text-sm font-semibold
                                bg-red-600 hover:bg-red-700 text-white transition cursor-pointer"
                        >
                            Ya, Reset &amp; Kembali
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</main>
