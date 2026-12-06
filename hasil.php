<?php
require_once __DIR__ . '/inc/layout.php';
$db = db();
$st = $db->prepare('SELECT * FROM konsultasi WHERE id=?'); $st->execute([(int)($_GET['id'] ?? 0)]);
$k = $st->fetch();
if (!$k) { http_response_code(404); page_head('Tidak ditemukan'); echo '<h1>Hasil tidak ditemukan</h1><p><a href="konsultasi.php">Mulai konsultasi</a></p>'; page_foot(); exit; }
$h = json_decode($k['hasil'], true);
$P = $h['penyakit'];
$utama = $h['utama'] ? $P[$h['utama']] : null;
$info = $utama ? $db->query("SELECT * FROM penyakit WHERE kode='" . $utama['kode'] . "'")->fetch() : null;
$persen = fn($cf) => number_format($cf * 100, 2, '.', '');
page_head('Hasil Diagnosa'); ?>
<h1>Hasil Diagnosa</h1>
<p class="lead">Konsultasi #<?= (int)$k['id'] ?> &middot; <?= e(date('d M Y, H:i', strtotime($k['waktu']))) ?></p>
<div class="grid2">
  <div>
    <div class="res-box">
    <?php if ($utama): ?>
      <p class="big">Berdasarkan gejala yang Anda pilih, kemungkinan besar Anda terkena penyakit <b><?= e($utama['nama']) ?></b><?= $info['darurat'] ? '<span class="tag">DARURAT</span>' : '' ?> dengan presentasi kemungkinan sebesar <span class="pct"><?= $persen($utama['cf']) ?> %</span>.</p>
      <?php if ($info['darurat']): ?><div class="notice danger"><strong class="cap">KONDISI DARURAT</strong>Segera periksakan diri ke dokter atau layanan gawat darurat terdekat.</div><?php endif; ?>
      <h2>Penanganan yang disarankan</h2>
      <p><?= e($info['penanganan']) ?></p>
      <div class="actions"><a class="btn" href="detail.php?id=<?= (int)$k['id'] ?>&amp;p=<?= e($utama['kode']) ?>">Detail penyakit</a></div>
    <?php else: ?>
      <p class="big">Gejala yang Anda pilih belum cukup untuk menegakkan satu diagnosis.</p>
      <p>Belum ada aturan diagnosis yang terpenuhi. Coba lengkapi gejala lain yang Anda rasakan, atau periksakan ke dokter mata bila keluhan berlanjut. Penyakit dengan gejala yang mirip ditampilkan di samping.</p>
    <?php endif; ?>
    </div>
    <div class="actions"><a class="btn alt" href="konsultasi.php">Konsultasi lagi</a><a class="btn alt" href="index.php">Beranda</a></div>
  </div>
  <div class="panel">
    <h2>Daftar Penyakit</h2>
    <?php if (!$h['urut']): ?><p class="small">Tidak ada penyakit yang cocok dengan gejala yang dipilih.</p><?php endif; ?>
    <?php foreach ($h['urut'] as $kode): $o = $P[$kode]; ?>
      <div class="dis"><div class="code"><?= e($kode) ?></div>
        <div><a class="nm" href="detail.php?id=<?= (int)$k['id'] ?>&amp;p=<?= e($kode) ?>"><?= e($o['nama']) ?></a>
          <div class="small"><?= $persen($o['cf']) ?> %</div>
          <div class="bar"><i style="width:<?= min(100, $o['cf'] * 100) ?>%"></i></div></div></div>
    <?php endforeach; ?>
    <?php $tolak = array_filter($P, fn($o) => $o['ditolak']); if ($tolak): ?>
      <p class="small" style="margin-top:14px">Dikesampingkan oleh aturan penolakan: <?= e(implode(', ', array_column($tolak, 'nama'))) ?>.</p>
    <?php endif; ?>
  </div>
</div>
<?php page_foot();
