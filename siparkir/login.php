<?php
include 'config/koneksi.php';
$galat = '';
// SOAL 3: Proses login
if (isset($_POST['login'])) {
    $username = bersih($_POST['username']);
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    $user = mysqli_fetch_assoc($query);
    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        catat('Login');
        pindah('dashboard.php');
    }
    $galat = 'Username atau password salah.';
}
// SELESAI 3
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Masuk | SiParkir</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login">
<form method="post" class="kartu">
  <h2>Masuk SiParkir</h2>
  <p class="galat"><?= $galat ?></p>
  <label>Username<input name="username" required></label>
  <label>Password<input type="password" name="password" required></label>
  <button class="utama" name="login">Masuk</button>
  <a href="index.php">Kembali ke beranda</a>
</form>
</body>
</html>
