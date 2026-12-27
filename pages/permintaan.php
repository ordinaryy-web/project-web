<?php
require '../config/koneksi.php';
wajibLogin();
$m = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    if (admin()) {
        $status = ($_POST['aksi'] ?? '') === 'setuju' ? 'Disetujui' : 'Ditolak';
        $db->beginTransaction();
        $r = q("SELECT * FROM permintaan WHERE id=? AND status='Pending' FOR UPDATE", [(int)$_POST['id']])->fetch();
        if ($r && $status === 'Disetujui') {
            if (q('UPDATE barang SET stok=stok-? WHERE id=? AND stok>=?', [$r['jumlah'],$r['barang_id'],$r['jumlah']])->rowCount())
                q("INSERT INTO transaksi (barang_id,jenis,jumlah) VALUES (?,'keluar',?)", [$r['barang_id'],$r['jumlah']]);
            else { $m = 'Stok tidak mencukupi.'; $r = false; }
        }
        if ($r) q('UPDATE permintaan SET status=? WHERE id=?', [$status,$r['id']]);
        $db->commit();
    } else {
        $b = q('SELECT id, stok FROM barang WHERE id=?', [(int)($_POST['barang_id'] ?? 0)])->fetch();
        $n = (int)($_POST['jumlah'] ?? 0);
        if (!$b || $n < 1 || $n > $b['stok']) $m = 'Jumlah harus antara 1 dan stok yang tersedia.';
        else {
            q('INSERT INTO permintaan (user_id,barang_id,jumlah) VALUES (?,?,?)', [$_SESSION['id'],$b['id'],$n]);
            ke('permintaan.php');
        }
    }
}
$sql = 'SELECT p.*, b.nama, u.username FROM permintaan p JOIN barang b ON b.id=p.barang_id JOIN users u ON u.id=p.user_id';
$data = admin() ? q("$sql ORDER BY p.id DESC") : q("$sql WHERE p.user_id=? ORDER BY p.id DESC", [$_SESSION['id']]);
atas('Permintaan barang'); pesan($m); ?>
<?php if (!admin()): ?>
<section>
<form method="post" class="filter"><?= token() ?>
  <select name="barang_id" aria-label="Barang" required>
    <?php foreach (q('SELECT * FROM barang WHERE stok>0 ORDER BY nama') as $b): ?>
    <option value="<?= $b['id'] ?>" <?= ($_GET['barang'] ?? 0) == $b['id'] ? 'selected' : '' ?>><?= e($b['nama']) ?> (stok <?= $b['stok'] ?>)</option>
    <?php endforeach ?>
  </select>
  <input type="number" name="jumlah" min="1" placeholder="Jumlah" required>
  <button>Ajukan permintaan</button>
</form>
</section>
<?php endif ?>
<section class="tabel">
<table>
  <tr><th>Waktu</th><th>Pemohon</th><th>Barang</th><th>Jumlah</th><th>Status</th><?php if (admin()) echo '<th>Aksi</th>'; ?></tr>
  <?php foreach ($data as $r): ?>
  <tr><td><?= e($r['tanggal']) ?></td><td><?= e($r['username']) ?></td><td><?= e($r['nama']) ?></td><td><?= $r['jumlah'] ?></td>
    <td><span class="<?= strtolower($r['status']) ?>"><?= $r['status'] ?></span></td>
    <?php if (admin()): ?><td><?php if ($r['status'] === 'Pending'): ?>
      <form method="post"><?= token() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
      <button name="aksi" value="setuju">Setujui</button><button class="link" name="aksi" value="tolak">Tolak</button></form>
    <?php endif ?></td><?php endif ?>
  </tr>
  <?php endforeach ?>
</table>
</section>
<?php bawah();
