<?php
include 'config/koneksi.php';
cek_login(['admin']);

// SOAL 4: Tambah dan ubah area (Create, Update)
if (isset($_POST['simpan'])) {
    $id = (int) $_POST['id'];
    $nama = bersih($_POST['nama_area']);
    $jenis = bersih($_POST['jenis']);
    $kapasitas = (int) $_POST['kapasitas'];
    if ($id == 0) {
        mysqli_query($koneksi, "INSERT INTO area (nama_area, jenis, kapasitas) VALUES ('$nama', '$jenis', '$kapasitas')");
    } else {
        mysqli_query($koneksi, "UPDATE area SET nama_area = '$nama', jenis = '$jenis', kapasitas = '$kapasitas' WHERE id_area = '$id'");
    }
    catat("Simpan area $nama");
    pindah('area.php', 'Data disimpan.');
}
// SELESAI 4

// SOAL 5: Hapus area (Delete)
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    if (ambil("SELECT id_transaksi FROM transaksi WHERE id_area = '$id'")) {
        pindah('area.php', 'Area sudah dipakai transaksi, tidak bisa dihapus.');
    }
    mysqli_query($koneksi, "DELETE FROM area WHERE id_area = '$id'");
    catat("Hapus area $id");
    pindah('area.php', 'Data dihapus.');
}
// SELESAI 5

$id = (int) ($_GET['edit'] ?? 0);
$edit = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM area WHERE id_area = '$id'"));
$judul = 'Area Parkir';
include 'layout/header.php';
?>
<form method="post" action="area.php" class="kartu baris">
  <input type="hidden" name="id" value="<?= $edit['id_area'] ?? 0 ?>">
  <label>Nama area<input name="nama_area" value="<?= e($edit['nama_area'] ?? '') ?>" required></label>
  <label>Jenis<select name="jenis"><?php foreach (ambil("SELECT jenis FROM tarif") as $j) { ?><option value="<?= e($j['jenis']) ?>"<?= ($edit['jenis'] ?? '') == $j['jenis'] ? ' selected' : '' ?>><?= e($j['jenis']) ?></option><?php } ?></select></label>
  <label>Kapasitas<input type="number" name="kapasitas" value="<?= $edit['kapasitas'] ?? '' ?>" required></label>
  <button class="utama" name="simpan">Simpan</button>
</form>
<div class="scroll"><table>
  <tr><th>Nama area</th><th>Jenis</th><th>Kapasitas</th><th>Aksi</th></tr>
  <?php // SOAL 6: Tampil data (Read)
  foreach (ambil("SELECT * FROM area") as $d) { ?>
    <tr><td><?= e($d['nama_area']) ?></td><td><?= $d['jenis'] ?></td><td><?= $d['kapasitas'] ?></td>
    <td><a href="area.php?edit=<?= $d['id_area'] ?>">Ubah</a> | <a href="area.php?hapus=<?= $d['id_area'] ?>" onclick="return confirm('Hapus data?')">Hapus</a></td></tr>
  <?php }
  // SELESAI 6 ?>
</table></div>
<?php include 'layout/footer.php';
