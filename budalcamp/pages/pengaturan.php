<?php // pages/pengaturan.php - Harga sewa dan tarif denda (Admin)
 ?>
<div class="card"><h3>Harga sewa &amp; tarif denda</h3><form method="post">
<div class="row"><div><label>Tarif denda per jam (Rp)</label><input type="number" name="tarif" min="0" value="<?= e(cfg('tarif_denda_per_jam', 50000)) ?>" required></div>
<div><label>Ambang "Sedang Berjalan" (jam)</label><input type="number" name="ambang" min="1" value="<?= e(cfg('ambang_mendekati_jam', 24)) ?>" required></div></div>
<div class="w"><table><tr><th>Peralatan</th><th>Harga sewa / hari (Rp)</th></tr>
<?php foreach (q("SELECT * FROM peralatan ORDER BY nama")->fetchAll() as $r) echo "<tr><td>" . e($r['nama']) . "</td><td><input type='number' min='0' name='harga[{$r['id']}]' value='{$r['harga_sewa']}'></td></tr>" ?></table></div>
<button>Simpan pengaturan</button></form><small>Denda dibulatkan ke atas per jam. Perubahan harga tidak mengubah transaksi yang sudah ada.</small></div>
