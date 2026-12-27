<?php
session_start();
$db = new PDO('mysql:host=localhost;dbname=inventaris;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$_SESSION['token'] ??= bin2hex(random_bytes(16));

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function q($sql, $p = []) { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
function ke($url) { header("Location: $url"); exit; }
function wajibLogin() {
    $u = q('SELECT id, username, role FROM users WHERE id=?', [$_SESSION['id'] ?? 0])->fetch();
    if (!$u) ke('../auth/login.php');
    $_SESSION['user'] = $u['username']; $_SESSION['role'] = $u['role'];
}
function admin() { return ($_SESSION['role'] ?? '') === 'admin'; }
function wajibAdmin() { wajibLogin(); if (!admin()) { http_response_code(403); exit('Halaman ini khusus admin.'); } }
function token() { return '<input type="hidden" name="token" value="'.e($_SESSION['token']).'">'; }
function cekToken() {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) exit('Sesi tidak valid. Muat ulang halaman.');
}
function atas($judul) { ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> | Inventaris</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header>
  <strong>Inventaris</strong>
  <button type="button" id="tema" class="link">Ganti tema</button>
  <?php if (!empty($_SESSION['user'])): ?>
  <nav>
    <a href="../pages/dashboard.php">Barang</a>
    <a href="../pages/permintaan.php">Permintaan</a>
    <?php if (admin()): ?>
    <a href="../pages/kategori.php">Kategori</a>
    <a href="../pages/stok.php">Stok</a>
    <a href="../pages/users.php">Pengguna</a>
    <?php endif ?>
    <a href="../auth/logout.php">Keluar (<?= e($_SESSION['user']) ?>)</a>
  </nav>
  <?php endif ?>
</header>
<main>
<h1><?= e($judul) ?></h1>
<?php }
function bawah() { echo '</main><footer>Sistem Manajemen Inventaris Barang</footer><script src="../assets/js/app.js"></script></body></html>'; }
function pesan($m) { if ($m) echo '<p class="pesan" role="alert">'.e($m).'</p>'; }
