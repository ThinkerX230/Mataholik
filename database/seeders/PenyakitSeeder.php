<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penyakit;

class PenyakitSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kode' => 'P01',
                'nama' => 'Selulitis Orbitalis',
                'bagian' => 'Orbita / Jaringan sekitar mata',
                'deskripsi' => 'Infeksi serius pada jaringan di sekitar dan di belakang bola mata.',
                'penyebab' => 'Infeksi bakteri lanjutan dari sinus, kelopak mata, atau luka.',
                'penanganan' => 'Segera rujuk ke dokter/UGD untuk terapi antibiotik dan evaluasi medis.',
                'darurat' => true,
            ],
            [
                'kode' => 'P02',
                'nama' => 'Glaukoma',
                'bagian' => 'Saraf optik / Tekanan bola mata',
                'deskripsi' => 'Kerusakan saraf optik yang sering berkaitan dengan peningkatan tekanan intraokular.',
                'penyebab' => 'Gangguan aliran cairan mata atau faktor risiko genetik/usia.',
                'penanganan' => 'Pemeriksaan tekanan bola mata dan pengobatan sesuai anjuran dokter spesialis mata.',
                'darurat' => false,
            ],
            [
                'kode' => 'P03',
                'nama' => 'Katarak',
                'bagian' => 'Lensa mata',
                'deskripsi' => 'Kekeruhan pada lensa mata yang menyebabkan penglihatan buram.',
                'penyebab' => 'Proses penuaan, paparan sinar UV, trauma, atau kondisi metabolik.',
                'penanganan' => 'Evaluasi ketajaman penglihatan dan tindakan operasi katarak bila diperlukan.',
                'darurat' => false,
            ],
            [
                'kode' => 'P04',
                'nama' => 'Konjungtivitis',
                'bagian' => 'Konjungtiva',
                'deskripsi' => 'Peradangan pada selaput bening yang melapisi bagian putih mata dan kelopak bagian dalam.',
                'penyebab' => 'Infeksi virus/bakteri atau reaksi alergi/iritasi.',
                'penanganan' => 'Jaga kebersihan mata, hindari mengucek mata, dan konsultasikan ke dokter.',
                'darurat' => false,
            ],
            [
                'kode' => 'P05',
                'nama' => 'Uveitis',
                'bagian' => 'Uvea (lapisan tengah bola mata)',
                'deskripsi' => 'Peradangan pada saluran uvea mata yang dapat menimbulkan nyeri dan silau.',
                'penyebab' => 'Gangguan autoimun, infeksi, atau peradangan sistemik.',
                'penanganan' => 'Pemeriksaan menyeluruh oleh dokter spesialis mata untuk terapi antiinflamasi.',
                'darurat' => false,
            ],
            [
                'kode' => 'P06',
                'nama' => 'Degenerasi Makula',
                'bagian' => 'Makula / Retina tengah',
                'deskripsi' => 'Penurunan fungsi bagian tengah retina yang berperan pada penglihatan tajam lurus ke depan.',
                'penyebab' => 'Pertambahan usia, faktor genetik, merokok, atau stres oksidatif.',
                'penanganan' => 'Pemeriksaan retina (OCT/funduskopi) dan terapi sesuai jenis degenerasi makula.',
                'darurat' => false,
            ],
            [
                'kode' => 'P07',
                'nama' => 'Ablasio Retina',
                'bagian' => 'Retina',
                'deskripsi' => 'Lepasnya lapisan retina dari posisi normalnya di bagian belakang mata.',
                'penyebab' => 'Robekan retina, penarikan vitreus, miopia tinggi, atau trauma.',
                'penanganan' => 'Segera ke fasilitas kesehatan darurat/spesialis mata karena berisiko kebutaan permanen.',
                'darurat' => true,
            ],
            [
                'kode' => 'P08',
                'nama' => 'Pterygium',
                'bagian' => 'Konjungtiva / Kornea',
                'deskripsi' => 'Pertumbuhan jaringan fibrovascular berbentuk segitiga dari konjungtiva ke arah kornea.',
                'penyebab' => 'Paparan sinar matahari (UV), angin, debu, atau udara kering berkepanjangan.',
                'penanganan' => 'Gunakan pelindung mata/kacamata UV, tetes pelumas, atau tindakan medis bila mengganggu.',
                'darurat' => false,
            ],
            [
                'kode' => 'P09',
                'nama' => 'Miopia',
                'bagian' => 'Kornea / Lensa / Bola mata (refraksi)',
                'deskripsi' => 'Kelainan refraksi mata sehingga objek jauh tampak kabur.',
                'penyebab' => 'Bola mata terlalu panjang atau kelengkungan kornea/lensa yang terlalu kuat.',
                'penanganan' => 'Gunakan kacamata atau lensa kontak sesuai resep pemeriksaan refraksi.',
                'darurat' => false,
            ],
            [
                'kode' => 'P10',
                'nama' => 'Oftalmia Neonatorum',
                'bagian' => 'Konjungtiva / Mata bayi baru lahir',
                'deskripsi' => 'Konjungtivitis yang terjadi pada bayi baru lahir dalam 28 hari pertama kehidupan.',
                'penyebab' => 'Paparan bakteri/patogen saat proses persalinan atau infeksi pascakelahiran.',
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

