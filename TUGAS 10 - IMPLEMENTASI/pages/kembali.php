<?php // pages/kembali.php - Proses pengembalian dan denda
 $id = (int)($_GET['id'] ?? 0);
  $t = $id ? q("SELECT t.*,p.nama pel FROM transaksi t JOIN pelanggan p ON p.id=t.pelanggan_id WHERE t.id=? AND t.status<>'Selesai'", [$id])->fetch() : null;
  if ($t): $den = denda($t, time()); ?>
<div class="card"><h3>Pengembalian #<?= $t['id'] ?> - <?= e($t['pel']) ?></h3><p>Batas: <b><?= $t['batas_pengembalian'] ?></b><br>Waktu sekarang: <b><?= date('Y-m-d H:i:s') ?></b><br>Status: <?= badge($t) ?><br>Denda keterlambatan: <b><?= rp($den) ?></b></p>
<ul><?php foreach (q("SELECT d.*,p.nama,p.gambar FROM detail_transaksi d JOIN peralatan p ON p.id=d.peralatan_id WHERE transaksi_id=?", [$id])->fetchAll() as $d) echo "<li class='it'><img src='" . foto($d['gambar']) . "' alt=''>" . e($d['nama']) . " x {$d['jumlah']}</li>" ?></ul>
<form method="post" onsubmit="return confirm('Konfirmasi pengembalian?')"><input type="hidden" name="id" value="<?= $id ?>"><label>Kondisi barang</label><select name="kondisi"><option>Baik</option><option>Rusak</option></select><button>Konfirmasi pengembalian</button></form></div>
<?php else: ?><div class="card"><h3>Pilih transaksi</h3><div class="w"><table><tr><th>No</th><th>Pelanggan</th><th>Batas</th><th>Status</th><th></th></tr>
<?php foreach (q("SELECT t.*,p.nama pel FROM transaksi t JOIN pelanggan p ON p.id=t.pelanggan_id WHERE t.status<>'Selesai' ORDER BY batas_pengembalian")->fetchAll() as $t) echo "<tr><td>#{$t['id']}</td><td>" . e($t['pel']) . "</td><td>{$t['batas_pengembalian']}</td><td>" . badge($t) . "</td><td><a class='btn' href='?p=kembali&id={$t['id']}'>Proses</a></td></tr>" ?></table></div></div><?php endif;
