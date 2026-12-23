<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

// SOAL 1: Koneksi database
$koneksi = mysqli_connect('localhost', 'root', '', 'db_parkir');
if (!$koneksi) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}
// SELESAI 1

// membersihkan input agar aman dari SQL injection
function bersih($teks) {
    global $koneksi;
    return mysqli_real_escape_string($koneksi, trim($teks));
}
// mencegah XSS saat data ditampilkan
function e($teks) {
    return htmlspecialchars((string) $teks);
}
function rupiah($angka) {
    return 'Rp ' . number_format((int) $angka, 0, ',', '.');
}
// menjalankan query lalu mengambil semua barisnya
function ambil($sql) {
    global $koneksi;
    return mysqli_fetch_all(mysqli_query($koneksi, $sql), MYSQLI_ASSOC);
}
// pindah halaman sambil membawa pesan
function pindah($halaman, $pesan = '') {
    $_SESSION['pesan'] = $pesan;
    header("Location: $halaman");
    exit;
}
// membatasi halaman sesuai role
function cek_login($role) {
    if (empty($_SESSION['role'])) pindah('login.php');
    if (!in_array($_SESSION['role'], $role)) pindah('dashboard.php', 'Anda tidak punya akses.');
}
function catat($aktivitas) {
    global $koneksi;
    $id = $_SESSION['id_user'];
    $isi = bersih($aktivitas);
    $waktu = date('Y-m-d H:i:s');
    mysqli_query($koneksi, "INSERT INTO log_aktivitas (id_user, aktivitas, waktu) VALUES ('$id', '$isi', '$waktu')");
}

// SOAL 2: Hitung biaya (per jam, dibulatkan ke atas, minimal 1 jam)
function biaya($masuk, $keluar, $tarif) {
    $jam = ceil((strtotime($keluar) - strtotime($masuk)) / 3600);
    if ($jam < 1) $jam = 1;
    return $jam * $tarif;
}
// SELESAI 2

// gabungan tabel transaksi, kendaraan, users, dan area
$sql_parkir = "SELECT t.*, k.plat, k.jenis, k.id_user, u.nama, a.nama_area
    FROM transaksi t
    JOIN kendaraan k ON k.id_kendaraan = t.id_kendaraan
    JOIN users u ON u.id_user = k.id_user
    JOIN area a ON a.id_area = t.id_area";
