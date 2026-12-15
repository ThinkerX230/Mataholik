<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\CfPakar;

class CfPakarSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // P01 - Selulitis Orbitalis
            ['penyakit_kode' => 'P01', 'gejala_kode' => 'G01', 'cf' => 1.0],
            ['penyakit_kode' => 'P01', 'gejala_kode' => 'G02', 'cf' => 1.0],
            ['penyakit_kode' => 'P01', 'gejala_kode' => 'G05', 'cf' => 1.0],
            ['penyakit_kode' => 'P01', 'gejala_kode' => 'G09', 'cf' => 1.0],
            ['penyakit_kode' => 'P01', 'gejala_kode' => 'G21', 'cf' => 1.0],
            ['penyakit_kode' => 'P01', 'gejala_kode' => 'G18', 'cf' => 0.4],
            ['penyakit_kode' => 'P01', 'gejala_kode' => 'G23', 'cf' => 0.4],
            ['penyakit_kode' => 'P01', 'gejala_kode' => 'G22', 'cf' => -1.0],
            ['penyakit_kode' => 'P01', 'gejala_kode' => 'G10', 'cf' => -1.0],

            // P02 - Glaukoma
            ['penyakit_kode' => 'P02', 'gejala_kode' => 'G11', 'cf' => 1.0],
            ['penyakit_kode' => 'P02', 'gejala_kode' => 'G24', 'cf' => 1.0],
            ['penyakit_kode' => 'P02', 'gejala_kode' => 'G41', 'cf' => -0.4],
            ['penyakit_kode' => 'P02', 'gejala_kode' => 'G25', 'cf' => -1.0],
            ['penyakit_kode' => 'P02', 'gejala_kode' => 'G19', 'cf' => -0.6],

            // P03 - Katarak
            ['penyakit_kode' => 'P03', 'gejala_kode' => 'G27', 'cf' => 0.8],
            ['penyakit_kode' => 'P03', 'gejala_kode' => 'G20', 'cf' => 0.6],
            ['penyakit_kode' => 'P03', 'gejala_kode' => 'G28', 'cf' => 0.6],
            ['penyakit_kode' => 'P03', 'gejala_kode' => 'G29', 'cf' => 0.4],
            ['penyakit_kode' => 'P03', 'gejala_kode' => 'G26', 'cf' => -0.6],
            ['penyakit_kode' => 'P03', 'gejala_kode' => 'G01', 'cf' => -0.8],

            // P04 - Konjungtivitis
            ['penyakit_kode' => 'P04', 'gejala_kode' => 'G06', 'cf' => 1.0],
            ['penyakit_kode' => 'P04', 'gejala_kode' => 'G01', 'cf' => 0.4],
            ['penyakit_kode' => 'P04', 'gejala_kode' => 'G04', 'cf' => 0.4],
            ['penyakit_kode' => 'P04', 'gejala_kode' => 'G08', 'cf' => 0.4],
            ['penyakit_kode' => 'P04', 'gejala_kode' => 'G30', 'cf' => 0.4],
            ['penyakit_kode' => 'P04', 'gejala_kode' => 'G03', 'cf' => -0.8],

            // P05 - Uveitis
            ['penyakit_kode' => 'P05', 'gejala_kode' => 'G04', 'cf' => 0.8],
            ['penyakit_kode' => 'P05', 'gejala_kode' => 'G06', 'cf' => 0.6],
            ['penyakit_kode' => 'P05', 'gejala_kode' => 'G14', 'cf' => 0.6],
            ['penyakit_kode' => 'P05', 'gejala_kode' => 'G31', 'cf' => 0.6],
            ['penyakit_kode' => 'P05', 'gejala_kode' => 'G32', 'cf' => -1.0],

            // P06 - Degenerasi Makula
            ['penyakit_kode' => 'P06', 'gejala_kode' => 'G35', 'cf' => 1.0],
            ['penyakit_kode' => 'P06', 'gejala_kode' => 'G33', 'cf' => 0.8],
            ['penyakit_kode' => 'P06', 'gejala_kode' => 'G34', 'cf' => 0.4],

            // P07 - Ablasio Retina
            ['penyakit_kode' => 'P07', 'gejala_kode' => 'G03', 'cf' => 0.8],
            ['penyakit_kode' => 'P07', 'gejala_kode' => 'G36', 'cf' => 0.6],
            ['penyakit_kode' => 'P07', 'gejala_kode' => 'G37', 'cf' => 0.6],
            ['penyakit_kode' => 'P07', 'gejala_kode' => 'G13', 'cf' => -0.8],

            // P08 - Pterygium
            ['penyakit_kode' => 'P08', 'gejala_kode' => 'G38', 'cf' => 0.8],
            ['penyakit_kode' => 'P08', 'gejala_kode' => 'G05', 'cf' => 0.6],
            ['penyakit_kode' => 'P08', 'gejala_kode' => 'G06', 'cf' => 0.6],
            ['penyakit_kode' => 'P08', 'gejala_kode' => 'G15', 'cf' => 0.6],
            ['penyakit_kode' => 'P08', 'gejala_kode' => 'G16', 'cf' => 0.6],
            ['penyakit_kode' => 'P08', 'gejala_kode' => 'G03', 'cf' => 0.4],
            ['penyakit_kode' => 'P08', 'gejala_kode' => 'G32', 'cf' => -0.8],

            // P09 - Miopia
            ['penyakit_kode' => 'P09', 'gejala_kode' => 'G07', 'cf' => 0.4],
            ['penyakit_kode' => 'P09', 'gejala_kode' => 'G39', 'cf' => 0.4],
            ['penyakit_kode' => 'P09', 'gejala_kode' => 'G01', 'cf' => -1.0],
            ['penyakit_kode' => 'P09', 'gejala_kode' => 'G12', 'cf' => -0.6],

            // P10 - Oftalmia Neonatorum
            ['penyakit_kode' => 'P10', 'gejala_kode' => 'G40', 'cf' => 0.8],
            ['penyakit_kode' => 'P10', 'gejala_kode' => 'G03', 'cf' => 0.6],
            ['penyakit_kode' => 'P10', 'gejala_kode' => 'G05', 'cf' => 0.6],
            ['penyakit_kode' => 'P10', 'gejala_kode' => 'G09', 'cf' => 0.6],
            ['penyakit_kode' => 'P10', 'gejala_kode' => 'G17', 'cf' => 0.4],
        ];

        DB::transaction(function () use ($data) {
            foreach ($data as $item) {
                CfPakar::updateOrCreate(
                    [
                        'penyakit_kode' => $item['penyakit_kode'],
                        'gejala_kode' => $item['gejala_kode'],
                    ],
                    [
                        'cf' => $item['cf'],
                    ]
                );
            }
        });
    }
}
