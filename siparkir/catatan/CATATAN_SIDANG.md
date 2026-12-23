# Catatan SiParkir (versi RPL)

## Menjalankan
1. Salin folder `siparkir` ke `htdocs`, nyalakan Apache dan MySQL.
2. Import `database/db_parkir.sql` (data lama di db_parkir akan terhapus).
3. Buka `http://localhost/siparkir`.

Akun: admin, petugas, owner (password 123456). Tamu: D1234ABC (password sama).

## Alur
Tamu datang, petugas mendata kendaraan, memilih area, menekan Mulai parkir (tarif mulai, tiket tercetak),
tamu cek plat di halaman depan, petugas menekan Proses keluar (waktu berhenti), bayar, struk, owner melihat laporan.

## Fungsi file
| File | Gunanya |
|---|---|
| config/koneksi.php | Koneksi database dan fungsi bantu |
| layout/ | Menu, penutup halaman, peta slot |
| index.php | Halaman selamat datang dan cek plat |
| login.php, logout.php | Masuk dan keluar |
| dashboard.php | Grafik dan kondisi area |
| user, tarif, area, kendaraan, log | Menu admin (tarif bisa menambah jenis kendaraan baru) |
| transaksi, pembayaran, struk | Menu petugas |
| laporan.php | Laporan owner |

## Istilah yang perlu dikuasai
| Kode | Gunanya |
|---|---|
| include | Memanggil file lain |
| session_start, $_SESSION | Menyimpan data login |
| $_POST / $_GET | Mengambil data dari form / alamat URL |
| mysqli_query | Menjalankan perintah SQL |
| mysqli_fetch_assoc | Mengambil satu baris data |
| foreach | Mengulang untuk tiap data |
| mysqli_real_escape_string, (int) | Membersihkan input (cegah SQL injection) |
| htmlspecialchars | Mencegah XSS |
| password_hash, password_verify | Menyimpan dan mengecek password |
| mysqli_insert_id | Mengambil id data yang baru disimpan |

## Latihan live coding
Hapus isi di antara `// SOAL` dan `// SELESAI`, ketik ulang, lalu coba. Utamakan Soal 4, 5, 6 (CRUD), 3, 1.

### Soal 1: Koneksi database
File `config/koneksi.php`

```php
$koneksi = mysqli_connect('localhost', 'root', '', 'db_parkir');
if (!$koneksi) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}
```

### Soal 2: Hitung biaya (per jam, dibulatkan ke atas, minimal 1 jam)
File `config/koneksi.php`

```php
function biaya($masuk, $keluar, $tarif) {
    $jam = ceil((strtotime($keluar) - strtotime($masuk)) / 3600);
    if ($jam < 1) $jam = 1;
    return $jam * $tarif;
}
```

### Soal 3: Proses login
File `login.php`

```php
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
```

### Soal 4: Tambah dan ubah area (Create, Update)
File `area.php`

```php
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
```

### Soal 5: Hapus area (Delete)
File `area.php`

```php
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    if (ambil("SELECT id_transaksi FROM transaksi WHERE id_area = '$id'")) {
        pindah('area.php', 'Area sudah dipakai transaksi, tidak bisa dihapus.');
    }
    mysqli_query($koneksi, "DELETE FROM area WHERE id_area = '$id'");
    catat("Hapus area $id");
    pindah('area.php', 'Data dihapus.');
}
```

### Soal 6: Tampil data (Read)
File `area.php`

```php
foreach (ambil("SELECT * FROM area") as $d) { ?>
  <tr><td><?= e($d['nama_area']) ?></td><td><?= $d['jenis'] ?></td><td><?= $d['kapasitas'] ?></td>
  <td><a href="area.php?edit=<?= $d['id_area'] ?>">Ubah</a> | <a href="area.php?hapus=<?= $d['id_area'] ?>" onclick="return confirm('Hapus data?')">Hapus</a></td></tr>
<?php }
```

### Soal 7: Parkir masuk
File `transaksi.php`

```php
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
```

### Soal 8: Proses keluar (waktu berhenti)
File `transaksi.php`

```php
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
```

### Soal 9: Pembayaran dan kembalian
File `pembayaran.php`

```php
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
```

### Soal 10: Filter laporan
File `laporan.php`

```php
$where = "WHERE t.status = 'selesai' AND DATE(t.waktu_keluar) BETWEEN '$dari' AND '$sampai'";
if ($jenis != '') $where .= " AND k.jenis = '$jenis'";
if ($area != 0) $where .= " AND t.id_area = '$area'";
$data = ambil("$sql_parkir $where ORDER BY t.waktu_keluar");
```
