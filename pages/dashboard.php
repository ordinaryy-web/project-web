<?php
require '../config/koneksi.php';
wajibLogin();
$cari = trim($_GET['cari'] ?? '');
$kat = (int)($_GET['kategori'] ?? 0);
$sql = 'SELECT b.*, k.nama AS kategori FROM barang b JOIN kategori k ON k.id=b.kategori_id WHERE b.nama LIKE ?';
$p = ["%$cari%"];
if ($kat) { $sql .= ' AND b.kategori_id=?'; $p[] = $kat; }
$barang = q("$sql ORDER BY b.nama", $p)->fetchAll();
atas('Daftar barang'); ?>
<section class="banner">
  <h2>Halo, <?= e($_SESSION['user']) ?></h2>
  <p><?= admin() ? 'Pantau stok dan proses permintaan yang masuk.' : 'Pilih barang yang kamu butuhkan, lalu ajukan permintaan.' ?></p>
  <a href="permintaan.php">Lihat permintaan</a>
</section>
<?php if (admin()):
  $angka = q("SELECT (SELECT COUNT(*) FROM barang) AS `Jenis barang`, (SELECT COALESCE(SUM(stok),0) FROM barang) AS `Total stok`,
    (SELECT COUNT(*) FROM barang WHERE stok<=5) AS `Stok menipis/habis`, (SELECT COUNT(*) FROM permintaan WHERE status='Pending') AS `Permintaan pending`")->fetch(); ?>
<section class="grid ringkas">
  <?php foreach ($angka as $label => $n): ?><article><h2 data-angka="<?= (int)$n ?>"><?= (int)$n ?></h2><p><?= e($label) ?></p></article><?php endforeach ?>
</section>
<section class="panel">
  <h2>Perlu segera diisi</h2>
  <div class="chips">
  <?php foreach (q('SELECT nama, stok FROM barang WHERE stok<=5 ORDER BY stok LIMIT 8') as $r): ?>
    <a class="<?= $r['stok'] == 0 ? 'habis' : 'menipis' ?>" href="stok.php"><?= e($r['nama']) ?>: <?= (int)$r['stok'] ?></a>
  <?php endforeach ?>
  </div>
</section>
<section class="panel">
  <h2>Stok per kategori</h2>
  <?php $grafik = q('SELECT k.nama, COALESCE(SUM(b.stok),0) AS total FROM kategori k LEFT JOIN barang b ON b.kategori_id=k.id GROUP BY k.id, k.nama ORDER BY total DESC')->fetchAll();
  $maks = max([1, ...array_column($grafik, 'total')]);
  foreach ($grafik as $g): ?>
  <div class="batang"><span><?= e($g['nama']) ?></span><i style="width:<?= round($g['total'] / $maks * 100) ?>%"></i><b><?= (int)$g['total'] ?></b></div>
  <?php endforeach ?>
</section>
<?php endif ?>
<section>
<form class="filter">
  <input name="cari" value="<?= e($cari) ?>" placeholder="Cari nama barang">
  <select name="kategori">
    <option value="0">Semua kategori</option>
    <?php foreach (q('SELECT * FROM kategori ORDER BY nama') as $k): ?>
    <option value="<?= $k['id'] ?>" <?= $kat == $k['id'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option>
    <?php endforeach ?>
  </select>
  <button>Cari</button>
  <?php if (admin()): ?><a class="tombol" href="tambah.php">Tambah barang</a><?php endif ?>
</form>
<div class="filter">
  <select id="status" aria-label="Status"><option value="">Semua status</option><option>Tersedia</option><option>Menipis</option><option>Habis</option></select>
  <select id="urut" aria-label="Urutkan"><option value="nama">Urut nama</option><option value="sedikit">Stok paling sedikit</option><option value="banyak">Stok terbanyak</option></select>
</div>
<p id="hitung" aria-live="polite"></p>
<div class="grid" id="daftar">
<?php foreach ($barang as $b):
  $status = $b['stok'] == 0 ? 'Habis' : ($b['stok'] <= 5 ? 'Menipis' : 'Tersedia'); ?>
  <article class="barang" data-nama="<?= e($b['nama']) ?>" data-stok="<?= $b['stok'] ?>" data-status="<?= $status ?>" data-kategori="<?= e($b['kategori']) ?>">
    <?php if ($b['foto']): ?><img src="../assets/uploads/<?= e($b['foto']) ?>" alt="<?= e($b['nama']) ?>">
    <?php else: ?><div class="kosong" style="--h:<?= $b['kategori_id'] * 57 ?>"><?= e(mb_substr($b['nama'], 0, 1)) ?></div><?php endif ?>
    <h2><?= e($b['nama']) ?></h2>
    <p><?= e($b['kategori']) ?></p>
    <p>Stok <?= $b['stok'] ?> <span class="<?= strtolower($status) ?>"><?= $status ?></span></p>
    <meter min="0" max="50" low="6" high="20" optimum="50" value="<?= min(50, $b['stok']) ?>" aria-label="Tingkat stok"></meter>
    <button type="button" class="link detail">Lihat detail</button>
    <?php if (admin()): ?>
    <div class="aksi">
      <a href="edit.php?id=<?= $b['id'] ?>">Ubah</a>
      <form method="post" action="hapus.php" onsubmit="return confirm('Hapus barang ini?')">
        <?= token() ?><input type="hidden" name="id" value="<?= $b['id'] ?>"><button class="link">Hapus</button>
      </form>
    </div>
    <?php elseif ($b['stok'] > 0): ?>
    <div class="aksi"><a href="permintaan.php?barang=<?= $b['id'] ?>">Minta barang</a></div>
    <?php endif ?>
  </article>
<?php endforeach ?>
</div>
<?php if (!$barang) echo '<p>Barang tidak ditemukan.</p>'; ?>
</section>
<dialog id="modal"><div></div><h2></h2><p></p><form method="dialog"><button>Tutup</button></form></dialog>
<?php bawah();
