<?php
require '../config/koneksi.php';
$m = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $u = trim($_POST['username']); $p = $_POST['password'];
    if (strlen($u) < 3 || strlen($u) > 50 || strlen($p) < 6) $m = 'Username 3-50 karakter, password minimal 6 karakter.';
    elseif (q('SELECT id FROM users WHERE username=?', [$u])->fetch()) $m = 'Username sudah dipakai.';
    else {
        q('INSERT INTO users (username,password) VALUES (?,?)', [$u, password_hash($p, PASSWORD_DEFAULT)]);
        ke('login.php');
    }
}
atas('Daftar'); pesan($m); ?>
<section>
<form method="post" class="form"><?= token() ?>
  <label>Username <input name="username" required></label>
  <label>Password <input type="password" name="password" minlength="6" required></label>
  <button>Daftar</button>
  <p>Sudah punya akun? <a href="login.php">Masuk</a></p>
</form>
</section>
<?php bawah();
