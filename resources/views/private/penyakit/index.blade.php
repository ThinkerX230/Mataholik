<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }"
    x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))"
    :class="{ 'dark': darkMode }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penyakit | MATAHOLIC</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-slate-100 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">

    <x-private-header />

    <div class="flex flex-col lg:flex-row flex-1">

        <x-private-sidebar />

        <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            {{-- Judul Halaman --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                        Data Penyakit
                    </h1>

                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                        Kelola informasi penyakit mata pada sistem pakar.
                    </p>
                </div>

                <a href="{{ route('admin.penyakit.create') }}"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold transition">

                    <span class="text-lg leading-none">+</span>
                    Tambah Penyakit

                </a>

            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-100 text-green-800 dark:bg-green-950/50 dark:text-green-300 border border-green-200 dark:border-green-900">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-100 text-red-800 dark:bg-red-950/50 dark:text-red-300 border border-red-200 dark:border-red-900">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Tabel Data Penyakit --}}
            <div class="bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden">

                <div class="p-5 border-b border-slate-200 dark:border-slate-800">

                    <h2 class="font-semibold text-slate-900 dark:text-white">
                        Daftar Penyakit
                    </h2>

                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                        Total {{ $penyakitList->count() }} data penyakit.
                    </p>

                </div>

                <div class="max-h-160 overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="sticky top-0 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 uppercase text-xs">

                            <tr>
                                <th class="px-6 py-4">Kode</th>
                                <th class="px-6 py-4">Nama Penyakit</th>
                                <th class="px-6 py-4">Bagian</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>

                        </thead>

                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">

                            @forelse ($penyakitList as $penyakit)

                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">

                                    <td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">
                                        {{ $penyakit->kode }}
                                    </td>

                                    <td class="px-6 py-4 font-medium text-slate-900 dark:text-white">
                                        {{ $penyakit->nama }}
                                    </td>

                                    <td class="px-6 py-4 text-slate-600 dark:text-slate-300">
                                        {{ $penyakit->bagian ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4">

                                        @if ($penyakit->darurat)
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700 dark:bg-red-950/50 dark:text-red-300">
                                                Darurat
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700 dark:bg-green-950/50 dark:text-green-300">
                                                Tidak Darurat
                                            </span>
                                        @endif

                                    </td>

                                    <td class="px-6 py-4">

                                        <div class="flex items-center justify-center gap-2">

                                            <a href="{{ route('admin.penyakit.edit', $penyakit->kode) }}"
                                                class="px-3 py-2 rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 dark:bg-blue-950/50 dark:text-blue-300 dark:hover:bg-blue-900 transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.penyakit.destroy', $penyakit->kode) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus penyakit ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="px-3 py-2 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 dark:bg-red-950/50 dark:text-red-300 dark:hover:bg-red-900 transition">
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400">
                                        Belum ada data penyakit.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </main>

    </div>

    <x-private-footer />

</body>
</html>
