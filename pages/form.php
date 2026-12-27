<?php
require_once '../config/koneksi.php';
wajibAdmin();
$id = (int)($id ?? 0);
$b = $id ? q('SELECT * FROM barang WHERE id=?', [$id])->fetch() : ['nama'=>'','kategori_id'=>0,'stok'=>0,'foto'=>null];
if (!$b) ke('dashboard.php');
$m = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $nama = trim($_POST['nama'] ?? '');
    $kat = (int)($_POST['kategori_id'] ?? 0);
    $stok = max(0, (int)($_POST['stok'] ?? 0));
    $foto = $b['foto'];
    $f = $_FILES['foto'] ?? null;
    if ($nama === '' || !q('SELECT id FROM kategori WHERE id=?', [$kat])->fetch()) $m = 'Isi nama dan pilih kategori.';
    elseif ($f && $f['error'] !== UPLOAD_ERR_NO_FILE) {
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if ($f['error'] || $f['size'] > 2*1024*1024 || !in_array($ext, ['jpg','jpeg','png','webp']) || !getimagesize($f['tmp_name']))
            $m = 'Foto harus JPG, PNG, atau WEBP, maksimal 2 MB.';
        else {
            $foto = bin2hex(random_bytes(8)).".$ext";
            if (!move_uploaded_file($f['tmp_name'], "../assets/uploads/$foto")) $m = 'Foto gagal disimpan.';
        }
    }
    if (!$m) {
        if ($id) {
            q('UPDATE barang SET nama=?, kategori_id=?, foto=? WHERE id=?', [$nama,$kat,$foto,$id]);
            if ($b['foto'] && $b['foto'] !== $foto) @unlink('../assets/uploads/'.$b['foto']);
        } else {
            q('INSERT INTO barang (nama,kategori_id,stok,foto) VALUES (?,?,?,?)', [$nama,$kat,$stok,$foto]);
            if ($stok) q("INSERT INTO transaksi (barang_id,jenis,jumlah) VALUES (?,'masuk',?)", [$db->lastInsertId(),$stok]);
        }
        ke('dashboard.php');
    }
    $b['nama'] = $nama; $b['kategori_id'] = $kat;
}
atas($id ? 'Ubah barang' : 'Tambah barang'); pesan($m); ?>
<section>
<form method="post" enctype="multipart/form-data" class="form"><?= token() ?>
  <label>Nama barang <input name="nama" maxlength="150" value="<?= e($b['nama']) ?>" required></label>
  <label>Kategori
    <select name="kategori_id" required>
      <option value="">Pilih kategori</option>
      <?php foreach (q('SELECT * FROM kategori ORDER BY nama') as $k): ?>
      <option value="<?= $k['id'] ?>" <?= $b['kategori_id'] == $k['id'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option>
      <?php endforeach ?>
    </select>
  </label>
  <?php if (!$id): ?><label>Stok awal <input type="number" name="stok" min="0" value="0"></label><?php endif ?>
  <label>Foto (maks. 2 MB) <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp"></label>
  <button>Simpan barang</button>
</form>
</section>
<?php bawah();
