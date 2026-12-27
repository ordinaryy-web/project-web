<?php
require '../config/koneksi.php';
$peran ??= 'user';
$m = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $u = q('SELECT * FROM users WHERE username=?', [trim($_POST['username'])])->fetch();
    if ($u && $u['role'] === $peran && password_verify($_POST['password'], $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = $u['id'];
        ke('../pages/dashboard.php');
    }
    $m = 'Username atau password salah.';
}
atas($peran === 'admin' ? 'Masuk sebagai admin' : 'Masuk sebagai user'); pesan($m); ?>
<section>
<form method="post" class="form"><?= token() ?>
  <label>Username <input name="username" required></label>
  <label>Password <input type="password" name="password" required></label>
  <button>Masuk</button>
  <?php if ($peran === 'admin'): ?><p><a href="login.php">Masuk sebagai user</a></p>
  <?php else: ?><p>Belum punya akun? <a href="register.php">Daftar</a></p><p><a href="login_admin.php">Masuk sebagai admin</a></p><?php endif ?>
</form>
</section>
<?php bawah();
