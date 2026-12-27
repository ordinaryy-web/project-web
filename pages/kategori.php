<?php
require '../config/koneksi.php';
wajibAdmin();
$m = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $id = (int)($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    try {
        if (isset($_POST['hapus'])) q('DELETE FROM kategori WHERE id=?', [$id]);
        elseif ($nama === '') $m = 'Nama kategori wajib diisi.';
        elseif ($id) q('UPDATE kategori SET nama=? WHERE id=?', [$nama,$id]);
        else q('INSERT INTO kategori (nama) VALUES (?)', [$nama]);
    } catch (PDOException $x) {
        $m = isset($_POST['hapus']) ? 'Kategori masih dipakai oleh barang.' : 'Nama kategori sudah ada.';
    }
}
atas('Kategori'); pesan($m); ?>
<section>
<form method="post" class="filter"><?= token() ?>
  <input name="nama" maxlength="100" placeholder="Nama kategori baru" required><button>Tambah kategori</button>
</form>
<?php foreach (q('SELECT * FROM kategori ORDER BY nama') as $k): ?>
<form method="post" class="filter"><?= token() ?>
  <input type="hidden" name="id" value="<?= $k['id'] ?>">
  <input name="nama" maxlength="100" value="<?= e($k['nama']) ?>" aria-label="Nama kategori">
  <button>Simpan</button>
  <button class="link" name="hapus" formnovalidate onclick="return confirm('Hapus kategori ini?')">Hapus</button>
</form>
<?php endforeach ?>
</section>
<?php bawah();
