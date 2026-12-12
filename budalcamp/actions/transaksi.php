<?php
// actions/transaksi.php - Aksi simpan transaksi sewa: validasi, cek stok, simpan atomik (Kasir)
if ($post && $p == 'transaksi') {
  $dur = (int)$_POST['durasi']; $items = array_filter($_POST['qty'] ?? [], fn($v) => (int)$v > 0);
  if ($dur < 1 || $dur > 7 || !$items || !$_POST['pelanggan']) $err = 'Pelanggan, barang, dan durasi 1-7 hari wajib diisi.';
  else try {
    $db->beginTransaction(); $tot = 0; $rows = [];
    foreach ($items as $id => $n) {
      $n = (int)$n; $r = q("SELECT * FROM peralatan WHERE id=? FOR UPDATE", [$id])->fetch();
      if (!$r || $r['kondisi'] != 'Baik' || $n > $r['stok']) throw new Exception('Stok ' . ($r['nama'] ?? '') . ' tidak mencukupi.');
      $s = $n * $r['harga_sewa'] * $dur; $tot += $s; $rows[] = [$id, $n, $r['harga_sewa'], $s];
    }
    $mulai = date('Y-m-d H:i:s', strtotime($_POST['mulai'])); $batas = date('Y-m-d H:i:s', strtotime("$mulai +$dur days"));
    q("INSERT INTO transaksi(pelanggan_id,kasir_id,tanggal_mulai,durasi_hari,batas_pengembalian,total_biaya) VALUES(?,?,?,?,?,?)", [$_POST['pelanggan'], $u['id'], $mulai, $dur, $batas, $tot]);
    $tid = $db->lastInsertId();
    foreach ($rows as $r) {
      q("INSERT INTO detail_transaksi(transaksi_id,peralatan_id,jumlah,harga_digunakan,subtotal) VALUES(?,?,?,?,?)", [$tid, $r[0], $r[1], $r[2], $r[3]]);
      q("UPDATE peralatan SET stok=stok-? WHERE id=?", [$r[1], $r[0]]);
    }
    $db->commit(); go("nota&id=$tid");
  } catch (Exception $x) { if ($db->inTransaction()) $db->rollBack(); $err = $x->getMessage(); }
}
