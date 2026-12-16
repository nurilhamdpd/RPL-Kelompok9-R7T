<?php
// actions/pelanggan.php - Aksi tambah/ubah/hapus pelanggan
if ($post && $p == 'pelanggan') {
  if (isset($_POST['hapus'])) {
    if (!$admin) $err = 'Hanya Admin yang dapat menghapus pelanggan.';
    else try { q("DELETE FROM pelanggan WHERE id=?", [$_POST['hapus']]); $msg = 'Pelanggan dihapus.'; } catch (Exception $x) { $err = 'Tidak dapat dihapus: pelanggan memiliki riwayat transaksi.'; }
  }
  elseif (!trim($_POST['nama']) || !trim($_POST['kontak'])) $err = 'Nama dan nomor kontak wajib diisi.';
  elseif ($_POST['id']) { q("UPDATE pelanggan SET nama=?,no_kontak=? WHERE id=?", [trim($_POST['nama']), trim($_POST['kontak']), $_POST['id']]); $msg = 'Pelanggan diperbarui.'; }
  else { q("INSERT INTO pelanggan(nama,no_kontak) VALUES(?,?)", [trim($_POST['nama']), trim($_POST['kontak'])]); $msg = 'Pelanggan ditambahkan.'; }
}
