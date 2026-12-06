<?php
require_once __DIR__ . '/inc/layout.php';
require_once __DIR__ . '/inc/cf.php';
$db = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valid = array_column(SKALA, 0);
    $kodeG = $db->query('SELECT kode FROM gejala')->fetchAll(PDO::FETCH_COLUMN);
    $jawaban = [];
    foreach ((array)($_POST['g'] ?? []) as $kode => $v) {
        if (in_array($kode, $kodeG, true) && in_array((string)$v, $valid, true)) $jawaban[$kode] = (float)$v;
    }
    if (!array_filter($jawaban, fn($v) => $v > 0)) { $_SESSION['err'] = 'Pilih minimal satu gejala yang Anda rasakan (selain "Tidak Mengalami").'; header('Location: konsultasi.php'); exit; }
    $hasil = diagnosa($db, $jawaban);
    $db->prepare('INSERT INTO konsultasi(waktu,jawaban,hasil) VALUES(?,?,?)')
       ->execute([date('Y-m-d H:i:s'), json_encode($jawaban), json_encode($hasil)]);
    header('Location: hasil.php?id=' . $db->lastInsertId()); exit;
}

$err = $_SESSION['err'] ?? null; unset($_SESSION['err']);
$qs = $db->query('SELECT q.kode, q.teks, q.gejala_kode FROM pertanyaan q JOIN gejala g ON g.kode=q.gejala_kode ORDER BY q.gejala_kode')->fetchAll();
page_head('Konsultasi'); ?>
<h1>Konsultasi Gejala</h1>
<p class="lead">Pilih tingkat keyakinan Anda untuk setiap gejala yang ditanyakan.</p>
<div class="notice warn"><strong class="cap">ISI YANG HANYA ANDA RASAKAN</strong>
  Tidak semua pertanyaan wajib dijawab. Lewati gejala yang tidak Anda alami; cukup isi gejala yang benar-benar terasa.
  <ul class="legend"><?php foreach (SKALA as $s): ?><li><b><?= $s[0] ?></b> = <?= e($s[1]) ?></li><?php endforeach; ?></ul>
</div>
<?php if ($err): ?><div class="notice danger"><?= e($err) ?></div><?php endif; ?>
<form method="post" id="f">
<?php foreach ($qs as $i => $q): ?>
  <div class="q"><div class="no">PERTANYAAN <?= $i + 1 ?></div><p><?= e($q['teks']) ?></p>
    <div class="opts">
    <?php foreach (SKALA as $s): ?>
      <label><input type="radio" name="g[<?= e($q['gejala_kode']) ?>]" value="<?= $s[0] ?>"><span><?= e($s[1]) ?></span></label>
    <?php endforeach; ?>
    </div></div>
<?php endforeach; ?>
  <div class="submitbar"><span class="small"><b id="n">0</b> gejala terisi &middot; klik pilihan yang sama sekali lagi untuk mengosongkan</span>
    <button class="btn" type="submit">Lihat hasil diagnosa</button></div>
</form>
<script>
// Radio dapat dikosongkan kembali dengan klik ulang; hitung gejala terisi.
const f=document.getElementById('f'),n=document.getElementById('n');
const hitung=()=>{n.textContent=new Set([...f.querySelectorAll('input:checked')].map(i=>i.name)).size};
f.addEventListener('mousedown',e=>{const i=e.target.closest('label')?.querySelector('input');if(i)i.dataset.was=i.checked?'1':''});
f.addEventListener('click',e=>{const i=e.target.closest('label')?.querySelector('input');if(i&&i.dataset.was==='1'){i.checked=false;i.dataset.was=''}hitung()});
f.addEventListener('change',hitung);
</script>
<?php page_foot();
