<?php

namespace App\Services;

use App\Models\CfPakar;
use App\Models\Penyakit;
use Illuminate\Support\Collection;

class CertaintyFactorService
{
    /**
     * Jawaban user dianggap "ya" bila bobotnya >= ambang ini.
     * Dipakai untuk aturan penolakan.
     */
    public const AMBANG_YAKIN = 0.4;

    /**
     * Gejala ber-CF pakar <= nilai ini dijadikan aturan penolakan
     * (-0.8 dan -1). CF -0.4 dan -0.6 tidak menjadi aturan, hanya
     * diperhitungkan melalui nilai CF.
     */
    public const BATAS_PENOLAKAN = -0.8;

    public function calculate(array $answers): Collection
    {
        foreach ($answers as $gejalaKode => $cfUser) {
            if (!is_numeric($cfUser) || $cfUser < 0 || $cfUser > 1) {
                throw new \InvalidArgumentException(
                    "Nilai CF User untuk {$gejalaKode} harus berada pada rentang 0 sampai 1."
                );
            }
        }

        // Hanya gejala yang dijawab > 0 yang menjadi bukti.
        $positiveAnswers = collect($answers)
            ->filter(fn ($value) => (float) $value > 0);

        $penyakit = Penyakit::all();

        if ($positiveAnswers->isEmpty()) {
            return $penyakit->map(fn ($item) => [
                'penyakit_kode' => $item->kode,
                'nama_penyakit' => $item->nama,
                'cf' => 0,
                'persentase' => 0,
                'ditolak' => false,
                'gejala_penolak' => [],
            ])->values();
        }

        $cfPakar = CfPakar::whereIn('gejala_kode', $positiveAnswers->keys())->get();

        $results = [];

        foreach ($penyakit as $item) {
            $cfPositif = null;
            $cfNegatif = null;
            $penolak = [];

            $rules = $cfPakar->where('penyakit_kode', $item->kode);

            foreach ($rules as $rule) {
                $cfUser = (float) $positiveAnswers->get($rule->gejala_kode);
                $cfRule = (float) $rule->cf;

                // Aturan penolakan: CF pakar -0.8 / -1 dan user meyakini gejalanya.
                if (
                    $cfRule <= self::BATAS_PENOLAKAN + 1e-9 &&
                    $cfUser >= self::AMBANG_YAKIN - 1e-9
                ) {
                    $penolak[] = $rule->gejala_kode;
                    continue;
                }

                $cfGejala = $cfRule * $cfUser;

                if ($cfGejala >= 0) {
                    $cfPositif = $cfPositif === null
                        ? $cfGejala
                        : $cfPositif + ($cfGejala * (1 - $cfPositif));
                } else {
                    $cfNegatif = $cfNegatif === null
                        ? $cfGejala
                        : $cfNegatif + ($cfGejala * (1 + $cfNegatif));
                }
            }

            // Penyakit ditolak oleh aturan penolakan.
            if (!empty($penolak)) {
                $results[] = [
                    'penyakit_kode' => $item->kode,
                    'nama_penyakit' => $item->nama,
                    'cf' => 0,
                    'persentase' => 0,
                    'ditolak' => true,
                    'gejala_penolak' => $penolak,
                ];
                continue;
            }

            $cfPositif = $cfPositif ?? 0;
            $cfNegatif = $cfNegatif ?? 0;

            // Gabungan bukti positif dan negatif (campuran tanda).
            $penyebut = 1 - min(abs($cfPositif), abs($cfNegatif));
            $cfAkhir = $penyebut > 0
                ? ($cfPositif + $cfNegatif) / $penyebut
                : 0;

            $results[] = [
                'penyakit_kode' => $item->kode,
                'nama_penyakit' => $item->nama,
                'cf' => round($cfAkhir, 4),
                'persentase' => round(max(0, $cfAkhir) * 100, 2),
                'ditolak' => false,
                'gejala_penolak' => [],
            ];
        }

        return collect($results)
            ->sortByDesc('cf')
            ->values();
    }
}
