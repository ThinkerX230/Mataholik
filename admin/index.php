<?php
require_once __DIR__ . '/../inc/layout.php';
require_admin();
$db = db();
$n = fn($t) => $db->query("SELECT COUNT(*) FROM $t")->fetchColumn();
$nama = $db->query('SELECT kode,nama FROM penyakit')->fetchAll(PDO::FETCH_KEY_PAIR);
$last = $db->query('SELECT id,waktu,hasil FROM konsultasi ORDER BY id DESC LIMIT 10')->fetchAll();
page_head('Dashboard', true, 'index'); ?>
<h1>Selamat Datang Kembali</h1>
<div class="statrow">
  <div class="stat"><b><?= $n('gejala') ?></b><span>Daftar gejala</span></div>
  <div class="stat"><b><?= $n('penyakit') ?></b><span>Jenis penyakit</span></div>
  <div class="stat"><b><?= $n('konsultasi') ?></b><span>Total konsultasi</span></div>
</div>
<h2>Konsultasi terbaru</h2>
<div class="tblwrap"><table class="tbl"><tr><th>#</th><th>Waktu</th><th>Diagnosis utama</th><th>Persentase</th><th></th></tr>
<?php foreach ($last as $r): $h = json_decode($r['hasil'], true); $u = $h['utama'] ? $h['penyakit'][$h['utama']] : null; ?>
<tr><td><?= $r['id'] ?></td><td><?= e($r['waktu']) ?></td><td><?= $u ? e($u['nama']) : '<span class="small">Belum cukup gejala</span>' ?></td><td><?= $u ? number_format($u['cf'] * 100, 2) . ' %' : '-' ?></td><td class="act"><a class="btn alt sm" href="../hasil.php?id=<?= $r['id'] ?>">Lihat</a></td></tr>
<?php endforeach; if (!$last): ?><tr><td colspan="5" class="small">Belum ada konsultasi.</td></tr><?php endif; ?></table></div>
<?php page_foot();
