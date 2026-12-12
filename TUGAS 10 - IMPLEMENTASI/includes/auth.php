<?php
// includes/auth.php - Seed akun awal, sesi, login/logout, dan pembatasan hak akses per peran
if (!q("SELECT 1 FROM pengguna LIMIT 1")->fetch())
  foreach ([['Admin','admin','admin123','admin'],['Kasir','kasir','kasir123','kasir']] as $x)
    q("INSERT INTO pengguna(nama,username,password,role) VALUES(?,?,?,?)", [$x[0], $x[1], password_hash($x[2], PASSWORD_DEFAULT), $x[3]]);

$p = $_GET['p'] ?? 'dashboard'; $u = $_SESSION['u'] ?? null; $err = ''; $msg = $_SESSION['m'] ?? ''; unset($_SESSION['m']);
$post = $_SERVER['REQUEST_METHOD'] == 'POST';
if ($p == 'logout') { session_destroy(); go('login'); }
if ($post && $p == 'login') {
  $r = q("SELECT * FROM pengguna WHERE username=? AND status='aktif'", [$_POST['username']])->fetch();
  if ($r && password_verify($_POST['password'], $r['password'])) { session_regenerate_id(true); $_SESSION['u'] = $r; go('dashboard'); }
  $err = 'Username atau kata sandi salah.';
}
if (!$u && $p != 'login') go('login');
$admin = $u && $u['role'] == 'admin'; $kasir = $u && $u['role'] == 'kasir';
if (in_array($p, ['transaksi', 'kembali']) && !$kasir) go('dashboard');
if (in_array($p, ['akun', 'pengaturan']) && !$admin) go('dashboard');

