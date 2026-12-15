<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gejala;

class GejalaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['kode' => 'G01', 'nama' => 'Mata nyeri hebat', 'deskripsi' => 'Rasa nyeri yang berat atau tajam pada area mata.'],
            ['kode' => 'G02', 'nama' => 'Mata menonjol', 'deskripsi' => 'Bola mata tampak lebih menonjol keluar dari rongganya.'],
            ['kode' => 'G03', 'nama' => 'Penglihatan kabur', 'deskripsi' => 'Pandangan tampak buram atau tidak fokus.'],
            ['kode' => 'G04', 'nama' => 'Peka terhadap cahaya', 'deskripsi' => 'Mata terasa tidak nyaman atau silau saat terkena cahaya.'],
            ['kode' => 'G05', 'nama' => 'Mata merah', 'deskripsi' => 'Bagian putih mata (sklera/konjungtiva) tampak kemerahan.'],
            ['kode' => 'G06', 'nama' => 'Mata berair', 'deskripsi' => 'Produksi air mata berlebih atau mata mudah berair.'],
            ['kode' => 'G07', 'nama' => 'Mata perih', 'deskripsi' => 'Sensasi perih atau seperti terbakar pada mata.'],
            ['kode' => 'G08', 'nama' => 'Mata gatal', 'deskripsi' => 'Rasa gatal pada mata atau kelopak mata.'],
            ['kode' => 'G09', 'nama' => 'Kelopak mata membengkak', 'deskripsi' => 'Pembengkakan pada kelopak mata atas atau bawah.'],
            ['kode' => 'G10', 'nama' => 'Mata ungu', 'deskripsi' => 'Mata atau area sekitar mata tampak berwarna keunguan.'],
            ['kode' => 'G11', 'nama' => 'Mata sakit', 'deskripsi' => 'Rasa sakit pada mata.'],
            ['kode' => 'G12', 'nama' => 'Air mata berlebihan', 'deskripsi' => 'Mata mengeluarkan air mata secara berlebihan.'],
            ['kode' => 'G13', 'nama' => 'Mata tegang', 'deskripsi' => 'Mata terasa tegang atau tertekan.'],
            ['kode' => 'G14', 'nama' => 'Mata meradang', 'deskripsi' => 'Tanda peradangan seperti merah, hangat, bengkak, atau nyeri.'],
            ['kode' => 'G15', 'nama' => 'Mata kering', 'deskripsi' => 'Mata terasa kering atau kurang lembap.'],
            ['kode' => 'G16', 'nama' => 'Mata iritasi', 'deskripsi' => 'Mata teriritasi akibat rangsangan atau lingkungan.'],
            ['kode' => 'G17', 'nama' => 'Mata nyeri bila ditekan', 'deskripsi' => 'Nyeri muncul atau bertambah saat area mata ditekan.'],
            ['kode' => 'G18', 'nama' => 'Demam', 'deskripsi' => 'Suhu tubuh meningkat di atas normal.'],
            ['kode' => 'G19', 'nama' => 'Menekan kedipan berlebihan', 'deskripsi' => 'Kedipan mata yang tidak wajar atau berlebihan.'],
            ['kode' => 'G20', 'nama' => 'Pada siang hari penglihatan menurun', 'deskripsi' => 'Penurunan ketajaman penglihatan yang terasa pada siang hari.'],
            ['kode' => 'G21', 'nama' => 'Pergerakan mata terbatas', 'deskripsi' => 'Gerakan bola mata ke arah tertentu terasa terbatas atau sulit.'],
            ['kode' => 'G22', 'nama' => 'Mata tampak mengkilat', 'deskripsi' => 'Permukaan mata atau kulit di sekitar mata tampak mengkilap.'],
            ['kode' => 'G23', 'nama' => 'Bola mata membengkak dan tampak berkabut', 'deskripsi' => 'Bola mata tampak bengkak disertai tampilan keruh/berkabut.'],
            ['kode' => 'G24', 'nama' => 'Sumber cahaya berwarna pelangi bila memandang lampu neon', 'deskripsi' => 'Tampak halo atau warna pelangi di sekitar lampu neon/cahaya.'],
            ['kode' => 'G25', 'nama' => 'Penglihatan yang tadinya kabur lama-kelamaan menjadi normal', 'deskripsi' => 'Penglihatan kabur yang membaik kembali dengan sendirinya seiring waktu.'],
            ['kode' => 'G26', 'nama' => 'Malam hari kesulitan melihat', 'deskripsi' => 'Kesulitan melihat objek pada malam hari atau di tempat minim cahaya.'],
            ['kode' => 'G27', 'nama' => 'Mata silau akan cahaya', 'deskripsi' => 'Sensitivitas silau yang tinggi terhadap cahaya.'],
            ['kode' => 'G28', 'nama' => 'Sering ganti kacamata', 'deskripsi' => 'Ukuran lensa kacamata perlu sering diganti.'],
            ['kode' => 'G29', 'nama' => 'Lensa mata membengkak', 'deskripsi' => 'Perubahan atau pembengkakan pada lensa mata.'],
            ['kode' => 'G30', 'nama' => 'Berbentuk keropeng pada kelopak mata ketika bangun pada siang hari', 'deskripsi' => 'Adanya kotoran mengering/keropeng di kelopak mata saat bangun.'],
            ['kode' => 'G31', 'nama' => 'Mata mempersempit, perubahan bentuk', 'deskripsi' => 'Lapang pandang menyempit atau bentuk pupil/mata tampak berubah.'],
            ['kode' => 'G32', 'nama' => 'Benjolan pada mata bagian atas atau bawah', 'deskripsi' => 'Muncul benjolan pada bagian atas atau bawah mata.'],
            ['kode' => 'G33', 'nama' => 'Gangguan penglihatan pada salah satu mata', 'deskripsi' => 'Gangguan penglihatan terjadi pada satu sisi mata saja.'],
            ['kode' => 'G34', 'nama' => 'Garis mata lurus terlihat bergelombang', 'deskripsi' => 'Garis lurus (seperti kusen atau ubin) tampak bengkok/bergelombang.'],
            ['kode' => 'G35', 'nama' => 'Mata tidak nyeri', 'deskripsi' => 'Keluhan mata berlangsung tanpa rasa nyeri.'],
            ['kode' => 'G36', 'nama' => 'Mata melihat melayang-layang', 'deskripsi' => 'Tampak bintik atau bayangan kecil melayang (floaters) di penglihatan.'],
            ['kode' => 'G37', 'nama' => 'Mata melihat kilatan cahaya', 'deskripsi' => 'Muncul kilatan cahaya (flashes) pada lapang pandang.'],
            ['kode' => 'G38', 'nama' => 'Seperti ada benda asing di mata', 'deskripsi' => 'Terasa seperti ada pasir, debu, atau benda asing mengganjal di mata.'],
            ['kode' => 'G39', 'nama' => 'Sakit kepala', 'deskripsi' => 'Nyeri atau rasa tidak nyaman di kepala.'],
            ['kode' => 'G40', 'nama' => 'Riwayat penyakit menular seksual pada ibu', 'deskripsi' => 'Terdapat riwayat infeksi/penyakit menular seksual pada ibu.'],
            ['kode' => 'G41', 'nama' => 'Mata membengkak', 'deskripsi' => 'Mata tampak membengkak.'],
        ];

        foreach ($data as $item) {
            Gejala::updateOrCreate(
                ['kode' => $item['kode']],
                $item
            );
        }
    }
}
