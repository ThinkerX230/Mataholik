<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Aturan CF Pakar | MATAHOLIC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-slate-100 flex flex-col antialiased">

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

                {{-- Form --}}
                <div class="bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-5 sm:p-8">

                    <form action="{{ route('admin.cf-pakar.store') }}" method="POST" class="max-h-160 overflow-x-auto">
                        @csrf

                        <div class="space-y-6">

                            {{-- Penyakit --}}
                            <div>
                                <label for="penyakit_kode" class="block text-sm font-semibold mb-2">
                                    Penyakit
                                </label>

                                <select
                                    id="penyakit_kode"
                                    name="penyakit_kode"
                                    required
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('penyakit_kode') border-red-500 @enderror"
                                >
                                    <option value="">-- Pilih Penyakit --</option>

                                    @foreach ($penyakit as $item)
                                        <option
                                            value="{{ $item->kode }}"
                                            {{ old('penyakit_kode') == $item->kode ? 'selected' : '' }}
                                        >
                                            {{ $item->kode }} - {{ $item->nama }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('penyakit_kode')
                                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Gejala --}}
                            <div>
                                <label for="gejala_kode" class="block text-sm font-semibold mb-2">
                                    Gejala
                                </label>

                                <select
                                    id="gejala_kode"
                                    name="gejala_kode"
                                    required
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('gejala_kode') border-red-500 @enderror"
                                >
                                    <option value="">-- Pilih Gejala --</option>

                                    @foreach ($gejala as $item)
                                        <option
                                            value="{{ $item->kode }}"
                                            {{ old('gejala_kode') == $item->kode ? 'selected' : '' }}
                                        >
                                            {{ $item->kode }} - {{ $item->nama }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('gejala_kode')
                                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                                @enderror

                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                                    Kombinasi penyakit dan gejala yang sama tidak dapat ditambahkan lebih dari satu kali.
                                </p>
                            </div>

                            {{-- CF Pakar --}}
                            <div>
                                <label for="cf" class="block text-sm font-semibold mb-2">
                                    Nilai CF Pakar
                                </label>

                                <input
                                    type="number"
                                    id="cf"
                                    name="cf"
                                    value="{{ old('cf') }}"
                                    min="-1"
                                    max="1"
                                    step="0.0001"
                                    required
                                    placeholder="Contoh: 0.8000"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('cf') border-red-500 @enderror"
                                >

                                @error('cf')
                                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                                @enderror

                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                                    Masukkan nilai antara -1 sampai 1 (nilai negatif = gejala menolak penyakit) dengan maksimal empat angka desimal.
                                </p>
                            </div>

                        </div>

                        {{-- Informasi --}}
                        <div class="mt-6 p-4 rounded-xl bg-blue-50 border border-blue-200 dark:bg-blue-950/30 dark:border-blue-900">
                            <p class="text-sm text-blue-900 dark:text-blue-300">
                                <strong>Catatan:</strong> Nilai CF Pakar merupakan bobot keyakinan terhadap hubungan gejala dengan penyakit. Pastikan nilai yang dimasukkan sesuai dengan basis pengetahuan yang digunakan.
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

</body>
</html>
