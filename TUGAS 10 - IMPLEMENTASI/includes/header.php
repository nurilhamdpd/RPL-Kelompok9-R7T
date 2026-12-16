<?php
// includes/header.php
// Kerangka halaman: head, app bar, menu, dan pesan notifikasi

$menu = [
    ['dashboard', '🏠', 'Dashboard'],
    ['peralatan', '⛺', 'Peralatan'],
    ['pelanggan', '👥', 'Pelanggan']
];

// Menu khusus kasir
if ($kasir) {
    $menu[] = ['transaksi', '➕', 'Sewa Baru'];
    $menu[] = ['kembali', '↩️', 'Kembali'];
}

// Menu riwayat
$menu[] = ['riwayat', '🧾', 'Riwayat'];

// Menu khusus admin
if ($admin) {
    $menu[] = ['pengaturan', '⚙️', 'Harga & Denda'];
    $menu[] = ['akun', '🔐', 'Akun'];
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#14532d">

    <title>Budal Camp</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="<?= $u ? 'app' : 'guest' ?>">

    <?php if ($u): ?>

        <header class="top">

            <!-- Brand -->
            <a class="brand" href="?p=dashboard">
                ⛺ Budal Camp
            </a>

            <!-- Navigation Menu -->
            <nav class="menu">

                <?php foreach ($menu as $m): ?>

                    <a href="?p=<?= e($m[0]) ?>"
                       class="<?= $p == $m[0] ? 'on' : '' ?>">

                        <i><?= e($m[1]) ?></i>
                        <?= e($m[2]) ?>

                    </a>

                <?php endforeach; ?>

            </nav>

            <!-- User Information -->
            <div class="user">

                <span>
                    <?= e($u['nama']) ?>
                    <small><?= e($u['role']) ?></small>
                </span>

                <a class="out" href="?p=logout">
                    Keluar
                </a>

            </div>

        </header>

    <?php endif; ?>

    <main>

        <!-- Error Message -->
        <?php if ($err): ?>
            <div class="err">
                <?= e($err) ?>
            </div>
        <?php endif; ?>

        <!-- Success Message -->
        <?php if ($msg): ?>
            <div class="ok">
                <?= e($msg) ?>
            </div>
        <?php endif; ?>
