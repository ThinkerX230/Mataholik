<?php

namespace Database\Seeders;

use App\Models\Gejala;
use App\Models\Pertanyaan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PertanyaanSeeder extends Seeder
{
    /**
     * Teks pertanyaan untuk 41 gejala (sesuai rulebase).
     */
    private function teksPertanyaan(): array
    {
        return [
            'G01' => 'Apakah mata Anda terasa sangat nyeri?',
            'G02' => 'Apakah bola mata Anda tampak menonjol?',
            'G03' => 'Apakah penglihatan Anda terlihat kabur?',
            'G04' => 'Apakah mata Anda terasa tidak nyaman ketika terkena cahaya?',
            'G05' => 'Apakah mata Anda tampak merah?',
            'G06' => 'Apakah mata Anda sering berair?',
            'G07' => 'Apakah mata Anda terasa perih?',
            'G08' => 'Apakah mata Anda terasa gatal?',
            'G09' => 'Apakah kelopak mata Anda membengkak?',
            'G10' => 'Apakah mata atau area sekitar mata Anda tampak keunguan?',
            'G11' => 'Apakah mata Anda terasa sakit?',
            'G12' => 'Apakah mata Anda mengeluarkan air mata secara berlebihan?',
            'G13' => 'Apakah mata Anda terasa tegang?',
            'G14' => 'Apakah mata Anda tampak meradang?',
            'G15' => 'Apakah mata Anda terasa kering?',
            'G16' => 'Apakah mata Anda terasa iritasi?',
            'G17' => 'Apakah mata Anda terasa nyeri ketika ditekan?',
            'G18' => 'Apakah Anda sedang demam?',
            'G19' => 'Apakah Anda mengalami kedipan mata yang berlebihan?',
            'G20' => 'Apakah penglihatan Anda menurun pada siang hari?',
            'G21' => 'Apakah Anda sulit menggerakkan bola mata ke segala arah?',
            'G22' => 'Apakah mata Anda tampak mengkilat?',
            'G23' => 'Apakah bola mata Anda membengkak dan tampak berkabut?',
            'G24' => 'Apakah Anda melihat lingkaran seperti pelangi di sekitar lampu neon?',
            'G25' => 'Apakah penglihatan kabur Anda lama-kelamaan kembali normal dengan sendirinya?',
            'G26' => 'Apakah Anda kesulitan melihat pada malam hari?',
            'G27' => 'Apakah mata Anda mudah silau terhadap cahaya?',
            'G28' => 'Apakah Anda sering berganti ukuran kacamata?',
            'G29' => 'Apakah lensa mata Anda didiagnosis membengkak?',
            'G30' => 'Apakah terdapat keropeng pada kelopak mata ketika Anda bangun?',
            'G31' => 'Apakah pupil atau bentuk mata Anda tampak menyempit atau berubah?',
            'G32' => 'Apakah terdapat benjolan pada mata bagian atas atau bawah?',
            'G33' => 'Apakah gangguan penglihatan hanya terjadi pada salah satu mata?',
            'G34' => 'Apakah garis lurus tampak bergelombang di penglihatan Anda?',
            'G35' => 'Apakah mata Anda tidak terasa nyeri?',
            'G36' => 'Apakah Anda melihat bintik atau bayangan yang melayang-layang?',
            'G37' => 'Apakah Anda melihat kilatan cahaya tanpa ada sumber cahaya?',
            'G38' => 'Apakah mata terasa seperti ada benda asing?',
            'G39' => 'Apakah Anda mengalami sakit kepala?',
            'G40' => 'Apakah ibu bayi memiliki riwayat penyakit menular seksual?',
            'G41' => 'Apakah mata Anda membengkak?',
        ];
    }

    /**
     * Pohon keputusan: pertanyaan utama (akar) => pertanyaan lanjutan (anak).
     * Urutan akar mengikuti gambar pohon keputusan (P01 - P10).
     *
     * Anak berisi gejala-gejala lain pada jalur penyakit tersebut, termasuk
     * gejala penolak (CF negatif) yang tidak tampil di gambar pohon
     * (G10, G22, G41, G19, G25, G26, G32, G13, G12).
     * Anak yang sekaligus merupakan akar (mis. G01, G03, G04, G06) tidak
     * perlu relasi karena pertanyaan utama selalu tampil.
     */
    private function pohon(): array
    {
        return [
            'G01' => ['G02', 'G05', 'G09', 'G21', 'G18', 'G23', 'G10', 'G22'],
            'G11' => ['G24', 'G41', 'G19', 'G25'],
            'G27' => ['G20', 'G28', 'G29', 'G26'],
            'G06' => ['G01', 'G04', 'G08', 'G30'],
            'G04' => ['G06', 'G14', 'G31', 'G32'],
            'G35' => ['G33', 'G34'],
            'G03' => ['G36', 'G37', 'G13'],
            'G38' => ['G05', 'G06', 'G15', 'G16', 'G03', 'G32'],
            'G07' => ['G39', 'G12'],
            'G40' => ['G03', 'G05', 'G09', 'G17'],
        ];
    }

    public function run(): void
    {
        $teks = $this->teksPertanyaan();
        $pohon = $this->pohon();
        $akar = array_keys($pohon);

        DB::transaction(function () use ($teks, $pohon, $akar) {
            DB::table('pertanyaan_induk')->delete();
            DB::table('pertanyaan')->delete();

            // Akar mendapat kode T01.. sesuai urutan pohon,
            // gejala lainnya dilanjutkan berurutan berdasarkan kode gejala.
            $urutan = $akar;

            foreach (Gejala::orderBy('kode')->pluck('kode') as $kode) {
                if (!in_array($kode, $urutan, true)) {
                    $urutan[] = $kode;
                }
            }

            foreach ($urutan as $i => $gejalaKode) {
                Pertanyaan::create([
                    'kode' => 'T' . str_pad($i + 1, 2, '0', STR_PAD_LEFT),
                    'gejala_kode' => $gejalaKode,
                    'teks' => $teks[$gejalaKode]
                        ?? "Apakah Anda mengalami " . Gejala::find($gejalaKode)->nama . "?",
                    'is_utama' => in_array($gejalaKode, $akar, true),
                ]);
            }

            foreach ($pohon as $induk => $anak) {
                foreach ($anak as $gejalaAnak) {
                    // Pertanyaan utama selalu tampil, tidak perlu induk.
                    if (in_array($gejalaAnak, $akar, true)) {
                        continue;
                    }

                    DB::table('pertanyaan_induk')->updateOrInsert(
                        [
                            'gejala_kode' => $gejalaAnak,
                            'induk_gejala_kode' => $induk,
                        ],
                        [
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                }
            }
        });
    }
}
