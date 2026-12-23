<?php
include 'config/koneksi.php';
$plat = strtoupper(str_replace(' ', '', $_GET['plat'] ?? ''));
$cari = bersih($plat);
$data = ambil("$sql_parkir WHERE k.plat = '$cari' AND t.status != 'selesai'");
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Selamat Datang | SiParkir</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<header class="nav"><a class="logo" href="index.php"><b>P</b><span>SiParkir</span></a><a class="tombol" href="login.php">Masuk</a></header>
<section class="hero">
  <h1>Selamat datang di SiParkir</h1>
  <p>Ketik nomor plat untuk melihat lama parkir dan tagihan.</p>
  <form class="cari"><input name="plat" value="<?= e($plat) ?>" placeholder="D 1234 ABC" required><button>Cek kendaraan</button></form>
</section>
<main>
<?php foreach ($data as $d) {
    $keluar = $d['status'] == 'parkir' ? date('Y-m-d H:i:s') : $d['waktu_keluar'];
    $lama = strtotime($keluar) - strtotime($d['waktu_masuk']);
    $tagihan = $d['status'] == 'parkir' ? biaya($d['waktu_masuk'], $keluar, $d['tarif_per_jam']) : $d['total'];
?>
  <div class="tiket">
    <h2><?= e($d['plat']) ?></h2>
    <p><?= e($d['nama_area']) ?>, masuk <?= $d['waktu_masuk'] ?></p>
    <p>Lama parkir <strong><?= floor($lama / 3600) ?> jam <?= floor($lama % 3600 / 60) ?> menit</strong></p>
    <p>Tagihan <strong><?= rupiah($tagihan) ?></strong></p>
  </div>
<?php }
if ($plat != '' && !$data) echo '<p class="pesan">Kendaraan tidak sedang parkir.</p>'; ?>
<h2>Slot tersedia</h2>
<?php include 'layout/slot.php'; ?>
</main>
</body>
</html>
