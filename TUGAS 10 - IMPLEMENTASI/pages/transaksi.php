<?php // pages/transaksi.php - Form transaksi sewa baru
 ?>
<div class="card"><h3>Transaksi sewa baru</h3><form method="post" id="f"><label>Pelanggan</label><select name="pelanggan" required><option value="">- pilih -</option>
<?php foreach (q("SELECT * FROM pelanggan ORDER BY nama")->fetchAll() as $r) echo "<option value='{$r['id']}'>" . e($r['nama'] . ' - ' . $r['no_kontak']) . "</option>" ?></select>
<div class="row"><div><label>Tanggal &amp; jam mulai</label><input type="datetime-local" name="mulai" value="<?= date('Y-m-d\TH:i') ?>" required></div><div><label>Durasi (1-7 hari)</label><input type="number" name="durasi" min="1" max="7" value="1" required></div></div>
<div class="w"><table><tr><th>Barang</th><th>Stok</th><th>Harga/hari</th><th>Jumlah</th></tr>
<?php foreach (q("SELECT * FROM peralatan WHERE stok>0 AND kondisi='Baik' ORDER BY nama")->fetchAll() as $r) echo "<tr><td>" . item_cell($r) . "</td><td>{$r['stok']}</td><td>" . rp($r['harga_sewa']) . "</td><td><input type='number' min='0' max='{$r['stok']}' value='0' name='qty[{$r['id']}]' data-h='{$r['harga_sewa']}'></td></tr>" ?></table></div>
<button>Hitung &amp; simpan</button></form></div>
<script src="assets/js/transaksi.js"></script>
