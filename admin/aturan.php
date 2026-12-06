<?php
require_once __DIR__ . '/_crud.php';
$db = db();
$p = $db->query("SELECT kode, kode||' - '||nama FROM penyakit ORDER BY kode")->fetchAll(PDO::FETCH_KEY_PAIR);
$g = $db->query("SELECT kode, kode||' - '||nama FROM gejala ORDER BY kode")->fetchAll(PDO::FETCH_KEY_PAIR);
$cf = []; foreach ([1, 0.8, 0.6, 0.4, -0.4, -0.6, -0.8, -1] as $v) $cf[(string)$v] = $v;
crud(['aktif' => 'aturan', 'judul' => 'Aturan & Bobot', 'table' => 'cf_rule', 'pk' => 'id',
  'sql' => "SELECT c.id, p.nama penyakit, g.kode||' - '||g.nama gejala, c.cf FROM cf_rule c JOIN penyakit p ON p.kode=c.penyakit_kode JOIN gejala g ON g.kode=c.gejala_kode ORDER BY c.penyakit_kode, c.gejala_kode",
  'kolom' => ['penyakit' => 'Penyakit', 'gejala' => 'Gejala Terkait', 'cf' => 'CF Pakar'],
  'fields' => ['penyakit_kode' => ['Penyakit', 'select', $p], 'gejala_kode' => ['Gejala Terkait', 'select', $g], 'cf' => ['CF Pakar', 'select', $cf]]]);
