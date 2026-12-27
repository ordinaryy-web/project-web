<?php
require '../config/koneksi.php';
wajibAdmin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $id = (int)$_POST['id'];
    $foto = q('SELECT foto FROM barang WHERE id=?', [$id])->fetchColumn();
    q('DELETE FROM barang WHERE id=?', [$id]);
    if ($foto) @unlink("../assets/uploads/$foto");
}
ke('dashboard.php');
