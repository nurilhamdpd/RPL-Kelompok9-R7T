<?php
// actions/pengaturan.php - Aksi atur harga sewa, tarif denda, ambang (Admin)
if ($post && $p == 'pengaturan' && $admin) {
  $tf = (float)$_POST['tarif']; $am = (int)$_POST['ambang']; $hg = $_POST['harga'] ?? [];
  if ($tf < 0 || $am < 1 || array_filter($hg, fn($h) => (float)$h < 0)) $err = 'Tarif dan harga tidak boleh negatif; ambang minimal 1 jam.';
  else {
    foreach ($hg as $id => $h) q("UPDATE peralatan SET harga_sewa=? WHERE id=?", [(float)$h, $id]);
    foreach (['tarif_denda_per_jam' => $tf, 'ambang_mendekati_jam' => $am] as $k => $v) q("REPLACE INTO pengaturan VALUES(?,?)", [$k, $v]);
    $msg = 'Pengaturan disimpan. Transaksi lama tetap memakai harga historis.';
  }
}
