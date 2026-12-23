<?php
include 'config/koneksi.php';
cek_login(['admin']);
if (isset($_POST['simpan'])) {
    $id = (int) $_POST['id_tarif'];
    $harga = (int) $_POST['per_jam'];
    if ($id == 0) {
        $jenis = bersih(strtolower($_POST['jenis']));
        if ($jenis == '' || ambil("SELECT id_tarif FROM tarif WHERE jenis = '$jenis'")) pindah('tarif.php', 'Jenis kosong atau sudah ada.');
        mysqli_query($koneksi, "INSERT INTO tarif (jenis, per_jam) VALUES ('$jenis', '$harga')");
    } else {
        mysqli_query($koneksi, "UPDATE tarif SET per_jam = '$harga' WHERE id_tarif = '$id'");
    }
    catat('Simpan tarif');
    pindah('tarif.php', 'Tarif disimpan.');
}
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    if (ambil("SELECT t.id_tarif FROM tarif t WHERE t.id_tarif = '$id' AND (t.jenis IN (SELECT jenis FROM kendaraan) OR t.jenis IN (SELECT jenis FROM area))")) {
        pindah('tarif.php', 'Tarif masih dipakai kendaraan atau area.');
    }
    mysqli_query($koneksi, "DELETE FROM tarif WHERE id_tarif = '$id'");
    catat('Hapus tarif');
    pindah('tarif.php', 'Tarif dihapus.');
}
$judul = 'Tarif Parkir';
include 'layout/header.php';
?>
<h2>Tambah tarif</h2>
<form method="post" action="tarif.php" class="kartu baris">
  <input type="hidden" name="id_tarif" value="0">
  <label>Jenis kendaraan<input name="jenis" maxlength="20" required></label>
  <label>Tarif per jam<input type="number" name="per_jam" min="0" required></label>
  <button class="utama" name="simpan">Tambah</button>
</form>
<h2>Daftar tarif</h2>
<?php foreach (ambil("SELECT * FROM tarif") as $d) { ?>
  <form method="post" action="tarif.php" class="kartu baris">
    <input type="hidden" name="id_tarif" value="<?= $d['id_tarif'] ?>">
    <label>Tarif <?= e($d['jenis']) ?> per jam<input type="number" name="per_jam" value="<?= $d['per_jam'] ?>" required></label>
    <button class="utama" name="simpan">Simpan</button>
    <a href="tarif.php?hapus=<?= $d['id_tarif'] ?>" onclick="return confirm('Hapus tarif?')">Hapus</a>
  </form>
<?php }
include 'layout/footer.php';
