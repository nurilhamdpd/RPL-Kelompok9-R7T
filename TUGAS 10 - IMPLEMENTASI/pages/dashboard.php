<?php // pages/dashboard.php - Dashboard: ringkasan dan countdown masa sewa
  $n = q("SELECT COUNT(*) c, COALESCE(SUM(stok),0) s FROM peralatan")->fetch();
  $sw = q("SELECT COALESCE(SUM(d.jumlah),0) c FROM detail_transaksi d JOIN transaksi t ON t.id=d.transaksi_id WHERE t.status<>'Selesai'")->fetch()['c'];
  $L = q("SELECT t.*,p.nama pel FROM transaksi t JOIN pelanggan p ON p.id=t.pelanggan_id WHERE t.status<>'Selesai' ORDER BY batas_pengembalian")->fetchAll();
  $dk = count(array_filter($L, fn($t) => st($t) == 'Mendekati')); $lt = count(array_filter($L, fn($t) => st($t) == 'Terlambat')); ?>
<div class="grid"><div class="card">Jenis peralatan<b><?= $n['c'] ?></b></div><div class="card">Stok tersedia<b><?= $n['s'] ?></b></div><div class="card">Barang disewa<b><?= $sw ?></b></div><a class="card" href="?p=riwayat&s=Mendekati" style="color:inherit;text-decoration:none">Mendekati batas<b><?= $dk ?></b></a><a class="card" href="?p=riwayat&s=Terlambat" style="color:inherit;text-decoration:none">Terlambat<b><?= $lt ?></b></a></div>
<div class="card"><h3>Stok peralatan</h3><div class="mini">
<?php foreach (q("SELECT * FROM peralatan ORDER BY nama")->fetchAll() as $r) echo "<div><img src='" . foto($r['gambar']) . "' alt='" . e($r['nama']) . "'><b>" . e($r['nama']) . "</b><small>Stok {$r['stok']} &middot; " . rp($r['harga_sewa']) . "/hari</small></div>" ?></div></div>
<div class="card"><h3>Masa sewa berjalan</h3><div class="w"><table><tr><th>No</th><th>Pelanggan</th><th>Batas pengembalian</th><th>Sisa waktu</th><th>Status</th><th></th></tr>
<?php foreach ($L as $t): ?><tr><td>#<?= $t['id'] ?></td><td><?= e($t['pel']) ?></td><td><?= $t['batas_pengembalian'] ?></td><td><b class="cd" data-end="<?= strtotime($t['batas_pengembalian']) ?>" data-id="<?= $t['id'] ?>"></b></td><td><?= badge($t) ?></td>
<td><?php if ($kasir) echo "<a class='btn' href='?p=kembali&id={$t['id']}'>Kembalikan</a>" ?></td></tr><?php endforeach; if (!$L) echo "<tr><td colspan=6>Tidak ada transaksi aktif.</td></tr>" ?></table></div></div>
<script>window.SERVER_NOW = <?= time() ?> * 1000;</script>
<script src="assets/js/countdown.js"></script>
