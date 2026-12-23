<?php
include 'config/koneksi.php';
cek_login(['petugas']);

// SOAL 7: Parkir masuk
if (isset($_POST['masuk'])) {
    $plat = bersih(strtoupper(str_replace(' ', '', $_POST['plat'])));
    $id_area = (int) $_POST['id_area'];
    $k = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM kendaraan WHERE plat = '$plat'"));
    $jenis = $k ? $k['jenis'] : bersih($_POST['jenis']);

    if ($k && ambil("SELECT id_transaksi FROM transaksi WHERE id_kendaraan = '{$k['id_kendaraan']}' AND status != 'selesai'")) {
        pindah('transaksi.php', "Kendaraan $plat sedang dalam area parkir.");
    }
    $area = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM area WHERE id_area = '$id_area'"));
    $terisi = count(ambil("SELECT id_transaksi FROM transaksi WHERE id_area = '$id_area' AND status != 'selesai'"));
    if (!$area || $area['jenis'] != $jenis || $terisi >= $area['kapasitas']) {
        pindah('transaksi.php', 'Area penuh atau tidak sesuai jenis kendaraan.');
    }

    if ($k) {
        $id_kendaraan = $k['id_kendaraan'];
    } else {
        $nama = bersih($_POST['nama']);
        $merk = bersih($_POST['merk']);
        $warna = bersih($_POST['warna']);
        $hash = password_hash($plat, PASSWORD_DEFAULT);
        mysqli_query($koneksi, "INSERT INTO users (nama, username, password, role) VALUES ('$nama', '$plat', '$hash', 'tamu')");
        $id_user = mysqli_insert_id($koneksi);
        mysqli_query($koneksi, "INSERT INTO kendaraan (id_user, plat, jenis, merk, warna) VALUES ('$id_user', '$plat', '$jenis', '$merk', '$warna')");
        $id_kendaraan = mysqli_insert_id($koneksi);
    }

    $tarif = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT per_jam FROM tarif WHERE jenis = '$jenis'"));
    $waktu = date('Y-m-d H:i:s');
    mysqli_query($koneksi, "INSERT INTO transaksi (id_kendaraan, id_area, id_petugas, waktu_masuk, tarif_per_jam)
        VALUES ('$id_kendaraan', '$id_area', '{$_SESSION['id_user']}', '$waktu', '{$tarif['per_jam']}')");
    $id_transaksi = mysqli_insert_id($koneksi);
    catat("Parkir masuk $plat");
    pindah("struk.php?id=$id_transaksi");
}
// SELESAI 7

// SOAL 8: Proses keluar (waktu berhenti)
if (isset($_POST['keluar'])) {
    $id = (int) $_POST['keluar'];
    $t = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi = '$id' AND status = 'parkir'"));
    if ($t) {
        $waktu = date('Y-m-d H:i:s');
        $total = biaya($t['waktu_masuk'], $waktu, $t['tarif_per_jam']);
        mysqli_query($koneksi, "UPDATE transaksi SET waktu_keluar = '$waktu', total = '$total', status = 'menunggu' WHERE id_transaksi = '$id'");
        catat('Proses keluar');
    }
    pindah('pembayaran.php', 'Waktu parkir dihentikan.');
}
// SELESAI 8

$terdata = [];
foreach (ambil("SELECT k.*, u.nama FROM kendaraan k JOIN users u ON u.id_user = k.id_user") as $d) {
    $d['parkir'] = count(ambil("SELECT id_transaksi FROM transaksi WHERE id_kendaraan = '{$d['id_kendaraan']}' AND status != 'selesai'"));
    $terdata[$d['plat']] = $d;
}
$judul = 'Transaksi Parkir';
include 'layout/header.php';
include 'layout/slot.php';
?>
<form method="post" class="kartu baris">
  <label>Nomor plat<input name="plat" id="plat" data-terdata="<?= e(json_encode($terdata, JSON_FORCE_OBJECT)) ?>" required><small id="infoPlat"></small></label>
  <label>Nama tamu<input name="nama" required></label>
  <label>Jenis<select name="jenis" id="jenis"><?php foreach (ambil("SELECT jenis FROM tarif") as $j) { ?><option value="<?= e($j['jenis']) ?>"><?= e($j['jenis']) ?></option><?php } ?></select></label>
  <label>Merk<input name="merk"></label>
  <label>Warna<input name="warna"></label>
  <label>Area<select name="id_area" id="area">
    <?php foreach (ambil("SELECT * FROM area") as $a) { ?>
      <option value="<?= $a['id_area'] ?>" data-jenis="<?= $a['jenis'] ?>"><?= e($a['nama_area']) ?></option>
    <?php } ?>
  </select></label>
  <button class="utama" name="masuk">Mulai parkir</button>
</form>
<h2>Sedang parkir</h2>
<input id="cari" placeholder="Cari plat atau nama">
<div class="scroll"><table class="bisa-cari">
  <tr><th>Plat</th><th>Nama</th><th>Area</th><th>Masuk</th><th>Aksi</th></tr>
  <?php foreach (ambil("$sql_parkir WHERE t.status = 'parkir'") as $d) { ?>
    <tr><td><?= e($d['plat']) ?></td><td><?= e($d['nama']) ?></td><td><?= e($d['nama_area']) ?></td><td><?= $d['waktu_masuk'] ?></td>
    <td><form method="post" data-yakin="Proses keluar?"><button name="keluar" value="<?= $d['id_transaksi'] ?>">Proses keluar</button></form></td></tr>
  <?php } ?>
</table></div>
<?php include 'layout/footer.php';
