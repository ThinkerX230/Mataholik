<?php
require_once __DIR__ . '/../inc/layout.php';
require_admin();

/**
 * Halaman CRUD generik.
 * cfg: aktif, judul, table, pk, auto(bool), kolom[field=>label], fields[field=>[label,type,opts]], sql(opsional), hapus(callable opsional)
 */
function crud(array $c): void {
    $db = db(); $pk = $c['pk']; $self = basename($_SERVER['PHP_SELF']);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (($_POST['aksi'] ?? '') === 'hapus') {
            $db->prepare("DELETE FROM {$c['table']} WHERE $pk=?")->execute([$_POST['id']]);
            if (!empty($c['hapus'])) $c['hapus']($db, $_POST['id']);
        } else {
            $f = array_keys($c['fields']); $v = [];
            foreach ($f as $x) $v[] = trim($_POST[$x] ?? '');
            if (($_POST['asal'] ?? '') !== '') {
                $set = implode(',', array_map(fn($x) => "$x=?", array_filter($f, fn($x) => $x !== $pk)));
                $vals = array_values(array_filter($v, fn($k) => $f[$k] !== $pk, ARRAY_FILTER_USE_KEY));
                $db->prepare("UPDATE {$c['table']} SET $set WHERE $pk=?")->execute([...$vals, $_POST['asal']]);
            } else {
                $db->prepare("INSERT INTO {$c['table']}(" . implode(',', $f) . ') VALUES(' . implode(',', array_fill(0, count($f), '?')) . ')')->execute($v);
            }
        }
        header("Location: $self"); exit;
    }
    $edit = null;
    if (isset($_GET['ubah'])) { $st = $db->prepare("SELECT * FROM {$c['table']} WHERE $pk=?"); $st->execute([$_GET['ubah']]); $edit = $st->fetch() ?: null; }
    $rows = $db->query($c['sql'] ?? "SELECT * FROM {$c['table']} ORDER BY $pk")->fetchAll();

    page_head($c['judul'], true, $c['aktif']); ?>
<h1><?= e($c['judul']) ?></h1>
<p class="lead"><?= count($rows) ?> data</p>
<div class="tblwrap"><table class="tbl"><tr><?php foreach ($c['kolom'] as $l): ?><th><?= e($l) ?></th><?php endforeach; ?><th></th></tr>
<?php foreach ($rows as $r): ?><tr>
  <?php foreach ($c['kolom'] as $f => $_): ?><td><?= e($r[$f]) ?></td><?php endforeach; ?>
  <td class="act"><a class="btn alt sm" href="?ubah=<?= urlencode($r[$pk]) ?>#form">Ubah</a>
    <form method="post" onsubmit="return confirm('Hapus data ini?')"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= e($r[$pk]) ?>"><button class="btn del sm">Hapus</button></form></td>
</tr><?php endforeach; ?></table></div>

<div class="sec" id="form"><h2><?= $edit ? 'Ubah data' : 'Tambah data' ?></h2>
<form method="post" class="form">
  <input type="hidden" name="asal" value="<?= $edit ? e($edit[$pk]) : '' ?>">
  <?php foreach ($c['fields'] as $f => [$label, $type, $opts]): $val = $edit[$f] ?? ''; $ro = ($f === $pk && $edit) ? 'readonly' : ''; ?>
    <label><?= e($label) ?>
    <?php if ($type === 'textarea'): ?><textarea name="<?= $f ?>" required><?= e($val) ?></textarea>
    <?php elseif ($type === 'select'): ?><select name="<?= $f ?>"><?php foreach ($opts as $k => $t): ?><option value="<?= e($k) ?>" <?= (string)$val === (string)$k ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select>
    <?php else: ?><input type="text" name="<?= $f ?>" value="<?= e($val) ?>" <?= $ro ?> required><?php endif; ?>
    </label>
  <?php endforeach; ?>
  <div><button class="btn" type="submit">Simpan</button> <?php if ($edit): ?><a class="btn alt" href="<?= $self ?>">Batal</a><?php endif; ?></div>
</form></div>
<?php page_foot(); }
