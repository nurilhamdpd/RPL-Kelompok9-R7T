<?php
// pages/dashboard.php
// Dashboard: ringkasan dan countdown masa sewa

// Menghitung jumlah jenis peralatan dan total stok
$n = q(
    "SELECT COUNT(*) c, COALESCE(SUM(stok),0) s
     FROM peralatan"
)->fetch();

// Menghitung jumlah barang yang sedang disewa
$sw = q(
    "SELECT COALESCE(SUM(d.jumlah),0) c
     FROM detail_transaksi d
     JOIN transaksi t ON t.id = d.transaksi_id
     WHERE t.status <> 'Selesai'"
)->fetch()['c'];

// Mengambil daftar transaksi yang belum selesai
$L = q(
    "SELECT t.*, p.nama pel
     FROM transaksi t
     JOIN pelanggan p ON p.id = t.pelanggan_id
     WHERE t.status <> 'Selesai'
     ORDER BY batas_pengembalian"
)->fetchAll();

// Menghitung transaksi mendekati batas pengembalian
$dk = count(array_filter(
    $L,
    fn($t) => st($t) == 'Mendekati'
));

// Menghitung transaksi yang terlambat
$lt = count(array_filter(
    $L,
    fn($t) => st($t) == 'Terlambat'
));
?>

<!-- Ringkasan Dashboard -->
<div class="grid">

    <div class="card">
        Jenis peralatan
        <b><?= $n['c'] ?></b>
    </div>

    <div class="card">
        Stok tersedia
        <b><?= $n['s'] ?></b>
    </div>

    <div class="card">
        Barang disewa
        <b><?= $sw ?></b>
    </div>

    <a
        class="card"
        href="?p=riwayat&s=Mendekati"
        style="color: inherit; text-decoration: none;"
    >
        Mendekati batas
        <b><?= $dk ?></b>
    </a>

    <a
        class="card"
        href="?p=riwayat&s=Terlambat"
        style="color: inherit; text-decoration: none;"
    >
        Terlambat
        <b><?= $lt ?></b>
    </a>

</div>


<!-- Daftar Stok Peralatan -->
<div class="card">

    <h3>Stok peralatan</h3>

    <div class="mini">

        <?php
        $peralatan = q(
            "SELECT * FROM peralatan ORDER BY nama"
        )->fetchAll();
        ?>

        <?php foreach ($peralatan as $r): ?>

            <div>

                <img
                    src="<?= e(foto($r['gambar'])) ?>"
                    alt="<?= e($r['nama']) ?>"
                >

                <b>
                    <?= e($r['nama']) ?>
                </b>

                <small>
                    Stok <?= e($r['stok']) ?>
                    &middot;
                    <?= rp($r['harga_sewa']) ?>/hari
                </small>

            </div>

        <?php endforeach; ?>

    </div>

</div>


<!-- Daftar Masa Sewa Berjalan -->
<div class="card">

    <h3>Masa sewa berjalan</h3>

    <div class="w">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Pelanggan</th>
                    <th>Batas pengembalian</th>
                    <th>Sisa waktu</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($L as $t): ?>

                    <tr>

                        <!-- Nomor Transaksi -->
                        <td>
                            #<?= e($t['id']) ?>
                        </td>

                        <!-- Nama Pelanggan -->
                        <td>
                            <?= e($t['pel']) ?>
                        </td>

                        <!-- Batas Pengembalian -->
                        <td>
                            <?= e($t['batas_pengembalian']) ?>
                        </td>

                        <!-- Countdown -->
                        <td>
                            <b
                                class="cd"
                                data-end="<?= strtotime($t['batas_pengembalian']) ?>"
                                data-id="<?= e($t['id']) ?>"
                            ></b>
                        </td>

                        <!-- Status Transaksi -->
                        <td>
                            <?= badge($t) ?>
                        </td>

                        <!-- Aksi Pengembalian -->
                        <td>

                            <?php if ($kasir): ?>

                                <a
                                    class="btn"
                                    href="?p=kembali&id=<?= e($t['id']) ?>"
                                >
                                    Kembalikan
                                </a>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

                <!-- Jika Tidak Ada Transaksi Aktif -->
                <?php if (!$L): ?>

                    <tr>
                        <td colspan="6">
                            Tidak ada transaksi aktif.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<!-- Pengaturan Waktu Server untuk Countdown -->
<script>
    window.SERVER_NOW = <?= time() ?> * 1000;
</script>

<!-- File JavaScript Countdown -->
<script src="assets/js/countdown.js"></script>
