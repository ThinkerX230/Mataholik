<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Gejala | MATAHOLIC</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-slate-100 flex flex-col antialiased">

    <x-private-header />

    <div class="flex flex-col lg:flex-row flex-1">

        <x-private-sidebar />

        <main class="flex-1 w-full max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            <div class="mb-8">

                <a href="{{ route('admin.gejala.index') }}"
                    class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                    ← Kembali ke Data Gejala
                </a>

                <h1 class="text-2xl font-bold text-slate-900 dark:text-white mt-4">
                    Edit Gejala
                </h1>

                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Perbarui informasi gejala penyakit mata.
                </p>

            </div>

            {{-- Notifikasi --}}
            @if (session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-100 text-red-800 dark:bg-red-950/50 dark:text-red-300 border border-red-200 dark:border-red-900">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-100 text-red-800 dark:bg-red-950/50 dark:text-red-300 border border-red-200 dark:border-red-900">

                    <p class="font-semibold mb-2">
                        Terdapat kesalahan pada input:
                    </p>

                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <form action="{{ route('admin.gejala.update', $gejala->kode) }}" method="POST"
                class="max-h-160 overflow-x-auto bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-6 space-y-6">

                @csrf
                @method('PUT')

                {{-- Kode Gejala --}}
                <div>
                    <label for="kode" class="block text-sm font-semibold mb-2">
                        Kode Gejala
                    </label>

                    <input type="text" id="kode" name="kode"
                        value="{{ old('kode', $gejala->kode) }}"
                        maxlength="20"
                        required
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:ring-2 focus:ring-blue-500 outline-none">

                    @error('kode')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror

                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                        Kode tidak dapat diubah apabila gejala sudah digunakan oleh data lain.
                    </p>
                </div>

                {{-- Nama Gejala --}}
                <div>
                    <label for="nama" class="block text-sm font-semibold mb-2">
                        Nama Gejala
                    </label>

                    <input type="text" id="nama" name="nama"
                        value="{{ old('nama', $gejala->nama) }}"
                        maxlength="100"
                        required
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:ring-2 focus:ring-blue-500 outline-none">

                    @error('nama')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="deskripsi" class="block text-sm font-semibold mb-2">
                        Deskripsi
                    </label>

                    <textarea id="deskripsi" name="deskripsi" rows="5"
                        placeholder="Masukkan deskripsi gejala (opsional)"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:ring-2 focus:ring-blue-500 outline-none">{{ old('deskripsi', $gejala->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-800">

                    <a href="{{ route('admin.gejala.index') }}"
                        class="px-5 py-3 rounded-xl border border-slate-300 dark:border-slate-700 text-center text-sm font-semibold hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </main>

    </div>

    <x-private-footer />

</body>
</html>
