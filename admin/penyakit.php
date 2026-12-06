<?php
require_once __DIR__ . '/_crud.php';
crud(['aktif' => 'penyakit', 'judul' => 'Daftar Penyakit', 'table' => 'penyakit', 'pk' => 'kode',
  'kolom' => ['kode' => 'Kode Penyakit', 'nama' => 'Nama Penyakit', 'penanganan' => 'Penanganan'],
  'fields' => ['kode' => ['Kode Penyakit', 'text', null], 'nama' => ['Nama Penyakit', 'text', null], 'bagian' => ['Bagian Mata', 'textarea', null],
               'deskripsi' => ['Deskripsi', 'textarea', null], 'penyebab' => ['Penyebab', 'textarea', null], 'penanganan' => ['Penanganan', 'textarea', null],
               'darurat' => ['Kondisi darurat', 'select', ['0' => 'Tidak', '1' => 'Ya']]],
  'hapus' => function ($db, $id) { $db->prepare('DELETE FROM cf_rule WHERE penyakit_kode=?')->execute([$id]); $db->prepare('DELETE FROM rule WHERE penyakit_kode=?')->execute([$id]); }]);
