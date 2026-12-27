<?php
require '../config/koneksi.php';
wajibAdmin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $id = (int)$_POST['id'];
    if ($id !== (int)$_SESSION['id']) {
        if (isset($_POST['hapus'])) q('DELETE FROM users WHERE id=?', [$id]);
        else q('UPDATE users SET role=? WHERE id=?', [$_POST['role'] === 'admin' ? 'admin' : 'user', $id]);
    }
    ke('users.php');
}
atas('Pengguna'); ?>
<section class="tabel">
<table>
  <tr><th>Username</th><th>Peran dan aksi</th></tr>
  <?php foreach (q('SELECT id, username, role FROM users ORDER BY username') as $u): ?>
  <tr><td><?= e($u['username']) ?></td><td>
    <?php if ($u['id'] == $_SESSION['id']): ?>admin (akun kamu)
    <?php else: ?>
    <form method="post"><?= token() ?><input type="hidden" name="id" value="<?= $u['id'] ?>">
      <select name="role" aria-label="Peran"><option value="user">user</option><option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option></select>
      <button>Simpan</button>
      <button class="link" name="hapus" onclick="return confirm('Hapus pengguna ini?')">Hapus</button>
    </form>
    <?php endif ?>
  </td></tr>
  <?php endforeach ?>
</table>
</section>
<?php bawah();
