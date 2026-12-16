<?php
// actions/peralatan.php - Aksi tambah/ubah/hapus peralatan beserta gambar, deskripsi, dan spesifikasi (Admin)
if ($post && $p == 'peralatan' && $admin) {
  $id = (int)($_POST['id'] ?? 0);
  if (isset($_POST['hapus'])) {
    $lama = q("SELECT gambar FROM peralatan WHERE id=?", [$_POST['hapus']])->fetch()['gambar'] ?? null;
    try { q("DELETE FROM peralatan WHERE id=?", [$_POST['hapus']]); hapus_gambar($lama); $msg = 'Data dihapus.'; }
    catch (Exception $x) { $err = 'Tidak dapat dihapus: sudah dipakai pada transaksi.'; }
  } else {
    $nama = trim($_POST['nama']); $stok = (int)$_POST['stok']; $harga = (float)$_POST['harga'];
    if (!$nama || $stok < 0 || $harga < 0) $err = 'Data wajib lengkap; stok dan harga tidak boleh negatif.';
    else try {
      $lama = $id ? (q("SELECT gambar FROM peralatan WHERE id=?", [$id])->fetch()['gambar'] ?? null) : null; $gambar = $lama;
      if (isset($_POST['hapus_gambar'])) $gambar = null;
      if (!empty($_FILES['gambar']['name'])) $gambar = simpan_gambar($_FILES['gambar']);
      $d = [$nama, trim($_POST['kategori']), $stok, $harga, $_POST['kondisi'], $gambar, trim($_POST['deskripsi']), trim($_POST['spesifikasi'])];
      if ($id) { q("UPDATE peralatan SET nama=?,kategori=?,stok=?,harga_sewa=?,kondisi=?,gambar=?,deskripsi=?,spesifikasi=? WHERE id=?", [...$d, $id]); $msg = 'Data diperbarui.'; }
      else { q("INSERT INTO peralatan(nama,kategori,stok,harga_sewa,kondisi,gambar,deskripsi,spesifikasi) VALUES(?,?,?,?,?,?,?,?)", $d); $msg = 'Data ditambahkan.'; }
      if ($gambar !== $lama) hapus_gambar($lama);
    } catch (Exception $x) { $err = $x->getMessage(); }
  }
}
