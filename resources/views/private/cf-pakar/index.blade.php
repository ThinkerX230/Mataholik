<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basis Aturan CF Pakar | MATAHOLIC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-slate-100 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">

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

                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900/80">
                    <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                        <h2 class="text-lg font-bold">Daftar Basis Aturan</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            {{ $totalAturan }} aturan tersimpan pada {{ $totalPenyakit }} penyakit.
                        </p>
                    </div>

                    @forelse ($aturanPerPenyakit as $penyakitKode => $aturanPenyakit)
                        <article class="border-b border-slate-200 last:border-b-0 dark:border-slate-800">
                            <header class="flex flex-col gap-2 bg-slate-50 px-5 py-4 dark:bg-slate-800/60 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <span class="inline-flex rounded-lg bg-blue-100 px-2.5 py-1 text-xs font-bold tracking-wide text-blue-800 dark:bg-blue-900/50 dark:text-blue-200">
                                        {{ $penyakitKode }}
                                    </span>
                                    <h3 class="mt-2 text-base font-bold text-slate-900 dark:text-white">
                                        {{ $aturanPenyakit->first()->penyakit->nama ?? 'Penyakit tidak ditemukan' }}
                                    </h3>
                                </div>
                                <span class="text-sm text-slate-500 dark:text-slate-400">
                                    {{ $aturanPenyakit->count() }} gejala terkait
                                </span>
                            </header>

                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[640px] table-fixed text-left text-sm">
                                    <colgroup>
                                        <col class="w-[60%]">
                                        <col class="w-[16%]">
                                        <col class="w-[24%]">
                                    </colgroup>
                                    <thead class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                        <tr>
                                            <th class="px-5 py-3 font-semibold">Gejala</th>
                                            <th class="px-5 py-3 text-center font-semibold">CF Pakar</th>
                                            <th class="px-5 py-3 text-center font-semibold">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                        @foreach ($aturanPenyakit as $item)
                                            <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                                <td class="break-words px-5 py-4">
                                                    <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ $item->gejala_kode }}</span>
                                                    <span class="ml-2 text-slate-700 dark:text-slate-200">{{ $item->gejala->nama ?? 'Gejala tidak ditemukan' }}</span>
                                                </td>
                                                <td class="px-5 py-4 text-center">
                                                    <span class="inline-flex min-w-12 justify-center rounded-full bg-blue-100 px-3 py-1.5 font-bold text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">
                                                        {{ rtrim(rtrim(number_format((float) $item->cf, 4, '.', ''), '0'), '.') }}
                                                    </span>
                                                </td>
                                                <td class="whitespace-nowrap px-3 py-4">
                                                    <div class="flex items-center justify-center gap-2">
                                                        <a href="{{ route('admin.cf-pakar.edit', $item->id) }}"
                                                           class="rounded-lg bg-blue-100 px-3 py-2 text-blue-700 transition hover:bg-blue-200 dark:bg-blue-900/40 dark:text-blue-300 dark:hover:bg-blue-900/70">
                                                            Edit
                                                        </a>
                                                        <form action="{{ route('admin.cf-pakar.destroy', $item->id) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus aturan ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                    class="rounded-lg bg-red-100 px-3 py-2 text-red-700 transition hover:bg-red-200 dark:bg-red-900/40 dark:text-red-300 dark:hover:bg-red-900/70">
                                                                Hapus
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </article>
                    @empty
                        <div class="px-5 py-12 text-center">
                            <p class="font-semibold text-slate-600 dark:text-slate-300">Belum ada basis aturan.</p>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Silakan tambahkan aturan CF Pakar terlebih dahulu.</p>
                        </div>
                    @endforelse

                </section>

            </div>
        </main>
    </div>

    <x-private-footer />

</body>
</html>
