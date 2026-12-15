<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RuleDanCfSeeder extends Seeder
{
    public function run(): void
    {
        $jalurPenyakit = [
            'P01' => ['G01', 'G02', 'G05', 'G09', 'G21', 'G18', 'G23'],
            'P02' => ['G11', 'G24'],
            'P03' => ['G27', 'G20', 'G28', 'G29'],
            'P04' => ['G06', 'G01', 'G04', 'G08', 'G30'],
            'P05' => ['G04', 'G06', 'G14', 'G31'],
            'P06' => ['G35', 'G33', 'G34'],
            'P07' => ['G03', 'G36', 'G37'],
            'P08' => ['G38', 'G05', 'G06', 'G15', 'G16', 'G03'],
            'P09' => ['G07', 'G39'],
            'P10' => ['G40', 'G03', 'G05', 'G09', 'G17'],
        ];

        $ruleCounter = 1;
        $cfCounter = 1;

        foreach ($jalurPenyakit as $penyakitKode => $daftarGejala) {
            $ruleId = $ruleCounter++;

            DB::table('rules')->updateOrInsert(
                ['id' => $ruleId],
                ['penyakit_kode' => $penyakitKode]
            );

            foreach ($daftarGejala as $gejalaKode) {
                DB::table('rule_premis')->updateOrInsert(
                    [
                        'rule_id' => $ruleId,
                        'gejala_kode' => $gejalaKode,
                    ],
                    []
                );

                // Ganti nilai 0.60 ini sesuai nilai CF pakar masing-masing gejala terhadap penyakit
                DB::table('cf_pakars')->updateOrInsert(
                    [
                        'penyakit_kode' => $penyakitKode,
                        'gejala_kode' => $gejalaKode,
                    ],
                    [
                        'id' => $cfCounter++,
                        'cf' => 0.60,
                    ]
                );
            }
        }
    }
}
