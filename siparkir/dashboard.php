<?php
include 'config/koneksi.php';
cek_login(['admin', 'petugas', 'owner', 'tamu']);
$judul = 'Dashboard';
include 'layout/header.php';

if ($_SESSION['role'] == 'tamu') {
    $id = $_SESSION['id_user'];
    foreach (ambil("$sql_parkir WHERE k.id_user = '$id' ORDER BY t.id_transaksi DESC") as $d) {
        $tagihan = $d['status'] == 'parkir' ? biaya($d['waktu_masuk'], date('Y-m-d H:i:s'), $d['tarif_per_jam']) : $d['total'];
        echo '<div class="tiket"><h2>' . e($d['plat']) . '</h2><p>' . e($d['nama_area']) . ', masuk ' . $d['waktu_masuk']
            . '<br>Status: ' . $d['status'] . '</p><strong>' . rupiah($tagihan) . '</strong></div>';
    }
} else {
    // data grafik kendaraan masuk 7 hari terakhir
    echo '<div class="kartu"><h2>Kendaraan masuk, 7 hari</h2><div class="grafik">';
    for ($i = 6; $i >= 0; $i--) {
        $tgl = date('Y-m-d', strtotime("-$i day"));
        $jumlah = count(ambil("SELECT id_transaksi FROM transaksi WHERE DATE(waktu_masuk) = '$tgl'"));
        echo '<div><small>' . $jumlah . '</small><i style="height:' . min($jumlah * 12, 120) . 'px"></i><small>' . date('d/m', strtotime($tgl)) . '</small></div>';
    }
    echo '</div></div><h2>Kondisi area</h2>';
    include 'layout/slot.php';
}
include 'layout/footer.php';
