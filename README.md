# Sistem Manajemen Inventaris Barang
Aplikasi web untuk mencatat barang, kategori, serta stok masuk/keluar (PHP Native, PDO, MySQL, HTML5, CSS3).

## Instalasi (XAMPP/Laragon)
1. Salin folder `project-web` ke `htdocs` (XAMPP) atau `www` (Laragon). Butuh PHP 7.4+.
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, lalu Import file `database.sql`.
4. Sesuaikan user/password MySQL di `config/koneksi.php` bila perlu.
5. Buka http://localhost/project-web/

## Akun demo
| Peran | Halaman login | Username | Password |
|---|---|---|---|
| Admin | auth/login_admin.php | admin | password |
| User | auth/login.php | user | password |

## Hak akses
- Admin: kelola barang, kategori, stok, pengguna, serta menyetujui/menolak permintaan.
- User: lihat dan cari barang, ajukan permintaan, lihat status permintaannya.
