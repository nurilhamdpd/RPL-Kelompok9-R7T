<?php // pages/peralatan.php - Data peralatan dan stok dengan gambar, deskripsi, dan spesifikasi
$ed = $admin && isset($_GET['edit']) ? q("SELECT * FROM peralatan WHERE id=?", [$_GET['edit']])->fetch() : null; $k = $_GET['k'] ?? ''; ?>
<?php if ($admin): ?><div class="card"><h3><?= $ed ? 'Ubah' : 'Tambah' ?> peralatan</h3><form method="post" enctype="multipart/form-data"><input type="hidden" name="id" value="<?= $ed['id'] ?? '' ?>">
<div class="row"><div><label>Nama</label><input name="nama" required value="<?= e($ed['nama'] ?? '') ?>"></div><div><label>Kategori</label><input name="kategori" value="<?= e($ed['kategori'] ?? '') ?>"></div></div>
<div class="row"><div><label>Stok</label><input name="stok" type="number" min="0" required value="<?= $ed['stok'] ?? 0 ?>"></div><div><label>Harga sewa / hari</label><input name="harga" type="number" min="0" required value="<?= $ed['harga_sewa'] ?? 0 ?>"></div>
<div><label>Kondisi</label><select name="kondisi"><?php foreach (['Baik', 'Rusak'] as $c) echo "<option" . (($ed['kondisi'] ?? 'Baik') == $c ? ' selected' : '') . ">$c</option>" ?></select></div></div>
<label>Deskripsi singkat</label><textarea name="deskripsi" rows="2"><?= e($ed['deskripsi'] ?? '') ?></textarea>
<label>Spesifikasi lengkap (satu poin per baris, contoh: Kapasitas: 4 orang)</label><textarea name="spesifikasi" rows="5"><?= e($ed['spesifikasi'] ?? '') ?></textarea>
<label>Gambar (JPG / PNG / WEBP, maksimal 2 MB)</label><input type="file" name="gambar" id="gb" accept="image/jpeg,image/png,image/webp">
<img id="pv" class="pv" src="<?= foto($ed['gambar'] ?? '') ?>" alt="Pratinjau gambar">
<?php if (!empty($ed['gambar'])): ?><label><input type="checkbox" name="hapus_gambar" style="width:auto"> Hapus gambar saat ini</label><?php endif ?>
<button>Simpan</button></form></div>
<script>document.getElementById('gb').onchange=function(){if(this.files[0])document.getElementById('pv').src=URL.createObjectURL(this.files[0])}</script><?php endif ?>
<div class="card"><form><input type="hidden" name="p" value="peralatan"><input name="k" placeholder="Cari nama / kategori" value="<?= e($k) ?>"></form></div>
<div class="cards">
<?php foreach (q("SELECT * FROM peralatan WHERE nama LIKE ? OR kategori LIKE ? ORDER BY nama", ["%$k%", "%$k%"])->fetchAll() as $r): $nok = $r['stok'] < 1 || $r['kondisi'] != 'Baik'; ?>
<div class="card pc"><img src="<?= foto($r['gambar']) ?>" alt="<?= e($r['nama']) ?>" loading="lazy"><h4><?= e($r['nama']) ?></h4><small><?= e($r['kategori']) ?></small>
<p><b><?= rp($r['harga_sewa']) ?></b> / hari<br><span class="b <?= $nok ? 'Terlambat' : 'Aktif' ?>"><?= $r['kondisi'] != 'Baik' ? 'Kondisi ' . e($r['kondisi']) : ($r['stok'] < 1 ? 'Stok habis' : 'Stok ' . $r['stok']) ?></span></p>
<?php if ($r['deskripsi']) echo '<p>' . nl2br(e($r['deskripsi'])) . '</p>' ?>
<?php if ($sp = spek_list($r['spesifikasi'])): ?><details><summary>Spesifikasi lengkap</summary><ul><?php foreach ($sp as $l) echo '<li>' . e($l) . '</li>' ?></ul></details><?php endif ?>
<?php if ($admin): ?><div class="np"><a class="btn" href="?p=peralatan&edit=<?= $r['id'] ?>">Ubah</a> <form method="post" style="display:inline" onsubmit="return confirm('Hapus data ini?')"><button class="red" name="hapus" value="<?= $r['id'] ?>" style="width:auto;padding:6px 10px;margin:0">Hapus</button></form></div><?php endif ?></div>
<?php endforeach ?></div>
