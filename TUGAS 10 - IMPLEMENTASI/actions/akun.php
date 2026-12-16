<?php
// actions/akun.php - Aksi kelola akun pengguna (Admin)
if ($post && $p == 'akun' && $admin) {
  $id = (int)($_POST['id'] ?? 0); $nm = trim($_POST['nama'] ?? ''); $un = trim($_POST['username'] ?? ''); $pw = $_POST['password'] ?? '';
  if (isset($_POST['toggle'])) {
    if ($_POST['toggle'] == $u['id']) $err = 'Akun yang sedang dipakai tidak dapat dinonaktifkan.';
    else { q("UPDATE pengguna SET status=IF(status='aktif','nonaktif','aktif') WHERE id=?", [$_POST['toggle']]); $msg = 'Status akun diubah.'; }
  }
  elseif (!$nm || !$un || (!$id && strlen($pw) < 6)) $err = 'Nama, username, dan kata sandi (minimal 6 karakter) wajib diisi.';
  else try {
    $role = $_POST['role'] == 'admin' ? 'admin' : 'kasir'; if ($id == $u['id']) $role = 'admin';
    if ($id) { q("UPDATE pengguna SET nama=?,username=?,role=? WHERE id=?", [$nm, $un, $role, $id]); if ($pw) q("UPDATE pengguna SET password=? WHERE id=?", [password_hash($pw, PASSWORD_DEFAULT), $id]); $msg = 'Akun diperbarui.'; }
    else { q("INSERT INTO pengguna(nama,username,password,role) VALUES(?,?,?,?)", [$nm, $un, password_hash($pw, PASSWORD_DEFAULT), $role]); $msg = 'Akun ditambahkan.'; }
  } catch (Exception $x) { $err = 'Username sudah dipakai.'; }
}
