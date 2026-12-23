<?php
include 'config/koneksi.php';
cek_login(['owner']);
$m = $_GET['m'] ?? 'rekap';
$dari = bersih($_GET['dari'] ?? date('Y-m-01'));
$sampai = bersih($_GET['sampai'] ?? date('Y-m-d'));
$jenis = bersih($_GET['jenis'] ?? '');
$area = (int) ($_GET['area'] ?? 0);

// SOAL 10: Filter laporan
$where = "WHERE t.status = 'selesai' AND DATE(t.waktu_keluar) BETWEEN '$dari' AND '$sampai'";
if ($jenis != '') $where .= " AND k.jenis = '$jenis'";
if ($area != 0) $where .= " AND t.id_area = '$area'";
$data = ambil("$sql_parkir $where ORDER BY t.waktu_keluar");
// SELESAI 10

$judul = $m == 'cetak' ? 'Cetak Laporan' : ($m == 'lembar' ? 'Lembar Laporan' : 'Rekap Transaksi');
include 'layout/header.php';
?>
<form class="kartu baris">
  <input type="hidden" name="m" value="<?= e($m) ?>">
  <label>Dari tanggal<input type="date" name="dari" value="<?= e($dari) ?>"></label>
  <label>Sampai tanggal<input type="date" name="sampai" value="<?= e($sampai) ?>"></label>
  <label>Kendaraan<select name="jenis" id="fjenis">
    <option value="">Semua</option>
    <?php foreach (ambil("SELECT jenis FROM tarif") as $j) { ?><option value="<?= e($j['jenis']) ?>"<?= $jenis == $j['jenis'] ? ' selected' : '' ?>><?= e($j['jenis']) ?></option><?php } ?>
  </select></label>
  <label>Area<select name="area" id="farea">
    <option value="">Semua area</option>
    <?php foreach (ambil("SELECT * FROM area") as $a) { ?>
      <option value="<?= $a['id_area'] ?>" data-jenis="<?= $a['jenis'] ?>" <?= $area == $a['id_area'] ? 'selected' : '' ?>><?= e($a['nama_area']) ?></option>
    <?php } ?>
  </select></label>
  <button class="utama">Tampilkan</button>
</form>
<section class="cetak">
<h2>Laporan Parkir <?= e($dari) ?> s.d. <?= e($sampai) ?></h2>
<div class="scroll"><table>
<?php
$total = 0;
foreach ($data as $d) $total += $d['total'];
if ($m == 'lembar') {
    // ringkasan per area
    echo '<tr><th>Area</th><th>Jumlah kendaraan</th><th>Pendapatan</th></tr>';
    $ringkas = [];
    foreach ($data as $d) {
        $nama = $d['nama_area'];
        if (!isset($ringkas[$nama])) $ringkas[$nama] = ['jumlah' => 0, 'uang' => 0];
        $ringkas[$nama]['jumlah']++;
        $ringkas[$nama]['uang'] += $d['total'];
    }
    foreach ($ringkas as $nama => $r) {
        echo '<tr><td>' . e($nama) . '</td><td>' . $r['jumlah'] . '</td><td>' . rupiah($r['uang']) . '</td></tr>';
    }
} else {
    echo '<tr><th>Plat</th><th>Jenis</th><th>Area</th><th>Masuk</th><th>Keluar</th><th>Total</th></tr>';
    foreach ($data as $d) {
        echo '<tr><td>' . e($d['plat']) . '</td><td>' . $d['jenis'] . '</td><td>' . e($d['nama_area']) . '</td><td>'
            . $d['waktu_masuk'] . '</td><td>' . $d['waktu_keluar'] . '</td><td>' . rupiah($d['total']) . '</td></tr>';
    }
}
?>
</table></div>
<p><b>Total pendapatan: <?= rupiah($total) ?></b></p>
</section>
<?php if ($m != 'rekap') echo '<button onclick="print()" class="utama">Cetak</button>';
include 'layout/footer.php';
