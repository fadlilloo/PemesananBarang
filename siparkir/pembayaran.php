<?php
include 'config/koneksi.php';
cek_login(['petugas']);
// SOAL 9: Pembayaran dan kembalian
if (isset($_POST['simpan'])) {
    $id = (int) $_POST['id'];
    $bayar = (int) $_POST['bayar'];
    $t = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi = '$id' AND status = 'menunggu'"));
    if (!$t || $bayar < $t['total']) pindah('pembayaran.php', 'Uang bayar kurang.');
    $kembali = $bayar - $t['total'];
    mysqli_query($koneksi, "UPDATE transaksi SET bayar = '$bayar', kembali = '$kembali', status = 'selesai' WHERE id_transaksi = '$id'");
    catat('Pembayaran');
    pindah("struk.php?id=$id");
}
// SELESAI 9
$judul = 'Pembayaran';
include 'layout/header.php';
$data = ambil("$sql_parkir WHERE t.status = 'menunggu'");
foreach ($data as $d) { ?>
  <form method="post" class="kartu baris">
    <input type="hidden" name="id" value="<?= $d['id_transaksi'] ?>">
    <div><?= e($d['plat']) ?> - <?= e($d['nama']) ?><strong><?= rupiah($d['total']) ?></strong></div>
    <label>Uang dibayar<input type="number" name="bayar" min="<?= $d['total'] ?>" data-total="<?= $d['total'] ?>" required></label>
    <output></output>
    <button class="utama" name="simpan">Bayar</button>
  </form>
<?php }
if (!$data) echo '<p>Tidak ada tagihan.</p>';
include 'layout/footer.php';
