<?php
require_once __DIR__ . '/inc/layout.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = db()->prepare('SELECT * FROM admin WHERE username=?'); $st->execute([$_POST['username'] ?? '']);
    $u = $st->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) { $_SESSION['admin'] = $u['username']; header('Location: admin/index.php'); exit; }
    $err = 'Username atau password salah.';
}
page_head('Login'); ?>
<div class="panel tint login"><h2>Login Admin</h2>
<?php if ($err): ?><div class="notice danger"><?= e($err) ?></div><?php endif; ?>
<form method="post" class="form">
  <label>Username<input type="text" name="username" autofocus required></label>
  <label>Password<input type="password" name="password" required></label>
  <div><button class="btn" type="submit">Login</button></div>
</form></div>
<?php page_foot();
