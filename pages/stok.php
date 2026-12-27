<?php
require '../config/koneksi.php';
wajibAdmin();
$m = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $id = (int)($_POST['barang_id'] ?? 0);
    $n = (int)($_POST['jumlah'] ?? 0);
    $jenis = ($_POST['jenis'] ?? '') === 'keluar' ? 'keluar' : 'masuk';
    if ($n < 1) $m = 'Jumlah minimal 1.';
    else {
        $db->beginTransaction();
        $s = $jenis === 'masuk'
            ? q('UPDATE barang SET stok=stok+? WHERE id=?', [$n,$id])
            : q('UPDATE barang SET stok=stok-? WHERE id=? AND stok>=?', [$n,$id,$n]);
        if ($s->rowCount()) {
            q('INSERT INTO transaksi (barang_id,jenis,jumlah) VALUES (?,?,?)', [$id,$jenis,$n]);
            $db->commit();
            ke('stok.php');
        }
        $db->rollBack();
        $m = 'Stok tidak mencukupi atau barang tidak ditemukan.';
    }
}
atas('Stok masuk dan keluar'); pesan($m); ?>
<section>
<form method="post" class="filter"><?= token() ?>
  <select name="barang_id" required aria-label="Barang">
    <?php foreach (q('SELECT * FROM barang ORDER BY nama') as $b): ?>
    <option value="<?= $b['id'] ?>"><?= e($b['nama']) ?> (stok <?= $b['stok'] ?>)</option>
    <?php endforeach ?>
  </select>
  <select name="jenis" aria-label="Jenis"><option value="masuk">Masuk</option><option value="keluar">Keluar</option></select>
  <input type="number" name="jumlah" min="1" placeholder="Jumlah" required>
  <button>Catat stok</button>
</form>
</section>
<section class="tabel">
<table>
  <tr><th>Waktu</th><th>Barang</th><th>Jenis</th><th>Jumlah</th></tr>
  <?php foreach (q('SELECT t.*, b.nama FROM transaksi t JOIN barang b ON b.id=t.barang_id ORDER BY t.id DESC LIMIT 50') as $t): ?>
  <tr><td><?= e($t['tanggal']) ?></td><td><?= e($t['nama']) ?></td><td><?= e($t['jenis']) ?></td><td><?= $t['jumlah'] ?></td></tr>
  <?php endforeach ?>
</table>
</section>
<?php bawah();
