<div class="grid">
<?php
// slot kosong = kapasitas - kendaraan yang belum selesai
foreach (ambil("SELECT * FROM area") as $a) {
    $isi = ambil("SELECT k.plat FROM transaksi t JOIN kendaraan k ON k.id_kendaraan = t.id_kendaraan
        WHERE t.id_area = '{$a['id_area']}' AND t.status != 'selesai'");
    $terisi = count($isi);
    $sisa = $a['kapasitas'] - $terisi;
    $persen = $a['kapasitas'] > 0 ? round($terisi / $a['kapasitas'] * 100) : 0;
?>
  <div class="kartu">
    <h2><?= e($a['nama_area']) ?></h2>
    <p><strong><?= $sisa ?></strong> slot kosong dari <?= $a['kapasitas'] ?> (<?= $a['jenis'] ?>)</p>
    <div class="meter"><i style="width:<?= $persen ?>%"></i></div>
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'petugas') { ?>
      <div class="peta">
        <?php for ($i = 0; $i < $a['kapasitas']; $i++) {
            if ($i < $terisi) echo '<span class="isi">' . e($isi[$i]['plat']) . '</span>';
            else echo '<span>' . ($i + 1) . '</span>';
        } ?>
      </div>
    <?php } ?>
  </div>
<?php } ?>
</div>
