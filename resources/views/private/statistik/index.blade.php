<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Statistik Penyakit - MATAHOLIC</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex h-screen flex-col overflow-hidden bg-slate-100 text-[#1b1b18] dark:bg-slate-950 dark:text-slate-100">

    <x-private-header />

    <div class="flex min-h-0 flex-1 flex-col lg:flex-row overflow-hidden">

        <x-private-sidebar />

        <main class="min-h-0 min-w-0 flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
            {{-- Judul Halaman --}}
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-blue-950 dark:text-blue-100">
                    Statistik Penyakit
                </h1>

                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                    Informasi statistik hasil diagnosis berdasarkan riwayat konsultasi pengguna.
                </p>
            </div>


            {{-- Ringkasan Statistik --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3 mb-8">

                {{-- Total Konsultasi --}}
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200 dark:bg-slate-900 dark:border-slate-800">
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                        Total Konsultasi
                    </p>

                    <h2 class="mt-3 text-3xl font-bold text-blue-600 dark:text-blue-400">
                        {{ number_format($totalKonsultasi) }}
                    </h2>

                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                        Seluruh konsultasi yang tersimpan
                    </p>
                </div>


                {{-- Total Diagnosis Positif --}}
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200 dark:bg-slate-900 dark:border-slate-800">
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                        Total Diagnosis Positif
                    </p>

                    <h2 class="mt-3 text-3xl font-bold text-indigo-600 dark:text-indigo-400">
                        {{ number_format($totalDiagnosis) }}
                    </h2>

                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                        Konsultasi dengan hasil diagnosis positif
                    </p>
                </div>


                {{-- Penyakit Terbanyak --}}
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200 dark:bg-slate-900 dark:border-slate-800">
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                        Penyakit Terbanyak
                    </p>

                    @if ($penyakitTerbanyak)
                        <h2 class="mt-3 text-xl font-bold text-blue-600 dark:text-blue-400">
                            {{ $penyakitTerbanyak['nama'] }}
                        </h2>

                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                            {{ $penyakitTerbanyak['jumlah'] }} diagnosis
                            ({{ number_format($penyakitTerbanyak['persentase'], 2) }}%)
                        </p>
                    @else
                        <h2 class="mt-3 text-xl font-bold text-slate-400">
                            Belum Ada
                        </h2>

                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                            Belum terdapat diagnosis positif
                        </p>
                    @endif
                </div>

            </div>

            <div class="mb-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                    <h2 class="text-lg font-bold text-blue-950 dark:text-blue-100">
                        Statistik Setiap Penyakit
                    </h2>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Jumlah dan persentase penyakit berdasarkan diagnosis teratas.
                    </p>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full min-w-162.5 text-left text-sm">

                        <thead class="bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th class="px-5 py-4 font-semibold">No.</th>
                                <th class="px-5 py-4 font-semibold">Kode Penyakit</th>
                                <th class="px-5 py-4 font-semibold">Nama Penyakit</th>
                                <th class="px-5 py-4 text-center font-semibold">Jumlah Diagnosis</th>
                                <th class="px-5 py-4 font-semibold">Persentase</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">

                            @forelse ($statistikPenyakit as $index => $penyakit)

                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">

                                    <td class="px-5 py-4">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-5 py-4 font-medium">
                                        {{ $penyakit['kode'] }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $penyakit['nama'] }}
                                    </td>

                                    <td class="px-5 py-4 text-center font-semibold">
                                        {{ number_format($penyakit['jumlah']) }}
                                    </td>

                                    <td class="px-5 py-4">

                                        <div class="flex items-center gap-3">

                                            <div class="h-2.5 w-full rounded-full bg-slate-200 dark:bg-slate-700">
                                                <div
                                                    class="h-2.5 rounded-full bg-blue-500"
                                                    style="width: {{ min(100, $penyakit['persentase']) }}%">
                                                </div>
                                            </div>

                                            <span class="min-w-16.25 text-right font-medium">
                                                {{ number_format($penyakit['persentase'], 2) }}%
                                            </span>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-slate-500">
                                        Belum terdapat data penyakit.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                    <h2 class="text-lg font-bold text-blue-950 dark:text-blue-100">
                        Riwayat Konsultasi
                    </h2>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Daftar konsultasi berdasarkan waktu terbaru.
                    </p>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full min-w-212.5 text-left text-sm">

                        <thead class="bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th class="px-5 py-4 font-semibold">ID</th>
                                <th class="px-5 py-4 font-semibold">Waktu Konsultasi</th>
                                <th class="px-5 py-4 font-semibold">Kode Penyakit</th>
                                <th class="px-5 py-4 font-semibold">Diagnosis Teratas</th>
                                <th class="px-5 py-4 text-center font-semibold">CF</th>
                                <th class="px-5 py-4 text-center font-semibold">Persentase</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">

                            @forelse ($riwayatKonsultasi as $konsultasi)

                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">

                                    <td class="px-5 py-4 font-medium">
                                        #{{ $konsultasi->id }}
                                    </td>

                                    <td class="px-5 py-4 whitespace-nowrap">
                                        {{ $konsultasi->waktu?->format('d-m-Y H:i:s') ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $konsultasi->diagnosis_kode }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $konsultasi->diagnosis_nama }}
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        @if ($konsultasi->diagnosis_cf !== null)
                                            {{ rtrim(rtrim(number_format((float) $konsultasi->diagnosis_cf, 4, '.', ''), '0'), '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-center font-medium">
                                        @if ($konsultasi->diagnosis_persentase !== null)
                                            {{ number_format((float) $konsultasi->diagnosis_persentase, 2) }}%
                                        @else
                                            -
                                        @endif
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="px-5 py-8 text-center text-slate-500">
                                        Belum terdapat riwayat konsultasi.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                @if ($riwayatKonsultasi->hasPages())

                    <div class="border-t border-slate-200 p-5 dark:border-slate-800">

                        {{ $riwayatKonsultasi->links() }}

                    </div>

                @endif

            </div>
        </main>

    </div>

    <x-private-footer />

</body>

</html>
