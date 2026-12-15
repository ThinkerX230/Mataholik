<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pertanyaan | MATAHOLIC</title>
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
                    <a href="{{ route('admin.pertanyaan.index') }}"
                       class="inline-flex items-center text-sm text-blue-600 dark:text-blue-400 hover:underline mb-4">
                        ← Kembali ke Data Pertanyaan
                    </a>

                    <h1 class="text-2xl sm:text-3xl font-bold">
                        Tambah Pertanyaan
                    </h1>

                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                        Tambahkan pertanyaan baru berdasarkan gejala yang tersedia.
                    </p>
                </div>

                {{-- Form --}}
                <div class="bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-5 sm:p-8">

                    <form action="{{ route('admin.pertanyaan.store') }}" method="POST" class="max-h-160 overflow-x-auto">
                        @csrf

                        <div class="space-y-6">

                            {{-- Kode Pertanyaan --}}
                            <div>
                                <label for="kode" class="block text-sm font-semibold mb-2">
                                    Kode Pertanyaan
                                </label>

                                <input
                                    type="text"
                                    id="kode"
                                    name="kode"
                                    value="{{ old('kode') }}"
                                    placeholder="Contoh: T01"
                                    maxlength="20"
                                    required
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kode') border-red-500 @enderror"
                                >

                                @error('kode')
                                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                                @enderror

                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                                    Masukkan kode unik untuk setiap pertanyaan.
                                </p>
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

                                    @forelse ($gejala as $item)
                                        <option
                                            value="{{ $item->kode }}"
                                            {{ old('gejala_kode') == $item->kode ? 'selected' : '' }}
                                        >
                                            {{ $item->kode }} - {{ $item->nama }}
                                        </option>
                                    @empty
                                        <option value="" disabled>
                                            Tidak ada gejala yang tersedia.
                                        </option>
                                    @endforelse
                                </select>

                                @error('gejala_kode')
                                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                                @enderror

                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                                    Setiap gejala hanya dapat memiliki satu pertanyaan.
                                </p>
                            </div>

                            {{-- Teks Pertanyaan --}}
                            <div>
                                <label for="teks" class="block text-sm font-semibold mb-2">
                                    Teks Pertanyaan
                                </label>

                                <textarea
                                    id="teks"
                                    name="teks"
                                    rows="4"
                                    required
                                    placeholder="Masukkan teks pertanyaan untuk gejala yang dipilih..."
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('teks') border-red-500 @enderror"
                                >{{ old('teks') }}</textarea>

                                @error('teks')
                                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                                @enderror
                            </div>


                            {{-- Pertanyaan Utama --}}
                            <div>
                                <label class="inline-flex items-center gap-3 cursor-pointer">
                                    <input type="hidden" name="is_utama" value="0">
                                    <input
                                        type="checkbox"
                                        name="is_utama"
                                        value="1"
                                        {{ old('is_utama') ? 'checked' : '' }}
                                        class="w-5 h-5 rounded border-slate-300 dark:border-slate-700"
                                    >
                                    <span class="text-sm font-semibold">Pertanyaan utama (akar pohon keputusan)</span>
                                </label>

                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                                    Pertanyaan utama selalu ditampilkan di awal konsultasi.
                                    Jika tidak dicentang, pertanyaan hanya muncul sebagai pertanyaan lanjutan.
                                </p>
                            </div>

                            {{-- Pertanyaan Induk --}}
                            <div>
                                <label for="induk" class="block text-sm font-semibold mb-2">
                                    Muncul setelah pertanyaan (induk)
                                </label>

                                <select
                                    id="induk"
                                    name="induk[]"
                                    multiple
                                    size="6"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('induk') border-red-500 @enderror @error('induk.*') border-red-500 @enderror"
                                >
                                    @foreach ($calonInduk as $item)
                                        <option
                                            value="{{ $item->gejala_kode }}"
                                            {{ in_array($item->gejala_kode, old('induk', [])) ? 'selected' : '' }}
                                        >
                                            {{ $item->gejala_kode }} - {{ $item->gejala->nama ?? '' }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('induk')
                                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                                @enderror
                                @error('induk.*')
                                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                                @enderror

                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                                    Pertanyaan lanjutan ditampilkan bila salah satu induk dijawab dengan bobot
                                    &ge; 0.4. Tahan Ctrl/Cmd untuk memilih lebih dari satu. Kosongkan untuk pertanyaan utama.
                                </p>
                            </div>

                        </div>

                        {{-- Tombol --}}
                        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 mt-8 pt-6 border-t border-slate-200 dark:border-slate-800">

                            <a href="{{ route('admin.pertanyaan.index') }}"
                               class="px-5 py-3 rounded-xl border border-slate-300 dark:border-slate-700 text-center text-sm font-semibold hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                                Batal
                            </a>

                            <button
                                type="submit"
                                @disabled($gejala->isEmpty())
                                class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                Simpan Pertanyaan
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
