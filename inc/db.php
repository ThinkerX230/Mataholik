<?php
// Koneksi SQLite + pembuatan tabel + seed data dari rulebase (inc/data.json).
session_start();
define('ROOT', dirname(__DIR__));

const SKALA = [
    ['0',   'Tidak Mengalami'],
    ['0.2', 'Ragu / Tidak Tahu'],
    ['0.4', 'Mungkin'],
    ['0.6', 'Kemungkinan Besar'],
    ['0.8', 'Hampir Pasti'],
    ['1',   'Pasti'],
];

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    if (!is_dir(ROOT . '/data')) mkdir(ROOT . '/data', 0777, true);
    $file = ROOT . '/data/mataholik.sqlite';
    $baru = !file_exists($file);
    $pdo = new PDO('sqlite:' . $file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS penyakit(kode TEXT PRIMARY KEY, nama TEXT, bagian TEXT, deskripsi TEXT, penyebab TEXT, penanganan TEXT, darurat INTEGER DEFAULT 0);
    CREATE TABLE IF NOT EXISTS gejala(kode TEXT PRIMARY KEY, nama TEXT, deskripsi TEXT);
    CREATE TABLE IF NOT EXISTS pertanyaan(kode TEXT PRIMARY KEY, teks TEXT, gejala_kode TEXT);
    CREATE TABLE IF NOT EXISTS cf_rule(id INTEGER PRIMARY KEY AUTOINCREMENT, penyakit_kode TEXT, gejala_kode TEXT, cf REAL);
    CREATE TABLE IF NOT EXISTS rule(id INTEGER PRIMARY KEY AUTOINCREMENT, gejala TEXT, penyakit_kode TEXT);
    CREATE TABLE IF NOT EXISTS konsultasi(id INTEGER PRIMARY KEY AUTOINCREMENT, waktu TEXT, jawaban TEXT, hasil TEXT);
    CREATE TABLE IF NOT EXISTS admin(username TEXT PRIMARY KEY, password TEXT);
    ");
    if ($baru) seed($pdo);
    return $pdo;
}

function seed(PDO $pdo): void {
    $d = json_decode(file_get_contents(__DIR__ . '/data.json'), true);
    $pdo->beginTransaction();
    $s = $pdo->prepare('INSERT INTO penyakit VALUES(?,?,?,?,?,?,?)');
    foreach ($d['penyakit'] as $p) $s->execute([$p['kode'], $p['nama'], $p['bagian'], $p['deskripsi'], $p['penyebab'], $p['penanganan'], $p['darurat'] ? 1 : 0]);
    $g = $pdo->prepare('INSERT INTO gejala VALUES(?,?,?)');
    $q = $pdo->prepare('INSERT INTO pertanyaan VALUES(?,?,?)');
    foreach ($d['gejala'] as $i => $x) {
        $g->execute([$x['kode'], $x['nama'], $x['deskripsi']]);
        $q->execute([sprintf('Q%02d', $i + 1), $x['pertanyaan'], $x['kode']]);
    }
    $c = $pdo->prepare('INSERT INTO cf_rule(penyakit_kode,gejala_kode,cf) VALUES(?,?,?)');
    foreach ($d['cf'] as $x) $c->execute([$x['penyakit'], $x['gejala'], $x['cf']]);
    $r = $pdo->prepare('INSERT INTO rule(gejala,penyakit_kode) VALUES(?,?)');
    foreach ($d['rules'] as $x) $r->execute([implode(',', $x['gejala']), $x['penyakit']]);
    $pdo->prepare('INSERT INTO admin VALUES(?,?)')->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT)]);
    $pdo->commit();
}
