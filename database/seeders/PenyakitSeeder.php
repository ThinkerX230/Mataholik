<?php

namespace Database\Seeders;

use App\Models\Penyakit;
use Illuminate\Database\Seeder;

class PenyakitSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kode' => 'P01',
                'nama' => 'Selulitis Orbitalis',
                'bagian' => 'Orbita / Jaringan sekitar mata',
                'deskripsi' => 'Infeksi pada jaringan di sekitar dan di belakang bola mata. Mata bisa terasa sangat sakit, tampak menonjol, merah, dan bengkak, serta sulit digerakkan. Kadang disertai demam. Kondisi ini serius dan perlu segera ditangani dokter.',
                'penyebab' => 'Infeksi, umumnya oleh bakteri, pada jaringan lunak di dalam rongga mata; sering menjalar dari struktur di sekitarnya seperti sinus.',
                'penanganan' => 'Segera rujuk ke dokter/UGD untuk terapi antibiotik dan evaluasi medis.',
                'darurat' => true,
            ],
            [
                'kode' => 'P02',
                'nama' => 'Glaukoma',
                'bagian' => 'Saraf optik / Tekanan bola mata',
                'deskripsi' => 'Kerusakan pada saraf mata yang biasanya terjadi karena tekanan di dalam mata terlalu tinggi. Jika dibiarkan, penglihatan bisa berkurang sedikit demi sedikit hingga buta. Tanda yang bisa muncul antara lain mata sakit dan melihat lingkaran seperti pelangi di sekitar lampu.',
                'penyebab' => 'Kerusakan saraf optik, umumnya berkaitan dengan tekanan di dalam bola mata yang meningkat akibat gangguan aliran cairan mata.',
                'penanganan' => 'Pemeriksaan tekanan bola mata dan pengobatan sesuai anjuran dokter spesialis mata.',
                'darurat' => false,
            ],
            [
                'kode' => 'P03',
                'nama' => 'Katarak',
                'bagian' => 'Lensa mata',
                'deskripsi' => 'Lensa mata menjadi keruh sehingga penglihatan terasa buram atau berkabut. Mata menjadi mudah silau dan ukuran kacamata sering berubah. Paling sering terjadi pada orang lanjut usia.',
                'penyebab' => 'Kekeruhan pada lensa mata, umumnya berkaitan dengan usia, tetapi dapat dipengaruhi faktor lain.',
                'penanganan' => 'Evaluasi ketajaman penglihatan dan tindakan operasi katarak bila diperlukan.',
                'darurat' => false,
            ],
            [
                'kode' => 'P04',
                'nama' => 'Konjungtivitis',
                'bagian' => 'Konjungtiva',
                'deskripsi' => 'Radang pada selaput tipis yang melapisi mata, sering dikenal sebagai sakit mata merah. Mata biasanya merah, berair, terasa gatal, dan peka terhadap cahaya. Kadang ada kerak pada kelopak mata saat bangun tidur.',
                'penyebab' => 'Infeksi virus atau bakteri, alergi, atau iritasi.',
                'penanganan' => 'Jaga kebersihan mata, hindari mengucek mata, dan konsultasikan ke dokter.',
                'darurat' => false,
            ],
            [
                'kode' => 'P05',
                'nama' => 'Uveitis',
                'bagian' => 'Uvea (lapisan tengah bola mata)',
                'deskripsi' => 'Radang pada lapisan tengah bola mata. Mata bisa tampak meradang, berair, dan peka terhadap cahaya, serta bentuk atau ukuran pupil tampak berubah. Perlu diperiksa dokter karena bisa menimbulkan komplikasi jika dibiarkan.',
                'penyebab' => 'Peradangan pada uvea (iris, badan siliar, dan koroid) yang dapat berkaitan dengan infeksi, penyakit autoimun, cedera, atau penyebab yang tidak diketahui.',
                'penanganan' => 'Pemeriksaan menyeluruh oleh dokter spesialis mata untuk terapi antiinflamasi.',
                'darurat' => false,
            ],
            [
                'kode' => 'P06',
                'nama' => 'Degenerasi Makula',
                'bagian' => 'Makula / Retina tengah',
                'deskripsi' => 'Kerusakan pada bagian tengah retina, umumnya karena bertambahnya usia. Penglihatan pada bagian tengah terganggu dan garis lurus tampak bergelombang. Biasanya tidak terasa nyeri dan sering hanya terjadi pada satu mata.',
                'penyebab' => 'Kerusakan pada makula, bagian pusat retina, umumnya berkaitan dengan usia.',
                'penanganan' => 'Pemeriksaan retina (OCT/funduskopi) dan terapi sesuai jenis degenerasi makula.',
                'darurat' => false,
            ],
            [
                'kode' => 'P07',
                'nama' => 'Ablasio Retina',
                'bagian' => 'Retina',
                'deskripsi' => 'Lapisan peka cahaya di belakang mata terlepas dari tempatnya sehingga penglihatan terganggu. Tandanya bisa berupa penglihatan kabur, bintik atau bayangan yang melayang, dan kilatan cahaya. Ini keadaan darurat; jika terlambat ditangani bisa menyebabkan kehilangan penglihatan.',
                'penyebab' => 'Retina terlepas dari jaringan penyangganya, sering berkaitan dengan robekan retina.',
                'penanganan' => 'Segera ke fasilitas kesehatan darurat/spesialis mata karena berisiko kebutaan permanen.',
                'darurat' => true,
            ],
            [
                'kode' => 'P08',
                'nama' => 'Pterygium',
                'bagian' => 'Konjungtiva / Kornea',
                'deskripsi' => 'Pertumbuhan selaput berdaging dari bagian putih mata ke arah bagian hitam mata, sering disebut selaput daging. Mata bisa merah, berair, kering, terasa iritasi atau seperti ada benda asing, dan penglihatan bisa menjadi kabur.',
                'penyebab' => 'Pertumbuhan jaringan konjungtiva ke arah kornea, berkaitan dengan paparan sinar matahari, debu, angin, dan iritasi mata yang berulang.',
                'penanganan' => 'Gunakan pelindung mata/kacamata UV, tetes pelumas, atau tindakan medis bila mengganggu.',
                'darurat' => false,
            ],
            [
                'kode' => 'P09',
                'nama' => 'Miopia',
                'bagian' => 'Kornea / Lensa / Bola mata (refraksi)',
                'deskripsi' => 'Dikenal sebagai rabun jauh atau mata minus: benda yang jauh terlihat kabur, sedangkan benda yang dekat umumnya masih terlihat jelas. Bisa disertai mata perih dan sakit kepala. Dapat dibantu dengan kacamata atau lensa kontak.',
                'penyebab' => 'Bola mata yang terlalu panjang atau daya bias kornea dan lensa yang terlalu kuat sehingga cahaya terfokus di depan retina.',
                'penanganan' => 'Gunakan kacamata atau lensa kontak sesuai resep pemeriksaan refraksi.',
                'darurat' => false,
            ],
            [
                'kode' => 'P10',
                'nama' => 'Oftalmia Neonatorum',
                'bagian' => 'Konjungtiva / Mata bayi baru lahir',
                'deskripsi' => 'Infeksi pada mata bayi yang baru lahir, biasanya tertular dari ibu saat persalinan. Mata bayi bisa tampak merah dan kelopak membengkak, dan bayi tampak tidak nyaman saat mata disentuh. Perlu segera dibawa ke dokter karena dapat mengancam penglihatan.',
                'penyebab' => 'Infeksi pada mata bayi baru lahir, umumnya tertular dari ibu saat persalinan.',
                'penanganan' => 'Segera bawa bayi ke dokter/layanan darurat medis untuk penanganan cepat.',
                'darurat' => true,
            ],
        ];

        foreach ($data as $item) {
            Penyakit::updateOrCreate(
                ['kode' => $item['kode']],
                $item
            );
        }
    }
}
