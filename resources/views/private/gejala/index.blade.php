<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Gejala | MATAHOLIC</title>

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
                        Data Gejala
                    </h1>

                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                        Kelola informasi gejala penyakit mata pada sistem pakar.
                    </p>
                </div>

                <a href="{{ route('admin.gejala.create') }}"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold transition">

                    <span class="text-lg leading-none">+</span>
                    Tambah Gejala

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

            {{-- Tabel Data Gejala --}}
            <div class="bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden">

                <div class="p-5 border-b border-slate-200 dark:border-slate-800">

                    <h2 class="font-semibold text-slate-900 dark:text-white">
                        Daftar Gejala
                    </h2>

                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                        Total {{ $gejalaList->count() }} data gejala.
                    </p>

                </div>

                <div class="max-h-160 overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="sticky top-0 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 uppercase text-xs">

                            <tr>
                                <th class="px-6 py-4">Kode</th>
                                <th class="px-6 py-4">Nama Gejala</th>
                                <th class="px-6 py-4">Deskripsi</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>

                        </thead>

                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">

                            @forelse ($gejalaList as $gejala)

                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">

                                    <td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400 whitespace-nowrap">
                                        {{ $gejala->kode }}
                                    </td>

                                    <td class="px-6 py-4 font-medium text-slate-900 dark:text-white min-w-48">
                                        {{ $gejala->nama }}
                                    </td>

                                    <td class="px-6 py-4 text-slate-600 dark:text-slate-300 min-w-64">
                                        {{ $gejala->deskripsi ?: '-' }}
                                    </td>

                                    <td class="px-6 py-4">

                                        <div class="flex items-center justify-center gap-2">

                                            <a href="{{ route('admin.gejala.edit', $gejala->kode) }}"
                                                class="px-3 py-2 rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 dark:bg-blue-950/50 dark:text-blue-300 dark:hover:bg-blue-900 transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.gejala.destroy', $gejala->kode) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus gejala ini?')">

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
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400">
                                        Belum ada data gejala.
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
