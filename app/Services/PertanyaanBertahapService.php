<?php

namespace App\Services;

use App\Models\Pertanyaan;
use Illuminate\Support\Collection;

/**
 * Progressive disclosure pada pohon keputusan.
 *
 * - Pertanyaan utama (akar pohon) selalu tampil.
 * - Pertanyaan lanjutan (anak) tampil bila salah satu induknya
 *   dijawab dengan bobot >= AMBANG_BUKA.
 */
class PertanyaanBertahapService
{
    public const AMBANG_BUKA = 0.4;

    /**
     * Seluruh pertanyaan beserta relasi induknya, untuk dikirim ke tampilan.
     */
    public function daftar(): Collection
    {
        return Pertanyaan::with(['gejala', 'induk'])
            ->orderBy('kode')
            ->get()
            ->map(fn (Pertanyaan $p) => [
                'kode' => $p->kode,
                'gejala_kode' => $p->gejala_kode,
                'nama' => $p->gejala->nama ?? $p->gejala_kode,
                'teks' => $p->teks,
                'is_utama' => (bool) $p->is_utama,
                'induk' => $p->induk->pluck('kode')->values()->all(),
            ])
            ->values();
    }

    /**
     * Kode gejala yang boleh tampil berdasarkan jawaban saat ini.
     *
     * @param  array<string, numeric>  $answers  [kode_gejala => nilai]
     * @return string[]
     */
    public function kodeTerlihat(array $answers): array
    {
        $semua = Pertanyaan::with('induk')->get();

        $terlihat = $semua->where('is_utama', true)
            ->pluck('gejala_kode')
            ->all();

        do {
            $berubah = false;

            foreach ($semua as $pertanyaan) {
                if (in_array($pertanyaan->gejala_kode, $terlihat, true)) {
                    continue;
                }

                foreach ($pertanyaan->induk as $induk) {
                    $nilaiInduk = (float) ($answers[$induk->kode] ?? 0);

                    if (
                        in_array($induk->kode, $terlihat, true) &&
                        $nilaiInduk >= self::AMBANG_BUKA - 1e-9
                    ) {
                        $terlihat[] = $pertanyaan->gejala_kode;
                        $berubah = true;
                        break;
                    }
                }
            }
        } while ($berubah);

        return $terlihat;
    }

    /**
     * Hanya mempertahankan jawaban untuk pertanyaan yang memang tampil.
     * Jawaban pertanyaan lanjutan yang induknya tidak dipilih dibuang.
     */
    public function saring(array $answers): array
    {
        return array_intersect_key(
            $answers,
            array_flip($this->kodeTerlihat($answers))
        );
    }
}
