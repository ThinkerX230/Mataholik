<?php
require_once __DIR__ . '/db.php';

function page_head(string $title, bool $admin = false, string $aktif = ''): void {
    $r = $admin ? '../' : '';
    ?><!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?> | Mataholik</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $r ?>assets/style.css">
</head><body>
<header class="topbar"><div class="in">
  <a href="<?= $r ?>index.php"><img src="<?= $r ?>assets/logo.png" alt="Mataholik Eye Expert"></a>
  <div class="side"><?php if ($admin): ?><a href="<?= $r ?>logout.php">Keluar</a><?php elseif (!empty($_SESSION['admin'])): ?><a href="<?= $r ?>admin/index.php">Admin</a><?php else: ?><a href="<?= $r ?>login.php">Login</a><?php endif; ?></div>
</div></header>
<?php if ($admin): ?>
<nav class="nav"><div class="in">
<?php foreach (['index' => 'Dashboard', 'gejala' => 'Gejala', 'penyakit' => 'Penyakit', 'pertanyaan' => 'Pertanyaan', 'aturan' => 'Aturan'] as $k => $v): ?>
  <a href="<?= $k ?>.php" class="<?= $aktif === $k ? 'on' : '' ?>"><?= $v ?></a>
<?php endforeach; ?>
</div></nav>
<?php endif; ?>
<main class="wrap">
<?php }

function page_foot(): void { ?>
</main>
<div class="foot">Sistem pakar ini dibuat untuk keperluan tugas akademik dan bukan pengganti pemeriksaan dokter.</div>
</body></html>
<?php }

function require_admin(): void {
    if (empty($_SESSION['admin'])) { header('Location: ../login.php'); exit; }
}
