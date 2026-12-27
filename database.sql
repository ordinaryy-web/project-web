CREATE DATABASE IF NOT EXISTS inventaris CHARACTER SET utf8mb4;
USE inventaris;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user'
);
CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL UNIQUE
);
CREATE TABLE barang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kategori_id INT NOT NULL,
  nama VARCHAR(150) NOT NULL,
  stok INT UNSIGNED NOT NULL DEFAULT 0,
  foto VARCHAR(100),
  FOREIGN KEY (kategori_id) REFERENCES kategori(id)
);
CREATE TABLE transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  barang_id INT NOT NULL,
  jenis ENUM('masuk','keluar') NOT NULL,
  jumlah INT UNSIGNED NOT NULL,
  tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE
);
CREATE TABLE permintaan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  barang_id INT NOT NULL,
  jumlah INT UNSIGNED NOT NULL,
  status ENUM('Pending','Disetujui','Ditolak') NOT NULL DEFAULT 'Pending',
  tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE
);
-- akun demo: admin / password dan user / password
INSERT INTO users (username,password,role) VALUES ('admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin'),('user','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','user');
INSERT INTO kategori (nama) VALUES ('Elektronik'),('Alat Tulis'),('Furnitur'),('Kebersihan'),('Jaringan'),('Perlengkapan Lab');
INSERT INTO barang (kategori_id,nama,stok) VALUES
(1,'Mouse Wireless',42),
(1,'Keyboard Mekanikal',18),
(1,'Monitor 24 Inci',7),
(1,'Proyektor',3),
(1,'Printer Inkjet',5),
(1,'Webcam HD',14),
(1,'Speaker Aktif',0),
(1,'Flashdisk 64GB',65),
(2,'Kertas A4',120),
(2,'Pulpen Hitam',240),
(2,'Spidol Papan Tulis',86),
(2,'Buku Catatan',95),
(2,'Stapler',22),
(2,'Map Plastik',150),
(2,'Penghapus Papan',4),
(3,'Kursi Kantor',16),
(3,'Meja Kerja',9),
(3,'Lemari Arsip',4),
(3,'Rak Buku',6),
(3,'Papan Tulis',11),
(3,'Kursi Lipat',58),
(4,'Sapu',25),
(4,'Kain Pel',17),
(4,'Cairan Pembersih Lantai',32),
(4,'Tisu Gulung',110),
(4,'Tempat Sampah',13),
(4,'Sabun Cuci Tangan',2),
(5,'Router WiFi',8),
(5,'Switch 16 Port',5),
(5,'Kabel LAN 10m',47),
(5,'Konektor RJ45',300),
(5,'Access Point',0),
(5,'Tang Crimping',6),
(6,'Solder Listrik',19),
(6,'Multimeter',12),
(6,'Obeng Set',15),
(6,'Breadboard',74),
(6,'Arduino Uno',28),
(6,'Sensor Ultrasonik',36);
INSERT INTO transaksi (barang_id,jenis,jumlah,tanggal) SELECT id,'masuk',stok+IF(id%3=0,10,0),NOW()-INTERVAL (id+10) DAY FROM barang WHERE stok>0 OR id%3=0;
INSERT INTO transaksi (barang_id,jenis,jumlah,tanggal) SELECT id,'keluar',10,NOW()-INTERVAL (id%9) DAY FROM barang WHERE id%3=0;
INSERT INTO permintaan (user_id,barang_id,jumlah,status) VALUES (2,1,2,'Pending'),(2,9,5,'Pending'),(2,16,1,'Disetujui'),(2,4,2,'Ditolak');
UPDATE barang SET stok=stok-1 WHERE id=16;
INSERT INTO transaksi (barang_id,jenis,jumlah) VALUES (16,'keluar',1);
