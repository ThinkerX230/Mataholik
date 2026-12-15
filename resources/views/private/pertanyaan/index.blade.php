<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pertanyaan | MATAHOLIC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-slate-100 flex flex-col antialiased">

    <x-private-header />

    <div class="flex flex-col lg:flex-row flex-1">
        <x-private-sidebar />

        <main class="flex-1 p-5 sm:p-8">
            <div class="max-w-7xl mx-auto">

                {{-- Header Halaman --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold">
                            Data Pertanyaan
                        </h1>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                            Kelola pertanyaan berdasarkan gejala yang digunakan dalam konsultasi.
                        </p>
                    </div>

                    <a href="{{ route('admin.pertanyaan.create') }}"
                       class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                        + Tambah Pertanyaan
                    </a>
                </div>

                {{-- Notifikasi --}}
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-green-100 text-green-800 border border-green-200 dark:bg-green-900/30 dark:text-green-300 dark:border-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-red-100 text-red-800 border border-red-200 dark:bg-red-900/30 dark:text-red-300 dark:border-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Tabel Data --}}
                <div class="bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden">

                    <div class="p-5 border-b border-slate-200 dark:border-slate-800">
                        <h2 class="font-bold text-lg">Daftar Pertanyaan</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Total {{ $pertanyaan->total() }} data pertanyaan.
                        </p>
                    </div>

                    <div class="max-h-135 overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="sticky top-0 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 uppercase text-xs">
                                <tr>
                                    <th class="px-5 py-4">No.</th>
                                    <th class="px-5 py-4">Kode Pertanyaan</th>
                                    <th class="px-5 py-4">Kode Gejala</th>
                                    <th class="px-5 py-4">Nama Gejala</th>
                                    <th class="px-5 py-4">Teks Pertanyaan</th>
                                    <th class="px-5 py-4">Tingkat</th>
                                    <th class="px-5 py-4">Induk</th>
                                    <th class="px-5 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">

                                @forelse ($pertanyaan as $index => $item)
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">

                                        <td class="px-5 py-4">
                                            {{ $pertanyaan->firstItem() + $index }}
                                        </td>

                                        <td class="px-5 py-4 font-semibold text-blue-600 dark:text-blue-400 whitespace-nowrap">
                                            {{ $item->kode }}
                                        </td>

                                        <td class="px-5 py-4 whitespace-nowrap">
                                            {{ $item->gejala_kode }}
                                        </td>

                                        <td class="px-5 py-4 whitespace-nowrap">
                                            {{ $item->gejala->nama ?? '-' }}
                                        </td>

                                        <td class="px-5 py-4 min-w-64">
                                            {{ $item->teks }}
                                        </td>

                                        <td class="px-5 py-4 whitespace-nowrap">
                                            @if ($item->is_utama)
                                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">Utama</span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">Lanjutan</span>
                                            @endif
                                        </td>

                                        <td class="px-5 py-4 whitespace-nowrap">
                                            {{ $item->induk->pluck('kode')->implode(', ') ?: '-' }}
                                        </td>

                                        <td class="px-5 py-4">
                                            <div class="flex items-center justify-center gap-2">

                                                <a href="{{ route('admin.pertanyaan.edit', $item->kode) }}"
                                                   class="px-3 py-2 rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 dark:bg-blue-900/40 dark:text-blue-300 dark:hover:bg-blue-900/70 transition">
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.pertanyaan.destroy', $item->kode) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus pertanyaan ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="px-3 py-2 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 dark:bg-red-900/40 dark:text-red-300 dark:hover:bg-red-900/70 transition">
                                                        Hapus
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="8" class="px-5 py-12 text-center">
                                            <p class="font-semibold text-slate-600 dark:text-slate-300">
                                                Belum ada data pertanyaan.
                                            </p>
                                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                                Silakan tambahkan pertanyaan terlebih dahulu.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if ($pertanyaan->hasPages())
                        <div class="p-5 border-t border-slate-200 dark:border-slate-800">
                            {{ $pertanyaan->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </main>
    </div>

    <x-private-footer />

</body>
</html>
