<?php
include 'config/koneksi.php';
cek_login(['admin']);
if (isset($_POST['simpan'])) {
    $id = (int) $_POST['id'];
    $nama = bersih($_POST['nama']);
    $username = bersih($_POST['username']);
    $role = in_array($_POST['role'], ['admin', 'petugas', 'owner']) ? $_POST['role'] : 'petugas';
    if (ambil("SELECT id_user FROM users WHERE username = '$username' AND id_user != '$id'")) {
        pindah('user.php', 'Username sudah dipakai.');
    }
    if ($id == 0) {
        if ($_POST['password'] == '') pindah('user.php', 'Password wajib diisi.');
        $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        mysqli_query($koneksi, "INSERT INTO users (nama, username, password, role) VALUES ('$nama', '$username', '$hash', '$role')");
    } else {
        mysqli_query($koneksi, "UPDATE users SET nama = '$nama', username = '$username', role = '$role' WHERE id_user = '$id' AND role != 'tamu'");
        if ($_POST['password'] != '') {
            $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            mysqli_query($koneksi, "UPDATE users SET password = '$hash' WHERE id_user = '$id' AND role != 'tamu'");
        }
    }
    catat("Simpan user $username");
    pindah('user.php', 'Data disimpan.');
}
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    if ($id == $_SESSION['id_user'] || ambil("SELECT id_transaksi FROM transaksi WHERE id_petugas = '$id'")) {
        pindah('user.php', 'User ini tidak bisa dihapus.');
    }
    mysqli_query($koneksi, "DELETE FROM users WHERE id_user = '$id' AND role != 'tamu'");
    catat("Hapus user $id");
    pindah('user.php', 'Data dihapus.');
}
$id = (int) ($_GET['edit'] ?? 0);
$edit = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = '$id' AND role != 'tamu'"));
$judul = 'User';
include 'layout/header.php';
?>
<form method="post" action="user.php" class="kartu baris">
  <input type="hidden" name="id" value="<?= $edit['id_user'] ?? 0 ?>">
  <label>Nama<input name="nama" value="<?= e($edit['nama'] ?? '') ?>" required></label>
  <label>Username<input name="username" value="<?= e($edit['username'] ?? '') ?>" required></label>
  <label>Password<input type="password" name="password"></label>
  <label>Role<select name="role">
    <?php foreach (['admin', 'petugas', 'owner'] as $r) { ?>
      <option <?= ($edit['role'] ?? '') == $r ? 'selected' : '' ?>><?= $r ?></option>
    <?php } ?>
  </select></label>
  <button class="utama" name="simpan">Simpan</button>
</form>
<div class="scroll"><table>
  <tr><th>Nama</th><th>Username</th><th>Role</th><th>Aksi</th></tr>
  <?php foreach (ambil("SELECT * FROM users WHERE role != 'tamu'") as $d) { ?>
    <tr><td><?= e($d['nama']) ?></td><td><?= e($d['username']) ?></td><td><?= $d['role'] ?></td>
    <td><a href="user.php?edit=<?= $d['id_user'] ?>">Ubah</a> | <a href="user.php?hapus=<?= $d['id_user'] ?>" onclick="return confirm('Hapus data?')">Hapus</a></td></tr>
  <?php } ?>
</table></div>
<?php include 'layout/footer.php';
