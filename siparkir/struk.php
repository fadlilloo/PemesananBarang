<?php
include 'config/koneksi.php';
cek_login(['petugas']);
$id = (int) ($_GET['id'] ?? 0);
$s = mysqli_fetch_assoc(mysqli_query($koneksi, "$sql_parkir WHERE t.id_transaksi = '$id'"));
if (!$s) pindah('transaksi.php', 'Struk tidak ditemukan.');
$p = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nama FROM users WHERE id_user = '{$s['id_petugas']}'"));
$lunas = $s['status'] == 'selesai';
$baris = [
    'No. Tiket' => 'PKR-' . str_pad($id, 6, '0', STR_PAD_LEFT),
    'Petugas' => $p['nama'],
    'Jenis' => $s['jenis'],
    'Area' => $s['nama_area'],
    'Masuk' => $s['waktu_masuk'],
];
if ($lunas) {
    $baris['Keluar'] = $s['waktu_keluar'];
    $uang = ['Total' => rupiah($s['total']), 'Tunai' => rupiah($s['bayar']), 'Kembali' => rupiah($s['kembali'])];
} else {
    $uang = ['Tarif per jam' => rupiah($s['tarif_per_jam'])];
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Struk <?= e($s["plat"]) ?></title>
<style>
@page { size: 80mm auto; margin: 0; }
body { margin: 0; background: #e9e9e6; font: 12px/1.6 "Courier New", monospace; color: #000; }
.struk { width: 80mm; margin: 20px auto; padding: 6mm 5mm; background: #fff; box-sizing: border-box; }
.tengah { text-align: center; }
.plat { font-size: 24px; font-weight: bold; letter-spacing: 2px; }
hr { border: 0; border-top: 1px dashed #000; }
p { margin: 6px 0; }
.baris { display: flex; justify-content: space-between; gap: 10px; }
.aksi { text-align: center; font-family: sans-serif; }
.aksi a, .aksi button { margin: 4px; padding: 8px 14px; font-size: 13px; }
@media print { body { background: #fff; } .struk { margin: 0; } .aksi { display: none; } }
</style>
</head>
<body>
<div class="struk">
  <div class="tengah"><b>SIPARKIR</b><br><?= $lunas
      ? "Struk Pembayaran Parkir"
      : "Tiket Masuk Parkir" ?></div>
  <hr>
  <p class="tengah plat"><?= e($s["plat"]) ?></p>
  <?php foreach ($baris as $l => $v) { ?><div class="baris"><span><?= $l ?></span><span><?= e(
    $v
) ?></span></div><?php } ?>
  <hr>
  <?php foreach (
      $uang
      as $l => $v
  ) { ?><div class="baris"><b><?= $l ?></b><b><?= $v ?></b></div><?php } ?>
  <hr>
  <p class="tengah"><?= $lunas
      ? "LUNAS<br>Terima kasih atas kunjungan Anda"
      : "Cek tagihan di halaman depan<br>dengan nomor plat Anda.<br>Simpan tiket ini." ?></p>
</div>
<div class="aksi">
  <button onclick="window.print()">Cetak struk</button>
  <a href="<?= $lunas ? "pembayaran.php" : "transaksi.php" ?>">Kembali</a>
</div>
<script>window.onload = () => window.print();</script>
</body>
</html>
