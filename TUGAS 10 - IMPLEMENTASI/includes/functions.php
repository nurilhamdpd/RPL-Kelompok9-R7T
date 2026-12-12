<?php
// includes/functions.php - Fungsi bantu: query, escape, format rupiah, status transaksi, denda, badge
function q($s, $a = []) { global $db; $t = $db->prepare($s); $t->execute($a); return $t; }
function e($s) { return htmlspecialchars((string)$s); }
function rp($n) { return 'Rp' . number_format($n, 0, ',', '.'); }
function go($p) { header("Location: ?p=$p"); exit; }
function cfg($k, $d) { $r = q("SELECT v FROM pengaturan WHERE k=?", [$k])->fetch(); return $r ? $r['v'] : $d; }
function st($t) { if ($t['status'] == 'Selesai') return 'Selesai'; $r = strtotime($t['batas_pengembalian']) - time(); return $r <= 0 ? 'Terlambat' : ($r <= cfg('ambang_mendekati_jam', 24) * 3600 ? 'Mendekati' : 'Aktif'); }
function denda($t, $now) { $l = $now - strtotime($t['batas_pengembalian']); if ($l <= 0) return 0; return ceil($l / 3600) * (float)cfg('tarif_denda_per_jam', 5000); }

function badge($t) { $s = st($t); return "<span class='b $s' id='s{$t['id']}'>" . ($s == 'Mendekati' ? 'Mendekati Batas' : $s) . "</span>"; }

// Upload gambar peralatan: hanya JPG/PNG/WEBP, maks. 2 MB, nama file acak
function simpan_gambar($f) {
  if ($f['error'] !== UPLOAD_ERR_OK) throw new Exception('Upload gambar gagal (kode ' . $f['error'] . ').');
  if ($f['size'] > 2 * 1024 * 1024) throw new Exception('Ukuran gambar maksimal 2 MB.');
  $tipe = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
  $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
  if (!isset($tipe[$mime]) || !@getimagesize($f['tmp_name'])) throw new Exception('Format gambar harus JPG, PNG, atau WEBP.');
  $dir = __DIR__ . '/../uploads/peralatan'; if (!is_dir($dir)) mkdir($dir, 0755, true);
  $nama = bin2hex(random_bytes(8)) . '.' . $tipe[$mime];
  if (!move_uploaded_file($f['tmp_name'], "$dir/$nama")) throw new Exception('Gagal menyimpan gambar.');
  return $nama;
}
function hapus_gambar($g) { if ($g && is_file($p = __DIR__ . '/../uploads/peralatan/' . basename($g))) unlink($p); }
function foto($g) { return $g ? 'uploads/peralatan/' . rawurlencode($g) : 'assets/img/no-image.svg'; }
function spek_list($s) { return array_filter(array_map('trim', explode("\n", (string)$s))); }
// Sel barang pada form transaksi: foto, nama, deskripsi, dan spesifikasi
function item_cell($r) {
  $h = "<div class='it'><img src='" . foto($r['gambar']) . "' alt='" . e($r['nama']) . "'><div><b>" . e($r['nama']) . "</b>";
  if ($r['deskripsi']) $h .= "<br><small>" . e($r['deskripsi']) . "</small>";
  if ($sp = spek_list($r['spesifikasi'])) $h .= "<details><summary>Spesifikasi</summary><ul>" . implode('', array_map(fn($l) => '<li>' . e($l) . '</li>', $sp)) . "</ul></details>";
  return $h . "</div></div>";
}
