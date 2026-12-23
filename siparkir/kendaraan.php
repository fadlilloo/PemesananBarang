<?php
include 'config/koneksi.php';
cek_login(['admin']);
if (isset($_POST['simpan'])) {
    $id = (int) $_POST['id'];
    $plat = bersih(strtoupper(str_replace(' ', '', $_POST['plat'])));
    $nama = bersih($_POST['nama']);
    $jenis = bersih($_POST['jenis']);
    $merk = bersih($_POST['merk']);
    $warna = bersih($_POST['warna']);
    if ($id == 0) {
        if (ambil("SELECT id_user FROM users WHERE username = '$plat'")) pindah('kendaraan.php', 'Plat sudah terdata.');
        // pemilik dibuatkan akun tamu dari nomor plat
        $hash = password_hash($plat, PASSWORD_DEFAULT);
        mysqli_query($koneksi, "INSERT INTO users (nama, username, password, role) VALUES ('$nama', '$plat', '$hash', 'tamu')");
        $id_user = mysqli_insert_id($koneksi);
        mysqli_query($koneksi, "INSERT INTO kendaraan (id_user, plat, jenis, merk, warna) VALUES ('$id_user', '$plat', '$jenis', '$merk', '$warna')");
    } else {
        mysqli_query($koneksi, "UPDATE kendaraan k JOIN users u ON u.id_user = k.id_user
            SET u.nama = '$nama', k.jenis = '$jenis', k.merk = '$merk', k.warna = '$warna' WHERE k.id_kendaraan = '$id'");
    }
    catat('Simpan kendaraan');
    pindah('kendaraan.php', 'Data disimpan.');
}
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    if (ambil("SELECT id_transaksi FROM transaksi WHERE id_kendaraan = '$id'")) {
        pindah('kendaraan.php', 'Kendaraan punya riwayat parkir, tidak bisa dihapus.');
    }
    $k = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_user FROM kendaraan WHERE id_kendaraan = '$id'"));
    mysqli_query($koneksi, "DELETE FROM kendaraan WHERE id_kendaraan = '$id'");
    mysqli_query($koneksi, "DELETE FROM users WHERE id_user = '{$k['id_user']}'");
    catat('Hapus kendaraan');
    pindah('kendaraan.php', 'Data dihapus.');
}
$sql = "SELECT k.*, u.nama FROM kendaraan k JOIN users u ON u.id_user = k.id_user";
$id = (int) ($_GET['edit'] ?? 0);
$edit = mysqli_fetch_assoc(mysqli_query($koneksi, "$sql WHERE k.id_kendaraan = '$id'"));
$judul = 'Kendaraan';
include 'layout/header.php';
?>
<form method="post" action="kendaraan.php" class="kartu baris">
  <input type="hidden" name="id" value="<?= $edit['id_kendaraan'] ?? 0 ?>">
  <label>Plat<input name="plat" value="<?= e($edit['plat'] ?? '') ?>" <?= $edit ? 'readonly' : 'required' ?>></label>
  <label>Pemilik<input name="nama" value="<?= e($edit['nama'] ?? '') ?>" required></label>
  <label>Jenis<select name="jenis"><?php foreach (ambil("SELECT jenis FROM tarif") as $j) { ?><option value="<?= e($j['jenis']) ?>"<?= ($edit['jenis'] ?? '') == $j['jenis'] ? ' selected' : '' ?>><?= e($j['jenis']) ?></option><?php } ?></select></label>
  <label>Merk<input name="merk" value="<?= e($edit['merk'] ?? '') ?>"></label>
  <label>Warna<input name="warna" value="<?= e($edit['warna'] ?? '') ?>"></label>
  <button class="utama" name="simpan">Simpan</button>
</form>
<div class="scroll"><table>
  <tr><th>Plat</th><th>Pemilik</th><th>Jenis</th><th>Merk</th><th>Aksi</th></tr>
  <?php foreach (ambil($sql) as $d) { ?>
    <tr><td><?= e($d['plat']) ?></td><td><?= e($d['nama']) ?></td><td><?= $d['jenis'] ?></td><td><?= e($d['merk']) ?></td>
    <td><a href="kendaraan.php?edit=<?= $d['id_kendaraan'] ?>">Ubah</a> | <a href="kendaraan.php?hapus=<?= $d['id_kendaraan'] ?>" onclick="return confirm('Hapus data?')">Hapus</a></td></tr>
  <?php } ?>
</table></div>
<?php include 'layout/footer.php';
