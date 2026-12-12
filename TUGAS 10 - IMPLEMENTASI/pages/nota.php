<?php // pages/nota.php - Nota sewa yang dapat dicetak
 $t = q("SELECT t.*,p.nama pel,p.no_kontak FROM transaksi t JOIN pelanggan p ON p.id=t.pelanggan_id WHERE t.id=?", [(int)$_GET['id']])->fetch(); if (!$t) go('riwayat'); ?>
<div class="card"><h3>Nota Sewa #<?= $t['id'] ?></h3><p>Pelanggan: <?= e($t['pel']) ?> (<?= e($t['no_kontak']) ?>)<br>Mulai: <?= $t['tanggal_mulai'] ?> - <?= $t['durasi_hari'] ?> hari<br>Batas pengembalian: <b><?= $t['batas_pengembalian'] ?></b><br>Kasir: <?= e(q("SELECT nama FROM pengguna WHERE id=?", [$t['kasir_id']])->fetch()['nama'] ?? '-') ?><br>Status: <?= badge($t) ?>
<?php $rt = q("SELECT * FROM pengembalian WHERE transaksi_id=?", [$t['id']])->fetch(); if ($rt) echo "<br>Dikembalikan: {$rt['waktu_aktual']} ({$rt['kondisi_barang']}), denda " . rp($rt['denda']) ?></p>
<div class="w"><table><tr><th>Barang</th><th>Jml</th><th>Harga/hari</th><th>Subtotal</th></tr>
<?php foreach (q("SELECT d.*,p.nama FROM detail_transaksi d JOIN peralatan p ON p.id=d.peralatan_id WHERE transaksi_id=?", [$t['id']])->fetchAll() as $d) echo "<tr><td>" . e($d['nama']) . "</td><td>{$d['jumlah']}</td><td>" . rp($d['harga_digunakan']) . "</td><td>" . rp($d['subtotal']) . "</td></tr>" ?>
<tr><th colspan="3">Total</th><th><?= rp($t['total_biaya']) ?></th></tr></table></div><button class="np" onclick="print()">Cetak nota</button></div>
