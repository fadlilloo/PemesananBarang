DROP DATABASE IF EXISTS db_parkir; CREATE DATABASE db_parkir; USE db_parkir;
CREATE TABLE users(id_user INT AUTO_INCREMENT PRIMARY KEY,nama VARCHAR(100) NOT NULL,username VARCHAR(30) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,role ENUM('admin','petugas','owner','tamu') NOT NULL);
CREATE TABLE tarif(id_tarif INT AUTO_INCREMENT PRIMARY KEY,jenis VARCHAR(20) NOT NULL UNIQUE,per_jam INT NOT NULL);
CREATE TABLE area(id_area INT AUTO_INCREMENT PRIMARY KEY,nama_area VARCHAR(50) NOT NULL,jenis VARCHAR(20) NOT NULL,kapasitas INT NOT NULL);
CREATE TABLE kendaraan(id_kendaraan INT AUTO_INCREMENT PRIMARY KEY,id_user INT NOT NULL,plat VARCHAR(15) NOT NULL UNIQUE,
 jenis VARCHAR(20) NOT NULL,merk VARCHAR(50),warna VARCHAR(30),FOREIGN KEY(id_user) REFERENCES users(id_user));
CREATE TABLE transaksi(id_transaksi INT AUTO_INCREMENT PRIMARY KEY,id_kendaraan INT NOT NULL,id_area INT NOT NULL,id_petugas INT NOT NULL,
 waktu_masuk DATETIME NOT NULL,waktu_keluar DATETIME,tarif_per_jam INT NOT NULL,total INT,bayar INT,kembali INT,
 status ENUM('parkir','menunggu','selesai') NOT NULL DEFAULT 'parkir',
 FOREIGN KEY(id_kendaraan) REFERENCES kendaraan(id_kendaraan),FOREIGN KEY(id_area) REFERENCES area(id_area),FOREIGN KEY(id_petugas) REFERENCES users(id_user));
INSERT INTO users VALUES(1,'Administrator Hotel','admin','$2y$12$Gd3ukmvAgTpSMiZHsdWaBObnpy5rfIr6tW6lX0gDbmRfyuP14P/0G','admin'),(2,'Petugas Parkir','petugas','$2y$12$Gd3ukmvAgTpSMiZHsdWaBObnpy5rfIr6tW6lX0gDbmRfyuP14P/0G','petugas'),
(3,'Owner Hotel','owner','$2y$12$Gd3ukmvAgTpSMiZHsdWaBObnpy5rfIr6tW6lX0gDbmRfyuP14P/0G','owner'),(4,'Budi Santoso','D1234ABC','$2y$12$qGHr6ezaErK/ogCFobu34eSBnoMNO.t3p3EZ20DQB8iIlNY.pBg.G','tamu'),(5,'Sari Dewi','D5678XY','$2y$12$h5xVJxDtMz03i26.XwJYVulrxiTzKMvgeiGWNbkW4Lhb/lnau/dTq','tamu');
INSERT INTO tarif VALUES(1,'motor',2000),(2,'mobil',5000);
INSERT INTO area VALUES(1,'Basement A','mobil',20),(2,'Halaman Depan','mobil',10),(3,'Area Motor','motor',50);
INSERT INTO kendaraan VALUES(1,4,'D1234ABC','mobil','Toyota','Hitam'),(2,5,'D5678XY','motor','Honda','Merah');
INSERT INTO transaksi VALUES(1,2,3,2,'2026-12-21 08:00:00','2026-12-21 10:30:00',2000,6000,10000,4000,'selesai'),
(2,1,1,2,NOW() - INTERVAL 2 HOUR,NULL,5000,NULL,NULL,NULL,'parkir');
CREATE TABLE IF NOT EXISTS log_aktivitas(id_log INT AUTO_INCREMENT PRIMARY KEY,id_user INT,aktivitas VARCHAR(200),waktu DATETIME);
