<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $judul ?> | SiParkir</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php
$menu = [
    'admin' => ['dashboard.php' => 'Dashboard', 'user.php' => 'User', 'tarif.php' => 'Tarif Parkir', 'area.php' => 'Area Parkir', 'kendaraan.php' => 'Kendaraan', 'log.php' => 'Log Aktivitas'],
    'petugas' => ['dashboard.php' => 'Dashboard', 'transaksi.php' => 'Transaksi Parkir', 'pembayaran.php' => 'Pembayaran'],
    'owner' => ['dashboard.php' => 'Dashboard', 'laporan.php?m=rekap' => 'Rekap Transaksi', 'laporan.php?m=cetak' => 'Cetak Laporan', 'laporan.php?m=lembar' => 'Lembar Laporan'],
    'tamu' => ['dashboard.php' => 'Parkir Saya'],
];
?>
<header class="nav">
  <a class="logo" href="index.php"><b>P</b><span>SiParkir</span></a>
  <button id="burger">Menu</button>
  <nav id="side">
    <?php foreach ($menu[$_SESSION['role']] as $url => $nama_menu) { ?>
      <a href="<?= $url ?>" class="<?= basename($_SERVER['REQUEST_URI']) == $url ? 'aktif' : '' ?>"><?= $nama_menu ?></a>
    <?php } ?>
  </nav>
  <div class="akun"><?= e($_SESSION['nama']) ?> <a href="logout.php">Keluar</a> <button id="tema">Gelap/Terang</button></div>
</header>
<main>
<h1><?= $judul ?></h1>
<?php if (!empty($_SESSION['pesan'])) { ?>
  <p class="pesan"><?= e($_SESSION['pesan']) ?></p>
<?php unset($_SESSION['pesan']); } ?>
