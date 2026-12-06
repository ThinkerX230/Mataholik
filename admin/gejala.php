<?php
require_once __DIR__ . '/_crud.php';
crud(['aktif' => 'gejala', 'judul' => 'Daftar Gejala', 'table' => 'gejala', 'pk' => 'kode',
  'kolom' => ['kode' => 'Kode Gejala', 'nama' => 'Nama Gejala', 'deskripsi' => 'Ciri-Ciri'],
  'fields' => ['kode' => ['Kode Gejala', 'text', null], 'nama' => ['Nama Gejala', 'text', null], 'deskripsi' => ['Ciri-Ciri', 'textarea', null]],
  'hapus' => function ($db, $id) { $db->prepare('DELETE FROM pertanyaan WHERE gejala_kode=?')->execute([$id]); $db->prepare('DELETE FROM cf_rule WHERE gejala_kode=?')->execute([$id]); }]);
