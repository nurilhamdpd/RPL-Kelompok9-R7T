<?php
// actions/kembali.php - Aksi proses pengembalian: hitung denda, update stok dan status (Kasir)
if ($post && $p == 'kembali') {
  $id = (int)$_POST['id']; $kond = $_POST['kondisi'] == 'Rusak' ? 'Rusak' : 'Baik';
  try {
    $db->beginTransaction(); $t = q("SELECT * FROM transaksi WHERE id=? FOR UPDATE", [$id])->fetch();
    if (!$t || q("SELECT 1 FROM pengembalian WHERE transaksi_id=?", [$id])->fetch()) throw new Exception('Transaksi sudah dikembalikan.');
    $now = time(); $den = denda($t, $now);
    q("INSERT INTO pengembalian(transaksi_id,waktu_aktual,kondisi_barang,denda) VALUES(?,?,?,?)", [$id, date('Y-m-d H:i:s', $now), $kond, $den]);
    if ($kond == 'Baik') foreach (q("SELECT * FROM detail_transaksi WHERE transaksi_id=?", [$id])->fetchAll() as $d) q("UPDATE peralatan SET stok=stok+? WHERE id=?", [$d['jumlah'], $d['peralatan_id']]);
    q("UPDATE transaksi SET status='Selesai' WHERE id=?", [$id]); $db->commit();
    $_SESSION['m'] = 'Pengembalian dicatat. Denda: ' . rp($den); go('riwayat');
  } catch (Exception $x) { if ($db->inTransaction()) $db->rollBack(); $err = $x->getMessage(); }
}
