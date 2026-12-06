<?php
require_once __DIR__ . '/inc/layout.php';
$db = db();
$st = $db->prepare('SELECT * FROM konsultasi WHERE id=?'); $st->execute([(int)($_GET['id'] ?? 0)]);
$k = $st->fetch();
$st = $db->prepare('SELECT * FROM penyakit WHERE kode=?'); $st->execute([$_GET['p'] ?? '']);
$p = $st->fetch();
if (!$k || !$p) { http_response_code(404); page_head('Tidak ditemukan'); echo '<h1>Data tidak ditemukan</h1>'; page_foot(); exit; }
$o = json_decode($k['hasil'], true)['penyakit'][$p['kode']];
$gejala = $db->prepare('SELECT g.kode, g.nama FROM cf_rule c JOIN gejala g ON g.kode=c.gejala_kode WHERE c.penyakit_kode=? AND c.cf>0 ORDER BY g.kode');
$gejala->execute([$p['kode']]); $gejala = $gejala->fetchAll();
$label = array_column(SKALA, 1, 0);
page_head('Detail ' . $p['nama']); ?>
<p class="small"><a href="hasil.php?id=<?= (int)$k['id'] ?>">&larr; Kembali ke hasil</a></p>
<h1><?= e($p['nama']) ?><?= $p['darurat'] ? '<span class="tag">DARURAT</span>' : '' ?></h1>
<p class="lead">Kode <?= e($p['kode']) ?> &middot; tingkat keyakinan <span class="pct"><?= number_format($o['cf'] * 100, 2, '.', '') ?> %</span></p>
<div class="panel"><dl class="kv">
  <dt>Bagian mata</dt><dd><?= e($p['bagian']) ?></dd>
  <dt>Deskripsi</dt><dd><?= e($p['deskripsi']) ?></dd>
  <dt>Penyebab</dt><dd><?= e($p['penyebab']) ?></dd>
  <dt>Penanganan</dt><dd><?= e($p['penanganan']) ?></dd>
  <dt>Gejala khas</dt><dd><?= e(implode('; ', array_map(fn($g) => $g['nama'] . ' (' . $g['kode'] . ')', $gejala))) ?></dd>
</dl></div>
<div class="sec"><h2>Perhitungan dari gejala yang Anda isi</h2>
<?php if (!$o['kontribusi']): ?><p class="small">Tidak ada gejala yang Anda isi yang berkaitan dengan penyakit ini.</p><?php else: ?>
<div class="tblwrap"><table class="tbl"><tr><th>Gejala</th><th>Jawaban Anda</th><th>CF pakar</th><th>CF pakar &times; CF user</th></tr>
<?php foreach ($o['kontribusi'] as $c): ?>
<tr><td><?= e($c['nama']) ?> (<?= e($c['gejala']) ?>)</td><td><?= e($label[rtrim(rtrim(number_format($c['user'], 1), '0'), '.') ?: '0'] ?? $c['user']) ?> (<?= $c['user'] ?>)</td><td><?= $c['pakar'] ?></td><td><?= $c['cf'] ?></td></tr>
<?php endforeach; ?></table></div>
<p class="small">Nilai-nilai di atas digabung dengan rumus CF kombinasi: CF<sub>baru</sub> = CF<sub>lama</sub> + CF<sub>gejala</sub> &times; (1 &minus; CF<sub>lama</sub>) untuk gejala pendukung; gejala penolak digabung terpisah lalu dijumlahkan.</p>
<?php endif; ?></div>
<?php if ($o['rules']): ?><div class="sec"><h2>Aturan yang terpenuhi</h2>
<p class="small">Rule nomor: <?= e(implode(', ', $o['rules'])) ?> (forward chaining).</p></div><?php endif; ?>
<?php page_foot();
