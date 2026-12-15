<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basis Aturan CF Pakar | MATAHOLIC</title>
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
                            Basis Aturan (CF Pakar)
                        </h1>

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                            Kelola hubungan antara penyakit, gejala, dan nilai keyakinan pakar.
                        </p>
                    </div>

                    <a href="{{ route('admin.cf-pakar.create') }}"
                       class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                        + Tambah Aturan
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

                {{-- Informasi CF --}}
                <div class="mb-6 p-5 rounded-2xl bg-blue-50 border border-blue-200 dark:bg-blue-950/30 dark:border-blue-900">
                    <h2 class="font-bold text-blue-950 dark:text-blue-200">
                        Informasi Certainty Factor Pakar
                    </h2>

                    <p class="text-sm text-blue-900/80 dark:text-blue-300 mt-2">
                        Nilai CF Pakar menunjukkan tingkat keyakinan pakar terhadap hubungan suatu gejala dengan penyakit tertentu.
                        Nilai yang digunakan berada pada rentang -1 sampai 1 (negatif = menolak penyakit).
                    </p>
                </div>

                {{-- Tabel Data --}}
                <div class="bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden">

                    <div class="p-5 border-b border-slate-200 dark:border-slate-800">
                        <h2 class="font-bold text-lg">
                            Daftar Basis Aturan
                        </h2>

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Total {{ $aturan->total() }} aturan tersimpan.
                        </p>
                    </div>

                    <div class="max-h-100 overflow-x-auto">
                        <table class="w-full text-sm text-left">

                            <thead class="bg-slate-100 dark:bg-slate-800/70 text-slate-600 dark:text-slate-300 uppercase text-xs">
                                <tr>
                                    <th class="px-5 py-4">No.</th>
                                    <th class="px-5 py-4">Penyakit</th>
                                    <th class="px-5 py-4">Gejala</th>
                                    <th class="px-5 py-4 text-center">CF Pakar</th>
                                    <th class="px-5 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">

                                @forelse ($aturan as $index => $item)
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">

                                        <td class="px-5 py-4">
                                            {{ $aturan->firstItem() + $index }}
                                        </td>

                                        <td class="px-5 py-4 min-w-52">
                                            <div class="font-semibold text-blue-600 dark:text-blue-400">
                                                {{ $item->penyakit_kode }}
                                            </div>

                                            <div class="text-slate-600 dark:text-slate-300 mt-1">
                                                {{ $item->penyakit->nama ?? '-' }}
                                            </div>
                                        </td>

                                        <td class="px-5 py-4 min-w-52">
                                            <div class="font-semibold text-indigo-600 dark:text-indigo-400">
                                                {{ $item->gejala_kode }}
                                            </div>

                                            <div class="text-slate-600 dark:text-slate-300 mt-1">
                                                {{ $item->gejala->nama ?? '-' }}
                                            </div>
                                        </td>

                                        <td class="px-5 py-4 text-center">
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300 font-bold">
                                                {{ number_format((float) $item->cf, 4) }}
                                            </span>
                                        </td>

                                        <td class="px-5 py-4">
                                            <div class="flex items-center justify-center gap-2">

                                                <a href="{{ route('admin.cf-pakar.edit', $item->id) }}"
                                                   class="px-3 py-2 rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 dark:bg-blue-900/40 dark:text-blue-300 dark:hover:bg-blue-900/70 transition">
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.cf-pakar.destroy', $item->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus aturan ini?')">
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
                                        <td colspan="5" class="px-5 py-12 text-center">
                                            <p class="font-semibold text-slate-600 dark:text-slate-300">
                                                Belum ada basis aturan.
                                            </p>

                                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                                Silakan tambahkan aturan CF Pakar terlebih dahulu.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if ($aturan->hasPages())
                        <div class="p-5 border-t border-slate-200 dark:border-slate-800">
                            {{ $aturan->links() }}
                        </div>
                    @endif

                </div>

            </div>
        </main>
    </div>

    <x-private-footer />

</body>
</html>
