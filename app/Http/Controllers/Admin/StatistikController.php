<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use App\Models\Penyakit;
use Illuminate\Http\Request;

class StatistikController extends Controller
{
    public function index()
    {
        // Mengambil seluruh data konsultasi untuk perhitungan statistik.
        $seluruhKonsultasi = Konsultasi::select('id', 'waktu', 'hasil')
            ->get();

        // Mengambil seluruh data penyakit.
        $seluruhPenyakit = Penyakit::orderBy('kode')->get();

        // Menghitung total konsultasi.
        $totalKonsultasi = $seluruhKonsultasi->count();

        // Menghitung jumlah konsultasi dengan hasil diagnosis positif.
        $totalDiagnosis = 0;

        // Menyiapkan penghitung untuk setiap penyakit.
        $jumlahDiagnosis = [];

        foreach ($seluruhPenyakit as $penyakit) {
            $jumlahDiagnosis[$penyakit->kode] = 0;
        }

        // Menghitung penyakit berdasarkan hasil diagnosis teratas.
        foreach ($seluruhKonsultasi as $konsultasi) {
            $hasil = $this->getHasilTeratas($konsultasi->hasil);

            // CF nol atau negatif bukan diagnosis positif, jadi tidak dihitung.
            if (!$hasil || (float) ($hasil['cf'] ?? 0) <= 0) {
                continue;
            }

            $totalDiagnosis++;

            $kodePenyakit = $hasil['penyakit_kode'] ?? null;

            if (
                $kodePenyakit &&
                array_key_exists($kodePenyakit, $jumlahDiagnosis)
            ) {
                $jumlahDiagnosis[$kodePenyakit]++;
            }
        }

        // Menyusun statistik untuk setiap penyakit.
        $statistikPenyakit = $seluruhPenyakit->map(function ($penyakit) use (
            $jumlahDiagnosis,
            $totalDiagnosis
        ) {
            $jumlah = $jumlahDiagnosis[$penyakit->kode] ?? 0;

            return [
                'kode' => $penyakit->kode,
                'nama' => $penyakit->nama,
                'jumlah' => $jumlah,
                'persentase' => $totalDiagnosis > 0
                    ? ($jumlah / $totalDiagnosis) * 100
                    : 0,
            ];
        });

        // Mengambil penyakit dengan jumlah diagnosis terbanyak.
        $penyakitTerbanyak = $statistikPenyakit
            ->sortByDesc('jumlah')
            ->first();

        // Jika belum ada diagnosis, tidak menampilkan penyakit terbanyak.
        if (!$penyakitTerbanyak || $penyakitTerbanyak['jumlah'] === 0) {
            $penyakitTerbanyak = null;
        }

        // Mengambil riwayat konsultasi dengan pagination.
        $riwayatKonsultasi = Konsultasi::orderByDesc('waktu')
            ->orderByDesc('id')
            ->paginate(10);

        // Menambahkan informasi diagnosis teratas pada riwayat.
        $riwayatKonsultasi->getCollection()->transform(function ($konsultasi) {
            $hasil = $this->getHasilTeratas($konsultasi->hasil);

            if (!$hasil || (float) ($hasil['cf'] ?? 0) <= 0) {
                $konsultasi->diagnosis_nama = 'Tidak Ada Bukti Positif';
                $konsultasi->diagnosis_kode = '-';
                $konsultasi->diagnosis_cf = null;
                $konsultasi->diagnosis_persentase = null;
            } else {
                $konsultasi->diagnosis_nama =
                    $hasil['nama_penyakit'] ?? 'Tidak Diketahui';

                $konsultasi->diagnosis_kode =
                    $hasil['penyakit_kode'] ?? '-';

                $konsultasi->diagnosis_cf =
                    $hasil['cf'] ?? null;

                $konsultasi->diagnosis_persentase =
                    $hasil['persentase'] ?? null;
            }

            return $konsultasi;
        });

        return view('private.statistik.index', compact(
            'totalKonsultasi',
            'totalDiagnosis',
            'penyakitTerbanyak',
            'statistikPenyakit',
            'riwayatKonsultasi'
        ));
    }

    /**
     * Mengambil hasil diagnosis dengan nilai CF tertinggi.
     */
    private function getHasilTeratas(?string $hasil): ?array
    {
        if (empty($hasil)) {
            return null;
        }

        $results = json_decode($hasil, true);

        if (
            !is_array($results) ||
            empty($results) ||
            !is_array($results[0] ?? null)
        ) {
            return null;
        }

        return $results[0];
    }
}
