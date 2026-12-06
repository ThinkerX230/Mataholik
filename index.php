<?php
require_once __DIR__ . '/inc/layout.php';
$db = db();
$nG = $db->query('SELECT COUNT(*) FROM gejala')->fetchColumn();
$nP = $db->query('SELECT COUNT(*) FROM penyakit')->fetchColumn();
page_head('Beranda'); ?>
<div class="grid2">
  <div>
    <h1>Kenali Kesehatan Matamu</h1>
    <p class="lead">Identifikasi kemungkinan penyakit mata berdasarkan gejala yang kamu alami.</p>
    <h2>Pernyataan Penggunaan</h2>
    <p class="small">Sistem Pakar Penyakit Mata ini dibuat semata-mata untuk memenuhi keperluan tugas akademik. Seluruh konten, gambar, dan aset yang digunakan dalam sistem ini hanya dipersembahkan bagi kepentingan pembelajaran dan pengembangan tugas, serta tidak ditujukan untuk konsumsi publik, penggunaan komersial, maupun tujuan di luar kepentingan akademik. Hasil diagnosis tidak menggantikan pemeriksaan oleh dokter.</p>
    <div class="actions"><a class="btn" href="konsultasi.php">Ayo konsultasi sekarang</a></div>
  </div>
  <div class="stats">
    <div class="stat"><b><?= $nG ?></b><span>Daftar gejala</span></div>
    <div class="stat"><b><?= $nP ?></b><span>Jenis penyakit</span></div>
  </div>
</div>
<?php page_foot();
