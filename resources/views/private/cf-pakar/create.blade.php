<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Aturan CF Pakar | MATAHOLIC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-slate-100 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">

    <x-private-header />

    <div class="flex flex-col lg:flex-row flex-1">
        <x-private-sidebar />

        <main class="flex-1 p-5 sm:p-8">
            <div class="max-w-4xl mx-auto">

                {{-- Header Halaman --}}
                <div class="mb-8">
                    <a href="{{ route('admin.cf-pakar.index') }}"
                       class="inline-flex items-center text-sm text-blue-600 dark:text-blue-400 hover:underline mb-4">
                        ← Kembali ke Basis Aturan
                    </a>

                    <h1 class="text-2xl sm:text-3xl font-bold">
                        Tambah Aturan CF Pakar
                    </h1>

                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                        Tambahkan hubungan penyakit dan gejala beserta nilai keyakinan pakar.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800 dark:border-red-900 dark:bg-red-950/30 dark:text-red-300" role="alert">
                        <p class="font-semibold">Periksa kembali data yang dimasukkan:</p>
                        <ul class="mt-2 list-inside list-disc space-y-1 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form --}}
                <div class="bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-5 sm:p-8">

                    <form action="{{ route('admin.cf-pakar.store') }}" method="POST">
                        @csrf

                        <div>
                            <fieldset>
                                <legend class="mb-2 block text-sm font-semibold">Pilih Penyakit</legend>
                                <p class="mb-4 text-xs text-slate-500 dark:text-slate-400">
                                    Pilih satu atau beberapa penyakit. Setiap penyakit dapat memiliki beberapa gejala dengan nilai CF masing-masing.
                                </p>

                                @php($penyakitTerpilih = old('penyakit_kode', []))
                                <div class="grid gap-3 sm:grid-cols-2">
                                    @foreach ($penyakit as $item)
                                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-blue-400 hover:bg-blue-50/50 dark:border-slate-700 dark:hover:border-blue-700 dark:hover:bg-slate-800">
                                            <input
                                                type="checkbox"
                                                name="penyakit_kode[]"
                                                value="{{ $item->kode }}"
                                                data-disease-code="{{ $item->kode }}"
                                                data-disease-label="{{ $item->kode }} - {{ $item->nama }}"
                                                @checked(in_array($item->kode, $penyakitTerpilih, true))
                                                class="mt-1 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                            >
                                            <span>
                                                <span class="block text-sm font-semibold">{{ $item->kode }}</span>
                                                <span class="text-sm text-slate-600 dark:text-slate-300">{{ $item->nama }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        </div>

                        <div id="disease-groups" class="mt-6 space-y-6"></div>
                        <p id="empty-diseases" class="mt-6 rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                            Pilih penyakit di atas untuk mulai menambahkan gejala dan nilai CF Pakar.
                        </p>

                        <template id="disease-template">
                            <section class="rounded-xl border border-slate-200 dark:border-slate-700" data-disease-group>
                                <header class="flex flex-col gap-3 border-b border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-800/60 sm:flex-row sm:items-center sm:justify-between">
                                    <h2 class="font-bold" data-disease-title></h2>
                                    <button type="button" data-add-rule class="text-left text-sm font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400">
                                        + Tambah Gejala
                                    </button>
                                </header>
                                <div class="space-y-4 p-4" data-rule-list></div>
                            </section>
                        </template>

                        <template id="rule-template">
                            <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-700" data-rule-row>
                                <div class="grid gap-4 lg:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold">Gejala</label>
                                        <select data-field="gejala_kode" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800">
                                            <option value="">-- Pilih Gejala --</option>
                                            @foreach ($gejala as $item)
                                                <option value="{{ $item->kode }}">{{ $item->kode }} - {{ $item->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold">Nilai CF Pakar</label>
                                        <input type="number" data-field="cf" min="-1" max="1" step="0.0001" required placeholder="Contoh: 0.8" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800">
                                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                            Nilai harus antara -1 sampai 1, maksimal empat angka desimal.
                                        </p>
                                    </div>
                                </div>
                                <div class="mt-4" data-suggestions aria-live="polite">
                                    <p class="text-xs text-slate-500 dark:text-slate-400" data-suggestion-message>
                                        Pilih gejala untuk melihat nilai CF yang pernah digunakan pada penyakit lain.
                                    </p>
                                    <div class="mt-2 flex flex-wrap gap-2" data-suggestion-list></div>
                                </div>
                                <div class="mt-4 flex justify-end">
                                    <button type="button" data-remove-rule class="text-sm font-semibold text-red-600 hover:text-red-700 dark:text-red-400">
                                        Hapus gejala
                                    </button>
                                </div>
                            </div>
                        </template>

                        {{-- Informasi --}}
                        <div class="mt-6 rounded-xl border border-blue-200 bg-blue-50 p-4 dark:border-blue-900 dark:bg-blue-950/30">
                            <p class="text-sm text-blue-900 dark:text-blue-300">
                                <strong>Catatan:</strong> Pilih salah satu nilai CF yang pernah digunakan sebagai saran, atau masukkan nilai sendiri. Menggunakan saran tidak mengubah nilai CF pada penyakit lain.
                            </p>
                        </div>

                        {{-- Tombol --}}
                        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 mt-8 pt-6 border-t border-slate-200 dark:border-slate-800">

                            <a href="{{ route('admin.cf-pakar.index') }}"
                               class="px-5 py-3 rounded-xl border border-slate-300 dark:border-slate-700 text-center text-sm font-semibold hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                                Batal
                            </a>

                            <button
                                type="submit"
                                class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition"
                            >
                                Simpan Aturan
                            </button>

                        </div>

                    </form>
                </div>

            </div>
        </main>
    </div>

    <x-private-footer />

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const cfSebelumnya = @json($nilaiCfSebelumnya);
            const aturanLama = @json(old('aturan', []));
            const kelompokPenyakit = document.getElementById('disease-groups');
            const kondisiKosong = document.getElementById('empty-diseases');
            const diseaseTemplate = document.getElementById('disease-template');
            const ruleTemplate = document.getElementById('rule-template');
            const checkboxes = document.querySelectorAll('[data-disease-code]');

            const perbaruiSaran = (baris) => {
                const kodePenyakit = baris.closest('[data-disease-group]').dataset.diseaseCode;
                const kodeGejala = baris.querySelector('[data-field="gejala_kode"]').value;
                const pesan = baris.querySelector('[data-suggestion-message]');
                const daftarSaran = baris.querySelector('[data-suggestion-list]');
                daftarSaran.replaceChildren();

                if (!kodeGejala) {
                    pesan.textContent = 'Pilih gejala untuk melihat nilai CF yang pernah digunakan pada penyakit lain.';
                    return;
                }

                const saran = (cfSebelumnya[kodeGejala] || [])
                    .filter((item) => item.penyakit_kode !== kodePenyakit);

                if (saran.length === 0) {
                    pesan.textContent = 'Belum ada nilai CF untuk gejala ini pada penyakit lain. Anda dapat mengisi nilai secara mandiri.';
                    return;
                }

                pesan.textContent = 'Pilih nilai sebelumnya untuk menggunakannya, atau masukkan nilai CF sendiri:';

                saran.forEach((item) => {
                    const tombol = document.createElement('button');
                    tombol.type = 'button';
                    tombol.dataset.cfSuggestion = '';
                    tombol.dataset.cfValue = item.cf;
                    tombol.className = 'rounded-full border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-800 hover:bg-blue-100 dark:border-blue-800 dark:bg-blue-950/40 dark:text-blue-200 dark:hover:bg-blue-900/60';
                    tombol.textContent = `${item.cf} · ${item.penyakit_kode} ${item.penyakit_nama}`;
                    daftarSaran.append(tombol);
                });
            };

            const tambahBaris = (kelompok, nilai = {}) => {
                const baris = ruleTemplate.content.firstElementChild.cloneNode(true);
                const kodePenyakit = kelompok.dataset.diseaseCode;
                const index = Number(kelompok.dataset.nextIndex);

                kelompok.dataset.nextIndex = String(index + 1);
                baris.querySelector('[data-field="gejala_kode"]').name = `aturan[${kodePenyakit}][${index}][gejala_kode]`;
                baris.querySelector('[data-field="cf"]').name = `aturan[${kodePenyakit}][${index}][cf]`;
                baris.querySelector('[data-field="gejala_kode"]').value = nilai.gejala_kode || '';
                baris.querySelector('[data-field="cf"]').value = nilai.cf ?? '';
                kelompok.querySelector('[data-rule-list]').append(baris);
                perbaruiSaran(baris);
                perbaruiTombolHapus(kelompok);
            };

            const perbaruiTombolHapus = (kelompok) => {
                const baris = kelompok.querySelectorAll('[data-rule-row]');
                baris.forEach((item) => {
                    item.querySelector('[data-remove-rule]').hidden = baris.length === 1;
                });
            };

            const buatKelompok = (checkbox) => {
                const kelompok = diseaseTemplate.content.firstElementChild.cloneNode(true);
                const kodePenyakit = checkbox.dataset.diseaseCode;
                const aturan = Array.isArray(aturanLama[kodePenyakit])
                    ? aturanLama[kodePenyakit]
                    : [];

                kelompok.dataset.diseaseCode = kodePenyakit;
                kelompok.dataset.nextIndex = '0';
                kelompok.querySelector('[data-disease-title]').textContent = checkbox.dataset.diseaseLabel;
                kelompokPenyakit.append(kelompok);

                if (aturan.length > 0) {
                    aturan.forEach((nilai) => tambahBaris(kelompok, nilai));
                    delete aturanLama[kodePenyakit];
                } else {
                    tambahBaris(kelompok);
                }

                return kelompok;
            };

            const sinkronkanKelompok = () => {
                const terpilih = new Set(
                    Array.from(checkboxes)
                        .filter((checkbox) => checkbox.checked)
                        .map((checkbox) => checkbox.dataset.diseaseCode)
                );

                kelompokPenyakit.querySelectorAll('[data-disease-group]').forEach((kelompok) => {
                    if (!terpilih.has(kelompok.dataset.diseaseCode)) {
                        kelompok.remove();
                    }
                });

                checkboxes.forEach((checkbox) => {
                    if (
                        checkbox.checked
                        && !kelompokPenyakit.querySelector(`[data-disease-code="${checkbox.dataset.diseaseCode}"]`)
                    ) {
                        buatKelompok(checkbox);
                    }
                });

                kondisiKosong.hidden = terpilih.size > 0;
            };

            checkboxes.forEach((checkbox) => checkbox.addEventListener('change', sinkronkanKelompok));

            kelompokPenyakit.addEventListener('change', (event) => {
                if (event.target.matches('[data-field="gejala_kode"]')) {
                    perbaruiSaran(event.target.closest('[data-rule-row]'));
                }
            });

            kelompokPenyakit.addEventListener('click', (event) => {
                const tombolTambah = event.target.closest('[data-add-rule]');
                if (tombolTambah) {
                    tambahBaris(tombolTambah.closest('[data-disease-group]'));
                    return;
                }

                const tombolHapus = event.target.closest('[data-remove-rule]');
                if (tombolHapus) {
                    const kelompok = tombolHapus.closest('[data-disease-group]');
                    tombolHapus.closest('[data-rule-row]').remove();
                    perbaruiTombolHapus(kelompok);
                    return;
                }

                const tombolSaran = event.target.closest('[data-cf-suggestion]');
                if (tombolSaran) {
                    const input = tombolSaran.closest('[data-rule-row]').querySelector('[data-field="cf"]');
                    input.value = tombolSaran.dataset.cfValue;
                    input.focus();
                }
            });

            sinkronkanKelompok();
        });
    </script>

</body>
</html>
