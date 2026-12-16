
<?php
// pages/riwayat.php
// Riwayat transaksi dan pencarian

// Mengambil kata kunci pencarian
$k = $_GET['k'] ?? '';

// Mengambil filter status
$s = $_GET['s'] ?? '';

// Mengambil data riwayat transaksi
$riwayat = q(
    "SELECT
        t.*,
        p.nama pel,
        r.denda
     FROM transaksi t
     JOIN pelanggan p ON p.id = t.pelanggan_id
     LEFT JOIN pengembalian r ON r.transaksi_id = t.id
     WHERE t.id = ? OR p.nama LIKE ?
     ORDER BY t.id DESC",
    [(int)$k, "%$k%"]
)->fetchAll();

// Memfilter transaksi berdasarkan status
$riwayat = array_filter(
    $riwayat,
    fn($t) => !$s || st($t) == $s
);
?>

<!-- Riwayat Transaksi -->
<div class="card">

    <!-- Form Pencarian -->
    <form>

        <input
            type="hidden"
            name="p"
            value="riwayat"
        >

        <input
            name="k"
            placeholder="Cari no. transaksi / pelanggan"
            value="<?= e($k) ?>"
        >

        <?php if ($s): ?>

            <input
                type="hidden"
                name="s"
                value="<?= e($s) ?>"
            >

        <?php endif; ?>

    </form>


    <!-- Tabel Riwayat Transaksi -->
    <div class="w">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Pelanggan</th>
                    <th>Mulai</th>
                    <th>Durasi</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($riwayat as $t): ?>

                    <tr>

                        <!-- Nomor Transaksi -->
                        <td>
                            #<?= e($t['id']) ?>
                        </td>

                        <!-- Nama Pelanggan -->
                        <td>
                            <?= e($t['pel']) ?>
                        </td>

                        <!-- Tanggal Mulai -->
                        <td>
                            <?= e($t['tanggal_mulai']) ?>
                        </td>

                        <!-- Durasi Sewa -->
                        <td>
                            <?= e($t['durasi_hari']) ?> hr
                        </td>

                        <!-- Total Biaya -->
                        <td>
                            <?= rp($t['total_biaya']) ?>
                        </td>

                        <!-- Status Transaksi -->
                        <td>
                            <?= badge($t) ?>
                        </td>

                        <!-- Denda -->
                        <td>
                            <?= $t['denda'] === null
                                ? '-'
                                : rp($t['denda']) ?>
                        </td>

                        <!-- Tombol Nota -->
                        <td>

                            <a
                                class="btn"
                                href="?p=nota&id=<?= e($t['id']) ?>"
                            >
                                Nota
                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>


                <!-- Jika Tidak Ada Riwayat -->
                <?php if (!$riwayat): ?>

                    <tr>
                        <td colspan="8">
                            Riwayat transaksi tidak ditemukan.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>
