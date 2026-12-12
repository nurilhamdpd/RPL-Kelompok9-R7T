<?php // pages/akun.php - Kelola akun pengguna (Admin)
 $ed = isset($_GET['edit']) ? q("SELECT * FROM pengguna WHERE id=?", [$_GET['edit']])->fetch() : null; ?>
<div class="card"><h3><?= $ed ? 'Ubah' : 'Tambah' ?> akun pengguna</h3><form method="post"><input type="hidden" name="id" value="<?= $ed['id'] ?? '' ?>">
<div class="row"><div><label>Nama</label><input name="nama" required value="<?= e($ed['nama'] ?? '') ?>"></div><div><label>Username</label><input name="username" required value="<?= e($ed['username'] ?? '') ?>"></div></div>
<div class="row"><div><label>Kata sandi <?= $ed ? '(kosongkan jika tidak diubah)' : '(min. 6 karakter)' ?></label><input name="password" type="password" autocomplete="new-password"></div>
<div><label>Peran</label><select name="role"><?php foreach (['kasir', 'admin'] as $r) echo "<option" . (($ed['role'] ?? 'kasir') == $r ? ' selected' : '') . ">$r</option>" ?></select></div></div><button>Simpan</button></form></div>
<div class="card"><div class="w"><table><tr><th>Nama</th><th>Username</th><th>Peran</th><th>Status</th><th></th></tr>
<?php foreach (q("SELECT * FROM pengguna ORDER BY role,nama")->fetchAll() as $r): ?><tr><td><?= e($r['nama']) ?></td><td><?= e($r['username']) ?></td><td><?= $r['role'] ?></td><td><?= $r['status'] ?></td>
<td><a class="btn" href="?p=akun&edit=<?= $r['id'] ?>">Ubah</a> <form method="post" style="display:inline" onsubmit="return confirm('Ubah status akun ini?')"><button class="red" name="toggle" value="<?= $r['id'] ?>"><?= $r['status'] == 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?></button></form></td></tr><?php endforeach ?></table></div></div>
