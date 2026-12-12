<?php
// includes/header.php - Kerangka halaman: head, app bar, menu (bar bawah di ponsel), pesan sukses/galat
$menu = [['dashboard', '🏠', 'Dashboard'], ['peralatan', '⛺', 'Peralatan'], ['pelanggan', '👥', 'Pelanggan']];
if ($kasir) { $menu[] = ['transaksi', '➕', 'Sewa Baru']; $menu[] = ['kembali', '↩️', 'Kembali']; }
$menu[] = ['riwayat', '🧾', 'Riwayat'];
if ($admin) { $menu[] = ['pengaturan', '⚙️', 'Harga & Denda']; $menu[] = ['akun', '🔐', 'Akun']; }
?><!doctype html><html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><meta name="theme-color" content="#14532d">
<title>Budal Camp</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="<?= $u ? 'app' : 'guest' ?>">
<?php if ($u): ?><header class="top"><a class="brand" href="?p=dashboard">⛺ Budal Camp</a>
<nav class="menu"><?php foreach ($menu as $m) echo "<a href='?p={$m[0]}'" . ($p == $m[0] ? " class='on'" : '') . "><i>{$m[1]}</i>" . e($m[2]) . "</a>" ?></nav>
<div class="user"><span><?= e($u['nama']) ?><small><?= e($u['role']) ?></small></span><a class="out" href="?p=logout">Keluar</a></div></header><?php endif ?>
<main><?php if ($err) echo "<div class='err'>" . e($err) . "</div>"; if ($msg) echo "<div class='ok'>" . e($msg) . "</div>"; ?>
