<?php
require_once __DIR__ . '/_crud.php';
$g = db()->query("SELECT kode, kode||' - '||nama FROM gejala ORDER BY kode")->fetchAll(PDO::FETCH_KEY_PAIR);
crud(['aktif' => 'pertanyaan', 'judul' => 'Daftar Pertanyaan', 'table' => 'pertanyaan', 'pk' => 'kode',
  'kolom' => ['kode' => 'Kode Pertanyaan', 'teks' => 'Pertanyaan', 'gejala_kode' => 'Gejala Termasuk'],
  'fields' => ['kode' => ['Kode Pertanyaan', 'text', null], 'teks' => ['Pertanyaan', 'textarea', null], 'gejala_kode' => ['Gejala Termasuk', 'select', $g]]]);
