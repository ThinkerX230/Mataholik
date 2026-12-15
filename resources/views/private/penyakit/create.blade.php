<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }"
    x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))"
    :class="{ 'dark': darkMode }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penyakit | MATAHOLIC</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-slate-100 flex flex-col antialiased">

    <x-private-header />

    <div class="flex flex-col lg:flex-row flex-1">

        <x-private-sidebar />

        <main class="flex-1 w-full max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            <div class="mb-8">

                <a href="{{ route('admin.penyakit.index') }}"
                    class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                    ← Kembali ke Data Penyakit
                </a>

                <h1 class="text-2xl font-bold text-slate-900 dark:text-white mt-4">
                    Tambah Penyakit
                </h1>

                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Masukkan informasi penyakit mata yang akan ditambahkan.
                </p>

            </div>

            <form action="{{ route('admin.penyakit.store') }}" method="POST"
                class="max-h-160 overflow-x-auto bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-6 space-y-6">

                @csrf

                {{-- Kode Penyakit --}}
                <div>
                    <label for="kode" class="block text-sm font-semibold mb-2">
                        Kode Penyakit
                    </label>

                    <input type="text" id="kode" name="kode"
                        value="{{ old('kode') }}"
                        placeholder="Contoh: P01"
                        maxlength="20"
                        required
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:ring-2 focus:ring-blue-500 outline-none">

                    @error('kode')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama Penyakit --}}
                <div>
                    <label for="nama" class="block text-sm font-semibold mb-2">
                        Nama Penyakit
                    </label>

                    <input type="text" id="nama" name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama penyakit"
                        maxlength="100"
                        required
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:ring-2 focus:ring-blue-500 outline-none">

                    @error('nama')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Bagian Mata --}}
                <div>
                    <label for="bagian" class="block text-sm font-semibold mb-2">
                        Bagian Mata
                    </label>

                    <input type="text" id="bagian" name="bagian"
                        value="{{ old('bagian') }}"
                        placeholder="Contoh: Retina, Kornea, Lensa"
                        maxlength="100"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:ring-2 focus:ring-blue-500 outline-none">

                    @error('bagian')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="deskripsi" class="block text-sm font-semibold mb-2">
                        Deskripsi
                    </label>

                    <textarea id="deskripsi" name="deskripsi" rows="4"
                        placeholder="Masukkan deskripsi penyakit"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:ring-2 focus:ring-blue-500 outline-none">{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Penyebab --}}
                <div>
                    <label for="penyebab" class="block text-sm font-semibold mb-2">
                        Penyebab
                    </label>

                    <textarea id="penyebab" name="penyebab" rows="4"
                        placeholder="Masukkan penyebab penyakit"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:ring-2 focus:ring-blue-500 outline-none">{{ old('penyebab') }}</textarea>

                    @error('penyebab')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Penanganan --}}
                <div>
                    <label for="penanganan" class="block text-sm font-semibold mb-2">
                        Penanganan
                    </label>

                    <textarea id="penanganan" name="penanganan" rows="4"
                        placeholder="Masukkan informasi penanganan"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:ring-2 focus:ring-blue-500 outline-none">{{ old('penanganan') }}</textarea>

                    @error('penanganan')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status Darurat --}}
                <div class="p-4 rounded-xl bg-slate-100 dark:bg-slate-800/70">

                    <label class="flex items-center gap-3 cursor-pointer">

                        <input type="checkbox" name="darurat" value="1"
                            @checked(old('darurat'))
                            class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">

                        <span class="text-sm font-semibold">
                            Penyakit termasuk kondisi darurat
                        </span>

                    </label>

                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                        Aktifkan apabila penyakit memerlukan perhatian medis segera.
                    </p>

                </div>

                {{-- Tombol --}}
                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-800">

                    <a href="{{ route('admin.penyakit.index') }}"
                        class="px-5 py-3 rounded-xl border border-slate-300 dark:border-slate-700 text-center text-sm font-semibold hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                        Simpan Penyakit
                    </button>

                </div>

            </form>

        </main>

    </div>

    <x-private-footer />

</body>
</html>
