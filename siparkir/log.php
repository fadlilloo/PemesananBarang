<?php
include 'config/koneksi.php';
cek_login(['admin']);
$judul = 'Log Aktivitas';
include 'layout/header.php';
?>
<div class="scroll"><table>
  <tr><th>Waktu</th><th>User</th><th>Aktivitas</th></tr>
  <?php foreach (ambil("SELECT l.*, u.nama FROM log_aktivitas l LEFT JOIN users u ON u.id_user = l.id_user ORDER BY l.id_log DESC LIMIT 200") as $d) { ?>
    <tr><td><?= $d['waktu'] ?></td><td><?= e($d['nama']) ?></td><td><?= e($d['aktivitas']) ?></td></tr>
  <?php } ?>
</table></div>
<?php include 'layout/footer.php';
